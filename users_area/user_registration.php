<?php  include('../includes/connect.php');
include('../functions/common_function.php');
?>

<!DOCTYPE html>
<html lang="en">
<<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Website</title>
    <!-- bootstrap CSS File -->
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <!-- font awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
    <!-- External CSS file -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="form-container">
    <h2>New User Registration</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <!-- Username -->
        <div class="form-outline mb-4">
            <label for="user_username" class="form-label">Username</label>
            <div class="position-relative">
                <input type="text" id="user_username" class="form-control" placeholder="Enter your username" name="user_username" required autocomplete="off">
                <i class='bx bxs-user'></i>
            </div>
        </div>

        <!-- Email -->
        <div class="form-outline mb-4">
            <label for="user_email" class="form-label">Email</label>
            <div class="position-relative">
                <input type="email" id="user_email" class="form-control" placeholder="Enter your email" name="user_email" required autocomplete="off">
                <i class='bx bxs-envelope'></i>
            </div>
        </div>

        <!-- Profile Image -->
        <div class="form-outline mb-4">
            <label for="user_image" class="form-label">Profile Picture</label>
            <input type="file" id="user_image" class="form-control" name="user_image" required>
        </div>

        <!-- Password -->
        <div class="form-outline mb-4">
            <label for="user_password" class="form-label">Password</label>
            <div class="position-relative">
                <input type="password" id="user_password" class="form-control" placeholder="Enter your password" name="user_password" required autocomplete="off">
                <i class='bx bxs-lock-alt'></i>
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="form-outline mb-4">
            <label for="conf_user_password" class="form-label">Confirm Password</label>
            <div class="position-relative">
                <input type="password" id="conf_user_password" class="form-control" placeholder="Confirm your password" name="conf_user_password" required autocomplete="off">
                <i class='bx bxs-lock'></i>
            </div>
        </div>

        <!-- Address -->
        <div class="form-outline mb-4">
            <label for="user_address" class="form-label">Address</label>
            <div class="position-relative">
                <input type="text" id="user_address" class="form-control" placeholder="Enter your address" name="user_address" required autocomplete="off">
                <i class='bx bxs-map'></i>
            </div>
        </div>

        <!-- Contact -->
        <div class="form-outline mb-4">
            <label for="user_contact" class="form-label">Contact Number</label>
            <div class="position-relative">
                <input type="text" id="user_contact" class="form-control" placeholder="Enter your contact number" name="user_contact" required autocomplete="off">
                <i class='bx bxs-phone'></i>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="d-grid">
            <button type="submit" class="btn btn-register" name="user_register">Register</button>
        </div>

        <!-- Login Link -->
        <p class="text-center mt-3">
            Already have an account? <a href="user_login.php" class="text-danger">Login here</a>
        </p>
    </form>
</div>

</body>
</html>


<!-- php code -->
<?php
if(isset($_POST['user_register'])){
  $user_username=$_POST['user_username'];
  $user_email=$_POST['user_email'];
  $user_password=$_POST['user_password'];
  $hash_password=password_hash($user_password,PASSWORD_DEFAULT);
  $conf_user_password=$_POST['conf_user_password'];
  $user_address=$_POST['user_address'];
  $user_contact=$_POST['user_contact'];
  $user_image=$_FILES['user_image']['name'];
  $user_image_tmp=$_FILES['user_image']['tmp_name'];
  $user_ip=getIPAddress();


  // select query
$select_query="Select * from `user_table` where username='$user_username' or user_email='$user_email'";
$result=mysqli_query($con,$select_query);
$rows_count=mysqli_num_rows($result);
if($rows_count>0){
  echo "<script>alert('Username and Email already exist already exist')</script>";
}else if($user_password!=$conf_user_password){
  echo "<script>alert('Passwords do not match')</script>";
}
else{
 // insert_query
 move_uploaded_file($user_image_tmp,"./user_images/$user_image");
 $insert_query="insert into `user_table` (username,user_email,user_password,user_image,user_ip,user_address,user_mobile) values ('$user_username','$user_email','$hash_password','$user_image','$user_ip','$user_address','$user_contact')";
 $sql_execute=mysqli_query($con,$insert_query);
}


// selecting cart items
$select_cart_items="Select * from `cart_details` where ip_address='$user_ip'";
$result_cart=mysqli_query($con,$select_cart_items);
$rows_count=mysqli_num_rows($result_cart);
if($rows_count>0){
  $_SESSION['username']=$user_username;
  echo "<script>alert('You have items in your cart')</script>";
  echo "<script>window.open('checkout.php','_self')</script>";
}else{
  echo "<script>window.open('../index.php','_self')</script>";
}
}


?>