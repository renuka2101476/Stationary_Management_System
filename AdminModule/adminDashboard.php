<?php
require_once "dbconnection.php";

$productQuery = "SELECT COUNT(*) AS total_products FROM products";
$productResult = mysqli_query($con, $productQuery);
$productData = mysqli_fetch_assoc($productResult);
$totalProducts = $productData['total_products'] ?? 0;

$orderQuery = "SELECT COUNT(*) AS total_orders FROM orders";
$orderResult = mysqli_query($con, $orderQuery);
$orderData = mysqli_fetch_assoc($orderResult);
$totalOrders = $orderData['total_orders'] ?? 0;

$revenueQuery = "SELECT SUM(TOTALPRICE) AS total_revenue FROM orders";
$revenueResult = mysqli_query($con, $revenueQuery);
$revenueData = mysqli_fetch_assoc($revenueResult);
$totalRevenue = $revenueData['total_revenue'] ?? 0;

$lowStockQuery = "SELECT COUNT(*) AS low_stock FROM products WHERE STOCK_QUANTITY < 10";
$lowStockResult = mysqli_query($con, $lowStockQuery);
$lowStockData = mysqli_fetch_assoc($lowStockResult);
$lowStock = $lowStockData['low_stock'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: url('Images/background3.jpg') no-repeat center center/cover;
    height: 100vh;
    display: flex;
    color: white;
}

.light {
    background: white;
    color: black;
}

.sidebar {
    width: 250px;
    background: rgba(0,0,0,0.85);
    padding: 20px;
    height: 100vh;
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
}

.sidebar ul {
    list-style: none;
}

.sidebar ul li {
    margin: 15px 0;
    position: relative;
}

.sidebar ul li a {
    text-decoration: none;
    color: white;
    padding: 10px;
    display: block;
    border-radius: 5px;
    transition: 0.3s;
}

.sidebar ul li a:hover {
    background: white;
    color: black;
}

/* 🔽 DROPDOWN STYLE */
.dropdown .submenu {
    display: none;
    list-style: none;
    margin-top: 5px;
    padding-left: 10px;
}

.dropdown .submenu li {
    margin: 8px 0;
}

.dropdown .submenu li a {
    font-size: 14px;
    padding: 8px;
    background: rgba(255,255,255,0.1);
}

/* Show dropdown on hover */
.dropdown:hover .submenu {
    display: block;
}

.main {
    flex: 1;
    padding: 20px;
    background: rgba(0,0,0,0.6);
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.stat-box {
    background: rgba(255,255,255,0.1);
    padding: 15px;
    border-radius: 10px;
    text-align: center;
}

.stat-box h3 {
    font-size: 24px;
    margin-bottom: 5px;
}

button {
    padding: 8px 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>📦 Admin</h2>
    <ul>
        <li><a href="#">🏠 Dashboard</a></li>
        <li><a href="addStock.php">➕ Add Product</a></li>
        <li><a href="viewStock.php">📊 View Stock</a></li>
        <li><a href="updateStock.php">✏️ Update Stock</a></li>
        <li><a href="orderHistory.php">📦 Orders</a></li>
        <li><a href="paymentHistory.php">💳 PaymentsDetails</a></li>

        
        <li class="dropdown">
            <a href="#">🧾 Reports ▼</a>
            <ul class="submenu">
                <li><a href="salesreport.php">📅 Sales Report</a></li>
                <li><a href="stockreport.php">📦 Stock Report</a></li>
                <li><a href="topproducts.php">🔥 Top Products</a></li>
                <li><a href="paymentreport.php">💳 Payment Report</a></li>
            </ul>
        </li>

        <li><a href="adminLogin.php">🚪 Logout</a></li>
    </ul>
</div>

<div class="main">

    <div class="header">
        <h2>Welcome Admin 👋</h2>
        <button onclick="toggleMode()">🌙</button>
    </div>

    <div class="stats">

        <div class="stat-box">
            <h3><?php echo $totalProducts; ?></h3>
            <p>Total Products</p>
        </div>

        <div class="stat-box">
            <h3><?php echo $totalOrders; ?></h3>
            <p>Total Orders</p>
        </div>

        <div class="stat-box">
            <h3>₹<?php echo number_format($totalRevenue, 2); ?></h3>
            <p>Total Revenue</p>
        </div>

        <div class="stat-box">
            <h3><?php echo $lowStock; ?></h3>
            <p>Low Stock</p>
        </div>

    </div>

</div>

<script>
function toggleMode() {
    document.body.classList.toggle("light");
}
</script>

</body>
</html>