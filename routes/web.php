<?php

use Illuminate\Support\Facades\Route;

// Public storefront route
Route::get('/', function () {
    return view('welcome', ['initialView' => 'shop']);
});

Route::get('/shop', function () {
    return view('welcome', ['initialView' => 'shop']);
});

// Dedicated full-screen cart route
Route::get('/cart', function () {
    return view('welcome', ['initialView' => 'cart']);
});

// Dedicated full-screen checkout route
Route::get('/checkout', function () {
    return view('welcome', ['initialView' => 'checkout']);
});

// Dedicated full-screen order confirmation route
Route::get('/order-confirmed', function () {
    return view('welcome', ['initialView' => 'order_confirmed']);
});

// Dedicated customer orders page
Route::get('/my-orders', function () {
    return view('welcome', ['initialView' => 'my_orders']);
});

// Dedicated full-screen delivery location & saved addresses page
Route::get('/location', function () {
    return view('welcome', ['initialView' => 'location']);
});

// Dedicated secure admin panel route changed to /admin_login
Route::get('/admin_login', function () {
    return view('welcome', ['initialView' => 'admin']);
})->name('login');

// Fallback redirect from /admin to /admin_login
Route::get('/admin', function () {
    return redirect('/admin_login');
});
