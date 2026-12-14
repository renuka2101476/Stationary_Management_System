<?php
session_start();
require_once "dbconnection.php";

// CHECK LOGIN
if (!isset($_SESSION['username'])) {
    echo "<script>alert('You must be logged in'); window.location.href='login.php';</script>";
    exit();
}

$username = $_SESSION['username'];

// GET USER DETAILS
$sql = "SELECT id, username, phone_no FROM userinfo WHERE username = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "<script>alert('User not found'); window.location.href='Dashboard.php';</script>";
    exit();
}

$uid = $user['id'];
$display_name = $user['username'];
$phone_no = $user['phone_no'];

// GET CART ITEMS
$sql = "SELECT PRODUCT_ID, PRODUCT_NAME, RATE, QUANTITY, TOTAL FROM cart WHERE USERNAME = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

$totalAmount = 0;
$cartItems = [];

while ($row = $result->fetch_assoc()) {
    $totalAmount += $row['TOTAL'];
    $cartItems[] = $row;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $address = $_POST['address'];

    
    $payment_method = "Cash on Delivery";
    $final_payment_info = "Cash on Delivery";
    $payment_status = "pending";

  
    $order_status = "placed";

   
    $sql = "INSERT INTO processpayment 
    (NAME, TOTAL_AMOUNT, PAYMENT_METHOD, STATUS, PHONE_NO, ADDRESS, PAYMENT_DATE, USER_ID) 
    VALUES (?, ?, ?, ?, ?, ?, NOW(), ?)";

    $stmt = $con->prepare($sql);

    $stmt->bind_param(
        "sdssssi",
        $display_name,
        $totalAmount,
        $final_payment_info,
        $payment_status,
        $phone_no,
        $address,
        $uid
    );

    $stmt->execute();

    
    foreach ($cartItems as $item) {

        $pid = $item['PRODUCT_ID'];
        $prodname = $item['PRODUCT_NAME'];
        $quantity = $item['QUANTITY'];

      
        $item_total = $item['TOTAL'] + (0.01 * $item['TOTAL']);

        
        $updateStockSql = "UPDATE products 
                           SET STOCK_QUANTITY = STOCK_QUANTITY - ? 
                           WHERE PRODUCT_ID = ?";

        $stockStmt = $con->prepare($updateStockSql);
        $stockStmt->bind_param("ii", $quantity, $pid);
        $stockStmt->execute();

        
        $sqlOrder = "INSERT INTO orders 
        (user_id, productName, Quantity, Phone_No, Address, TotalPrice, OrderDate, OrderStatus, PaymentStatus) 
        VALUES (?, ?, ?, ?, ?, ?, NOW(), ?, ?)";

        $stmtOrder = $con->prepare($sqlOrder);

        $stmtOrder->bind_param(
            "isissdss",
            $uid,
            $prodname,
            $quantity,
            $phone_no,
            $address,
            $item_total,
            $order_status,
            $payment_status
        );

        $stmtOrder->execute();
    }

    
    $sql = "DELETE FROM cart WHERE USERNAME = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();

    echo "<script>alert('Order placed successfully!'); window.location.href='Dashboard.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Stationery Store</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>

        :root {
            --accent: #ffde59;
            --dark: #1a1a1a;
        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            background:#f8f9fa;
            color:#2d3436;
        }

        .header{
            background:black;
            padding:0 5%;
            height:80px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            position:sticky;
            top:0;
            z-index:1000;
        }

        .header .logo{
            color:white;
            font-size:26px;
            font-family:"Times New Roman", Times, serif;
            font-weight:bold;
        }

        .header .logo span{
            color:var(--accent);
        }

        .checkout-container{
            max-width:1100px;
            margin:40px auto;
            padding:0 20px;
            display:grid;
            grid-template-columns:1fr 400px;
            gap:30px;
        }

        .card{
            background:white;
            border-radius:20px;
            padding:30px;
            box-shadow:0 10px 30px rgba(0,0,0,0.05);
        }

        h2{
            font-family:"Times New Roman", Times, serif;
            margin-bottom:20px;
            border-bottom:2px solid var(--accent);
            display:inline-block;
        }

        .form-group{
            margin-bottom:15px;
        }

        label{
            display:block;
            font-size:13px;
            font-weight:600;
            margin-bottom:5px;
            color:#636e72;
        }

        input{
            width:100%;
            padding:12px;
            border:2px solid #f1f2f6;
            border-radius:10px;
            font-size:14px;
            outline:none;
        }

        input[readonly]{
            background-color:#f1f2f6;
            color:#7f8c8d;
            cursor:not-allowed;
            border-color:#e2e8f0;
        }

        .place-order-btn{
            background:black;
            color:white;
            width:100%;
            padding:18px;
            border:none;
            border-radius:12px;
            font-weight:600;
            cursor:pointer;
            transition:0.3s;
            margin-top:15px;
        }

        .place-order-btn:hover{
            background:var(--accent);
            color:black;
        }

        .order-item{
            display:flex;
            justify-content:space-between;
            padding:10px 0;
            border-bottom:1px solid #eee;
            font-size:14px;
        }

        .total-row{
            margin-top:15px;
            font-size:22px;
            font-weight:700;
            font-family:"Times New Roman", serif;
            display:flex;
            justify-content:space-between;
        }

        @media(max-width:768px){

            .checkout-container{
                grid-template-columns:1fr;
            }

        }

    </style>
</head>

<body>

<nav class="header">
    <div class="logo">🖋️ <span>Stationery</span>Store</div>
</nav>

<div class="checkout-container">

    <!-- LEFT SIDE -->
    <div class="card">

        <h2>Shipping & Payment</h2>

        <form method="POST">

            <div class="form-group">
                <label>Customer Name</label>
                <input type="text"
                       value="<?php echo htmlspecialchars($display_name); ?>"
                       readonly>
            </div>

            <div class="form-group">
                <label>Mobile Number</label>
                <input type="text"
                       value="<?php echo htmlspecialchars($phone_no); ?>"
                       readonly>
            </div>

            <div class="form-group">
                <label>Delivery Address</label>
                <input type="text"
                       name="address"
                       required
                       placeholder="Street, City, Pincode">
            </div>

            <div class="form-group">
                <label>Payment Method</label>
                <input type="text"
                       value="Cash on Delivery"
                       readonly>
            </div>

            <button type="submit" class="place-order-btn">
                Place Order ₹<?php echo number_format($totalAmount, 2); ?>
            </button>

        </form>

    </div>

    <!-- RIGHT SIDE -->
    <div class="card">

        <h2>Summary</h2>

        <?php foreach ($cartItems as $item): ?>

            <div class="order-item">

                <span>
                    <?php echo htmlspecialchars($item['PRODUCT_NAME']); ?>
                    (x<?php echo $item['QUANTITY']; ?>)
                </span>

                <span>
                    ₹<?php echo number_format($item['TOTAL'], 2); ?>
                </span>

            </div>

        <?php endforeach; ?>

        <div class="total-row">

            <span>Total</span>

            <span>
                ₹<?php echo number_format($totalAmount, 2); ?>
            </span>

        </div>

    </div>

</div>

</body>
</html>