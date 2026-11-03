<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // ចំនួនកាហ្វេសរុប
        $totalProducts = Product::count();

        // ចំនួន Order សរុប
        $totalOrders = Order::count();

        // ចំនួនអតិថិជន
        $totalCustomers = Order::distinct('phone')->count('phone');

        // ចំណូលសរុប
        $totalSales = Order::where(
            'status',
            '!=',
            'cancelled'
        )->sum('total');

        // កាហ្វេដែលបានបន្ថែមថ្មី
        $recentProducts = Product::with('category')
            ->latest()
            ->take(5)
            ->get();

        // Order ថ្មីៗ
        $recentOrders = Order::with('items')
            ->latest()
            ->take(5)
            ->get();

        return view(
            'admin.dashboard',
            compact(
                'totalProducts',
                'totalOrders',
                'totalCustomers',
                'totalSales',
                'recentProducts',
                'recentOrders'
            )
        );
    }
}