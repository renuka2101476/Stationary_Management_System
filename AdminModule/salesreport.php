
<?php
require_once "dbconnection.php";

$reportType = $_GET['type'] ?? 'monthly';

if (!in_array($reportType, ['daily', 'monthly', 'yearly'])) {
    $reportType = 'monthly';
}

// Daily report
if ($reportType == 'daily') {

    $query = "
        SELECT
            DATE_FORMAT(OrderDate, '%Y-%m-%d') AS report_period,
            COUNT(order_id) AS total_orders,
            SUM(TotalPrice) AS total_revenue
        FROM orders
        GROUP BY DATE(OrderDate)
        ORDER BY DATE(OrderDate) DESC
    ";

// Monthly report
} elseif ($reportType == 'monthly') {

    $query = "
        SELECT
            DATE_FORMAT(OrderDate, '%Y-%m') AS report_period,
            COUNT(order_id) AS total_orders,
            SUM(TotalPrice) AS total_revenue
        FROM orders
        GROUP BY YEAR(OrderDate), MONTH(OrderDate)
        ORDER BY YEAR(OrderDate) DESC, MONTH(OrderDate) DESC
    ";

// Yearly report
} else {

    $query = "
        SELECT
            YEAR(OrderDate) AS report_period,
            COUNT(order_id) AS total_orders,
            SUM(TotalPrice) AS total_revenue
        FROM orders
        GROUP BY YEAR(OrderDate)
        ORDER BY YEAR(OrderDate) DESC
    ";
}

$result = mysqli_query($con, $query);

if (!$result) {
    die("Query Error: " . mysqli_error($con));
}

$totalOrders = 0;
$totalRevenue = 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Sales Report</title>

<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f9f9f9;
    color: #333;
    padding: 20px;
}

.container {
    max-width: 1000px;
    margin: auto;
    background: white;
    padding: 30px;
    border: 1px solid #ddd;
    border-radius: 8px;
}

h2 {
    border-bottom: 2px solid #333;
    padding-bottom: 10px;
}

.btn-group {
    margin-bottom: 20px;
    display: flex;
    gap: 10px;
    align-items: center;
}

.btn {
    padding: 9px 15px;
    text-decoration: none;
    border-radius: 4px;
    cursor: pointer;
    border: 1px solid #333;
    font-size: 14px;
}

.back {
    background: white;
    color: #333;
}

.print {
    background: #333;
    color: white;
}

select {
    padding: 9px;
    border: 1px solid #333;
    border-radius: 4px;
    font-size: 14px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th {
    text-align: left;
    background: #f2f2f2;
    padding: 12px;
    border: 1px solid #ddd;
}

td {
    padding: 12px;
    border: 1px solid #ddd;
}

tr:last-child {
    background: #f2f2f2;
    font-weight: bold;
}

.no-data {
    text-align: center;
    padding: 20px;
}

@media print {
    .btn-group {
        display: none;
    }

    body {
        background: white;
    }

    .container {
        border: none;
        width: 100%;
        max-width: 100%;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="btn-group">

        <a href="adminDashboard.php" class="btn back">
            ← Back
        </a>

        <form method="GET" id="reportForm">

            <select name="type"
                onchange="document.getElementById('reportForm').submit()">

                <option value="daily"
                    <?= $reportType == 'daily' ? 'selected' : '' ?>>
                    Daily Report
                </option>

                <option value="monthly"
                    <?= $reportType == 'monthly' ? 'selected' : '' ?>>
                    Monthly Report
                </option>

                <option value="yearly"
                    <?= $reportType == 'yearly' ? 'selected' : '' ?>>
                    Yearly Report
                </option>

            </select>

        </form>

        <button onclick="window.print()" class="btn print">
            Print Report
        </button>

    </div>

    <h2>📊 Sales Performance Report</h2>

    <h3><?= ucfirst($reportType) ?> Sales Report</h3>

    <table>

        <tr>
            <th>
                <?= $reportType == 'daily' ? 'Date' :
                    ($reportType == 'monthly' ? 'Month' : 'Year') ?>
            </th>
            <th>Total Orders</th>
            <th>Revenue</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($result)):

                $totalOrders += (int)$row['total_orders'];
                $totalRevenue += (float)$row['total_revenue'];

                if ($reportType == 'daily') {
                    $displayPeriod = date(
                        "d M Y",
                        strtotime($row['report_period'])
                    );
                } elseif ($reportType == 'monthly') {
                    $date = DateTime::createFromFormat(
                        '!Y-m',
                        $row['report_period']
                    );
                    $displayPeriod = $date
                        ? $date->format('F Y')
                        : $row['report_period'];
                } else {
                    $displayPeriod = $row['report_period'];
                }

            ?>

                <tr>
                    <td><?= htmlspecialchars((string)$displayPeriod) ?></td>

                    <td><?= (int)$row['total_orders'] ?></td>

                    <td>₹<?= number_format(
                        (float)$row['total_revenue'], 2
                    ) ?></td>
                </tr>

            <?php endwhile; ?>

            <tr>
                <th>Overall Total</th>
                <th><?= $totalOrders ?></th>
                <th>₹<?= number_format($totalRevenue, 2) ?></th>
            </tr>

        <?php else: ?>

            <tr>
                <td colspan="3" class="no-data">
                    No sales records found.
                </td>
            </tr>

        <?php endif; ?>

    </table>

</div>

</body>
</html>
