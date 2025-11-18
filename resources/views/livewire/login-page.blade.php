<div>
    <h1 class="mt-4 text-center font-black">Login</h1>
    <form wire:submit='login' class="flex flex-col bg-white p-4 m-4 rounded-lg gap-4 lg:w-[30%] lg:mx-auto">
        <div class="flex flex-col">
            <label class="text-sm text-amber-800 px-1" for="username">نام کاربری: </label>
            <input class="py-1 px-2 rounded" type="text" placeholder="Username" wire:model='username'>
        </div>
        <div class="flex flex-col">
            <label class="text-sm text-amber-800 px-1" for="password">کلمه عبور:</label>
            <input class="py-1 px-2 rounded" type="password" placeholder="Password" wire:model='password'>
        </div>
        <button type="submit" class="bg-sky-800 text-white py-1 rounded shadow-sm cursor-pointer">ورود</button>
        <a href="/signup" class="text-xs text-sky-800 cursor-pointer">ثبت نام کنید</a>
    </form>
    
</div>
