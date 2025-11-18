<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Attributes\On;
use Livewire\Component;

class ViewCart extends Component
{

    public $products = [];

    #[On('cart-changed')]
    public function updateProducts($productIds)
    {
        $this->products($productIds);
    }

    public function mount()
    {
        if(auth()->user()) {
            dd("logged in");
        }else{
            $this->dispatch('show-cart-products');
        }
    }

    #[On('product-info')]
    public function products($productIds)
    {
        $productIds = explode(",", $productIds);
        $this->products = Product::whereIn('id', $productIds)->get();        
    }

    public function render()
    {
        return view('livewire.view-cart');
    }
}
