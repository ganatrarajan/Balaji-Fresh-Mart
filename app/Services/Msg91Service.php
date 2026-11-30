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
        // 1. Check .env / config for explicit enable flag
        $envEnabled = config('services.msg91.enabled', env('MSG91_ENABLED'));
        if ($envEnabled === true || $envEnabled === 'true' || $envEnabled === '1' || $envEnabled === 1) {
            return true;
        }

        $envMode = env('OTP_MODE');
        if (!empty($envMode) && strtolower($envMode) === 'msg91') {
            return true;
        }

        // 2. Check Database Setting
        $dbMode = Setting::get('otp_mode');
        if (!empty($dbMode) && strtolower($dbMode) === 'msg91') {
            return true;
        }

        return false;
    }

    /**
     * Get MSG91 Configuration from DB settings (with config / .env fallback)
     */
    public function getConfig(): array
    {
        // 1. Auth Key (Reject dummy email-like or corrupted values from DB)
        $authKey = Setting::get('msg91_auth_key');
        if (empty($authKey) || str_contains($authKey, '@') || strlen($authKey) < 15) {
            $authKey = config('services.msg91.auth_key', env('MSG91_AUTH_KEY', ''));
        }

        // 2. Widget ID
        $widgetId = Setting::get('msg91_widget_id');
        if (empty($widgetId)) {
            $widgetId = config('services.msg91.widget_id', env('MSG91_WIDGET_ID', ''));
        }

        // 3. Template ID (Reject dummy email-like values from DB)
        $templateId = Setting::get('msg91_template_id');
        if (empty($templateId) || str_contains($templateId, '@') || strlen($templateId) < 10) {
            $templateId = config('services.msg91.template_id', env('MSG91_OTP_TEMPLATE_ID', env('MSG91_TEMPLATE_ID', '')));
        }

        // 4. Sender ID
        $senderId = Setting::get('msg91_sender_id');
        if (empty($senderId)) {
            $senderId = config('services.msg91.sender_id', env('MSG91_SENDER_ID', 'BFMART'));
        }

        return [
            'mode'        => $this->isLiveMode() ? 'msg91' : 'demo',
            'auth_key'    => trim((string)$authKey),
            'widget_id'   => trim((string)$widgetId),
            'template_id' => trim((string)$templateId),
            'sender_id'   => trim((string)$senderId),
        ];
    }

    /**
     * Send OTP to customer phone
     * 
     * @param string $phone 10-digit Indian phone number
     * @param string $otp 4-digit numeric OTP code
     * @return array ['success' => bool, 'mode' => 'demo'|'msg91', 'message' => string, 'req_id' => ?string]
     */
    public function sendOtp(string $phone, string $otp): array
    {
        $config = $this->getConfig();

        // If Demo mode (Local), skip external HTTP call
        if (!$this->isLiveMode()) {
            Log::info("MSG91 Demo Mode OTP generated for {$phone}: {$otp}");
            return [
                'success' => true,
                'mode'    => 'demo',
                'dev_otp' => $otp,
                'req_id'  => null,
                'message' => 'Demo Mode: OTP generated locally.'
            ];
        }

        // Live MSG91 Mode: Validate credentials
        if (empty($config['auth_key']) || empty($config['template_id'])) {
            Log::warning('MSG91 Live OTP requested but auth_key or template_id is missing.');
            return [
                'success' => false,
                'mode'    => 'msg91',
                'req_id'  => null,
                'message' => 'MSG91 is enabled but Auth Key or Template ID is missing in configuration.'
            ];
        }

        // Format mobile number to include country code (default 91 for India)
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($cleanPhone) === 10) {
            $formattedMobile = '91' . $cleanPhone;
        } else {
            $formattedMobile = $cleanPhone;
        }

        try {
            // MSG91 OTP Endpoint with widget_id POST payload (Exact production proven pattern)
            $url = "https://control.msg91.com/api/v5/otp?template_id={$config['template_id']}&mobile={$formattedMobile}&otp={$otp}";
            
            $payload = [
                'widget_id' => $config['widget_id'],
                'mobile'    => $formattedMobile,
                'otp'       => $otp,
            ];

            Log::info("MSG91 Dispatching OTP to {$formattedMobile} with template {$config['template_id']} (widget_id: {$config['widget_id']})");

            $response = Http::timeout(10)->withHeaders([
                'authkey'      => $config['auth_key'],
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ])->post($url, $payload);

            $resData = $response->json();
            Log::info("MSG91 Response: HTTP {$response->status()}", ['body' => $resData]);

            // Check if response was successful
            if ($response->successful() && (!isset($resData['type']) || strtolower($resData['type']) !== 'error')) {
                $reqId = $resData['request_id'] ?? $resData['reqId'] ?? (isset($resData['message']) && strlen($resData['message']) > 15 ? $resData['message'] : null);
                
                return [
                    'success' => true,
                    'mode'    => 'msg91',
                    'req_id'  => $reqId,
                    'message' => 'OTP sent successfully via MSG91 SMS gateway.'
                ];
            }

            // Fallback: If POST with JSON body failed, attempt GET with query params
            $fallbackQueryParams = [
                'template_id' => $config['template_id'],
                'mobile'      => $formattedMobile,
                'authkey'     => $config['auth_key'],
                'otp'         => $otp,
                'otp_length'  => strlen($otp),
                'otp_expiry'  => 10,
            ];
            if (!empty($config['widget_id'])) {
                $fallbackQueryParams['widget_id'] = $config['widget_id'];
            }

            $fbRes = Http::timeout(10)->withHeaders([
                'authkey' => $config['auth_key'],
                'Accept'  => 'application/json',
            ])->get('https://control.msg91.com/api/v5/otp', $fallbackQueryParams);

            $fbData = $fbRes->json();
            Log::info("MSG91 Fallback GET Response: HTTP {$fbRes->status()}", ['body' => $fbData]);

            if ($fbRes->successful() && (!isset($fbData['type']) || strtolower($fbData['type']) !== 'error')) {
                $reqId = $fbData['request_id'] ?? $fbData['reqId'] ?? null;
                return [
                    'success' => true,
                    'mode'    => 'msg91',
                    'req_id'  => $reqId,
                    'message' => 'OTP sent successfully via MSG91.'
                ];
            }

            $errorMsg = $resData['message'] ?? ($fbData['message'] ?? 'Failed to send OTP via SMS gateway.');
            Log::error("MSG91 OTP Delivery Failed: {$errorMsg}");

            return [
                'success' => false,
                'mode'    => 'msg91',
                'req_id'  => null,
                'message' => 'MSG91: ' . $errorMsg
            ];
        } catch (\Throwable $e) {
            Log::error("MSG91 Exception: " . $e->getMessage());
            return [
                'success' => false,
                'mode'    => 'msg91',
                'req_id'  => null,
                'message' => 'SMS Gateway Exception: ' . $e->getMessage()
            ];
        }
    }
}
