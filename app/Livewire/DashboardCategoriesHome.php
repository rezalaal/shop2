<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class DashboardCategoriesHome extends Component
{
    use WithPagination;

    public $newForm = false;
    
    #[Validate('required')]
    public $title;

    public function toggleNew()
    {
        $this->newForm = !$this->newForm;
    }

    public function save()
    {
        $this->validate();

        Category::create([
            'title' => $this->title
        ]);
        
        $this->reset();
    }
    public function delete($id)
    {
        Category::find($id)->delete();
    }

    #[Layout('components.layouts.dashboard')]
    public function render()
    {
        return view('livewire.dashboard-categories-home',[
            'categories' => Category::paginate(10)
        ]);
    }
}
