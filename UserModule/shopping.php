
<?php
session_start();
require_once "dbconnection.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$message = "";

// ADD PRODUCT TO CART AND DECREASE STOCK
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {

    $pid = intval($_POST['product_id']);

    // Start transaction
    $con->begin_transaction();

    try {

        // Fetch product details and lock stock row
        $sql = "SELECT PRODUCT_NAME, PRICE, IMAGE, STOCK_QUANTITY
                FROM products
                WHERE PRODUCT_ID = ?
                FOR UPDATE";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $pid);
        $stmt->execute();

        $resultProduct = $stmt->get_result();
        $product = $resultProduct->fetch_assoc();

        if (!$product) {
            throw new Exception("Product not found!");
        }

        // Check available stock
        if ($product['STOCK_QUANTITY'] <= 0) {
            throw new Exception("Sorry! This product is out of stock.");
        }

        $pname = $product['PRODUCT_NAME'];
        $pimg  = $product['IMAGE'];
        $price = $product['PRICE'];

        // Check whether product already exists in cart
        $sql = "SELECT QUANTITY FROM cart
                WHERE USERNAME = ? AND PRODUCT_ID = ?";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("si", $username, $pid);
        $stmt->execute();

        $cartResult = $stmt->get_result();

        if ($cartResult->num_rows > 0) {

            // Increase existing cart quantity
            $sql = "UPDATE cart
                    SET QUANTITY = QUANTITY + 1,
                        TOTAL = (QUANTITY + 1) * RATE
                    WHERE USERNAME = ? AND PRODUCT_ID = ?";

            $stmt = $con->prepare($sql);
            $stmt->bind_param("si", $username, $pid);

        } else {

            // Insert new product into cart
            $sql = "INSERT INTO cart
                    (USERNAME, PRODUCT_ID, PRODUCT_NAME, IMAGE,
                     QUANTITY, RATE, TOTAL)
                    VALUES (?, ?, ?, ?, 1, ?, ?)";

            $stmt = $con->prepare($sql);
            $stmt->bind_param(
                "sissdd",
                $username,
                $pid,
                $pname,
                $pimg,
                $price,
                $price
            );
        }

        if (!$stmt->execute()) {
            throw new Exception("Unable to add product to cart.");
        }

        // Decrease product stock by 1
        $sql = "UPDATE products
                SET STOCK_QUANTITY = STOCK_QUANTITY - 1
                WHERE PRODUCT_ID = ?
                AND STOCK_QUANTITY > 0";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $pid);
        $stmt->execute();

        if ($stmt->affected_rows != 1) {
            throw new Exception("Stock update failed. Please try again.");
        }

        // Save all changes
        $con->commit();

        echo "<script>
                alert('Product added to cart successfully!');
                window.location.href='shopping.php';
              </script>";
        exit();

    } catch (Exception $e) {

        // Undo changes if an error occurs
        $con->rollback();

        $error = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');

        echo "<script>
                alert('$error');
                window.location.href='shopping.php';
              </script>";
        exit();
    }
}

// Fetch updated product stock
$result = $con->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop | Stationery Store</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --accent: #ffde59;
            --glass: rgba(255, 255, 255, 0.95);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Times New Roman", Times, serif;
        }

        body {
            background: #f8f9fa;
            color: #2d3436;
        }

        .header {
            background: black;
            backdrop-filter: blur(10px);
            padding: 0 5%;
            height: 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }

        .header .logo {
            color: white;
            font-size: 30px;
            font-weight: bold;
        }

        .header .logo span {
            color: var(--accent);
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 15px;
        }

        nav ul li a {
            text-decoration: none;
            color: rgba(255, 255, 255, 0.8);
            font-size: 19px;
            padding: 8px 16px;
            border-radius: 5px;
            transition: 0.3s;
            border: 1px solid transparent;
        }

        nav ul li a:hover,
        nav ul li.active a {
            background: white;
            color: black;
        }

        .page-title {
            text-align: center;
            padding: 30px 0 40px;
            background: white;
            margin-bottom: 40px;
        }

        .page-title h1 {
            font-size: 30px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 35px;
            padding: 0 8% 80px;
        }

        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid #edf2f7;
            position: relative;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        }

        .product-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        .img-container {
            height: 250px;
            padding: 30px;
            background: #fdfdfd;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-card img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: 0.5s;
        }

        .product-card:hover img {
            transform: scale(1.1);
        }

        .details {
            padding: 25px;
            border-top: 1px solid #f1f2f6;
        }

        .details h2 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #2d3436;
        }

        .price-tag {
            font-size: 22px;
            font-weight: 600;
            color: #2d3436;
            margin-bottom: 10px;
        }

        .stock-tag {
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 20px;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
        }

        .in-stock {
            background: #e3fcef;
            color: #00875a;
        }

        .low-stock {
            background: #fff0b3;
            color: #856404;
        }

        .no-stock {
            background: #ffebe6;
            color: #de350b;
        }

        .btn-add {
            width: 100%;
            padding: 14px;
            background: #000;
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .btn-add:hover {
            background: #333;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .btn-add:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .out-of-stock-overlay {
            opacity: 0.6;
            filter: grayscale(0.8);
        }

    </style>
</head>

<body>

    <nav class="header">

        <div class="logo">🖋️ <span>Stationery</span>Store</div>

        <ul>
            <li><a href="Dashboard.php">Home</a></li>
            <li class="active"><a href="shopping.php">Shop</a></li>
            <li><a href="cart.php">My Cart</a></li>
            <li><a href="customerOrderStatus.php">Orders</a></li>
        </ul>

    </nav>

    <div class="page-title">
        <h1>The Collection</h1>
    </div>

    <div class="container">

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()):

                $stock = (int)$row['STOCK_QUANTITY'];
                $isOutOfStock = ($stock <= 0);

            ?>

                <div class="product-card <?= $isOutOfStock ? 'out-of-stock-overlay' : '' ?>">

                    <div class="img-container">
                        <img src="images/<?= htmlspecialchars($row['IMAGE']) ?>"
                             alt="Product">
                    </div>

                    <div class="details">

                        <h2><?= htmlspecialchars($row['PRODUCT_NAME']) ?></h2>

                        <div class="price-tag">
                            ₹<?= number_format($row['PRICE'], 2) ?>
                        </div>

                        <div class="stock-tag <?= $isOutOfStock ? 'no-stock' : ($stock <= 5 ? 'low-stock' : 'in-stock') ?>">

                            <?php
                            if ($isOutOfStock) {
                                echo "Out of Stock";
                            } elseif ($stock <= 5) {
                                echo "Only " . $stock . " Left!";
                            } else {
                                echo "Available (" . $stock . ")";
                            }
                            ?>

                        </div>

                        <form method="post" action="shopping.php">

                            <input type="hidden"
                                   name="product_id"
                                   value="<?= (int)$row['PRODUCT_ID'] ?>">

                            <button type="submit"
                                    class="btn-add"
                                    <?= $isOutOfStock ? 'disabled' : '' ?>>

                                <?= $isOutOfStock ? 'Sold Out' : 'Add to Cart' ?>

                            </button>

                        </form>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div style="grid-column: 1/-1; text-align: center; padding: 50px;">
                <p>No products available at the moment.</p>
            </div>

        <?php endif; ?>

    </div>

</body>
</html>
