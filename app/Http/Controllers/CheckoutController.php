<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'កន្ត្រករបស់អ្នកទំនេរ!');
        }

        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('checkout.index', compact(
            'cart',
            'total'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => [
                'required',
                'string',
                'max:255',
            ],

            'phone' => [
                'required',
                'string',
                'max:30',
            ],

            'address' => [
                'required',
                'string',
                'max:1000',
            ],

            'note' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'customer_name.required' => 'សូមបញ្ចូលឈ្មោះរបស់អ្នក',
            'phone.required' => 'សូមបញ្ចូលលេខទូរស័ព្ទ',
            'address.required' => 'សូមបញ្ចូលអាសយដ្ឋាន',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'កន្ត្រករបស់អ្នកទំនេរ!');
        }

        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        DB::transaction(function () use (
            $request,
            $cart,
            $total,
            &$order
        ) {
            $order = Order::create([
                'customer_name' => $request->customer_name,
                'phone' => $request->phone,
                'address' => $request->address,
                'total' => $total,
                'status' => 'pending',
                'note' => $request->note,
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' =>
                        $item['price'] * $item['quantity'],
                ]);
            }
        });

        session()->forget('cart');

        return redirect()
            ->route('checkout.success', $order)
            ->with(
                'success',
                'ការកម្មង់របស់អ្នកបានជោគជ័យ!'
            );
    }

    public function success(Order $order)
    {
        return view(
            'checkout.success',
            compact('order')
        );
    }
}