<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Table;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics.
     */
    public function index()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        $stats = [
            // Today's stats
            'today' => [
                'orders' => Order::whereDate('created_at', $today)->count(),
                'revenue' => Order::whereDate('created_at', $today)
                    ->where('payment_status', 'paid')
                    ->sum('total'),
                'pending_orders' => Order::whereDate('created_at', $today)
                    ->where('status', 'pending')
                    ->count(),
                'completed_orders' => Order::whereDate('created_at', $today)
                    ->where('status', 'completed')
                    ->count(),
            ],

            // This month's stats
            'month' => [
                'orders' => Order::where('created_at', '>=', $thisMonth)->count(),
                'revenue' => Order::where('created_at', '>=', $thisMonth)
                    ->where('payment_status', 'paid')
                    ->sum('total'),
            ],

            // Inventory stats
            'inventory' => [
                'total_categories' => Category::count(),
                'active_categories' => Category::active()->count(),
                'total_menu_items' => MenuItem::count(),
                'available_menu_items' => MenuItem::available()->count(),
                'unavailable_menu_items' => MenuItem::where('is_available', false)->count(),
            ],

            // Table stats
            'tables' => [
                'total' => Table::count(),
                'active' => Table::active()->count(),
                'available' => Table::where('status', 'available')->count(),
                'occupied' => Table::where('status', 'occupied')->count(),
                'reserved' => Table::where('status', 'reserved')->count(),
            ],

            // Recent orders
            'recent_orders' => Order::with(['table', 'items'])
                ->latest()
                ->take(10)
                ->get(),

            // Active orders (for kitchen)
            'active_orders' => Order::with(['table', 'items.menuItem'])
                ->active()
                ->orderBy('created_at')
                ->get(),

            // Popular items
            'popular_items' => MenuItem::withCount([
                'orderItems as order_count' => function ($query) use ($thisMonth) {
                    $query->where('created_at', '>=', $thisMonth);
                }
            ])
                ->orderBy('order_count', 'desc')
                ->take(5)
                ->get(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Get sales report.
     */
    public function salesReport(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', Carbon::now()->toDateString());

        $dailySales = Order::selectRaw('DATE(created_at) as date, COUNT(*) as orders, SUM(total) as revenue')
            ->whereBetween('created_at', [$startDate, Carbon::parse($endDate)->endOfDay()])
            ->where('payment_status', 'paid')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $summary = [
            'total_orders' => Order::whereBetween('created_at', [$startDate, Carbon::parse($endDate)->endOfDay()])->count(),
            'total_revenue' => Order::whereBetween('created_at', [$startDate, Carbon::parse($endDate)->endOfDay()])
                ->where('payment_status', 'paid')
                ->sum('total'),
            'average_order_value' => Order::whereBetween('created_at', [$startDate, Carbon::parse($endDate)->endOfDay()])
                ->where('payment_status', 'paid')
                ->avg('total') ?? 0,
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'daily_sales' => $dailySales,
                'summary' => $summary,
            ],
        ]);
    }
}
