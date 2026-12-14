<?php
require_once "dbconnection.php";


$query = "SELECT PAYMENT_METHOD, 
                 COUNT(*) as count, 
                 SUM(TOTAL_AMOUNT) as total 
          FROM processpayment
          WHERE STATUS = 'completed'
          GROUP BY PAYMENT_METHOD";

$result = mysqli_query($con, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Analysis Report</title>
    <style>
       
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f9f9f9; color: #333; padding: 20px; }
        .container { max-width: 850px; margin: auto; background: white; padding: 30px; border: 1px solid #ddd; border-radius: 4px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        
        .btn-box { margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
        .btn { padding: 8px 18px; text-decoration: none; border: 1px solid #333; border-radius: 4px; color: #333; font-size: 14px; transition: 0.2s; cursor: pointer; }
        .btn-back:hover { background: #eee; }
        .btn-print { background: #333; color: white; }
        .btn-print:hover { background: #000; }

        h2 { margin-top: 0; border-bottom: 2px solid #f2f2f2; padding-bottom: 10px; font-weight: 600; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #f8f9fa; color: #555; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; }
        th, td { padding: 14px; border: 1px solid #eee; text-align: left; }
        tr:hover { background: #fafafa; }
        
        .total-row { font-weight: bold; background: #fdfdfd; }

        
        @media print { 
            .btn-box { display: none; } 
            body { background: white; padding: 0; }
            .container { border: none; width: 100%; max-width: 100%; box-shadow: none; }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="btn-box">
            <a href="adminDashboard.php" class="btn btn-back">← Back to Dashboard</a>
            <button onclick="window.print()" class="btn btn-print">🖨️ Print Summary</button>
        </div>

        <h2>💳 Payment Method Analysis</h2>
        <p style="color: #777; font-size: 14px; margin-bottom: 20px;">
           

        <table>
            <thead>
                <tr>
                    <th>Payment Method</th>
                    <th>Number of Transactions</th>
                    <th>Total Revenue Volume</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $grandTotal = 0;
                $grandCount = 0;
                
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) { 
                        $grandTotal += $row['total'];
                        $grandCount += $row['count'];
                ?>
                <tr>
                    <td><strong><?php echo strtoupper(htmlspecialchars($row['PAYMENT_METHOD'])); ?></strong></td>
                    <td><?php echo $row['count']; ?></td>
                    <td>₹<?php echo number_format($row['total'], 2); ?></td>
                </tr>
                <?php 
                    } 
                } else {
                    echo "<tr><td colspan='3' style='text-align:center;'>No payment data found.</td></tr>";
                }
                ?>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td>GRAND TOTAL</td>
                    <td><?php echo $grandCount; ?></td>
                    <td>₹<?php echo number_format($grandTotal, 2); ?></td>
                </tr>
            </tfoot>
        </table>
        
        </p>
         Report generated on: <?php echo date("d M Y, h:i A"); ?>
    </div>

</body>
</html>