<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products</title>

    <style>
    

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

  body {
        font-family: Arial, sans-serif;
        background: #f5f7fa;
        height: 100%;
        }

    .card {
        width: 260px;
        height: 400px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-8px);
    }

    .card img {
        width: 260px;
        height: 180px;
        object-fit: cover;
    }

    .card-body {
        padding: 15px;
    }

    .card-title {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 8px;
        color: #333;
    }

    .card-desc {
        font-size: 14px;
        color: #666;
        margin-bottom: 15px;
    }

    .card-btn {
        display: inline-block;
        padding: 8px 15px;
        background: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-size: 14px;
        transition: 0.3s;
    }

    .card-btn:hover {
        background: #0056b3;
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

<?php include("./auth/auth.php"); ?>

                                   <!-- Header -->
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

<div id='mainDiv' style="min-height:600px;margin-Top: 20px;margin-Bottom:30px;padding:0 40px; display: grid; grid-template-columns: repeat(4, 1fr); gap:20px; width:100%;">
</div>      






<!-- Footer -->
<div style="width: 100%;">
<?php include("./footer.php"); ?>
</div>


<script src="./index.js"></script>
</body>
      
</html>