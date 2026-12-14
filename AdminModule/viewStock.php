<?php
require_once "dbconnection.php";


$query = "SELECT PRODUCT_ID, PRODUCT_NAME, PRICE, STOCK_QUANTITY FROM products ORDER BY PRODUCT_ID DESC";
$result = mysqli_query($con, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($con));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Stock Management - Admin</title>

<style>
* { margin: 0; padding: 0; font-family: Arial, sans-serif; }

body { 
    background: linear-gradient(rgba(255,255,255,0.4), rgba(0,0,0,0.6)); 
    min-height: 100vh; 
    color: black; 
}

/* HEADER */
.header { 
    background: black; 
    padding: 15px 20px; 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    color:white; 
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
    transition: 0.3s ease-in-out; 
}

.nav ul li a:hover, 
.nav ul li.active a { 
    background: white; 
    color: black; 
}

/* CONTAINER */
.container { 
    width: 95%; 
    margin: 20px auto; 
    background: white; 
    padding: 20px; 
    border-radius: 10px; 
    box-shadow: 0px 0px 10px #aaa; 
}

/* TITLE */
h2 { 
    text-align: center; 
    margin-bottom: 20px; 
}

/* TABLE */
table { 
    width: 100%; 
    border-collapse: collapse; 
}

th, td { 
    padding: 12px; 
    text-align: center; 
    border-bottom: 1px solid #ddd; 
}

th { 
    background-color: black; 
    color: white; 
}

/* STOCK STATUS */
.stock { 
    padding: 5px 10px; 
    border-radius: 5px; 
    font-weight: bold; 
    color: white; 
}

.stock.high { background: green; }
.stock.medium { background: orange; }
.stock.low { background: red; }

</style>
</head>

<body>

<div class="header">
    <p>📦 Stationery Admin Panel</p>
    <div class="nav">
        <ul>
            <li><a href="adminDashboard.php">🏠 Home</a></li>
          
            <li><a href="homepage.html">🚪 Log Out</a></li>
        </ul>
    </div>
</div>

<div class="container">
    <h2>📊 Product Stock</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Price (Rs.)</th>
            <th>Stock Quantity</th>
            <th>Status</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { 
        
            $stock = $row['STOCK_QUANTITY'];

            // STOCK STATUS LOGIC
            if ($stock > 20) {
                $status = "In Stock";
                $class = "high";
            } elseif ($stock > 10) {
                $status = "Limited";
                $class = "medium";
            } else {
                $status = "Low";
                $class = "low";
            }
        ?>

        <tr>
            <td><?php echo $row['PRODUCT_ID']; ?></td>
            <td><?php echo htmlspecialchars($row['PRODUCT_NAME']); ?></td>
            <td>₹<?php echo number_format($row['PRICE'],2); ?></td>
            <td><?php echo $stock; ?></td>
            <td><span class="stock <?php echo $class; ?>"><?php echo $status; ?></span></td>
        </tr>

        <?php } ?>

    </table>
</div>

</body>
</html>