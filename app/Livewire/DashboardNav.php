<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class DashboardNav extends Component
{

    public $drawer = false;

    #[On('toggleDrawer')]
    public function toggleDrawer()
    {
        $this->drawer = !$this->drawer;
    }
    public function render()
    {
        return view('livewire.dashboard-nav');
    }
}
