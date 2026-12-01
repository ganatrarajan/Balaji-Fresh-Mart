<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Validate whether a delivery slot is available based on store closure and day-specific slot overrides
     * Returns null if valid, or error message string if unavailable.
     */
    public static function validateSlotAvailability(string $requestedSlot): ?string
    {
        $now = now('Asia/Kolkata');
        $todayDate = $now->format('Y-m-d');
        $tomorrowDate = $now->copy()->addDay()->format('Y-m-d');

        $isTodaySlot = stripos($requestedSlot, 'Today') !== false;
        $isTomorrowSlot = (stripos($requestedSlot, 'Tomorrow') !== false) && (stripos($requestedSlot, 'Day After') === false);
        $isDayAfterSlot = stripos($requestedSlot, 'Day After') !== false;
        $isReopenSlot = stripos($requestedSlot, 'Reopening') !== false || stripos($requestedSlot, 'Advance') !== false;

        $slotDate = $todayDate;
        if ($isTomorrowSlot) {
            $slotDate = $tomorrowDate;
        } elseif ($isDayAfterSlot) {
            $slotDate = $now->copy()->addDays(2)->format('Y-m-d');
        } elseif ($isReopenSlot) {
            $slotDate = $now->copy()->addDays(30)->format('Y-m-d');
            if (preg_match('/\d{4}-\d{2}-\d{2}/', $requestedSlot, $m)) {
                $slotDate = $m[0];
            }
        }

        // 1. Check Store Closure
        if (\App\Models\Setting::get('is_store_closed', '0') === '1') {
            $closureType = \App\Models\Setting::get('store_closure_type', 'immediate');
            $allowAdvance = \App\Models\Setting::get('allow_advance_orders', '0') === '1';
            $reason = \App\Models\Setting::get('store_closed_reason', 'Store is temporarily closed for market holiday.');
            $reopen = \App\Models\Setting::get('store_reopen_date', 'Next delivery window');

            if ($closureType === 'immediate' && !$allowAdvance) {
                return "Store is temporarily closed: {$reason}. Deliveries resume on: {$reopen}.";
            }

            if ($closureType === 'tomorrow_only' && $isTomorrowSlot) {
                return "Deliveries are closed for tomorrow: {$reason}. Please choose an advance slot for reopening.";
            }

            if ($closureType === 'holiday_advance' && !$allowAdvance) {
                return "Store is closed on holiday: {$reason}. Deliveries resume on: {$reopen}.";
            }

            if ($closureType === 'custom_range') {
                $startDate = \App\Models\Setting::get('closure_start_date', '');
                $endDate = \App\Models\Setting::get('closure_end_date', '');
                if ($startDate && $endDate) {
                    if (!$isReopenSlot && ($slotDate >= $startDate && $slotDate <= $endDate)) {
                        if (!$allowAdvance) {
                            return "Store is temporarily closed from {$startDate} to {$endDate}: {$reason}. Deliveries resume on: {$reopen}.";
                        } else {
                            return "Deliveries are closed for {$slotDate} due to scheduled holiday: {$reason}. Please choose an advance slot on or after {$reopen}.";
                        }
                    } elseif ($isReopenSlot && !$allowAdvance) {
                        return "Advance bookings are currently paused: {$reason}. Deliveries resume on: {$reopen}.";
                    }
                }
            }
        }

        // 2. Check Day-Specific Slot Overrides (e.g. Tomorrow Morning Slot OFF)
        if ($isTodaySlot) {
            $disabledToday = json_decode(\App\Models\Setting::get('disabled_slots_today', '[]'), true) ?: [];
            foreach ($disabledToday as $disabled) {
                if (!empty($disabled) && stripos($requestedSlot, $disabled) !== false) {
                    return "The slot '{$disabled}' is temporarily closed for today. Please choose another delivery slot.";
                }
            }
        }

        if ($isTomorrowSlot) {
            $disabledTomorrow = json_decode(\App\Models\Setting::get('disabled_slots_tomorrow', '[]'), true) ?: [];
            foreach ($disabledTomorrow as $disabled) {
                if (!empty($disabled) && stripos($requestedSlot, $disabled) !== false) {
                    return "The slot '{$disabled}' is temporarily closed for tomorrow. Please choose another delivery slot.";
                }
            }
        }

        // 3. Check Date-Specific Overrides
        $dateOverrides = json_decode(\App\Models\Setting::get('slot_date_overrides', '[]'), true) ?: [];
        foreach ($dateOverrides as $override) {
            $oDate = $override['date'] ?? '';
            $oSlot = $override['slot_name'] ?? ($override['slot'] ?? '');
            if ($oDate && $oSlot && $oDate === $slotDate && stripos($requestedSlot, $oSlot) !== false) {
                return "The slot '{$oSlot}' is closed for delivery on {$oDate}. Please choose another delivery slot.";
            }
        }

        return null;
    }

    /**
     * Place new customer delivery order
     */
    public function store(Request $request)
    {
        $requestedSlot = (string)$request->input('slot', '');
        $slotError = self::validateSlotAvailability($requestedSlot);
        if ($slotError) {
            return response()->json([
                'success' => false,
                'message' => $slotError
            ], 422);
        }

        $validated = $request->validate([
            'customer_name' => 'required|string',
            'phone' => 'required|digits:10',
            'address' => 'required|string',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
            'slot' => 'required|string',
            'items' => 'required|array|min:1',
            'subtotal' => 'required|numeric',
            'delivery_fee' => 'required|numeric',
            'total_amount' => 'required|numeric',
            'payment_method' => 'required|string'
        ]);

        // Generate unique order code e.g. BFM-2481
        $orderCode = 'BFM-' . rand(1000, 9999);

        $authUser = auth('sanctum')->user() ?? $request->user();
        $userId = $authUser ? $authUser->id : null;

        $order = Order::create([
            'order_code' => $orderCode,
            'user_id' => $userId,
            'customer_name' => $validated['customer_name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'slot' => $validated['slot'],
            'items' => $validated['items'],
            'subtotal' => $validated['subtotal'],
            'delivery_fee' => $validated['delivery_fee'],
            'total_amount' => $validated['total_amount'],
            'payment_method' => $validated['payment_method'],
            'status' => 'Pending'
        ]);

        // Save customer's latest delivery location & address to their profile so it is not asked every time
        if ($authUser) {
            $authUser->update([
                'address' => $validated['address'],
                'latitude' => $validated['latitude'] ?? $authUser->latitude,
                'longitude' => $validated['longitude'] ?? $authUser->longitude,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => "Order #{$orderCode} placed successfully!",
            'order' => $order
        ]);
    }

    /**
     * Get Customer Order History
     */
    public function myOrders(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['orders' => []]);
        }

        $orders = Order::where('user_id', $user->id)
            ->orWhere('phone', $user->phone)
            ->orderBy('id', 'desc')
            ->get();

        $orders->transform(function ($order) {
            $order->is_cutoff_passed = self::isOrderCutoffPassed($order);
            return $order;
        });

        return response()->json([
            'success' => true,
            'orders' => $orders
        ]);
    }

    /**
     * Get All Orders with Date Range, Status & Search Filters (Admin only)
     */
    public function adminOrders(Request $request)
    {
        $query = Order::query();

        // 1. Date Range Filter (e.g. from 2026-11-01 to 2026-11-28)
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // 2. Status Filter
        if ($request->filled('status')) {
            if ($request->status === 'Edited') {
                $query->where('is_edited', true);
            } elseif ($request->status !== 'all') {
                $query->where('status', $request->status);
            }
        }
        if ($request->boolean('only_edited')) {
            $query->where('is_edited', true);
        }

        // 3. Slot Filter
        if ($request->filled('slot') && $request->slot !== 'all') {
            $query->where('slot', 'like', '%' . $request->slot . '%');
        }

        // 4. Search Filter (customer name, phone, order code, address)
        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('order_code', 'like', "%{$term}%")
                  ->orWhere('customer_name', 'like', "%{$term}%")
                  ->orWhere('phone', 'like', "%{$term}%")
                  ->orWhere('address', 'like', "%{$term}%");
            });
        }

        $orders = $query->orderBy('id', 'desc')->get();

        $orders->transform(function ($order) {
            $order->is_cutoff_passed = self::isOrderCutoffPassed($order);
            return $order;
        });

        $nonCancelled = $orders->where('status', '!=', 'Cancelled');
        $totalRevenue = (float)$nonCancelled->sum('total_amount');
        $totalCount = $orders->count();

        return response()->json([
            'success' => true,
            'orders' => $orders,
            'summary' => [
                'total_orders' => $totalCount,
                'total_revenue' => $totalRevenue,
                'pending_count' => $orders->where('status', 'Pending')->count(),
                'packed_count' => $orders->where('status', 'Packed')->count(),
                'out_for_delivery_count' => $orders->where('status', 'Out for Delivery')->count(),
                'delivered_count' => $orders->where('status', 'Delivered')->count(),
                'cancelled_count' => $orders->where('status', 'Cancelled')->count(),
                'edited_count' => $orders->where('is_edited', true)->count(),
            ]
        ]);
    }

    /**
     * Update Order Status (Admin only)
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Packed,Out for Delivery,Delivered,Cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => "Order #{$order->order_code} status updated to {$request->status}!",
            'order' => $order
        ]);
    }

    /**
     * Check if slot cutoff closing time has passed for an order
     */
    public static function isOrderCutoffPassed(Order $order): bool
    {
        // If order is already packed, out for delivery, delivered or cancelled
        if (in_array($order->status, ['Packed', 'Out for Delivery', 'Delivered', 'Cancelled'])) {
            return true;
        }

        $slotText = $order->slot ?? '';
        $slotsRaw = \App\Models\Setting::get('delivery_slots');
        $deliverySlots = $slotsRaw ? json_decode($slotsRaw, true) : SettingController::defaultSlots();

        // 1. Find cutoff time for this slot
        $slotCutoffTime = '18:30';
        foreach ($deliverySlots as $s) {
            if (!empty($s['name']) && stripos($slotText, $s['name']) !== false) {
                $slotCutoffTime = $s['cutoff'] ?? '18:30';
                break;
            }
            if (stripos($slotText, 'morning') !== false && (stripos($s['name'], 'morning') !== false || stripos($s['id'] ?? '', 'morning') !== false)) {
                $slotCutoffTime = $s['cutoff'] ?? '07:00';
                break;
            }
            if (stripos($slotText, 'evening') !== false && (stripos($s['name'], 'evening') !== false || stripos($s['id'] ?? '', 'evening') !== false)) {
                $slotCutoffTime = $s['cutoff'] ?? '18:30';
                break;
            }
        }

        $parts = explode(':', $slotCutoffTime);
        $cutoffH = isset($parts[0]) ? (int)$parts[0] : 18;
        $cutoffM = isset($parts[1]) ? (int)$parts[1] : 30;

        $now = now('Asia/Kolkata');
        $created = $order->created_at ? $order->created_at->copy()->timezone('Asia/Kolkata') : $now->copy();
        $targetDeliveryDate = $created->copy();

        if (stripos($slotText, 'Day After') !== false) {
            $targetDeliveryDate->addDays(2);
        } elseif (stripos($slotText, 'Tomorrow') !== false) {
            $targetDeliveryDate->addDay();
        } elseif (stripos($slotText, 'Today') !== false) {
            // Explicitly for Today, do not add day
        } else {
            // If slot label does not explicitly have Today/Tomorrow/Day After (e.g. plain "Morning Slot (7:30 AM - 10:00 AM)"),
            // check if order was placed past this slot's cutoff time on creation day.
            // e.g. Customer placed a Morning Slot order at 6:00 PM today -> target delivery is TOMORROW morning.
            $createdSlotCutoff = $created->copy()->setTime($cutoffH, $cutoffM, 0);
            if ($created->greaterThan($createdSlotCutoff)) {
                $targetDeliveryDate->addDay();
            }
        }

        $cutoffDateTime = $targetDeliveryDate->copy()->setTime($cutoffH, $cutoffM, 0);

        return $now->greaterThan($cutoffDateTime);
    }

    /**
     * Update an existing Order (Customer or Admin)
     */
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $user = $request->user();

        $isAdmin = $user && $user->role === 'admin';
        if (!$isAdmin && $user && $order->user_id && $order->user_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized to edit this order.'], 403);
        }

        if (!$isAdmin && self::isOrderCutoffPassed($order)) {
            $phone = \App\Models\Setting::get('support_phone', '9876543210');
            return response()->json([
                'success' => false,
                'message' => "Order cutoff time for this slot has passed. Please contact Chandreshbhai at +91 {$phone} to make any modifications."
            ], 422);
        }

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'subtotal' => 'required|numeric|min:0',
            'delivery_fee' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'address' => 'nullable|string',
            'slot' => 'nullable|string',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
            'payment_method' => 'nullable|string'
        ]);

        if (!empty($validated['slot']) && $validated['slot'] !== $order->slot) {
            $slotError = self::validateSlotAvailability($validated['slot']);
            if ($slotError) {
                return response()->json([
                    'success' => false,
                    'message' => $slotError
                ], 422);
            }
        }

        $history = is_array($order->edit_history) ? $order->edit_history : [];
        $history[] = [
            'edited_at' => now('Asia/Kolkata')->format('Y-m-d H:i:s'),
            'edited_by' => $isAdmin ? 'Admin' : 'Customer',
            'previous_items' => $order->items,
            'previous_subtotal' => (float)$order->subtotal,
            'previous_delivery_fee' => (float)$order->delivery_fee,
            'previous_total_amount' => (float)$order->total_amount,
            'previous_address' => $order->address,
            'previous_slot' => $order->slot,
            'new_items' => $validated['items'],
            'new_subtotal' => (float)$validated['subtotal'],
            'new_delivery_fee' => (float)($validated['delivery_fee'] ?? $order->delivery_fee),
            'new_total_amount' => (float)$validated['total_amount'],
            'new_address' => $validated['address'] ?? $order->address,
            'new_slot' => $validated['slot'] ?? $order->slot,
        ];

        $order->update([
            'items' => $validated['items'],
            'subtotal' => $validated['subtotal'],
            'delivery_fee' => $validated['delivery_fee'] ?? $order->delivery_fee,
            'total_amount' => $validated['total_amount'],
            'address' => $validated['address'] ?? $order->address,
            'slot' => $validated['slot'] ?? $order->slot,
            'latitude' => $validated['latitude'] ?? $order->latitude,
            'longitude' => $validated['longitude'] ?? $order->longitude,
            'payment_method' => $validated['payment_method'] ?? $order->payment_method,
            'is_edited' => true,
            'edit_history' => $history,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Order #{$order->order_code} has been successfully updated!",
            'order' => $order
        ]);
    }

    /**
     * Cancel an existing Order (Customer or Admin)
     */
    public function destroy(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $user = $request->user();

        $isAdmin = $user && $user->role === 'admin';
        if (!$isAdmin && $user && $order->user_id && $order->user_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized to cancel this order.'], 403);
        }

        if (!$isAdmin && self::isOrderCutoffPassed($order)) {
            $phone = \App\Models\Setting::get('support_phone', '9876543210');
            return response()->json([
                'success' => false,
                'message' => "Order cutoff time has passed. Please contact Chandreshbhai at +91 {$phone} to cancel this order."
            ], 422);
        }

        $order->update([
            'status' => 'Cancelled',
            'cancelled_by' => $isAdmin ? 'Admin' : 'Customer',
            'cancelled_at' => now('Asia/Kolkata')->format('Y-m-d H:i:s'),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Order #{$order->order_code} has been cancelled successfully.",
            'order' => $order
        ]);
    }
}
