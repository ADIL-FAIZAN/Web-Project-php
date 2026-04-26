<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ecommerce</title>

    <!-- Font Awesome (icons ke liye) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #007bff;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 20px;
            font-weight: bold;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 20px;
            margin: 0;
            align-items: center;
        }

        .nav-links li {
            display: inline;
        }

        .nav-links a {
            text-decoration: none;
            color: white;
            font-size: 16px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: yellow;
        }

        /* 🛒 Cart Icon */
        .cart-icon {
            position: relative;
            font-size: 20px;
            color: white;
            cursor: pointer;
        }

        .cart-icon span {
            position: absolute;
            top: -8px;
            right: -10px;
            background: red;
            color: white;
            font-size: 12px;
            padding: 2px 6px;
            border-radius: 50%;
        }

    </style>

</head>
<body>

<div class="navbar">
    <div class="logo">MyShop</div>

    <ul class="nav-links">
        <li><a href="home.php">Home</a></li>
        <li><a href="aboutUs.php">About Us</a></li>
        <li><a href="products.php">All Products</a></li>

        <!-- 🛒 Cart Icon -->
        <li>
            <a href="cart.php" class="cart-icon">
                <i class="fa-solid fa-cart-shopping"></i>
                <span id='cart-count'>0</span>
            </a>
        </li>

    </ul>
</div>

<script src="./header.js"></script>
</body>      
</html>