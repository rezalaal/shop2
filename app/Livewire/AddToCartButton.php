<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class AddToCartButton extends Component
{
    public $id;

    public function add()
    {
        if(auth()->user()) {
            dd("logged in");
        }else{
            $this->dispatch('add-to-cart', id: $this->id);
        }
    }

    public function render()
    {
        return view('livewire.add-to-cart-button');
    }
}
