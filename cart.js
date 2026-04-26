
const cartContainerDiv = document.getElementById('cart-container-div');
cartContainerDiv.style.minHeight = '500px';
cartContainerDiv.style.backgroundColor = 'white';

let totalPrice = 0;

const mainDiv = document.createElement('div');
mainDiv.style.padding = '20px';
mainDiv.style.display = 'flex';
mainDiv.style.flexDirection = 'column';
mainDiv.style.gap = '15px';

cartContainerDiv.appendChild(mainDiv);

const totalDiv = document.createElement('div');
    totalDiv.style.fontSize = '20px';
    totalDiv.style.fontWeight = 'bold';
    totalDiv.style.marginTop = '20px';
    totalDiv.innerText = "Total: $0";
    

    const orderBtn = document.createElement('button');

orderBtn.innerText = "Order Placed";
orderBtn.style.padding = "12px 20px";
orderBtn.style.backgroundColor = "green";
orderBtn.style.color = "white";
orderBtn.style.border = "none";
orderBtn.style.borderRadius = "8px";
orderBtn.style.cursor = "pointer";
orderBtn.style.marginTop = "20px";
orderBtn.style.fontSize = "16px";
orderBtn.style.width = '150px';

    
    let cartItems = JSON.parse(localStorage.getItem('cart-items')) || [];
    cartItems.forEach((product, index) => {

    // 🔹 item container
    const itemDiv = document.createElement('div');
    itemDiv.style.display = 'flex';
    itemDiv.style.alignItems = 'center';
    itemDiv.style.justifyContent = 'space-between';
    itemDiv.style.background = '#fff';
    itemDiv.style.padding = '10px';
    itemDiv.style.borderRadius = '10px';

    // 🔹 image
    const img = document.createElement('img');
    img.src = product.image;
    img.style.width = '80px';
    img.style.height = '80px';
    img.style.objectFit = 'cover';

    // 🔹 title
    const title = document.createElement('div');
    title.innerText = product.title;
    title.style.width = '200px';

    // 🔹 price
    const price = document.createElement('div');
    price.innerText = `$${product.price}`;

    // 🔹 quantity container
    const qtyDiv = document.createElement('div');

    let qty = 1;

    const minusBtn = document.createElement('button');
    minusBtn.innerText = '-';

    const qtyText = document.createElement('span');
    qtyText.innerText = qty;
    qtyText.style.margin = '0 10px';

    const plusBtn = document.createElement('button');
    plusBtn.innerText = '+';


    plusBtn.addEventListener('click', () => {

        qty++;
        qtyText.innerText = qty;
        const newArr = cartItems.map((eachItem) => {
        
            if (eachItem?.id === product?.id) {
            
                eachItem.quantity += 1;

            }
            
            return eachItem;
        
        });
        
        localStorage.setItem('cart-items', JSON.stringify(newArr));
        
        updateTotal();
    
    });

    minusBtn.addEventListener('click', () => {
    
        if (qty > 1) {
            qty--;
            qtyText.innerText = qty;

             const newArr = cartItems.map((eachItem) => {
        
            if (eachItem?.id === product?.id) {
            
                eachItem.quantity -= 1;

            }
            
            return eachItem;
        
        });
        
        localStorage.setItem('cart-items', JSON.stringify(newArr));
            updateTotal();
        }
    
    });

    qtyDiv.appendChild(minusBtn);
    qtyDiv.appendChild(qtyText);
    qtyDiv.appendChild(plusBtn);

    // 🔹 remove button
    const removeBtn = document.createElement('button');
    removeBtn.innerText = 'Remove';
    removeBtn.style.background = 'red';
    removeBtn.style.color = 'white';

    removeBtn.addEventListener('click', () => {
        cartItems.splice(index, 1);
        localStorage.setItem('cart-items', JSON.stringify(cartItems));
        location.reload(); // simple refresh
    });

    // 🔗 append
    itemDiv.appendChild(img);
    itemDiv.appendChild(title);
    itemDiv.appendChild(price);
    itemDiv.appendChild(qtyDiv);
    itemDiv.appendChild(removeBtn);
    mainDiv.appendChild(itemDiv);
    mainDiv.appendChild(totalDiv);
    mainDiv.appendChild(orderBtn);
    updateTotal();

});



function updateTotal() {
    totalPrice = 0;

    cartItems.forEach(item => {
        totalPrice += item.price * (item.quantity || 1);
    });

    totalDiv.innerText = `Total: $${totalPrice.toFixed(2)}`;
};


updateTotal();





orderBtn.addEventListener('click', async () => {
    


    let userEmail = null;

async function getUserEmail() {
    let response = await fetch("http://localhost/WEB-DEV-PROJECT/get-user.php");
    let data = await response.json();

    userEmail = data.email;


}

await getUserEmail();


    
    
    let total = cartItems.reduce((sum, item) => {
        return sum + item.price * (item.quantity || 1);
    }, 0);

    let response = await fetch("http://localhost/WEB-DEV-PROJECT/place-order.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            useremail:userEmail,
            products: cartItems,
            total: total
        })
    });

    let data = await response.json();
    console.log(data);

    alert("Order Placed Successfully 🚀");

    localStorage.removeItem('cart-items');
    location.reload(); 




});