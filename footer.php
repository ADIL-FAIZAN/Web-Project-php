<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer</title>
</head>
<body>
    <style>
    .footer {
        background: #111;
        color: #fff;
        padding: 40px 20px;
        margin-top: 50px;
    }

    .footer-container {
        display: flex;
        justify-content: space-around;
        flex-wrap: wrap;
    }

    .footer-box {
        width: 250px;
        margin-bottom: 20px;
    }

    .footer-box h3 {
        margin-bottom: 15px;
        color: #00c6ff;
    }

    .footer-box p,
    .footer-box a {
        color: #ccc;
        text-decoration: none;
        font-size: 14px;
        display: block;
        margin-bottom: 8px;
    }

    .footer-box a:hover {
        color: #fff;
    }

    .bottom-bar {
        text-align: center;
        margin-top: 20px;
        border-top: 1px solid #333;
        padding-top: 15px;
        font-size: 14px;
        color: #aaa;
    }
</style>

<div class="footer">

    <div class="footer-container">

        <!-- ABOUT -->
        <div class="footer-box">
            <h3>MyShop 🛍️</h3>
            <p>
                Best online shopping store with quality products and fast delivery service.
            </p>
        </div>

        <!-- QUICK LINKS -->
        <div class="footer-box">
            <h3>Quick Links</h3>
            <a href="../index.php">Home</a>
            <a href="../about.php">About Us</a>
            <a href="../products/products.php">All Products</a>
            <a href="../cart.php">Cart</a>
        </div>

        <!-- CONTACT -->
        <div class="footer-box">
            <h3>Contact</h3>
            <p>Email: support@myshop.com</p>
            <p>Phone: +92 300 1234567</p>
            <p>Location: Pakistan</p>
        </div>

    </div>

    <div class="bottom-bar">
        © 2026 MyShop | All Rights Reserved
    </div>

</div>
</body>
</html>