<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Attributes\Validate;
use Livewire\Component;

class SignUpPage extends Component
{
    #[Validate('required', message:"فیلد نام اجباری است")]
    #[Validate('min:3', message:"نام حداقل ۳ کاراکتر باشد")]
    public $name;

    #[Validate('required', message:"فیلد ایمیل اجباری است")]
    #[Validate('min:3', message:"ایمیل حداقل ۳ کاراکتر باشد")]
    #[Validate('email', "ساختار ایمیل صحیح نیست")]

    public $email;

    #[Validate('required', message:"فیلد کلمه عبور اجباری است")]
    #[Validate('min:3', message:"کلمه عبور حداقل ۳ کاراکتر باشد")]
    #[Validate('confirmed', message:"کلمه عبور با تکرارش مغایرت دارد")]

    public $password;

    #[Validate('required', message:"فیلد تکرار کلمه عبور اجباری است")]
    #[Validate('min:3', message:"تکرار کلمه عبور حداقل ۳ کاراکتر باشد")]

    public $password_confirmation;

    public function signup()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => bcrypt($this->password)
        ]);

        if(!$user) {
            session()->flash('error', "خطا در ثبت نام کاربر جدید");
        }

        return redirect()->to('/login');
    }


    public function render()
    {
        return view('livewire.sign-up-page');
    }
}
