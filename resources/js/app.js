import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    let items = localStorage.getItem("cartItems")

    let itemsArray = JSON.parse(items)
    let itemsCount = itemsArray.length
    
    
    let cartbtn1 = document.querySelector("#cartbtn1")
    let cartbtn2 = document.querySelector("#cartbtn2")

    cartbtn1.textContent = itemsCount
    cartbtn2.textContent = itemsCount

    let addToCartBtn = document.querySelectorAll(".addToCartBtn")

    addToCartBtn.forEach(btn => {
        
        if(itemsArray.find(item => item.productId == btn.id.split("-")[1])) {
            btn.style.display = 'none'
            let added = document.querySelector("#added-"+ btn.id.split("-")[1])
            added.textContent = "در سبد خرید شما"
        }
    })
})