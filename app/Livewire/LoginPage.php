<?php

namespace App\Livewire;

use Livewire\Attributes\Validate;
use Livewire\Component;

class LoginPage extends Component
{
    #[Validate('required', message:"فیلد ایمیل اجباری است")]
    #[Validate('min:3', message:"ایمیل حداقل ۳ کاراکتر باشد")]
    #[Validate('email', message:"ساختار ایمیل صحیح نیست")]
    public $email;

    #[Validate('required', message:"فیلد کلمه عبور اجباری است")]
    #[Validate('min:3', message:"کلمه عبور حداقل ۳ کاراکتر باشد")]
    public $password;

    public function login()
    {
        $this->validate();

        if(auth()->attempt(['email'=>$this->email,'password'=>$this->password])) {
            if(auth()->user()->is_admin){
                return redirect()->to('dashboard');
            }

            return redirect()->to('/');
        
            
        }else{
            session()->flash('error', 'اطلاعات ورود نادرست است');
        }
    }
    public function render()
    {
        return view('livewire.login-page');
    }
}
