<?php

namespace App\Livewire;

use App\Models\Adverties;
use Livewire\Component;

class AdvertiesBox extends Component
{
    public $ad;

    public function mount()
    {
        $this->ad = Adverties::first();
    }
    public function render()
    {
        return view('livewire.adverties-box');
    }
}
