<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    /**
     * Admin Login (Restricted to role === 'admin')
     */
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string', // phone or email
            'password' => 'required|string'
        ]);

        $user = User::where('email', $request->login)
            ->orWhere('phone', $request->login)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid admin credentials.'
            ], 401);
        }

        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Access Denied: You do not have owner/admin privileges.'
            ], 403);
        }

        $token = $user->createToken('admin_token', ['admin'])->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Welcome to Balaji Fresh Mart Admin Panel!',
            'token' => $token,
            'admin' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role
            ]
        ]);
    }

    /**
     * Get Admin Dashboard KPIs
     */
    public function stats()
    {
        $totalOrders = Order::count();
        $totalRevenue = (float) Order::sum('total_amount');
        $totalProducts = Product::count();
        $inStockProducts = Product::where('in_stock', true)->count();
        $pendingOrders = Order::whereIn('status', ['Pending', 'Packed'])->count();
        $cancelledOrders = Order::where('status', 'Cancelled')->count();
        $editedOrders = Order::where('is_edited', true)->count();
        $deliveredOrders = Order::where('status', 'Delivered')->count();
        $totalCustomers = User::where('role', 'customer')->count();

        return response()->json([
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue,
            'total_products' => $totalProducts,
            'in_stock_products' => $inStockProducts,
            'pending_orders' => $pendingOrders,
            'cancelled_orders' => $cancelledOrders,
            'edited_orders' => $editedOrders,
            'delivered_orders' => $deliveredOrders,
            'total_customers' => $totalCustomers,
        ]);
    }

    /**
     * Get All Registered Customers with Order History and Lifetime Stats (Admin only)
     */
    public function customers(Request $request)
    {
        $query = User::where('role', 'customer');

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('phone', 'like', "%{$term}%")
                  ->orWhere('address', 'like', "%{$term}%");
            });
        }

        $customers = $query->orderBy('id', 'desc')->get();

        $data = $customers->map(function ($user) {
            $orders = Order::where('user_id', $user->id)
                ->orWhere('phone', $user->phone)
                ->orderBy('id', 'desc')
                ->get();

            $totalSpent = (float) $orders->where('status', '!=', 'Cancelled')->sum('total_amount');

            return [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
                'address' => $user->address,
                'latitude' => $user->latitude,
                'longitude' => $user->longitude,
                'created_at' => $user->created_at ? $user->created_at->toIso8601String() : null,
                'orders_count' => $orders->count(),
                'total_spent' => $totalSpent,
                'recent_orders' => $orders->take(15)->map(function ($o) {
                    return [
                        'id' => $o->id,
                        'order_code' => $o->order_code,
                        'created_at' => $o->created_at ? $o->created_at->toIso8601String() : null,
                        'total_amount' => $o->total_amount,
                        'subtotal' => $o->subtotal,
                        'delivery_fee' => $o->delivery_fee,
                        'payment_method' => $o->payment_method,
                        'status' => $o->status,
                        'slot' => $o->slot,
                        'address' => $o->address,
                        'items' => $o->items,
                    ];
                })
            ];
        });

        return response()->json([
            'success' => true,
            'customers' => $data,
            'summary' => [
                'total_customers' => $customers->count(),
                'customers_with_orders' => $data->filter(fn($c) => $c['orders_count'] > 0)->count(),
                'repeat_customers' => $data->filter(fn($c) => $c['orders_count'] > 1)->count(),
                'total_revenue' => (float)$data->sum('total_spent'),
            ]
        ]);
    }

    /**
     * Change Admin Password (with Current & New Password)
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:4'
        ]);

        $user = User::where('email', $request->login)
            ->orWhere('phone', $request->login)
            ->first();

        if (!$user || !Hash::check($request->current_password, $user->password) || $user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Incorrect Admin ID or current password.'
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Admin password updated successfully! Please login with your new password.'
        ]);
    }

    /**
     * Reset Admin Password with OTP (Forgot Admin Password)
     */
    public function resetPasswordWithOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
            'otp' => 'required|numeric|digits:4',
            'new_password' => 'required|string|min:4'
        ]);

        $msg91 = new \App\Services\Msg91Service();
        $isLive = $msg91->isLiveMode();

        $otpRecord = \App\Models\Otp::where('phone', $request->phone)
            ->where(function ($q) use ($request, $isLive) {
                $q->where('otp', $request->otp);
                if (!$isLive && $request->otp === '1234') {
                    $q->orWhereNotNull('id');
                }
            })
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$otpRecord) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP.'
            ], 422);
        }

        $user = User::where('phone', $request->phone)->where('role', 'admin')->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Admin account not found for this phone number.'
            ], 404);
        }

        $otpRecord->update(['verified' => true]);
        $user->update(['password' => Hash::make($request->new_password)]);

        return response()->json([
            'success' => true,
            'message' => 'Admin password has been reset successfully!'
        ]);
    }
}
