
<?php
session_start();
require_once "dbconnection.php";

// Display success/error message after redirect
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

// UPDATE ORDER STATUS
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {

    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];

    // Allowed statuses
    $allowed_statuses = [
        'Placed',
        'Shipped',
        'On the Way',
        'Delivered'
    ];

    if ($order_id <= 0 || !in_array($status, $allowed_statuses, true)) {

        $_SESSION['message'] = "Invalid order ID or status!";

    } else {

        // Update status in database
        $sql = "UPDATE orders
                SET OrderStatus = ?
                WHERE order_id = ?";

        $stmt = $con->prepare($sql);

        if ($stmt) {

            $stmt->bind_param("si", $status, $order_id);

            if ($stmt->execute()) {

                if ($stmt->affected_rows >= 0) {
                    $_SESSION['message'] = "Order status updated successfully!";
                }

            } else {
                $_SESSION['message'] = "Error updating order status: " . $stmt->error;
            }

            $stmt->close();

        } else {
            $_SESSION['message'] = "Database query error: " . $con->error;
        }
    }

    // Refresh order history page
    header("Location: orderHistory.php");
    exit();
}


// FETCH ALL CUSTOMER ORDERS
$query = "SELECT
            o.order_id,
            u.username,
            o.Phone_No,
            o.Address,
            o.productName,
            o.Quantity,
            o.TotalPrice,
            o.OrderDate,
            o.OrderStatus,
            o.PaymentStatus
          FROM orders o
          INNER JOIN userinfo u ON o.user_id = u.id
          ORDER BY o.order_id DESC";

$result = $con->query($query);

if (!$result) {
    die("Database Error: " . $con->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<title>All User Orders</title>

<style>

body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    margin: 0;
}

/* HEADER */

.header {
    background: black;
    height: 55px;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
}

.header p {
    margin: 0;
    font-size: 18px;
    font-weight: bold;
}

.nav ul {
    list-style: none;
    display: flex;
    gap: 10px;
    margin: 0;
    padding: 0;
}

.nav ul li a {
    text-decoration: none;
    color: white;
    padding: 6px 10px;
    border-radius: 4px;
    font-size: 14px;
}

.nav ul li a:hover {
    background: white;
    color: black;
}

/* HEADING */

h2 {
    text-align: center;
    margin: 25px;
}

/* MESSAGE */

.message {
    width: 90%;
    margin: 15px auto;
    padding: 12px;
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
    border-radius: 5px;
    text-align: center;
}

/* TABLE */

.table-container {
    width: 96%;
    margin: auto;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

th, td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: center;
}

th {
    background: black;
    color: white;
    white-space: nowrap;
}

tr:nth-child(even) {
    background: #f9f9f9;
}

/* STATUS */

select {
    padding: 7px;
    border-radius: 5px;
    border: 1px solid #ccc;
}

button {
    padding: 7px 12px;
    border: none;
    background: black;
    color: white;
    cursor: pointer;
    border-radius: 5px;
}

button:hover {
    background: #333;
}

.update-form {
    display: flex;
    gap: 5px;
    justify-content: center;
    align-items: center;
}

/* RESPONSIVE */

@media(max-width: 768px) {

    .header {
        height: auto;
        padding: 15px;
        flex-direction: column;
        gap: 15px;
    }

    .nav ul {
        flex-wrap: wrap;
        justify-content: center;
    }

}

</style>

</head>

<body>

<!-- NAVBAR -->

<div class="header">

    <p>📦 Stationery Admin Panel</p>

    <div class="nav">

        <ul>
            <li><a href="adminDashboard.php">🏠 Home</a></li>
            <li><a href="viewStock.php">📊 Stock</a></li>
            <li><a href="orderHistory.php">🧾 Orders</a></li>
            <li><a href="adminLogin.php">🚪 Logout</a></li>
        </ul>

    </div>

</div>


<h2>📦 All User Orders</h2>


<!-- SUCCESS / ERROR MESSAGE -->

<?php if (!empty($message)): ?>

    <div class="message">
        <?= htmlspecialchars($message) ?>
    </div>

<?php endif; ?>


<div class="table-container">

<table>

<tr>
    <th>Order ID</th>
    <th>Username</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Product</th>
    <th>Quantity</th>
    <th>Total (₹)</th>
    <th>Order Date</th>
    <th>Payment Status</th>
    <th>Order Status</th>
</tr>


<?php if ($result->num_rows > 0): ?>

    <?php while ($row = $result->fetch_assoc()): ?>

    <tr>

        <td>
            <?= (int)$row['order_id'] ?>
        </td>

        <td>
            <?= htmlspecialchars($row['username'] ?? '') ?>
        </td>

        <td>
            <?= htmlspecialchars($row['Phone_No'] ?? '') ?>
        </td>

        <td>
            <?= htmlspecialchars($row['Address'] ?? '') ?>
        </td>

        <td>
            <?= htmlspecialchars($row['productName'] ?? '') ?>
        </td>

        <td>
            <?= (int)$row['Quantity'] ?>
        </td>

        <td>
            ₹<?= number_format((float)$row['TotalPrice'], 2) ?>
        </td>

        <td>
            <?= !empty($row['OrderDate'])
                ? date("d M Y", strtotime($row['OrderDate']))
                : '-' ?>
        </td>

        <td>
            <?= htmlspecialchars($row['PaymentStatus'] ?? '') ?>
        </td>

        <td>

            <!-- UPDATE ORDER STATUS FORM -->

            <form method="POST"
                  action="orderHistory.php"
                  class="update-form">

                <input type="hidden"
                       name="order_id"
                       value="<?= (int)$row['order_id'] ?>">

                <select name="status" required>

                    <option value="Placed"
                        <?= $row['OrderStatus'] == 'Placed' ? 'selected' : '' ?>>
                        Placed
                    </option>

                    <option value="Shipped"
                        <?= $row['OrderStatus'] == 'Shipped' ? 'selected' : '' ?>>
                        Shipped
                    </option>

                    <option value="On the Way"
                        <?= $row['OrderStatus'] == 'On the Way' ? 'selected' : '' ?>>
                        On the Way
                    </option>

                    <option value="Delivered"
                        <?= $row['OrderStatus'] == 'Delivered' ? 'selected' : '' ?>>
                        Delivered
                    </option>

                </select>

                <button type="submit" name="update_status">
                    Update
                </button>

            </form>

        </td>

    </tr>

    <?php endwhile; ?>

<?php else: ?>

    <tr>
        <td colspan="10">No Orders Found</td>
    </tr>

<?php endif; ?>

</table>

</div>

</body>
</html>
