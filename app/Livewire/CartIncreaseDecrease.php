<?php

namespace App\Livewire;

use Livewire\Component;

class CartIncreaseDecrease extends Component
{
    public $id;

    public function mount()
    {
        info($this->id);
        if(auth()->user()) {
            dd("user logged in");
        }else{
            $this->dispatch('show-cart-product-count', productId: $this->id);
        }
    }

    public function increase()
    {
        if(auth()->user()) {
            // 
        }else{
            $this->dispatch('increase-number', productId: $this->id);
        }
    }

    public function decrease()
    {
        if(auth()->user()) {
            // 
        }else{
            $this->dispatch('decrease-number', productId: $this->id);
        }
    }
    public function render()
    {
        return view('livewire.cart-increase-decrease');
    }
}
