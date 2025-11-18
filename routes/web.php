<?php

use App\Livewire\CategoryProducts;
use App\Livewire\HomePage;
use App\Livewire\ProductDetails;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class);
Route::get('product/{id}', ProductDetails::class);
Route::get('category/{id}', CategoryProducts::class);