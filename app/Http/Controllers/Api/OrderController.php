<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Place new customer delivery order
     */
    public function store(Request $request)
    {
        // Check store operating and closure status
        if (\App\Models\Setting::get('is_store_closed', '0') === '1') {
            $closureType = \App\Models\Setting::get('store_closure_type', 'immediate');
            $allowAdvance = \App\Models\Setting::get('allow_advance_orders', '0') === '1';
            $reason = \App\Models\Setting::get('store_closed_reason', 'Store is temporarily closed for market holiday.');
            $reopen = \App\Models\Setting::get('store_reopen_date', 'Next morning slot');
            $requestedSlot = (string)$request->input('slot', '');

            if ($closureType === 'immediate' && !$allowAdvance) {
                return response()->json([
                    'success' => false,
                    'message' => "Store is temporarily closed: {$reason}. Deliveries resume on: {$reopen}."
                ], 422);
            }

            $isTomorrowSlot = (stripos($requestedSlot, 'Tomorrow') !== false) && (stripos($requestedSlot, 'Day After') === false);
            if ($closureType === 'tomorrow_only' && $isTomorrowSlot) {
                return response()->json([
                    'success' => false,
                    'message' => "Deliveries are closed for tomorrow: {$reason}. Please choose an advance slot for reopening."
                ], 422);
            }

            if ($closureType === 'holiday_advance' && !$allowAdvance) {
                return response()->json([
                    'success' => false,
                    'message' => "Store is closed on holiday: {$reason}. Deliveries resume on: {$reopen}."
                ], 422);
            }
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

        $userId = $request->user() ? $request->user()->id : null;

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
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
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

        // Find cutoff time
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

        // Determine target delivery date from slot label in Asia/Kolkata timezone
        $now = now('Asia/Kolkata');
        $orderDate = $order->created_at ? $order->created_at->copy()->timezone('Asia/Kolkata') : $now->copy();
        if (stripos($slotText, 'Tomorrow') !== false && stripos($slotText, 'Day After') === false) {
            $orderDate = $orderDate->addDay();
        } elseif (stripos($slotText, 'Day After') !== false) {
            $orderDate = $orderDate->addDays(2);
        }

        $parts = explode(':', $slotCutoffTime);
        $h = isset($parts[0]) ? (int)$parts[0] : 18;
        $m = isset($parts[1]) ? (int)$parts[1] : 30;
        $cutoffDateTime = $orderDate->copy()->setTime($h, $m, 0);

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

        $order->update(['status' => 'Cancelled']);

        return response()->json([
            'success' => true,
            'message' => "Order #{$order->order_code} has been cancelled successfully.",
            'order' => $order
        ]);
    }
}
