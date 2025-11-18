<div class="mt-4 bg-white w-[90%] rounded-lg mx-auto p-4 lg:flex">
    <img src="https://dkstatics-public.digikala.com/digikala-products/4c26642de5792d8774570e645e66c9c01c98b05d_1739798568.jpg?x-oss-process=image/resize,m_lfit,h_300,w_300/format,webp/quality,q_80" alt="">
    <div>
        <h1>{{ $product->name }}</h1>
        <p>{{ $product->description }}</p>
        <div class="flex justify-between">
            <p class="text-red-400">{{ $product->price }} ریال</p>
            <livewire:add-to-cart-button :id="$product->id">
        </div>
    </div>
</div>
