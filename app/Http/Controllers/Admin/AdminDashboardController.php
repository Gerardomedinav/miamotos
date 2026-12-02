<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $todayOrders = Order::whereDate('created_at', today())->count();
        $weekOrders = Order::where('created_at', '>=', now()->startOfWeek())->count();
        $weekRevenue = (float) Order::where('created_at', '>=', now()->startOfWeek())
            ->where('status', '!=', 'Cancelado')
            ->sum('total');

        $lowStockProducts = Product::active()
            ->where('stock', '<=', 10)
            ->orderBy('stock')
            ->take(8)
            ->get(['id', 'sku', 'name', 'stock']);

        $topSearchedProducts = Product::active()
            ->orderByDesc('search_hits')
            ->orderByDesc('is_featured')
            ->take(6)
            ->get(['id', 'sku', 'name', 'search_hits', 'stock']);

        $recentOrders = Order::latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'todayOrders',
            'weekOrders',
            'weekRevenue',
            'lowStockProducts',
            'topSearchedProducts',
            'recentOrders'
        ));
    }
}
