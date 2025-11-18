<div>
    <button wire:ignore id="product-{{ $id }}" wire:click='add' class="addToCartBtn bg-sky-500 text-white px-4 pt-1 rounded-full cursor-pointer">افزودن به سبد خرید</button>
    <div wire:ignore id="added-{{ $id }}"></div>
</div>
@script
<script>
    $wire.on('add-to-cart', (e) => {
        items = localStorage.getItem('cartItems')
        if (items) {
            items = JSON.parse(items)
            items.push({
                "productId": e.id,
                "number" : 1
            })
            localStorage.setItem('cartItems', JSON.stringify(items))
            
        }else{
            product = [{
                "productId": e.id,
                "number" : 1
            }]
            localStorage.setItem('cartItems', JSON.stringify(product))
        }
        
        $wire.dispatch('update-cart-counter')

        let btn = document.querySelector("#product-"+e.id)
        
        btn.style.display = 'none'

        let added = document.querySelector("#added-"+e.id)
        added.textContent = "در سبد خرید شما"
    })
</script>
@endscript