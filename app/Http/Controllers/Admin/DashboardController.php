<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Order, Reservation, User, Product, Category, Branch};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->startOfDay();
        $thisWeek = now()->startOfWeek();
        $thisMonth = now()->startOfMonth();

        $stats = [
            'orders_today' => Order::whereDate('created_at', $today)->count(),
            'orders_week' => Order::where('created_at', '>=', $thisWeek)->count(),
            'orders_month' => Order::where('created_at', '>=', $thisMonth)->count(),
            'revenue_today' => Order::whereDate('created_at', $today)->sum('total'),
            'revenue_week' => Order::where('created_at', '>=', $thisWeek)->sum('total'),
            'revenue_month' => Order::where('created_at', '>=', $thisMonth)->sum('total'),
            'active_reservations' => Reservation::whereIn('status', ['confirmed', 'pending'])->count(),
            'new_users_month' => User::where('created_at', '>=', $thisMonth)->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_customers' => User::count(),
            'total_products' => Product::count(),
            'total_branches' => Branch::count(),
        ];

        $popularProducts = Product::withCount('reviews')
            ->orderBy('reviews_count', 'desc')
            ->take(5)
            ->get();

        $recentOrders = Order::with('user')->latest()->take(10)->get();

        $ordersByType = Order::select('order_type', DB::raw('count(*) as count'))
            ->groupBy('order_type')
            ->get();

        $revenueChart = Order::selectRaw('DATE(created_at) as date, SUM(total) as revenue')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard.index', compact('stats', 'popularProducts', 'recentOrders', 'ordersByType', 'revenueChart'));
    }
}
