<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request)
    {
        $query = Order::with(['table', 'items.menuItem']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->has('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by table
        if ($request->has('table_id')) {
            $query->where('table_id', $request->table_id);
        }

        // Filter by date
        if ($request->has('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Today only
        if ($request->has('today') && $request->today) {
            $query->today();
        }

        // Active only
        if ($request->has('active') && $request->active) {
            $query->active();
        }

        $orders = $query->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $orders,
        ]);
    }

    /**
     * Store a newly created order.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_id' => 'required|exists:tables,id',
            'customer_name' => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
            'items.*.extras' => 'nullable|array',
        ]);

        // Check if table is active
        $table = Table::findOrFail($validated['table_id']);
        if (!$table->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Meja tidak aktif',
            ], 400);
        }

        DB::beginTransaction();
        try {
            // Create order
            $order = Order::create([
                'table_id' => $validated['table_id'],
                'customer_name' => $validated['customer_name'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => Order::STATUS_PENDING,
                'payment_status' => Order::PAYMENT_UNPAID,
            ]);

            // Create order items
            foreach ($validated['items'] as $item) {
                $menuItem = MenuItem::findOrFail($item['menu_item_id']);

                if (!$menuItem->is_available) {
                    throw new \Exception("Menu '{$menuItem->name}' tidak tersedia");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $menuItem->id,
                    'menu_item_name' => $menuItem->name,
                    'price' => $menuItem->final_price,
                    'quantity' => $item['quantity'],
                    'notes' => $item['notes'] ?? null,
                    'extras' => $item['extras'] ?? null,
                    'status' => OrderItem::STATUS_PENDING,
                ]);
            }

            // Update table status
            $table->update(['status' => 'occupied']);

            DB::commit();

            $order->load(['table', 'items.menuItem']);

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat',
                'data' => $order,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        $order->load(['table', 'items.menuItem']);

        return response()->json([
            'success' => true,
            'data' => $order,
        ]);
    }

    /**
     * Get order by order number (for customer tracking).
     */
    public function showByNumber($orderNumber)
    {
        $order = Order::with(['table', 'items.menuItem'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $order,
        ]);
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,ready,served,completed,cancelled',
        ]);

        $timestamps = [];
        switch ($validated['status']) {
            case Order::STATUS_CONFIRMED:
                $timestamps['confirmed_at'] = now();
                break;
            case Order::STATUS_PREPARING:
                $timestamps['prepared_at'] = now();
                break;
            case Order::STATUS_SERVED:
                $timestamps['served_at'] = now();
                break;
            case Order::STATUS_COMPLETED:
                $timestamps['completed_at'] = now();
                // Free up the table
                $order->load('table');
                if ($order->table) {
                    $order->table->update(['status' => 'available']);
                }
                break;
            case Order::STATUS_CANCELLED:
                // Free up the table
                $order->load('table');
                if ($order->table) {
                    $order->table->update(['status' => 'available']);
                }
                break;
        }

        $order->update(array_merge(['status' => $validated['status']], $timestamps));

        return response()->json([
            'success' => true,
            'message' => 'Status pesanan berhasil diperbarui',
            'data' => $order->fresh(['table', 'items.menuItem']),
        ]);
    }

    /**
     * Update payment status.
     */
    public function updatePayment(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:unpaid,paid',
            'payment_method' => 'nullable|string|max:50',
        ]);

        $order->update([
            'payment_status' => $validated['payment_status'],
            'payment_method' => $validated['payment_method'] ?? $order->payment_method,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status pembayaran berhasil diperbarui',
            'data' => $order,
        ]);
    }

    /**
     * Add items to existing order.
     */
    public function addItems(Request $request, Order $order)
    {
        if (in_array($order->status, [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED])) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menambah item ke pesanan yang sudah selesai atau dibatalkan',
            ], 400);
        }

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
            'items.*.extras' => 'nullable|array',
        ]);

        DB::beginTransaction();
        try {
            foreach ($validated['items'] as $item) {
                $menuItem = MenuItem::findOrFail($item['menu_item_id']);

                if (!$menuItem->is_available) {
                    throw new \Exception("Menu '{$menuItem->name}' tidak tersedia");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $menuItem->id,
                    'menu_item_name' => $menuItem->name,
                    'price' => $menuItem->final_price,
                    'quantity' => $item['quantity'],
                    'notes' => $item['notes'] ?? null,
                    'extras' => $item['extras'] ?? null,
                    'status' => OrderItem::STATUS_PENDING,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Item berhasil ditambahkan',
                'data' => $order->load(['table', 'items.menuItem']),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Remove item from order.
     */
    public function removeItem(Order $order, OrderItem $item)
    {
        if ($item->order_id !== $order->id) {
            return response()->json([
                'success' => false,
                'message' => 'Item tidak ditemukan dalam pesanan ini',
            ], 404);
        }

        if (in_array($order->status, [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED])) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat mengubah pesanan yang sudah selesai atau dibatalkan',
            ], 400);
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil dihapus',
            'data' => $order->fresh(['table', 'items.menuItem']),
        ]);
    }

    /**
     * Get order statistics.
     */
    public function statistics(Request $request)
    {
        $date = $request->get('date', today()->toDateString());

        $stats = [
            'total_orders' => Order::whereDate('created_at', $date)->count(),
            'pending_orders' => Order::whereDate('created_at', $date)->pending()->count(),
            'completed_orders' => Order::whereDate('created_at', $date)->where('status', Order::STATUS_COMPLETED)->count(),
            'cancelled_orders' => Order::whereDate('created_at', $date)->where('status', Order::STATUS_CANCELLED)->count(),
            'total_revenue' => Order::whereDate('created_at', $date)->where('payment_status', Order::PAYMENT_PAID)->sum('total'),
            'unpaid_amount' => Order::whereDate('created_at', $date)->where('payment_status', Order::PAYMENT_UNPAID)->sum('total'),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Get active orders for kitchen display.
     */
    public function kitchen()
    {
        $orders = Order::with(['table', 'items.menuItem'])
            ->whereIn('status', [Order::STATUS_CONFIRMED, Order::STATUS_PREPARING])
            ->orderBy('created_at')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $orders,
        ]);
    }
}
