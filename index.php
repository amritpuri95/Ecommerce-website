<?php
session_start();
include('includes/connect.php');
include('functions/common_function.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce Website</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<div class="container-fluid p-0">
    <nav class="navbar navbar-expand-lg navbar-light bg-info">
        <div class="container-fluid">
            <img src="./images/logo.png" class="logo">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="product_details.php">Products</a>
                        </li>
                        <?php
                        if(isset($_SESSION['username'])){
                            echo "<li class='nav-item'>
                            <a class='nav-link' href='./users_area/profile.php'>My Account</a>
                            </li>";
                        } else {
                            echo "<li class='nav-item'>
                            <a class='nav-link' href='./users_area/user_registration.php'>Register</a>
                            </li>";
                        }
                        ?>
                        <li class="nav-item">
                            <a class="nav-link" href="cart.php"><i class="fa-solid fa-cart-shopping"></i><sup><?php cart_item(); ?></sup></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Total Price: <?php total_cart_price(); ?>/-</a>
                        </li>
                    </ul>
                <form class="form-inline" method="get" action="search_product.php">
                    <input class="form-control mr-sm-2" type="search" placeholder="Search" name="search_data">
                    <button class="btn btn-outline-light" type="submit" name="search_data_product">Search</button>
                </form>
            </div>
        </div>
    </nav>

      <!-- calling cart function -->
      <?php cart(); ?>

    <!-- Welcome Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
        <ul class="navbar-nav me-auto">
            <?php if(isset($_SESSION['username'])): ?>
                <li class="nav-item"><a class="nav-link" href="#">Welcome <?php echo $_SESSION['username']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="users_area/logout.php">Logout</a></li>
            <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="#">Welcome Guest</a></li>
                <li class="nav-item"><a class="nav-link" href="users_area/user_login.php">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="bg-light text-center p-2">
        <h3>Hidden Store</h3>
        <p>Communication is at the heart of e-commerce and community</p>
    </div>

    <!-- Products + Sidebar -->
    <div class="row">
        <div class="col-md-10">
            <div class="row">
                <?php
                getproducts();
                get_unique_categories();
                get_unique_brands();
                ?>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-2 bg-secondary p-0">
            <ul class="navbar-nav text-center">
                <li class="nav-item bg-info"><a class="nav-link text-light" href="#"><h4>Delivery Brands</h4></a></li>
                <?php getbrands(); ?>
            </ul>
            <ul class="navbar-nav text-center">
                <li class="nav-item bg-info"><a class="nav-link text-light" href="#"><h4>Categories</h4></a></li>
                <?php getcategories(); ?>
            </ul>
        </div>
    </div>

    <!-- Footer -->
    <div class="bg-info text-center p-3">
        <p>All rights reserved ©- Designed by Amrit-2025</p>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
