<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Default Delivery Slots
     */
    public static function defaultSlots(): array
    {
        return [
            ['id' => 'slot_morning', 'name' => 'Morning Slot (7:30 AM - 10:00 AM)', 'cutoff' => '07:00', 'active' => true],
            ['id' => 'slot_evening', 'name' => 'Evening Slot (4:30 PM - 7:00 PM)', 'cutoff' => '18:30', 'active' => true],
        ];
    }

    /**
     * Default Distance-Based Free Delivery Slabs
     */
    public static function defaultFreeDeliverySlabs(): array
    {
        return [
            ['min_km' => 0, 'max_km' => 2, 'min_order' => 199],
            ['min_km' => 2.1, 'max_km' => 5, 'min_order' => 299],
            ['min_km' => 5.1, 'max_km' => 10, 'min_order' => 399],
        ];
    }

    /**
     * Get Public Store, Delivery & Support Settings
     */
    public function getSettings()
    {
        $slotsRaw = Setting::get('delivery_slots');
        $deliverySlots = $slotsRaw ? json_decode($slotsRaw, true) : self::defaultSlots();

        $slabsRaw = Setting::get('free_delivery_slabs');
        $freeDeliverySlabs = $slabsRaw ? json_decode($slabsRaw, true) : self::defaultFreeDeliverySlabs();

        return response()->json([
            'whatsapp_number' => Setting::get('whatsapp_number', '9876543210'),
            'support_phone' => Setting::get('support_phone', '9876543210'),
            'store_location' => Setting::get('store_location', 'Gundavadi Main Market, Rajkot, Gujarat (ગુંદાવડી, રાજકોટ)'),
            'delivery_notice' => Setting::get('delivery_notice', 'તાજા શાકભાજી: મોર્નિંગ અને ઇવનિંગ ડિલિવરી સ્લોટ (Morning & Evening Delivery)'),
            'same_day_cutoff_time' => Setting::get('same_day_cutoff_time', '18:30'),
            'hub_name' => Setting::get('hub_name', 'Gundavadi Hub, Rajkot'),
            'hub_latitude' => (float)Setting::get('hub_latitude', 22.2925),
            'hub_longitude' => (float)Setting::get('hub_longitude', 70.8035),
            'delivery_base_km' => (float)Setting::get('delivery_base_km', 2.0),
            'delivery_base_fee' => (float)Setting::get('delivery_base_fee', 20.0),
            'delivery_per_km_fee' => (float)Setting::get('delivery_per_km_fee', 10.0),
            'enable_free_delivery' => Setting::get('enable_free_delivery', '1') === '1',
            'free_delivery_min_order' => (float)Setting::get('free_delivery_min_order', 499.0),
            'free_delivery_slabs' => $freeDeliverySlabs,
            'delivery_slots' => $deliverySlots,
            'is_store_closed' => Setting::get('is_store_closed', '0') === '1',
            'store_closure_type' => Setting::get('store_closure_type', 'immediate'),
            'store_closed_reason' => Setting::get('store_closed_reason', 'Closed for Market Holiday (માર્કેટ રજા હોવાથી સ્ટોર બંધ છે)'),
            'store_reopen_date' => Setting::get('store_reopen_date', 'Next Morning Slot (7:30 AM)'),
            'closure_start_date' => Setting::get('closure_start_date', ''),
            'closure_end_date' => Setting::get('closure_end_date', ''),
            'allow_advance_orders' => Setting::get('allow_advance_orders', '0') === '1',
            'disabled_slots_today' => json_decode(Setting::get('disabled_slots_today', '[]'), true) ?: [],
            'disabled_slots_tomorrow' => json_decode(Setting::get('disabled_slots_tomorrow', '[]'), true) ?: [],
            'slot_date_overrides' => json_decode(Setting::get('slot_date_overrides', '[]'), true) ?: [],
            'otp_mode' => Setting::get('otp_mode', env('OTP_MODE', 'demo')), // 'demo' or 'msg91'
            'msg91_auth_key' => Setting::get('msg91_auth_key', env('MSG91_AUTH_KEY', '')),
            'msg91_widget_id' => Setting::get('msg91_widget_id', env('MSG91_WIDGET_ID', '')),
            'msg91_template_id' => Setting::get('msg91_template_id', env('MSG91_TEMPLATE_ID', env('MSG91_OTP_TEMPLATE_ID', ''))),
            'msg91_sender_id' => Setting::get('msg91_sender_id', env('MSG91_SENDER_ID', 'BFMART')),
            'rajkot_areas' => [
                'Gundavadi / Dhebar Road / Bhaktinagar',
                'Kalawad Road / Amin Marg / Tagor Road',
                'Mavdi / 150 Feet Ring Road / Nana Mava',
                'University Road / Raiya Road',
                'Sorathiyawadi / Kothariya Road',
                'Yagnik Road / Race Course',
                'Pedak Road / Morbi Road'
            ]
        ]);
    }

    /**
     * Update Store & Delivery Settings (Admin Only)
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'whatsapp_number' => 'sometimes|digits:10',
            'support_phone' => 'sometimes|digits:10',
            'store_location' => 'nullable|string',
            'delivery_notice' => 'nullable|string',
            'same_day_cutoff_time' => 'nullable|string',
            'hub_name' => 'nullable|string',
            'hub_latitude' => 'nullable|numeric',
            'hub_longitude' => 'nullable|numeric',
            'delivery_base_km' => 'nullable|numeric|min:0',
            'delivery_base_fee' => 'nullable|numeric|min:0',
            'delivery_per_km_fee' => 'nullable|numeric|min:0',
            'enable_free_delivery' => 'nullable|boolean',
            'free_delivery_min_order' => 'nullable|numeric|min:0',
            'free_delivery_slabs' => 'nullable|array',
            'free_delivery_slabs.*.min_km' => 'required_with:free_delivery_slabs|numeric|min:0',
            'free_delivery_slabs.*.max_km' => 'required_with:free_delivery_slabs|numeric|min:0',
            'free_delivery_slabs.*.min_order' => 'required_with:free_delivery_slabs|numeric|min:0',
            'is_store_closed' => 'nullable|boolean',
            'store_closure_type' => 'nullable|string|in:immediate,tomorrow_only,holiday_advance,custom_range',
            'store_closed_reason' => 'nullable|string',
            'store_reopen_date' => 'nullable|string',
            'closure_start_date' => 'nullable|string',
            'closure_end_date' => 'nullable|string',
            'allow_advance_orders' => 'nullable|boolean',
            'disabled_slots_today' => 'nullable|array',
            'disabled_slots_tomorrow' => 'nullable|array',
            'slot_date_overrides' => 'nullable|array',
            'delivery_slots' => 'nullable|array',
            'delivery_slots.*.name' => 'required_with:delivery_slots|string',
            'delivery_slots.*.cutoff' => 'nullable|string',
            'delivery_slots.*.active' => 'required_with:delivery_slots|boolean',
            'otp_mode' => 'nullable|string|in:demo,msg91',
            'msg91_auth_key' => 'nullable|string',
            'msg91_widget_id' => 'nullable|string',
            'msg91_template_id' => 'nullable|string',
            'msg91_sender_id' => 'nullable|string',
        ]);

        if (isset($validated['whatsapp_number'])) Setting::set('whatsapp_number', $validated['whatsapp_number']);
        if (isset($validated['support_phone'])) Setting::set('support_phone', $validated['support_phone']);
        if (isset($validated['store_location'])) Setting::set('store_location', $validated['store_location']);
        if (isset($validated['delivery_notice'])) Setting::set('delivery_notice', $validated['delivery_notice']);
        if (isset($validated['same_day_cutoff_time'])) Setting::set('same_day_cutoff_time', $validated['same_day_cutoff_time']);
        if (isset($validated['hub_name'])) Setting::set('hub_name', $validated['hub_name']);
        if (isset($validated['hub_latitude'])) Setting::set('hub_latitude', (string)$validated['hub_latitude']);
        if (isset($validated['hub_longitude'])) Setting::set('hub_longitude', (string)$validated['hub_longitude']);
        if (isset($validated['delivery_base_km'])) Setting::set('delivery_base_km', (string)$validated['delivery_base_km']);
        if (isset($validated['delivery_base_fee'])) Setting::set('delivery_base_fee', (string)$validated['delivery_base_fee']);
        if (isset($validated['delivery_per_km_fee'])) Setting::set('delivery_per_km_fee', (string)$validated['delivery_per_km_fee']);
        if (array_key_exists('enable_free_delivery', $validated)) {
            Setting::set('enable_free_delivery', $validated['enable_free_delivery'] ? '1' : '0');
        }
        if (isset($validated['free_delivery_min_order'])) Setting::set('free_delivery_min_order', (string)$validated['free_delivery_min_order']);
        if (array_key_exists('free_delivery_slabs', $validated)) {
            Setting::set('free_delivery_slabs', json_encode($validated['free_delivery_slabs'] ?? []));
        }
        if (array_key_exists('is_store_closed', $validated)) {
            Setting::set('is_store_closed', $validated['is_store_closed'] ? '1' : '0');
        }
        if (isset($validated['store_closure_type'])) Setting::set('store_closure_type', $validated['store_closure_type']);
        if (isset($validated['store_closed_reason'])) Setting::set('store_closed_reason', $validated['store_closed_reason']);
        if (isset($validated['store_reopen_date'])) Setting::set('store_reopen_date', $validated['store_reopen_date']);
        if (array_key_exists('closure_start_date', $validated)) Setting::set('closure_start_date', (string)$validated['closure_start_date']);
        if (array_key_exists('closure_end_date', $validated)) Setting::set('closure_end_date', (string)$validated['closure_end_date']);
        if (array_key_exists('allow_advance_orders', $validated)) {
            Setting::set('allow_advance_orders', $validated['allow_advance_orders'] ? '1' : '0');
        }
        if (array_key_exists('disabled_slots_today', $validated)) {
            Setting::set('disabled_slots_today', json_encode($validated['disabled_slots_today']));
        }
        if (array_key_exists('disabled_slots_tomorrow', $validated)) {
            Setting::set('disabled_slots_tomorrow', json_encode($validated['disabled_slots_tomorrow']));
        }
        if (array_key_exists('slot_date_overrides', $validated)) {
            Setting::set('slot_date_overrides', json_encode($validated['slot_date_overrides']));
        }
        if (isset($validated['delivery_slots'])) {
            Setting::set('delivery_slots', json_encode($validated['delivery_slots']));
        }
        if (isset($validated['otp_mode'])) Setting::set('otp_mode', $validated['otp_mode']);
        if (array_key_exists('msg91_auth_key', $validated)) Setting::set('msg91_auth_key', (string)$validated['msg91_auth_key']);
        if (array_key_exists('msg91_widget_id', $validated)) Setting::set('msg91_widget_id', (string)$validated['msg91_widget_id']);
        if (array_key_exists('msg91_template_id', $validated)) Setting::set('msg91_template_id', (string)$validated['msg91_template_id']);
        if (array_key_exists('msg91_sender_id', $validated)) Setting::set('msg91_sender_id', (string)$validated['msg91_sender_id']);

        return response()->json([
            'success' => true,
            'message' => 'Settings and delivery configurations updated successfully!',
            'settings' => $this->getSettings()->original
        ]);
    }

    /**
     * Test sending an SMS via MSG91 from Admin Panel
     */
    public function testSms(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10'
        ]);

        $msg91 = new \App\Services\Msg91Service();
        $testOtp = '1234';
        $result = $msg91->sendOtp($request->phone, $testOtp);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'MSG91 Test SMS failed.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'mode' => $result['mode'],
            'req_id' => $result['req_id'] ?? null,
            'message' => $result['mode'] === 'msg91' 
                ? 'Test SMS sent successfully to +91 ' . $request->phone . ' via MSG91! 📲' . (!empty($result['req_id']) ? ' (MSG91 Req ID: ' . $result['req_id'] . ')' : '')
                : 'Demo Mode: Test OTP generated as ' . $testOtp
        ]);
    }
}
