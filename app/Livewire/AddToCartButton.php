<?php

namespace App\Livewire;

use Livewire\Component;

class AddToCartButton extends Component
{
    public $id;

    public function add()
    {
        dd($this->id);
    }

    public function render()
    {
        return view('livewire.add-to-cart-button');
    }
}
