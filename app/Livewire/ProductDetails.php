<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;

class ProductDetails extends Component
{
    public $product;

    public function mount(Product $id)
    {
        $this->product = $id;
    }

    public function render()
    {
        return view('livewire.product-details');
    }
}
