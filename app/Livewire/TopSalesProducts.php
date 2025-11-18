<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;

class TopSalesProducts extends Component
{
    public $products;

    public function mount()
    {
        $this->products = Product::inRandomOrder()->limit(4)->get();
    }

    public function render()
    {
        return view('livewire.top-sales-products');
    }
}
