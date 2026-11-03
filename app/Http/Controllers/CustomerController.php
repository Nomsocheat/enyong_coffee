<?php

namespace App\Http\Controllers;

use App\Models\Order;

class CustomerController extends Controller
{
    // បង្ហាញបញ្ជីអតិថិជន
    public function index()
    {
        $customers = Order::select(
            'customer_name',
            'phone',
            'address'
        )
        ->selectRaw('COUNT(*) as total_orders')
        ->selectRaw('SUM(total) as total_spent')
        ->groupBy(
            'customer_name',
            'phone',
            'address'
        )
        ->orderByDesc('total_orders')
        ->get();

        return view(
            'admin.customers.index',
            compact('customers')
        );
    }


    // បង្ហាញព័ត៌មានលម្អិតអតិថិជន
    public function show($phone)
    {
        $orders = Order::with('items')
            ->where('phone', $phone)
            ->latest()
            ->get();

        if ($orders->isEmpty()) {

            return redirect()
                ->route('admin.customers.index')
                ->with(
                    'error',
                    'រកមិនឃើញអតិថិជននេះទេ!'
                );
        }


        // ព័ត៌មានអតិថិជនពីការកម្មង់ចុងក្រោយ
        $customer = $orders->first();


        // ចំនួនការកម្មង់
        $totalOrders = $orders->count();


        // ចំណាយសរុប
        // មិនរាប់ការកម្មង់ដែលបានបោះបង់
        $totalSpent = $orders
            ->where('status', '!=', 'cancelled')
            ->sum('total');


        return view(
            'admin.customers.show',
            compact(
                'customer',
                'orders',
                'totalOrders',
                'totalSpent'
            )
        );
    }
}