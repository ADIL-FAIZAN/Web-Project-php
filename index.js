

let AllProductsData = [];
const cartProducts=[];


async function FetchProducts() {
    
    let response = await fetch('https://fakestoreapi.com/products');
    response = await response.json();
    const AllProductsData = response.map((e) => {return { ...e, quantity: 1 } });

    const parentDiv = document.getElementById('mainDiv');    
    AllProductsData?.map((product) => {
        
        // 🔹 card div
        const card = document.createElement("div");
        card.classList.add("card");

        // 🔹 image
        const img = document.createElement("img");
        img.src = product.image;
        img.alt = "Product";

        // 🔹 body
        const body = document.createElement("div");
        body.classList.add("card-body");

        // 🔹 title
        const title = document.createElement("div");
        title.classList.add("card-title");
        title.innerText = product.title;

        // 🔹 price
        const price = document.createElement("div");
        price.classList.add("card-price");
        price.innerText = `$${product.price}`;
        price.style.marginBottom = '10px';

        // 🔹 description
        const desc = document.createElement("div");
        desc.classList.add("card-desc");
        desc.innerText = product.description.substring(0, 80) + "...";

        // 🔹 button
        const btn = document.createElement("a");
        btn.classList.add("card-btn");
        btn.innerText = "Add to Cart";
        btn.href = "#";


        btn.addEventListener('click', () => {
            cartProducts.push(product);
            
            localStorage.setItem('cart-items', JSON.stringify(cartProducts));
        });



        // 🔗 append structure
        body.appendChild(title);
        body.appendChild(desc);
        body.appendChild(price);
        body.appendChild(btn);

        card.appendChild(img);
        card.appendChild(body);

        parentDiv.appendChild(card);

    });
};


let cartItemArr = JSON.parse(localStorage.getItem('cart-items')) || [];

const cartCount = document.getElementById('cart-count');
cartCount.innerText = cartItemArr.length;


FetchProducts();