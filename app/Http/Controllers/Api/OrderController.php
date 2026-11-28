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
        // Check if store is temporarily closed
        if (\App\Models\Setting::get('is_store_closed', '0') === '1') {
            $reason = \App\Models\Setting::get('store_closed_reason', 'Store is temporarily closed for market holiday.');
            $reopen = \App\Models\Setting::get('store_reopen_date', 'Next morning slot');
            return response()->json([
                'success' => false,
                'message' => "Store is temporarily closed: {$reason}. Deliveries resume on: {$reopen}."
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
}
