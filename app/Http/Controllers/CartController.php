<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // បង្ហាញ Cart
    public function index()
    {
        $cart = session()->get('cart', []);

        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart.index', compact(
            'cart',
            'total'
        ));
    }

    // បន្ថែមផលិតផលទៅ Cart
    public function add(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {

            $cart[$product->id]['quantity']++;

        } else {

            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'image' => $product->image,
                'image_url' => $product->image_url,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);

        return redirect()
            ->back()
            ->with('success', 'បានបន្ថែមកាហ្វេទៅក្នុងកន្ត្រក!');
    }

    // កែចំនួន
    public function update(
        Request $request,
        Product $product
    ) {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {

            $cart[$product->id]['quantity'] =
                (int) $request->quantity;

            session()->put('cart', $cart);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'បានកែប្រែចំនួនដោយជោគជ័យ!');
    }

    // លុបផលិតផលមួយ
    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {

            unset($cart[$product->id]);

            session()->put('cart', $cart);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'បានលុបកាហ្វេចេញពីកន្ត្រក!');
    }

    // លុប Cart ទាំងអស់
    public function clear()
    {
        session()->forget('cart');

        return redirect()
            ->route('cart.index')
            ->with('success', 'បានសម្អាតកន្ត្រកទាំងអស់!');
    }
}