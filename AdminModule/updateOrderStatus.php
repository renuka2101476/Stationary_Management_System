<?php
require_once "dbconnection.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['order_status'];

    
    $sql = "UPDATE orders SET STATUS = '$new_status' WHERE ORDER_ID = '$order_id'";
    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Order status updated successfully!'); window.location.href='adminDashboard.html';</script>";
    } else {
        echo "<script>alert('Error updating status: " . mysqli_error($con) . "');</script>";
    }
}

$sql = "SELECT ORDER_ID, STATUS FROM orders ORDER BY ORDER_ID DESC";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update Order Status</title>
    <style>
       * { margin: 0; padding: 0; font-family: Arial, sans-serif; box-sizing: border-box; }
       body { background: linear-gradient(rgba(255,255,255,0.4), rgba(0,0,0,0.6)); min-height: 100vh; color: white; }
       .header { background: black; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
       .nav ul { list-style: none; display: flex; gap: 15px; }
       .nav ul li a { text-decoration: none; color: white; padding: 8px 15px; border-radius: 5px; }
       .nav ul li a:hover, .nav ul li.active a { background: white; color: black; }
       .container { width: 80%; margin: 30px auto; background: white; padding: 20px; border-radius: 10px; text-align: center; }
       table { width: 100%; border-collapse: collapse; margin-top: 20px; }
       th, td { border: 1px solid #ddd; padding: 12px; text-align: center; color: black; }
       th { background: #333; color: white; }
       select, button { padding: 6px 10px; border-radius: 5px; }
       button { background: #28a745; color: white; border: none; cursor: pointer; }
       button:hover { background: #218838; }
       .status-pending { color: orange; font-weight: bold; }
       .status-processing { color: blue; font-weight: bold; }
       .status-shipped { color: purple; font-weight: bold; }
       .status-delivered { color: green; font-weight: bold; }
       .status-cancelled { color: red; font-weight: bold; }
    </style>
</head>
<body>
<div class="header">
    <p>📦 Stationery Admin Panel</p>
    <div class="nav">
        <ul>
            <li><a href="adminDashboard.php">Home</a></li>
           
            <li><a href="adminLogin.php" onclick="logout();">Log Out</a></li>
        </ul>
    </div>
</div>

<div class="container">
    <h2>Update Order Status</h2>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Current Status</th>
            <th>Update Status</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['ORDER_ID']; ?></td>
                <td class="status-<?php echo strtolower($row['STATUS']); ?>">
                    <?php echo ucfirst($row['STATUS']); ?>
                </td>
                <td>
                    <form action="" method="POST">
                        <input type="hidden" name="order_id" value="<?php echo $row['ORDER_ID']; ?>">
                        <select name="order_status">
                            <option value="pending" <?php echo ($row['STATUS'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="processing" <?php echo ($row['STATUS'] == 'processing') ? 'selected' : ''; ?>>Processing</option>
                            <option value="shipped" <?php echo ($row['STATUS'] == 'shipped') ? 'selected' : ''; ?>>Shipped</option>
                            <option value="delivered" <?php echo ($row['STATUS'] == 'delivered') ? 'selected' : ''; ?>>Delivered</option>
                            <option value="cancelled" <?php echo ($row['STATUS'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<script>
function logout() {
    alert('Logged Out Successfully');
}
</script>
</body>
</html>
