<?php
require_once "dbconnection.php";


$totalRevenue = mysqli_fetch_assoc(mysqli_query($con, "SELECT SUM(TotalPrice) as total FROM orders"))['total'];
$totalOrders  = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM orders"))['count'];
$totalUsers   = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM userinfo"))['count'];


$dateLabels = [];
$dateValues = [];
$dateQuery = "SELECT DATE(OrderDate) as day, SUM(TotalPrice) as total FROM orders GROUP BY day ORDER BY day ASC LIMIT 7";
$dateResult = mysqli_query($con, $dateQuery);
while($row = mysqli_fetch_assoc($dateResult)) {
    $dateLabels[] = $row['day'];
    $dateValues[] = $row['total'];
}


$payLabels = [];
$payCounts = [];
$paymentResult = mysqli_query($con, "SELECT PAYMENT_METHOD, COUNT(*) as total FROM processpayment GROUP BY PAYMENT_METHOD");
while($row = mysqli_fetch_assoc($paymentResult)) {
    $payLabels[] = $row['PAYMENT_METHOD'];
    $payCounts[] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Intelligence | Stationery Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --accent: #ffde59;
            --bg: #0f0f0f;
            --card: #1a1a1a;
        }

        body { 
            font-family: 'Poppins', sans-serif; 
            background: var(--bg); 
            color: #fff; 
            margin: 0;
            padding-bottom: 50px;
        }

        .header {
            padding: 20px 50px;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .container { width: 90%; margin: 30px auto; }

        /* GRID FOR TILES */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--card);
            padding: 25px;
            border-radius: 15px;
            border-left: 5px solid var(--accent);
            transition: 0.3s;
        }

        .stat-card:hover { transform: translateY(-5px); background: #222; }
        .stat-card h3 { font-size: 13px; text-transform: uppercase; color: #888; margin: 0; }
        .stat-card p { font-size: 28px; font-weight: 600; margin: 10px 0 0 0; }

        /* CHART SECTION */
        .chart-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-container {
            background: var(--card);
            padding: 20px;
            border-radius: 15px;
        }

        /* TABLES */
        .report-section {
            background: var(--card);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; color: var(--accent); padding: 15px; border-bottom: 2px solid #333; }
        td { padding: 15px; border-bottom: 1px solid #333; color: #ccc; }

        .progress-bar {
            height: 8px;
            background: #333;
            border-radius: 10px;
            overflow: hidden;
            width: 100px;
            display: inline-block;
        }

        .progress-fill { height: 100%; background: var(--accent); }
        .low-stock { background: #ff4d4d; }

        .btn-print {
            background: var(--accent);
            color: #000;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            float: right;
        }

        @media print {
            .btn-print, .header { display: none; }
            body { background: white; color: black; }
            .chart-container, .report-section { border: 1px solid #ddd; }
        }
    </style>
</head>
<body>

<div class="header">
    <h2 style="margin:0;">📊 Admin <span style="color:var(--accent);">Intelligence</span></h2>
    <button class="btn-print" onclick="window.print()">Download Report PDF</button>
</div>

<div class="container">
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Revenue</h3>
            <p>₹<?php echo number_format($totalRevenue, 2); ?></p>
        </div>
        <div class="stat-card">
            <h3>Orders Processed</h3>
            <p><?php echo $totalOrders; ?></p>
        </div>
        <div class="stat-card">
            <h3>Registered Users</h3>
            <p><?php echo $totalUsers; ?></p>
        </div>
    </div>

    <div class="chart-row">
        <div class="chart-container">
            <h3 style="margin-top:0;">📈 Sales Performance (7 Days)</h3>
            <canvas id="salesChart"></canvas>
        </div>
        <div class="chart-container">
            <h3 style="margin-top:0;">💳 Payment Methods</h3>
            <canvas id="paymentChart"></canvas>
        </div>
    </div>

    <div class="report-section">
        <h3 style="margin:0;">📦 Inventory Intelligence</h3>
        <table>
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Availability</th>
                    <th>Stock Level</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $stockResult = mysqli_query($con, "SELECT PRODUCT_NAME, STOCK_QUANTITY FROM products ORDER BY STOCK_QUANTITY ASC LIMIT 10");
                while($row = mysqli_fetch_assoc($stockResult)) { 
                    $percent = min(($row['STOCK_QUANTITY'] / 50) * 100, 100); // Assuming 50 is max
                    $colorClass = ($row['STOCK_QUANTITY'] <= 5) ? 'low-stock' : '';
                ?>
                <tr>
                    <td><?php echo $row['PRODUCT_NAME']; ?></td>
                    <td><?php echo $row['STOCK_QUANTITY']; ?> units</td>
                    <td>
                        <div class="progress-bar">
                            <div class="progress-fill <?php echo $colorClass; ?>" style="width: <?php echo $percent; ?>%"></div>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<script>

const ctxSales = document.getElementById('salesChart').getContext('2d');
new Chart(ctxSales, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($dateLabels); ?>,
        datasets: [{
            label: 'Daily Sales (₹)',
            data: <?php echo json_encode($dateValues); ?>,
            borderColor: '#ffde59',
            backgroundColor: 'rgba(255, 222, 89, 0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: { plugins: { legend: { display: false } } }
});


const ctxPay = document.getElementById('paymentChart').getContext('2d');
new Chart(ctxPay, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($payLabels); ?>,
        datasets: [{
            data: <?php echo json_encode($payCounts); ?>,
            backgroundColor: ['#ffde59', '#ffffff', '#444', '#888'],
            borderWidth: 0
        }]
    }
});
</script>

</body>
</html>