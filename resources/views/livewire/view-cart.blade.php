<div>
    <h1 class="text-center mt-4">اطلاعات سبد خرید</h1>
    <hr class="border-2 border-red-400 w-[10%] mx-auto">
    <div  class="mt-4 grid grid-cols-1 lg:grid-cols-2">
        @foreach ($products as $product)
            <div class="flex mt-2 gap-4 bg-white mx-4 rounded-xl p-4" wire:key="product-{{ $product->id }}">
                <img src="https://dkstatics-public.digikala.com/digikala-products/4c26642de5792d8774570e645e66c9c01c98b05d_1739798568.jpg?x-oss-process=image/resize,m_lfit,h_300,w_300/format,webp/quality,q_80" alt="" class="w-24 lg:w-48 h-24 lg:h-48 object-cover rounded-xl ">
                <div>
                    <h3>{{ $product->name }}</h3>
                    <p>{{ $product->description }}</p>
                    <p>{{ $product->price }} ﷼</p>
                    <livewire:cart-increase-decrease :id="$product->id">
                </div>
            </div>
        @endforeach
    </div>
</div>
@script
<script>
    $wire.on('show-cart-products', () => {
        products = localStorage.getItem('cartItems')
        products = JSON.parse(products)
        productIds = products.map(item => item.productId)
        
        if(products) {
            $wire.dispatch('product-info', {productIds: productIds.join(",")});
        }
    });
</script>
@endscript