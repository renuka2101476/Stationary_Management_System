<?php
require_once "dbconnection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = mysqli_real_escape_string($con, $_POST["product_name"]);
    $price = mysqli_real_escape_string($con, $_POST["price"]);
    $stock_quantity = mysqli_real_escape_string($con, $_POST["stock_quantity"]);

    $image_name = $_FILES["image"]["name"];
    $image_tmp = $_FILES["image"]["tmp_name"];
    $image_folder = "Images/" . basename($image_name);

    if (!is_dir("Images")) {
        mkdir("Images", 0777, true);
    }

    if (move_uploaded_file($image_tmp, $image_folder)) {
        $query = "INSERT INTO products (PRODUCT_NAME, PRICE, STOCK_QUANTITY, IMAGE) 
                  VALUES ('$product_name', '$price', '$stock_quantity', '$image_name')";
        
        if (mysqli_query($con, $query)) {
            echo "<script>alert('✅ Product Added Successfully');</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
        }
    } else {
        echo "<script>alert('❌ Image Upload Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Product - Admin</title>

<style>


* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}


body {
    height: 100vh;
    display: flex;
    flex-direction: column;
    background: linear-gradient(135deg, #d3d3d3, #808080);
}


.header {
    background: black;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
}


.nav ul {
    list-style: none;
    display: flex;
    gap: 15px;
}

.nav ul li a {
    text-decoration: none;
    color: white;
    padding: 8px 15px;
    border-radius: 5px;
    transition: 0.3s;
}

.nav ul li a:hover {
    background: white;
    color: black;
}


.main {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
}


.container {
    width: 420px;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0px 8px 25px rgba(0,0,0,0.2);
    text-align: center;
    margin: 50px auto;
}


.container h2 {
    margin-bottom: 20px;
}


input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
}


input[type="file"] {
    background: #f4f4f4;
    cursor: pointer;
}

button {
    width: 100%;
    padding: 12px;
    background: black;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #333;
}



</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <p>📦 Stationery Admin Panel</p>
    <div class="nav">
        <ul>
            <li><a href="adminDashboard.php">🏠 Home</a></li>
            <li><a href="viewStock.php">📊 View Stock</a></li>
            <li><a href="adminLogin.php">🚪 Log Out</a></li>
        </ul>
    </div>
</div>

<!-- FORM -->
<div class="container">
    <h2>Add New Product</h2>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="product_name" placeholder="Product Name" required>
        <input type="number" name="price" placeholder="Price" required>
        <input type="number" name="stock_quantity" placeholder="Stock Quantity" required>
        <input type="file" name="image" required>

        <button type="submit">Add Product</button>
    </form>
</div>

</body>
</html>