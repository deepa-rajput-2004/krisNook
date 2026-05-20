<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::where('status', 'completed')->sum('total');
        $totalOrders = Order::count();
        $activeProducts = Product::where('status', 'Publish')->count();
        $totalUsers = User::count();

        $recentOrders = Order::with('user')->latest()->take(5)->get();

        $topSellingProducts = OrderItem::select('product_id', 'product_name', DB::raw('SUM(quantity) as total_sales'), DB::raw('SUM(total) as total_revenue'))
            ->groupBy('product_id', 'product_name')
            ->orderBy('total_sales', 'desc')
            ->take(3)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'activeProducts',
            'totalUsers',
            'recentOrders',
            'topSellingProducts'
        ));
    }
}
