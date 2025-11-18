<?php

namespace App\Livewire;

use Livewire\Component;

class LoginPage extends Component
{
    public $email;
    public $password;

    public function login()
    {
        if(auth()->attempt(['email'=>'reza@test.com','password'=>'1111i'])) {
            return redirect()->to('/');
        }else{
            dd('failed');
        }
    }
    public function render()
    {
        return view('livewire.login-page');
    }
}
