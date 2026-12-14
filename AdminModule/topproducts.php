<?php
require_once "dbconnection.php";
$query = "SELECT productName, SUM(Quantity) as sold FROM orders GROUP BY productName ORDER BY sold DESC LIMIT 10";
$result = mysqli_query($con, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; background: #f9f9f9; padding: 20px; }
        .container { max-width: 850px; margin: auto; background: white; padding: 30px; border: 1px solid #ddd; }
        .btn-box { margin-bottom: 20px; display: flex; justify-content: space-between; }
        .btn { padding: 8px 15px; text-decoration: none; border: 1px solid #333; border-radius: 4px; color: #333; }
        .print { background: #333; color: white; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        @media print { .btn-box { display: none; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="btn-box">
            <a href="adminDashboard.php" class="btn">← Back to Admin</a>
            <button onclick="window.print()" class="btn print">Print Report</button>
        </div>
        <h2>🔥 Best Selling Items</h2>
        <table>
            <tr><th>Rank</th><th>Product Name</th><th>Units Sold</th></tr>
            <?php $i=1; while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td>#<?php echo $i++; ?></td>
                <td style="text-align:left;"><?php echo $row['productName']; ?></td>
                <td><?php echo $row['sold']; ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>