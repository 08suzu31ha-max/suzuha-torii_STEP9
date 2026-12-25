
<?php

use Illuminate\Support\Facades\Route;

// Laravelの初期画面
Route::get('/', function () {
    return view('welcome');
});

// 商品一覧画面
Route::get('/products', function () {
    return view('products');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/forgot-password', function () {
    return view('forgot-password');
});

Route::get('/reset-password', function () {
    return view('reset-password');
});

Route::get('/register', function () {
    return view('register');
});