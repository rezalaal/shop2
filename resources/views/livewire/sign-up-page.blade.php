<div>
    <h1 class="mt-4 text-center font-black">Login</h1>
    <form wire:submit='signup' class="flex flex-col bg-white p-4 m-4 rounded-lg gap-4 lg:w-[30%] lg:mx-auto">
        <div class="flex flex-col">
            <label class="text-sm text-amber-800 px-1" for="name">نام : </label>
            <input class="py-1 px-2 rounded" type="text" placeholder="نام" wire:model='name'>
            <div class="text-red-400 text-xs">@error('name') {{ $message }} @enderror</div>
        </div>
        <div class="flex flex-col">
            <label class="text-sm text-amber-800 px-1" for="email">ایمیل : </label>
            <input class="py-1 px-2 rounded" type="email" placeholder="ایمیل" wire:model='email'>
            <div class="text-red-400 text-xs">@error('email') {{ $message }} @enderror</div>
        </div>
        <div class="flex flex-col">
            <label class="text-sm text-amber-800 px-1" for="password">کلمه عبور:</label>
            <input class="py-1 px-2 rounded" type="password" placeholder="کلمه عبور" wire:model='password'>
            <div class="text-red-400 text-xs">@error('password') {{ $message }} @enderror</div>
        </div>
        <div class="flex flex-col">
            <label class="text-sm text-amber-800 px-1" for="password-confirmed">تکرار کلمه عبور:</label>
            <input class="py-1 px-2 rounded" type="password" placeholder="تکرار کلمه عیور" wire:model='password_confirmation'>
            <div class="text-red-400 text-xs">@error('password_confirmation') {{ $message }} @enderror</div>
        </div>
        <button type="submit" class="bg-sky-800 text-white py-1 rounded shadow-sm cursor-pointer">
            <span wire:loading.remove>ثبت نام</span>
            <span wire:loading>لطفا کمی صبر کنید</span>
        </button>
        @session('error')
            <h3 class="mt-1 text-center text-red-500 text-sm">
                {{ session('error') }}
            </h3>
        @endsession
        <a href="/login" class="text-xs text-sky-800 cursor-pointer">ثبت نام کرده ام</a>
    </form>
    
</div>
