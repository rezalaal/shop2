<div>
    <nav class="flex justify-between p-4 border-b-1 shadow-lg bg-white">
        <div class="text-lg font-bold">
            {{ $siteName }}            
        </div>
        <div class="hidden lg:flex lg:gap-2">
            <button wire:click='viewCart' wire:navigate class="cursor-pointet bg-red-300 px-4 py-1 rounded-full text-white">
                سبد خرید
                <span id="cartbtn1" wire:ignore></span>
            </button>
            <button class="bg-red-300 px-4 py-1 rounded-full text-white">
                <a href="/login" wire:navigate>حساب کاربری</a>
            </button>
        </div>  
        <div id="bars" class="cursor-pointer lg:hidden">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </div>
        <div id="humberger" class="hidden bg-white fixed inset-0 h-screen w-full">
            <svg id="closeBtn" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 cursor-pointer">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>

            <div class="mt-8 flex flex-col justify-center items-center gap-4">
                <button wire:click='viewCart' wire:navigate class="cursor-pointet bg-red-300 px-4 py-1 rounded-full text-white">
                    سبد خرید
                    <span id="cartbtn2" wire:ignore></span>
                </button>
                @guest
                <button class="bg-red-300 px-4 py-1 rounded-full text-white">                    
                    <a href="/login" wire:navigate>    حساب کاربری</a>                    
                </button>
                @endguest
                @auth
                    <p class="text-sm">خوش آمدید {{ auth()->user()->name}}</p>
                    <button wire:click='logoff' class="bg-red-300 px-4 py-1 rounded-full text-white">                    
                        خروج
                    </button>
                @endauth
            </div>
        </div>
    </nav>
    <livewire:menu-bar>
</div>

@script
<script>
    let humberger = document.querySelector("#humberger")
    let bars = document.querySelector("#bars")
    let body = document.querySelector("body")
    let closeBtn = document.querySelector("#closeBtn")

    body.addEventListener("keydown", (e) => {
        if (e.key == "Escape") {
            humberger.classList.add("hidden")
        }
    })

    closeBtn.addEventListener("click", () => {
        humberger.classList.add("hidden")
    })

    bars.addEventListener("click", ()=> {
        humberger.classList.remove("hidden")
    })

    $wire.on('counter-update', () => {
        let items = localStorage.getItem("cartItems")
        items = JSON.parse(items)
        
        let itemsCount = items.length
        
        
        let cartbtn1 = document.querySelector("#cartbtn1")
        let cartbtn2 = document.querySelector("#cartbtn2")
        
        cartbtn1.textContent = String(itemsCount)
        cartbtn2.textContent = String(itemsCount)
        
    })
</script>
@endscript