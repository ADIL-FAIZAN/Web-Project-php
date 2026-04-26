let cartItem = JSON.parse(localStorage.getItem('cart-items')) || [];

const cartCount = document.getElementById('cart-count');
cartCount.innerText = cartItem.length;