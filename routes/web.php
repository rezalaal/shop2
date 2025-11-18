<?php

use App\Livewire\CategoryProducts;
use App\Livewire\HomePage;
use App\Livewire\LoginPage;
use App\Livewire\ProductDetails;
use App\Livewire\SignUpPage;
use App\Livewire\ViewCart;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class);
Route::get('product/{id}', ProductDetails::class);
Route::get('category/{id}', CategoryProducts::class);
Route::get('/cart', ViewCart::class);
Route::get('login', LoginPage::class);
Route::get('signup', SignUpPage::class);