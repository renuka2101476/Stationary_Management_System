<?php
require_once "dbconnection.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['product_id'];
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $stock = $_POST['stock_quantity'];

    
    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "Images/" . $image_name);

        $sql = "UPDATE products 
                SET PRODUCT_NAME=?, PRICE=?, STOCK_QUANTITY=?, IMAGE=? 
                WHERE PRODUCT_ID=?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("sdisi", $name, $price, $stock, $image_name, $id);

    } else {
    
        $sql = "UPDATE products 
                SET PRODUCT_NAME=?, PRICE=?, STOCK_QUANTITY=? 
                WHERE PRODUCT_ID=?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("sdii", $name, $price, $stock, $id);
    }

    if ($stmt->execute()) {
        echo "<script>alert('✅ Product Updated Successfully');</script>";
    } else {
        echo "<script>alert('❌ Update Failed');</script>";
    }
}


$result = mysqli_query($con, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Product</title>

<style>
body { background:#f4f4f4; font-family: Arial; }


  .header {
            background: black;
            height: 40px;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header p {
            font-size: 24px;
            color: white;
            margin-left: 20px;
        }
        .nav ul {
            list-style: none;
            display: flex;
        }
        .nav ul li {
            margin: 0 10px;
        }
        .nav ul li a {
            text-decoration: none;
            color: white;
            padding: 8px 15px;
            border: 1px solid white;
            transition: 0.3s;
        }
        .nav ul li a:hover, .nav ul li.active a {
            background: white;
            color: black;
        }
.container {
    width: 90%;
    margin: 40px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
    
}

h2{
    margin-left : 550px;
}

table { width: 100%; border-collapse: collapse; }

th, td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

th { background: black; color: white; }

input {
    width: 100px;
    padding: 5px;
}

button {
    padding: 6px 10px;
    background: blue;
    color: white;
    border: none;
}

button:hover { background: darkblue; }



</style>
</head>

<body>

   <div class="header">
        <p>📦 Stationery Admin Panel</p>
        <div class="nav">
            <ul>
                <li><a href="adminDashboard.php">Home</a></li>
                <li><a href="adminLogin.php" onclick="logout();">Log Out</a></li>
            </ul>
        </div>
    </div>

<div class="container">
<h2>Update Product</h2>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Image</th>
    <th>Update</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<form method="POST" enctype="multipart/form-data">

    <td><?php echo $row['PRODUCT_ID']; ?></td>

    <td>
        <input type="text" name="product_name" value="<?php echo $row['PRODUCT_NAME']; ?>">
    </td>

    <td>
        <input type="number" name="price" value="<?php echo $row['PRICE']; ?>">
    </td>

    <td>
        <input type="number" name="stock_quantity" value="<?php echo $row['STOCK_QUANTITY']; ?>">
    </td>

    <td>
        <input type="file" name="image">
    </td>

    <td>
        <input type="hidden" name="product_id" value="<?php echo $row['PRODUCT_ID']; ?>">
        <button type="submit">Update</button>
    </td>

</form>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>