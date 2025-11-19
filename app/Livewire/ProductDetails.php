<?php

namespace App\Livewire;

use App\Models\Comment;
use App\Models\Product;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ProductDetails extends Component
{
    public $defaultTab = 'comments';
    public $product;

    #[Validate('required')]
    public $name;

    #[Validate('required|email')]
    public $email;

    #[Validate('required|min:10')]
    public $comment;

    public function changeTab($tab)
    {
        $this->defaultTab = $tab;
    }

    public function save()
    {
        $this->validate();

        Comment::create([
            'product_id' => $this->product->id,
            'name' => $this->name,
            'email' => $this->email,
            'comment' => $this->comment
        ]);

        $this->reset();
    }
    public function mount(Product $id)
    {
        $this->product = $id;
    }

    public function render()
    {
        return view('livewire.product-details');
    }
}
