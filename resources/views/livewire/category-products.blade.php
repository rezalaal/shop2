<div class="mt-4">
    <h1 class="text-center">{{ $category }}</h1>
    <hr class="border-2 border-red-400 w-[20%] mx-auto mt-1">
    <div class="grid grid-cols-1 lg:grid-cols-4 mt-2 justify-items-center gap-4">
        @foreach ($products as $product)
            <div class="bg-white p-2 rounded-lg w-[80%]">
                <img class="w-full" src="https://dkstatics-public.digikala.com/digikala-products/4c26642de5792d8774570e645e66c9c01c98b05d_1739798568.jpg?x-oss-process=image/resize,m_lfit,h_300,w_300/format,webp/quality,q_80" alt="{{ $product->name }}">
                <span class="bg-amber-100 px-2 rounded text-gray-400">{{ $product->category->title }}</span>
                <a href="/product/{{ $product->id }}" wire:navigate>
                    <h3 class="mt-2 font-bold">{{ $product->name }}</h3>
                </a>
                <p class="mt-2 text-gray-400">{{ $product->description }}</p>
                <div class="flex justify-between">
                    <p class="text-red-400">{{ $product->price }} ریال</p>
                    <livewire:add-to-cart-button :id="$product->id">
                    <livewire:cart-increase-decrease :id="$product->id">
                </div>
            </div>
        @endforeach
    </div>
</div>
