<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();

        $totalEarning = (float) Order::where('payment_status', 'Successful')->sum('grand_total');
        $todaysEarning = (float) Order::where('payment_status', 'Successful')
            ->whereBetween('order_date', [$todayStart, $todayEnd])
            ->sum('grand_total');

        $totalOrders = Order::count();
        $todaysOrders = Order::whereBetween('order_date', [$todayStart, $todayEnd])->count();
        $totalUsers = User::count();
        $totalMenus = MenuItem::count();

        $statuses = ['Pending', 'Processing', 'On the way', 'Completed', 'Cancelled'];
        $statusCounts = [];
        foreach ($statuses as $status) {
            $statusCounts[$status] = Order::where('order_status', $status)->count();
        }

        $latestOrders = Order::with('items')
            ->orderByDesc('order_date')
            ->limit(6)
            ->get();

        // Join query across orders, order_items, menuitem, and menucategory (Pertemuan 10-11)
        $categoryEarnings = DB::table('orders as o')
            ->join('order_items as oi', 'o.order_id', '=', 'oi.order_id')
            ->join('menuitem as mi', 'oi.itemName', '=', 'mi.itemName')
            ->join('menucategory as mc', 'mi.catName', '=', 'mc.catName')
            ->where('o.order_status', '!=', 'Cancelled')
            ->select('mc.catName', DB::raw('SUM(oi.total_price) as revenue'), DB::raw('SUM(oi.quantity) as qty'))
            ->groupBy('mc.catName')
            ->orderByDesc('revenue')
            ->get();

        return view('backend.beranda.index', [
            'judul' => 'Ringkasan Operasional',
            'totalEarning' => $totalEarning,
            'todaysEarning' => $todaysEarning,
            'totalOrders' => $totalOrders,
            'todaysOrders' => $todaysOrders,
            'totalUsers' => $totalUsers,
            'totalMenus' => $totalMenus,
            'statusCounts' => $statusCounts,
            'latestOrders' => $latestOrders,
            'categoryEarnings' => $categoryEarnings,
        ]);
    }
}
