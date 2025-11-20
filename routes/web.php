<?php

use App\Livewire\HomePage;
use App\Livewire\ViewCart;
use App\Livewire\LoginPage;
use App\Livewire\SignUpPage;
use App\Livewire\DashboardHome;
use App\Livewire\ProductDetails;
use App\Livewire\CategoryProducts;
use Illuminate\Support\Facades\Route;
use App\Livewire\DashboardCategoriesHome;
use App\Livewire\DashboardProductsHome;

Route::get('/', HomePage::class);
Route::get('product/{id}', ProductDetails::class);
Route::get('category/{id}', CategoryProducts::class);
Route::get('/cart', ViewCart::class);//->middleware('test');
Route::get('login', LoginPage::class)->name('login');
Route::get('signup', SignUpPage::class);

Route::prefix('dashboard')->middleware('admin')->group(function () {
    Route::get('/', DashboardHome::class);
    Route::get('categories', DashboardCategoriesHome::class);
    Route::get('products', DashboardProductsHome::class);
});
