<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;


/*
|--------------------------------------------------------------------------
| Website
|--------------------------------------------------------------------------
*/


// ទំព័រដើម
Route::get('/', function () {
    return view('home');
})->name('home');


// ម៉ឺនុយកាហ្វេសម្រាប់អតិថិជន
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');


/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/


// ==========================================================
// Admin Dashboard
// ==========================================================

Route::get(
    '/admin/dashboard',
    [AdminDashboardController::class, 'index']
)->name('admin.dashboard');


// ==========================================================
// Admin Products
// ==========================================================

// បង្ហាញកាហ្វេទាំងអស់
Route::get(
    '/admin/products',
    [ProductController::class, 'adminIndex']
)->name('admin.products.index');


// ទំព័របន្ថែមកាហ្វេ
Route::get(
    '/admin/products/create',
    [ProductController::class, 'create']
)->name('admin.products.create');


// រក្សាទុកកាហ្វេថ្មី
Route::post(
    '/admin/products',
    [ProductController::class, 'store']
)->name('admin.products.store');


// ទំព័រកែប្រែកាហ្វេ
Route::get(
    '/admin/products/{product}/edit',
    [ProductController::class, 'edit']
)->name('admin.products.edit');


// Update កាហ្វេ
Route::put(
    '/admin/products/{product}',
    [ProductController::class, 'update']
)->name('admin.products.update');


// លុបកាហ្វេ
Route::delete(
    '/admin/products/{product}',
    [ProductController::class, 'destroy']
)->name('admin.products.destroy');


// ==========================================================
// Cart
// ==========================================================

// បង្ហាញកន្ត្រក
Route::get(
    '/cart',
    [CartController::class, 'index']
)->name('cart.index');


// បន្ថែមកាហ្វេទៅកន្ត្រក
Route::get(
    '/cart/add/{product}',
    [CartController::class, 'add']
)->name('cart.add');


// កែប្រែចំនួនកាហ្វេ
Route::post(
    '/cart/update/{product}',
    [CartController::class, 'update']
)->name('cart.update');


// លុបកាហ្វេចេញពីកន្ត្រក
Route::get(
    '/cart/remove/{product}',
    [CartController::class, 'remove']
)->name('cart.remove');


// សម្អាតកន្ត្រក
Route::get(
    '/cart/clear',
    [CartController::class, 'clear']
)->name('cart.clear');


// ==========================================================
// Checkout
// ==========================================================

// ទំព័រ Checkout
Route::get(
    '/checkout',
    [CheckoutController::class, 'index']
)->name('checkout.index');


// រក្សាទុកការកម្មង់
Route::post(
    '/checkout',
    [CheckoutController::class, 'store']
)->name('checkout.store');


// ទំព័រជោគជ័យ
Route::get(
    '/checkout/success/{order}',
    [CheckoutController::class, 'success']
)->name('checkout.success');


// ==========================================================
// Admin Orders
// ==========================================================

// បង្ហាញការកម្មង់ទាំងអស់
Route::get(
    '/admin/orders',
    [OrderController::class, 'index']
)->name('admin.orders.index');


// មើលព័ត៌មានលម្អិតការកម្មង់
Route::get(
    '/admin/orders/{order}',
    [OrderController::class, 'show']
)->name('admin.orders.show');


// ប្តូរស្ថានភាពការកម្មង់
Route::put(
    '/admin/orders/{order}/status',
    [OrderController::class, 'updateStatus']
)->name('admin.orders.status');


// ==========================================================
// Admin Customers
// ==========================================================

// បង្ហាញអតិថិជនទាំងអស់
Route::get(
    '/admin/customers',
    [CustomerController::class, 'index']
)->name('admin.customers.index');


// មើលព័ត៌មានលម្អិតអតិថិជន
Route::get(
    '/admin/customers/{phone}',
    [CustomerController::class, 'show']
)->name('admin.customers.show');