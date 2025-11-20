<div class="w-full bg-white px-4 py-2 shadow-lg flex items-center justify-between">
    <div class="fixed bg-amber-100 h-screen top-0 right-0 w-[80%] p-4 {{ $drawer ? 'block' : 'hidden' }}">
        <svg wire:click='toggleDrawer' xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 cursor-pointer">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
        </svg>

        <ul class="mt-6 flex flex-col gap-4">
            <li><a href="/dashboard">داشبورد</a></li>
            <li>
                <a href="/dashboard/categories">دسته بندی ها</a>
            </li>
            <li>
                <a href="/dashboard/products">محصولات</a>
            </li>
            <li>Attributes</li>
            <li>Users</li>
            <li>Logout</li>
        </ul>
    </div>
    <div>Dashboard</div>
    <svg wire:click='toggleDrawer' xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 cursor-pointer">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
    </svg>
</div>