<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class DashboardProductsHome extends Component
{

    use WithPagination;

    public $q = '';

    public function updatingQ()
    {
        $this->resetPage();
    }

    #[Layout('components.layouts.dashboard')]
    public function render()
    {
        return view('livewire.dashboard-products-home',[
            'products' => Product::where('name','like',"%{$this->q}%")->paginate(10)
        ]);
    }
}
