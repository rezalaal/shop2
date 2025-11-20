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
    public $editModal = false;
    
    #[Validate('required')]
    public $title;

    public $category;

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

    public function edit($id)
    {
        $this->category = Category::find($id);
        if($this->category) {
            $this->title = $this->category->title;
            $this->editModal = true;
        }
    }

    public function closeEditModal()
    {
        $this->editModal = false;
    }

    public function update()
    {
        $this->validate();
        Category::find($this->category->id)->update([
            'title' => $this->title
        ]);
        $this->reset();
        $this->editModal = false;
    }

    #[Layout('components.layouts.dashboard')]
    public function render()
    {
        return view('livewire.dashboard-categories-home',[
            'categories' => Category::paginate(10)
        ]);
    }
}
