<div class="flex gap-2 items-center">
    <button wire:click='increase' class="p-2 bg-sky-500 rounded-full w-6 h-6 text-white flex justify-center items-center cursor-pointer">+</button>
    <span wire:ignore id="product-{{ $id }}" class="font-bold text-gray-600">n</span>
    <button wire:click='decrease' class="p-2 bg-red-500 rounded-full w-6 h-6 text-white flex justify-center items-center cursor-pointer">-</button>
</div>

@script
<script>
    $wire.on("show-cart-product-count", (e) => {
        
        let n = document.querySelector("#product-"+e.productId)
        items = localStorage.getItem('cartItems')
        products = JSON.parse(items)
        products = products.filter(product => product.productId == e.productId)
        n.textContent = products[0].number
    });

    $wire.on('increase-number', (e) =>{
        items = localStorage.getItem("cartItems")
        products = JSON.parse(items)
        index = products.findIndex(item => item.productId == e.productId)
        products[index].number += 1
        localStorage.setItem("cartItems", JSON.stringify(products))

        let n = document.querySelector("#product-"+e.productId)
        n.textContent = products[index].number
    })

    $wire.on('decrease-number', (e) =>{
        items = localStorage.getItem("cartItems")
        products = JSON.parse(items)
        index = products.findIndex(item => item.productId == e.productId)
        products[index].number -= 1
        if(products[index].number <= 0 ) {
            products.splice(index,1)
            productIds = products.map(item => item.productId)
            $wire.dispatch('cart-changed', {productIds: productIds.join(",")});
        }
        localStorage.setItem("cartItems", JSON.stringify(products))

        let n = document.querySelector("#product-"+e.productId)
        n.textContent = products[index].number

    })
</script>
@endscript