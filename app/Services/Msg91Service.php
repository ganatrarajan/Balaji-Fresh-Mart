<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Msg91Service
{
    /**
     * Check if Live MSG91 SMS OTP mode is active
     */
    public function isLiveMode(): bool
    {
        $mode = Setting::get('otp_mode', env('OTP_MODE', 'demo'));
        return strtolower($mode) === 'msg91';
    }

    /**
     * Get MSG91 Configuration from DB settings (with .env fallback)
     */
    public function getConfig(): array
    {
        return [
            'mode' => Setting::get('otp_mode', env('OTP_MODE', 'demo')),
            'auth_key' => Setting::get('msg91_auth_key', env('MSG91_AUTH_KEY', '')),
            'template_id' => Setting::get('msg91_template_id', env('MSG91_TEMPLATE_ID', '')),
            'sender_id' => Setting::get('msg91_sender_id', env('MSG91_SENDER_ID', 'BFMART')),
        ];
    }

    /**
     * Send OTP to customer phone
     * 
     * @param string $phone 10-digit Indian phone number
     * @param string $otp 4-digit numeric OTP code
     * @return array ['success' => bool, 'mode' => 'demo'|'msg91', 'message' => string]
     */
    public function sendOtp(string $phone, string $otp): array
    {
        $config = $this->getConfig();

        // If Demo mode (Local), skip external HTTP call
        if (!$this->isLiveMode()) {
            return [
                'success' => true,
                'mode' => 'demo',
                'dev_otp' => $otp,
                'message' => 'Demo Mode: OTP generated locally.'
            ];
        }

        // Live MSG91 Mode: Validate credentials
        if (empty($config['auth_key']) || empty($config['template_id'])) {
            Log::warning('MSG91 Live OTP requested but auth_key or template_id is missing in settings.');
            return [
                'success' => false,
                'mode' => 'msg91',
                'message' => 'MSG91 is enabled but Auth Key or Template ID is missing in Admin Settings.'
            ];
        }

        // Normalize mobile with 91 country code
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($cleanPhone) === 10) {
            $mobile = '91' . $cleanPhone;
        } else {
            $mobile = $cleanPhone;
        }

        try {
            // MSG91 v5 OTP API Call
            $response = Http::withHeaders([
                'authkey' => $config['auth_key'],
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->timeout(10)->post('https://control.msg91.com/api/v5/otp', [
                'template_id' => $config['template_id'],
                'mobile' => $mobile,
                'authkey' => $config['auth_key'],
                'otp' => $otp,
                'otp_length' => strlen($otp),
                'otp_expiry' => 10, // 10 minutes
            ]);

            $body = $response->json();

            // MSG91 returns {"type":"success","message":"..."} or {"type":"error","message":"..."}
            if ($response->successful() && isset($body['type']) && strtolower($body['type']) === 'success') {
                return [
                    'success' => true,
                    'mode' => 'msg91',
                    'message' => $body['message'] ?? 'OTP SMS sent successfully via MSG91.'
                ];
            }

            // Fallback check if response was HTTP 200 without error type
            if ($response->successful() && (!isset($body['type']) || strtolower($body['type']) !== 'error')) {
                return [
                    'success' => true,
                    'mode' => 'msg91',
                    'message' => $body['message'] ?? 'OTP SMS dispatched.'
                ];
            }

            $errMsg = $body['message'] ?? 'MSG91 API error (' . $response->status() . ')';
            Log::error('MSG91 OTP Send Failed: ' . json_encode($body));

            return [
                'success' => false,
                'mode' => 'msg91',
                'message' => 'MSG91 error: ' . $errMsg
            ];
        } catch (\Exception $e) {
            Log::error('MSG91 Request Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'mode' => 'msg91',
                'message' => 'Could not connect to MSG91 service: ' . $e->getMessage()
            ];
        }
    }
}
