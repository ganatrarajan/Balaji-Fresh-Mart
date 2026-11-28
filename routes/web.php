<?php

use Illuminate\Support\Facades\Route;

// Public storefront route
Route::get('/', function () {
    return view('welcome', ['initialView' => 'shop']);
});

// Dedicated customer orders page
Route::get('/my-orders', function () {
    return view('welcome', ['initialView' => 'my_orders']);
});

// Dedicated secure admin panel route changed to /admin_login
Route::get('/admin_login', function () {
    return view('welcome', ['initialView' => 'admin']);
})->name('login');

// Fallback redirect from /admin to /admin_login
Route::get('/admin', function () {
    return redirect('/admin_login');
});
