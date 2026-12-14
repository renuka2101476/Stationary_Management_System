<?php
require_once "dbconnection.php";
$result = mysqli_query($con, "SELECT PRODUCT_NAME, STOCK_QUANTITY FROM products ORDER BY STOCK_QUANTITY ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Stock Report</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f9f9f9; padding: 20px; }
        .h2{text-align:center;}
        .container { max-width: 850px; margin: auto; background: white; padding: 30px; border: 1px solid #ddd; }
        .btn-box { margin-bottom: 20px; display: flex; justify-content: space-between; }
        .btn { padding: 8px 18px; text-decoration: none; border-radius: 4px; border: 1px solid #333; cursor: pointer; }
        .btn-back { background: white; color: #333; }
        .btn-print { background: #333; color: white; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border: 1px solid #ddd; }
        .low { background: #fff5f5; color: #c0392b; font-weight: bold; }
        @media print { .btn-box { display: none; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="btn-box">
            <a href="adminDashboard.php" class="btn btn-back">← Back to Admin</a>
            <button onclick="window.print()" class="btn btn-print">Print Stock List</button>
        </div>
        <h2>📦 Current Stocks Levels</h2>
        <table>
            <tr><th>Product</th><th>Quantity</th><th>Status</th></tr>
            <?php while($row = mysqli_fetch_assoc($result)) { 
                $low = ($row['STOCK_QUANTITY'] <= 5); ?>
            <tr class="<?php echo $low ? 'low' : ''; ?>">
                <td><?php echo $row['PRODUCT_NAME']; ?></td>
                <td><?php echo $row['STOCK_QUANTITY']; ?></td>
                <td><?php echo $low ? "Low Stock" : "Available"; ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>