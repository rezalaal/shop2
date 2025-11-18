<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class SignUpPage extends Component
{
    public $name;
    public $email;
    public $password;
    public $password_confirmation;

    public function signup()
    {
        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => bcrypt($this->password)
        ]);

        return redirect()->to('/login');
    }


    public function render()
    {
        return view('livewire.sign-up-page');
    }
}
