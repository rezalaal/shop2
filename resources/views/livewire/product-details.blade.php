<div>
    <div class="mt-4 bg-white w-[90%] rounded-lg mx-auto p-4 lg:flex">
        <img src="https://dkstatics-public.digikala.com/digikala-products/4c26642de5792d8774570e645e66c9c01c98b05d_1739798568.jpg?x-oss-process=image/resize,m_lfit,h_300,w_300/format,webp/quality,q_80" alt="">
        <div class="bg-white">
            <h1>{{ $product->name }}</h1>
            <p>{{ $product->description }}</p>
            @foreach ($product->attributes as $attribute)
                <div class="flex justify-around">
                    <p>{{ $attribute->attribute->name }}</p>
                    <p>{{ $attribute->value }}</p>
                </div>
            @endforeach
            <div class="flex justify-between">
                <p class="text-red-400">{{ $product->price }} ریال</p>
                <livewire:add-to-cart-button :id="$product->id">
            </div>
        </div>
    </div>

    <div class="mt-4 bg-white w-[90%] rounded-lg mx-auto p-4 lg:flex lg:flex-col">
        <ul class="flex gap-2">
            <li wire:click='changeTab("full_description")' class="{{ $defaultTab == 'full_description' ? 'bg-amber-300 border-b-2' : ''}} px-2 py-1 text-red-500 cursor-pinter ">توضیحات</li>
            <li  wire:click='changeTab("details")'  class="{{ $defaultTab == 'details' ? 'bg-amber-300 border-b-2' : ''}} px-2 py-1 text-red-500 cursor-pinter ">مشحصات فنی</li>
            <li  wire:click='changeTab("comments")' class="{{ $defaultTab == 'comments' ? 'bg-amber-300 border-b-2' : ''}} px-2 py-1 text-red-500 cursor-pinter ">نظرات کاربران</li>
        </ul>
        <div class="{{ $defaultTab == 'full_description' ? 'block' : 'hidden' }}">{{ $product->full_description }}</div>
        <div class="{{ $defaultTab == 'details' ? 'block' : 'hidden' }}">{{ $product->details }}</div>
        <div class="{{ $defaultTab == 'comments' ? 'block' : 'hidden' }}">
            <form wire:submit='save' class="bg-amber-200 m-4 p-4 flex flex-col gap-4 rounded-xl">
                <div class="flex flex-col">
                    <label for="name">نام</label>
                    <input class="p-2 bg-gray-100 rounded" type="text" placeholder="نام" wire:model='name'>
                </div>
                <div class="flex flex-col">
                    <label for="email">ایمیل</label>
                    <input cl class="p-2 bg-gray-100 rounded" type="email" placeholder="ایمیل" wire:model='email'>
                </div>
                <div class="flex flex-col">
                    <label for="comment">نظر شما</label>
                    <textarea class="w-full h-24 bg-gray-100" wire:model='comment'></textarea>
                </div>
                <button type="submit" class="bg-sky-700 text-white py-2 rounded-lg">ارسال نظر</button>
            </form>
            @foreach ($product->comments as  $comment)
                <div class="p-4 border border-dashed m-4">
                    <h3 class="text-amber-800 font-bold">{{ $comment->name}}</h3>
                    <h6 class="text-xs text-gray-800">{{ $comment->email }}</h6>
                    <p class="mt-2 text-gray-700 text-justify text-sm">
                        {{ $comment->comment }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</div>
