<?php
include('includes/connect.php');
include('functions/common_function.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce Website - Cart Details</title>
    <!-- bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <!-- font awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
    <!-- External CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container-fluid p-0">

        <?php cart(); ?>

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
            <ul class="navbar-nav me-auto">
                <?php if(!isset($_SESSION['username'])): ?>
                    <li class="nav-item"><a class="nav-link" href="#">Welcome Guest</a></li>
                    <li class="nav-item"><a class="nav-link" href="./users_area/user_login.php">Login</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="#">Welcome <?php echo $_SESSION['username']; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="./users_area/logout.php">Logout</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <!-- Header -->
        <div class="bg-light text-center p-3">
            <h3>Hidden Store</h3>
            <p>Communication is at the heart of e-commerce and community</p>
        </div>

        <!-- Cart Details -->
        <div class="container">
            <div class="row">
                <form action="" method="post">
                    <?php
                    global $con;
                    $get_ip_add = getIPAddress(); 
                    $total_price = 0;

                    $cart_query = "
                        SELECT c.product_id, p.product_price, p.product_title, p.product_image, c.quantity
                        FROM cart_details c
                        JOIN products p ON c.product_id = p.product_id
                        WHERE c.ip_address = '$get_ip_add'
                    ";
                    $result = mysqli_query($con, $cart_query);
                    $result_count = mysqli_num_rows($result);

                    if ($result_count > 0):
                    ?>
                        <table class="table table-bordered text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>Product Title</th>
                                    <th>Product Image</th>
                                    <th>Quantity</th>
                                    <th>Total Price</th>
                                    <th>Remove</th>
                                    <th colspan="2">Operations</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_array($result)):
                                    $product_id = $row['product_id'];
                                    $price_table = $row['product_price'];
                                    $product_title = $row['product_title'];
                                    $product_image = $row['product_image'];
                                    $quantity = $row['quantity'];
                                    $total_price += $price_table * $quantity;
                                ?>
                                <tr>
                                    <td><?php echo $product_title; ?></td>
                                    <td><img src="./admin_area/product_images/<?php echo $product_image; ?>" class="cart_img" alt=""></td>
                                    <td><input type="number" name="qty[<?php echo $product_id; ?>]" value="<?php echo $quantity; ?>" class="form-control w-50 mx-auto"></td>
                                    <td><?php echo $price_table * $quantity; ?>/-</td>
                                    <td><input type="checkbox" name="remove[]" value="<?php echo $product_id; ?>"></td>
                                    <td>
                                        <input type="submit" name="update_cart" value="Update Cart" class="btn btn-info btn-sm">
                                        <input type="submit" name="remove_cart" value="Remove Item" class="btn btn-danger btn-sm">
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>

                        <!-- Cart Summary & Actions -->
                        <div class="d-flex justify-content-between align-items-center mb-5">
                            <h4 class="px-3">Subtotal: <strong class="text-info"><?php echo $total_price; ?>/-</strong></h4>
                            <div>
                                <a href="index.php" class="btn btn-outline-info">Continue Shopping</a>
                                <a href="./users_area/checkout.php" class="btn btn-success">Checkout</a>
                            </div>
                        </div>

                    <?php else: ?>
                        <h2 class="text-center text-danger my-5">Cart is empty</h2>
                        <div class="text-center">
                            <a href="index.php" class="btn btn-outline-info">Continue Shopping</a>
                        </div>
                    <?php endif; ?>
                </form>

                <!-- Update Cart Logic -->
                <?php
                if (isset($_POST['update_cart'])) {
                    foreach ($_POST['qty'] as $product_id => $quantity) {
                        $quantity = intval($quantity);
                        $update_cart = "UPDATE `cart_details` SET quantity=$quantity WHERE ip_address='$get_ip_add' AND product_id=$product_id";
                        mysqli_query($con, $update_cart);
                    }
                    echo "<script>window.open('cart.php','_self')</script>";
                }

                // Remove Cart Logic
                if (isset($_POST['remove_cart'])) {
                    if (!empty($_POST['remove'])) {
                        foreach ($_POST['remove'] as $product_id) {
                            $delete_cart = "DELETE FROM `cart_details` WHERE ip_address='$get_ip_add' AND product_id=$product_id";
                            mysqli_query($con, $delete_cart);
                        }
                    }
                    echo "<script>window.open('cart.php','_self')</script>";
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="bg-info text-center p-3 mt-5">
        <p>All rights Reserved</p>
    </div>

    <!-- Bootstrap JS -->
    <script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
