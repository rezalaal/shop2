<?php

namespace App\Livewire;

use App\Models\Setting;
use Livewire\Attributes\On;
use Livewire\Component;

class NavBar extends Component
{
    public $siteName;

    #[On('update-cart-counter')]
    public function updateCartCounter()
    {
        $this->dispatch('counter-update');
    }

    public function viewCart()
    {
        return redirect()->to('/cart');
    }

    public function mount()
    {
        $settings = Setting::where('key', 'site_name')->first();
        $this->siteName = $settings->value ?? 'site name';

    }

    public function logoff()
    {
        auth()->logout();
        return redirect()->to('/login');
    }
    public function render()
    {
        return view('livewire.nav-bar');
    }
}
