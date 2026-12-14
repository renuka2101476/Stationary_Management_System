<?php
session_start();
require_once "dbconnection.php";


if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}


if (!isset($_GET['order_id'])) {
    die("Invalid Order ID");
}

$order_id = $_GET['order_id'];


$query = "SELECT 
            o.order_id,
            u.username,
            o.productName,
            o.Quantity,
            o.Phone_No,
            o.Address,
            o.TotalPrice,
            o.OrderDate,
            o.OrderStatus,
            o.PaymentStatus
          FROM orders o
          JOIN userinfo u ON o.user_id = u.id
          WHERE o.order_id = ?";

$stmt = $con->prepare($query);
$stmt->bind_param("i", $order_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Receipt not found");
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Receipt</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f4f4f4;
    padding:30px;
}

.container{
    max-width:700px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0px 0px 10px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:25px;
    color:black;
}

.receipt-box{
    border:2px dashed black;
    padding:20px;
}

.row{
    margin-bottom:15px;
}

.label{
    font-weight:bold;
    color:#333;
}

.status{
    padding:5px 10px;
    border-radius:5px;
    color:white;
    font-size:14px;
}

.pending{
    background:orange;
}

.completed{
    background:green;
}

.cancelled{
    background:red;
}

.placed{
    background:#3498db;
}

.btns{
    margin-top:25px;
    text-align:center;
}

.btn{
    text-decoration:none;
    background:black;
    color:white;
    padding:10px 18px;
    border-radius:5px;
    margin:5px;
    display:inline-block;
}

.btn:hover{
    opacity:0.8;
}

</style>
</head>

<body>

<div class="container">

    <h2>🧾 Order Receipt</h2>

    <div class="receipt-box">

        

        <div class="row">
            <span class="label">Customer Name:</span>
            <?php echo htmlspecialchars($row['username']); ?>
        </div>

        <div class="row">
            <span class="label">Product Name:</span>
            <?php echo htmlspecialchars($row['productName']); ?>
        </div>

        <div class="row">
            <span class="label">Quantity:</span>
            <?php echo $row['Quantity']; ?>
        </div>

        <div class="row">
            <span class="label">Phone Number:</span>
            <?php echo htmlspecialchars($row['Phone_No']); ?>
        </div>

        <div class="row">
            <span class="label">Delivery Address:</span>
            <?php echo htmlspecialchars($row['Address']); ?>
        </div>

        <div class="row">
            <span class="label">Total Amount:</span>
            ₹<?php echo number_format($row['TotalPrice'],2); ?>
        </div>

        <div class="row">
            <span class="label">Order Date:</span>
            <?php echo date("d M Y h:i A", strtotime($row['OrderDate'])); ?>
        </div>

        <div class="row">
            <span class="label">Order Status:</span>

            <?php
            $orderStatus = strtolower($row['OrderStatus']);
            $orderClass = "placed";

            if($orderStatus == "delivered"){
                $orderClass = "completed";
            }
            elseif($orderStatus == "cancelled"){
                $orderClass = "cancelled";
            }
            ?>

            <span class="status <?php echo $orderClass; ?>">
                <?php echo ucfirst($row['OrderStatus']); ?>
            </span>
        </div>

        <div class="row">
            <span class="label">Payment Status:</span>

            <?php
            $paymentStatus = strtolower($row['PaymentStatus']);
            $paymentClass = ($paymentStatus == "completed") ? "completed" : "pending";
            ?>

            <span class="status <?php echo $paymentClass; ?>">
                <?php echo ucfirst($row['PaymentStatus']); ?>
            </span>
        </div>

    </div>

    <div class="btns">
        <a href="customerOrderStatus.php" class="btn">⬅ Back</a>

        <button onclick="window.print()" class="btn">
            🖨 Print Receipt
        </button>
    </div>

</div>

</body>
</html>s