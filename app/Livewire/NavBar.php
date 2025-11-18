<?php

namespace App\Livewire;

use App\Models\Setting;
use Livewire\Component;

class NavBar extends Component
{
    public $siteName;
    public function mount()
    {
        $settings = Setting::where('key', 'site_name')->first();
        $this->siteName = $settings->value ?? 'site name';

    }
    public function render()
    {
        return view('livewire.nav-bar');
    }
}
