<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;

class CategoryProducts extends Component
{
    public $products;
    public $category;

    public function mount(Category $id)
    {
        $this->products = $id->products;
        $this->category = $id->title;
    }

    public function render()
    {
        return view('livewire.category-products');
    }
}
