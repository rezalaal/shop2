<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Component;

class MenuBar extends Component
{
    public $categories;

    public function mount()
    {
        $this->categories = Category::all();
    }

    public function render()
    {
        return view('livewire.menu-bar');
    }
}
