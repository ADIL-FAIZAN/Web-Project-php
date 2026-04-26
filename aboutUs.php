<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About us</title>
</head>
<body>
    
<?php include("./auth/auth.php"); ?>
<?php include("./header.php"); ?>

<style>
    .about-container {
        padding: 60px;
        background: #f9f9f9;
        min-height: 80vh;
    }

    .about-hero {
        text-align: center;
        margin-bottom: 50px;
    }

    .about-hero h1 {
        font-size: 40px;
        color: #333;
        margin-bottom: 10px;
    }

    .about-hero p {
        color: #666;
        font-size: 18px;
    }

    .about-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 40px;
        flex-wrap: wrap;
    }

    .about-text {
        flex: 1;
    }

    .about-text h2 {
        font-size: 28px;
        margin-bottom: 15px;
        color: #007bff;
    }

    .about-text p {
        font-size: 16px;
        color: #555;
        line-height: 1.6;
    }

    .about-img {
        flex: 1;
        text-align: center;
    }

    .about-img img {
        width: 100%;
        max-width: 400px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    /* FEATURES */
    .about-features {
        display: flex;
        justify-content: space-around;
        margin-top: 60px;
        flex-wrap: wrap;
    }

    .feature {
        background: white;
        padding: 20px;
        width: 250px;
        margin: 10px;
        text-align: center;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .feature h3 {
        margin-bottom: 10px;
        color: #007bff;
    }
</style>

<div class="about-container">

    <!-- HERO -->
    <div class="about-hero">
        <h1>About MyShop 🛍️</h1>
        <p>Your trusted online shopping platform</p>
    </div>

    <!-- CONTENT -->
    <div class="about-content">

        <div class="about-text">
            <h2>Who We Are?</h2>
            <p>
                MyShop is a modern ecommerce platform built to provide
                high quality products at affordable prices.  
                We focus on customer satisfaction, fast delivery, and secure shopping experience.
            </p>

            <p>
                Our mission is to make online shopping easy, fast, and reliable for everyone.
            </p>
        </div>

        <div class="about-img">
            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30" alt="About Us">
        </div>

    </div>

    <!-- FEATURES -->
    <div class="about-features">

        <div class="feature">
            <h3>🚚 Fast Delivery</h3>
            <p>We deliver products quickly all over the country.</p>
        </div>

        <div class="feature">
            <h3>💰 Affordable Prices</h3>
            <p>Best prices with amazing discounts.</p>
        </div>

        <div class="feature">
            <h3>🔒 Secure Shopping</h3>
            <p>Your data and payments are fully safe.</p>
        </div>

    </div>

</div>

<?php include("./footer.php"); ?>
</body>
</html>




