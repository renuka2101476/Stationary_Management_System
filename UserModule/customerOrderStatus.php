<?php
session_start();
require_once "dbconnection.php";


if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];


$sqlUser = "SELECT id FROM userinfo WHERE username = ?";
$stmtUser = $con->prepare($sqlUser);
$stmtUser->bind_param("s", $username);
$stmtUser->execute();
$resUser = $stmtUser->get_result();

if ($resUser->num_rows == 0) {
    die("User not found");
}

$userData = $resUser->fetch_assoc();
$uid = $userData['id'];


$query = "SELECT 
            order_id,
            productName,
            Quantity,
            TotalPrice,
            OrderDate,
            OrderStatus
          FROM orders 
          WHERE user_id = ? 
          ORDER BY OrderDate DESC";

$stmt = $con->prepare($query);
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | Stationery Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --accent: #ffde59; --dark: #1a1a1a; }
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Times New Roman", Times, serif; }
        
        body { 
            background: #f8f9fa; 
            color: #2d3436;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

       
        .header { 
            background: black; 
            padding: 0 5%; 
            height: 80px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            position: sticky; 
            top: 0; 
            z-index: 1000; 
        }
        .header .logo { 
            color: white; 
            font-size: 26px; 
            font-weight: bold; 
        }
        .header .logo span { color: var(--accent); }

        .nav-links { list-style: none; display: flex; gap: 20px; }
        .nav-links a { 
            color: white; 
            text-decoration: none; 
            font-size: 18px; 
            padding: 8px 15px;
            transition: 0.3s;
        }
        .nav-links a:hover { color: var(--accent); }
        .nav-links .active a { background: var(--accent); color: black; border-radius: 5px; }

        
        .main-container {
            flex: 1;
            padding: 40px 5%;
        }

        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .page-header h2 {
            font-size: 32px;
            color: var(--dark);
            display: inline-block;
            border-bottom: 3px solid var(--accent);
            padding-bottom: 10px;
            font-family: 'Poppins', sans-serif;
        }

        
        .table-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 18px;
            background: #fdfdfd;
            color: #636e72;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid #eee;
        }

        td {
            padding: 20px 18px;
            border-bottom: 1px solid #f1f2f6;
            font-size: 15px;
            vertical-align: middle;
        }

        .prod-name { font-weight: 600; color: var(--dark); }

        
        .badge {
            padding: 6px 15px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            text-transform: uppercase;
            display: inline-block;
        }
        .pending { background: #fff4d1; color: #856404; }
        .delivered { background: #d4edda; color: #155724; }
        .shipped { background: #d1ecf1; color: #0c5460; }
        .cancelled { background: #f8d7da; color: #721c24; }

       
        .btn-view {
            text-decoration: none;
            background: var(--dark);
            color: white;
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s;
            display: inline-block;
            font-family: 'Poppins', sans-serif;
        }
        .btn-view:hover {
            background: var(--accent);
            color: black;
        }

        .no-orders {
            text-align: center;
            padding: 60px;
        }
        .no-orders p { font-size: 18px; color: #b2bec3; margin-bottom: 20px; }

        .footer {
            text-align: center;
            padding: 25px 0;
            color: #b2bec3;
            font-size: 13px;
        }

        tr:hover td { background: #fffcf0; }
    </style>
</head>
<body>

<nav class="header">
    <div class="logo">🖋️ <span>Stationery</span>Store</div>
    <ul class="nav-links">
        <li><a href="Dashboard.php">Home</a></li>
        <li class="active"><a href="#">Orders</a></li>
        <li><a href="userSettings.php">Settings</a></li>
        <li><a href="contactUs.php">Contact</a></li>
    </ul>
</nav>

<div class="main-container">
    <div class="page-header">
        <h2>My Order History</h2>
    </div>

    <div class="table-card">
        <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Date</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td style="color: #636e72;"><?php echo $row['order_id']; ?></td>
                            <td class="prod-name"><?php echo htmlspecialchars($row['productName']); ?></td>
                            <td><?php echo $row['Quantity']; ?></td>
                            <td>
                                <?php 
                                echo (!empty($row['OrderDate'])) ? date("d M Y", strtotime($row['OrderDate'])) : "N/A";
                                ?>
                            </td>
                            <td style="font-weight: 600;">₹<?php echo number_format($row['TotalPrice'], 2); ?></td>
                            <td>
                                <?php 
                                $status = strtolower($row['OrderStatus'] ?? 'pending');
                                $class = "pending";
                                if ($status == "delivered") $class = "delivered";
                                elseif ($status == "shipped") $class = "shipped";
                                elseif ($status == "cancelled") $class = "cancelled";
                                ?>
                                <span class="badge <?php echo $class; ?>">
                                    <?php echo ucfirst($row['OrderStatus'] ?? 'Pending'); ?>
                                </span>
                            </td>
                            <td>
                                <a href="reciept.php?order_id=<?php echo $row['order_id']; ?>" class="btn-view">
                                    View Bill
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-orders">
                <p>📦 Looks like you haven't ordered anything yet.</p>
                <a href="shopping.php" class="btn-view">Browse Products</a>
            </div>
        <?php endif; ?>
    </div>
</div>



</body>
</html>