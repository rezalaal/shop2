<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

class DashboardHome extends Component
{
    

    #[Layout('components.layouts.dashboard')]
    public function render()
    {
        return view('livewire.dashboard-home');
    }
}
