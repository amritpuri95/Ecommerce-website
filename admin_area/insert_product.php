<?php
include('../includes/connect.php');

if(isset($_POST['insert_product'])){
    $product_title = trim($_POST['product_title']);
    $product_description = trim($_POST['product_description']);
    $product_keywords = trim($_POST['product_keywords']);
    $product_category = intval($_POST['product_category']);
    $product_brand = intval($_POST['product_brand']);
    $product_price = floatval($_POST['product_price']);
    $product_status = 'true';
 
    // Accessing image
    $product_image = $_FILES['product_image']['name'];
    $tmp_image = $_FILES['product_image']['tmp_name'];
    $upload_directory = "./product_images/";

    // Validate required fields
    if(empty($product_title) || empty($product_description) || empty($product_keywords) || 
       empty($product_category) || empty($product_brand) || empty($product_price) || empty($product_image)) {
        echo "<script>alert('Please fill all the available fields');</script>";
        exit();
    }

    // Validate image file type (allow jpg, jpeg, png)
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
    $image_type = mime_content_type($tmp_image);

    if (!in_array($image_type, $allowed_types)) {
        echo "<script>alert('Invalid image format. Please upload JPG or PNG.');</script>";
        exit();
    }

    // Unique image name to avoid overwriting
    $image_extension = pathinfo($product_image, PATHINFO_EXTENSION);
    $new_image_name = uniqid('product_', true) . "." . $image_extension;
    $target_directory = $upload_directory . $new_image_name;

    if (move_uploaded_file($tmp_image, $target_directory)) {
        // Use Prepared Statement to prevent SQL Injection
        $query = "INSERT INTO products (product_title, product_description, product_keywords, category_id, brand_id, product_image, product_price, date, status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?)";
        
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, "sssddsds", $product_title, $product_description, $product_keywords, $product_category, $product_brand, $new_image_name, $product_price, $product_status);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Successfully inserted the product');</script>";
        } else {
            echo "<script>alert('Error inserting product: " . mysqli_error($con) . "');</script>";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Error uploading image. Please try again.');</script>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Product - Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../style.css">
</head>
<body class="bg-light">

    <div class="container mt-4">
        <div class="card shadow p-4">
            <h2 class="text-center text-info"><i class="fas fa-plus-circle"></i> Insert Product</h2>
            
            <form action="" method="post" enctype="multipart/form-data">

                <!-- Product Title -->
                <div class="form-group">
                    <label for="product_title">Product Title</label>
                    <input type="text" name="product_title" id="product_title" class="form-control" placeholder="Enter Product Title" autocomplete="off" required>
                </div>

                <!-- Product Description -->
                <div class="form-group">
                    <label for="product_description">Product Description</label>
                    <textarea name="product_description" id="product_description" class="form-control" placeholder="Enter Product Description" autocomplete="off" required></textarea>
                </div>

                <!-- Product Keywords -->
                <div class="form-group">
                    <label for="product_keywords">Product Keywords</label>
                    <input type="text" name="product_keywords" id="product_keywords" class="form-control" placeholder="Enter Product Keywords" autocomplete="off" required>
                </div>

                <!-- Category Selection -->
                <div class="form-group">
                    <label for="product_category">Category</label>
                    <select name="product_category" id="product_category" class="form-control" required>
                        <option value="" disabled selected>Select a Category</option>
                        <?php
                        $select_query = "SELECT * FROM categories";
                        $result_query = mysqli_query($con, $select_query);
                        while ($row = mysqli_fetch_array($result_query)) {
                            $category_title = $row['category_title'];
                            $category_id = $row['category_id'];
                            echo "<option value='$category_id'>$category_title</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Brand Selection -->
                <div class="form-group">
                    <label for="product_brand">Brand</label>
                    <select name="product_brand" id="product_brand" class="form-control" required>
                        <option value="" disabled selected>Select a Brand</option>
                        <?php
                        $select_query = "SELECT * FROM brands";
                        $result_query = mysqli_query($con, $select_query);
                        while ($row = mysqli_fetch_array($result_query)) {
                            $brand_title = $row['brand_title'];
                            $brand_id = $row['brand_id'];
                            echo "<option value='$brand_id'>$brand_title</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Product Image -->
                <div class="form-group">
                    <label for="product_image">Product Image</label>
                    <input type="file" name="product_image" id="product_image" class="form-control-file" required>
                </div>

                <!-- Product Price -->
                <div class="form-group">
                    <label for="product_price">Product Price (Rs)</label>
                    <input type="number" name="product_price" id="product_price" class="form-control" placeholder="Enter Product Price" autocomplete="off" required>
                </div>

                <!-- Submit Button -->
                <div class="text-center">
                    <button type="submit" name="insert_product" class="btn btn-info px-4">
                        <i class="fas fa-upload"></i> Insert Product
                    </button>
                </div>

            </form>
        </div>
    </div>

</body>
</html>
