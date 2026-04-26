<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
   
<?php include("./auth/auth.php"); ?>

<?php include("./header.php"); ?>

<style>
    /* HERO SECTION */
    .hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 60px;
        background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
        min-height: 80vh;
    }

    .hero-text {
        max-width: 50%;
    }

    .hero-text h1 {
        font-size: 45px;
        margin-bottom: 20px;
        color: #333;
    }

    .hero-text p {
        font-size: 18px;
        color: #555;
        margin-bottom: 30px;
    }

    .btn {
        display: inline-block;
        padding: 12px 25px;
        background: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: 0.3s;
    }

    .btn:hover {
        background: #0056b3;
    }

    .hero img {
        width: 450px;
        border-radius: 10px;
    }

    /* FEATURES SECTION */
    .features {
        display: flex;
        justify-content: space-around;
        padding: 50px;
        background: #fff;
    }

    .feature-box {
        text-align: center;
        width: 30%;
        padding: 20px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        border-radius: 10px;
    }

    .feature-box h3 {
        margin-bottom: 10px;
    }

</style>

<!-- HERO SECTION -->
<div class="hero">

    <div class="hero-text">
        <h1>Welcome to MyShop 🛍️</h1>
        <p>
            Best quality products at affordable prices.  
            Shop now and enjoy fast delivery & best deals.
        </p>

        <!-- 🛒 BUTTON TO ALL PRODUCTS -->
        <a href="./products.php" class="btn">View All Products</a>
    </div>

    <!-- HERO IMAGE -->
    <div>
        <img src="https://images.unsplash.com/photo-1607082349566-187342175e2f" alt="Shopping">
    </div>

</div>

<!-- FEATURES SECTION -->
<div class="features">

    <div class="feature-box">
        <h3>🚚 Fast Delivery</h3>
        <p>Get your products delivered quickly at your doorstep.</p>
    </div>

    <div class="feature-box">
        <h3>💰 Best Prices</h3>
        <p>We offer affordable prices with amazing discounts.</p>
    </div>

    <div class="feature-box">
        <h3>🛒 Easy Shopping</h3>
        <p>Simple and smooth shopping experience for users.</p>
    </div>

</div>

<?php include("./footer.php"); ?>



</body>
</html>