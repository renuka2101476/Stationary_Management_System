<?php
session_start();
require_once "dbconnection.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$sql = "SELECT PRODUCT_ID, PRODUCT_NAME, IMAGE, QUANTITY, RATE, TOTAL FROM cart WHERE USERNAME = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

$totalItems = 0;
$totalPrice = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart | Stationery Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --accent: #ffde59;
            --danger: #ff7675;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Times New Roman", Times, serif; }
        
        body { background: #f8f9fa; color: #2d3436; }

       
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
            font-size: 30px;
            font-family: "Times New Roman", Times, serif;
            font-weight: bold;
        }

        .header .logo span { color: var(--accent); }

        nav ul { list-style: none; display: flex; gap: 15px; }

        nav ul li a {
            text-decoration: none;
            color: rgba(255, 255, 255, 0.8);
            font-size: 19px;
            padding: 8px 16px;
            border-radius: 5px;
            transition: 0.3s;
        }

        nav ul li a:hover, nav ul li.active a { background: white; color: black; }

       
        .cart-container {
            max-width: 900px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .cart-title {
            font-family: "Times New Roman", Times, serif;
            font-size: 40px;
            text-align: center;
            margin-bottom: 40px;
            letter-spacing: 1px;
        }

        .cart-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .cart-item {
            display: flex;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid #eee;
            transition: 0.3s;
        }

        .cart-item:last-child { border-bottom: none; }

        .cart-item img {
            width: 100px;
            height: 100px;
            object-fit: contain;
            background: #fdfdfd;
            border-radius: 12px;
            padding: 10px;
        }

        .cart-item-details { flex: 1; padding: 0 25px; }

        .cart-item-details h3 {
            font-family: "Times New Roman", Times, serif;
            font-size: 22px;
            color: #2d3436;
            margin-bottom: 5px;
        }

        .cart-item-details p { color: #636e72; font-size: 14px; }

        .item-price { font-weight: 600; color: #2d3436; font-size: 16px; margin-top: 5px; }

        .remove-btn {
            background: none;
            border: 1px solid #eee;
            color: var(--danger);
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s;
        }

        .remove-btn:hover { background: var(--danger); color: white; border-color: var(--danger); font-size: 19px;}

        
        .cart-summary {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #f1f2f6;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .total-info h4 { color: #636e72; font-weight: 400; font-size: 14px; }
        .total-info .grand-total {
            font-size: 32px;
            font-weight: 700;
            color: #2d3436;
            font-family: "Times New Roman", Times, serif;
        }

        .checkout-btn {
            background: #000;
            color: white;
            text-decoration: none;
            padding: 15px 40px;
            border-radius: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            transition: 0.3s;
            display: inline-block;
        }

        .checkout-btn:hover { background: #333; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }

        .empty-state { text-align: center; padding: 60px 0; }
        .empty-state p { font-size: 18px; color: #b2bec3; margin-bottom: 20px; }
    </style>
</head>
<body>

    <nav class="header">
        <div class="logo">🖋️ <span>Stationery</span>Store</div>
        <ul>
            <li><a href="Dashboard.php">Home</a></li>
            <li><a href="shopping.php">Shop</a></li>
            <li class="active"><a href="cart.php">My Cart</a></li>
            <li><a href="customerOrderStatus.php">Orders</a></li>
           
        </ul>
    </nav>

    <div class="cart-container">
        <h1 class="cart-title">Your Cart</h1>

        <div class="cart-card">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): 
                    $totalItems += $row['QUANTITY'];
                    $totalPrice += $row['TOTAL'];
                ?>
                    <div class="cart-item">
                        <img src="images/<?= htmlspecialchars($row['IMAGE']) ?>" alt="Product">
                        
                        <div class="cart-item-details">
                            <h3><?= htmlspecialchars($row['PRODUCT_NAME']) ?></h3>
                            <p>Rate: ₹<?= number_format($row['RATE'], 2) ?></p>
                            <p>Quantity: <strong><?= $row['QUANTITY'] ?></strong></p>
                            <div class="item-price">Subtotal: ₹<?= number_format($row['TOTAL'], 2) ?></div>
                        </div>

                        <form method="POST" action="removeCart.php">
                            <input type="hidden" name="product_id" value="<?= $row['PRODUCT_ID'] ?>">
                            <button type="submit" class="remove-btn">Remove</button>
                        </form>
                    </div>
                <?php endwhile; ?>

                <div class="cart-summary">
                    <div class="total-info">
                        <h4>Total Price (<?= $totalItems ?> items)</h4>
                        <div class="grand-total">₹<?= number_format($totalPrice, 2) ?></div>
                    </div>
                    <a href="checkout.php" class="checkout-btn">Proceed to Checkout →</a>
                </div>

            <?php else: ?>
                <div class="empty-state">
                    <p>Your shopping cart is feeling a bit lonely.</p>
                    <a href="shopping.php" class="checkout-btn">Browse Products</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>