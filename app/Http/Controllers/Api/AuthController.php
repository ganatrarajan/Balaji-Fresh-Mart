<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Otp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Check if a phone number already exists
     */
    public function checkPhone(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10'
        ]);

        $user = User::where('phone', $request->phone)->first();

        return response()->json([
            'exists' => (bool) $user,
            'name' => $user ? $user->name : null,
            'role' => $user ? $user->role : 'customer'
        ]);
    }

    /**
     * Send OTP for Registration, OTP Login, or Forgot Password
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10'
        ]);

        // Generate 4-digit OTP (e.g. 1000 - 9999)
        $otpCode = rand(1000, 9999);

        // Save OTP valid for 10 minutes
        Otp::create([
            'phone' => $request->phone,
            'otp' => (string) $otpCode,
            'expires_at' => Carbon::now()->addMinutes(10),
            'verified' => false
        ]);

        // Dispatch via MSG91 Service (Live SMS vs Demo Local)
        $msg91 = new \App\Services\Msg91Service();
        $result = $msg91->sendOtp($request->phone, (string) $otpCode);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Failed to deliver OTP SMS. Please check settings or try again.'
            ], 500);
        }

        // Cache the req_id for this phone so verifyOtp can verify via MSG91 Widget
        if (!empty($result['req_id'])) {
            cache()->put("otp_req_{$request->phone}", $result['req_id'], 600);
        }

        $response = [
            'success' => true,
            'mode' => $result['mode'],
            'req_id' => $result['req_id'] ?? null,
            'message' => $result['mode'] === 'msg91' 
                ? 'OTP sent via SMS to +91 ' . $request->phone . (!empty($result['req_id']) ? ' (Req: ' . $result['req_id'] . ')' : '')
                : 'Demo Mode: OTP sent to +91 ' . $request->phone
        ];

        // In Demo mode, return the OTP code for local development/testing without real SMS
        if ($result['mode'] === 'demo' || !empty($result['dev_otp'])) {
            $response['otp'] = (string) $otpCode;
            $response['dev_otp'] = (string) $otpCode;
        }

        return response()->json($response);
    }

    /**
     * Check if OTP code is valid (Local DB or MSG91 Gateway)
     */
    private function verifyOtpCode(string $phone, string $otp, ?string $reqId = null): bool
    {
        $msg91 = new \App\Services\Msg91Service();
        $isLive = $msg91->isLiveMode();

        // In Demo mode, accept universal test OTP 1234
        if (!$isLive && $otp === '1234') {
            Otp::where('phone', $phone)->latest()->first()?->update(['verified' => true]);
            return true;
        }

        // 1. Check local database OTP records
        $otpRecord = Otp::where('phone', $phone)
            ->where('otp', $otp)
            ->where('expires_at', '>', Carbon::now())
            ->latest()
            ->first();

        if ($otpRecord) {
            $otpRecord->update(['verified' => true]);
            return true;
        }

        // In Demo mode, do not call external MSG91 gateway
        if (!$isLive) {
            return false;
        }

        // 2. Check MSG91 SMS gateway verification (if gateway generated custom OTP)
        if (empty($reqId)) {
            $reqId = cache()->get("otp_req_{$phone}");
        }

        $msg91Result = $msg91->verifyOtp($phone, $otp, $reqId);

        if ($msg91Result['success']) {
            Otp::where('phone', $phone)->latest()->first()?->update(['verified' => true]);
            cache()->forget("otp_req_{$phone}");
            return true;
        }

        return false;
    }

    /**
     * Verify OTP & Register New Customer with Password
     */
    public function registerWithOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10|unique:users,phone',
            'name' => 'required|string|max:100',
            'password' => 'required|string|min:4',
            'otp' => 'required|numeric|digits:4',
            'req_id' => 'nullable|string'
        ]);

        if (!$this->verifyOtpCode($request->phone, $request->otp, $request->input('req_id'))) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP. Please try again.'
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'customer'
        ]);

        $token = $user->createToken('customer_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Account created successfully!',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
                'role' => $user->role,
                'address' => $user->address
            ]
        ]);
    }

    /**
     * Login returning customer with Mobile + Password
     */
    public function loginPassword(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
            'password' => 'required|string'
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Incorrect mobile number or password.'
            ], 401);
        }

        $token = $user->createToken('customer_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Logged in successfully!',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
                'role' => $user->role,
                'address' => $user->address,
                'latitude' => $user->latitude,
                'longitude' => $user->longitude,
            ]
        ]);
    }

    /**
     * Login returning customer with Mobile + OTP
     */
    public function loginWithOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
            'otp' => 'required|numeric|digits:4',
            'req_id' => 'nullable|string'
        ]);

        if (!$this->verifyOtpCode($request->phone, $request->otp, $request->input('req_id'))) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP. Please try again.'
            ], 422);
        }

        $user = User::where('phone', $request->phone)->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Account not found. Please register first.'
            ], 404);
        }

        $token = $user->createToken('customer_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Logged in successfully via OTP!',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
                'role' => $user->role,
                'address' => $user->address,
                'latitude' => $user->latitude,
                'longitude' => $user->longitude,
            ]
        ]);
    }

    /**
     * Forgot Password - Reset with OTP
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
            'otp' => 'required|numeric|digits:4',
            'new_password' => 'required|string|min:4',
            'req_id' => 'nullable|string'
        ]);

        if (!$this->verifyOtpCode($request->phone, $request->otp, $request->input('req_id'))) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP.'
            ], 422);
        }

        $otpRecord->update(['verified' => true]);

        $user = User::where('phone', $request->phone)->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully! You can now login with your new password.'
        ]);
    }

    /**
     * Change Password from Profile
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:4'
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password does not match.'
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully!'
        ]);
    }

    /**
     * Get Profile
     */
    public function profile(Request $request)
    {
        return response()->json([
            'user' => $request->user()
        ]);
    }

    /**
     * Update Profile & Location
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'sometimes|string|max:100',
            'address' => 'sometimes|nullable|string',
            'latitude' => 'sometimes|nullable|string',
            'longitude' => 'sometimes|nullable|string',
        ]);

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully!',
            'user' => $user
        ]);
    }

    /**
     * Save Customer's Saved Addresses Book (Home, Office, Other) & Active Address
     */
    public function saveAddresses(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'saved_addresses' => 'present|array',
            'active_address_id' => 'nullable|string',
        ]);

        $addresses = $validated['saved_addresses'];
        $activeId = $validated['active_address_id'] ?? null;

        $activeAddr = collect($addresses)->firstWhere('id', $activeId) ?? ($addresses[0] ?? null);

        $user->update([
            'saved_addresses' => $addresses,
            'active_address_id' => $activeId,
            'address' => $activeAddr['address'] ?? '',
            'latitude' => isset($activeAddr['latitude']) ? (string)$activeAddr['latitude'] : null,
            'longitude' => isset($activeAddr['longitude']) ? (string)$activeAddr['longitude'] : null,
        ]);

        return response()->json([
            'success' => true,
            'user' => $user->fresh()
        ]);
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.'
        ]);
    }
}
