<?php
require_once "dbconnection.php"; 


if (isset($_POST['update_payment'])) {
    $pid = $_POST['payment_id'];
    $status = $_POST['status'];

    $sql = "UPDATE processpayment SET STATUS=? WHERE PAYMENT_ID=?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("si", $status, $pid);
    $stmt->execute();

    echo "<script>alert('Payment status updated!'); window.location='paymentHistory.php';</script>";
}


$query = "SELECT * FROM processpayment ORDER BY USER_ID, PAYMENT_ID DESC";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment Records</title>

<style>
body { font-family: Arial; background:#f4f4f4; }

/* NAVBAR */
.header {
    background:black;
    height:55px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 20px;
    color:white;
}

.nav ul {
    display:flex;
    gap:10px;
    list-style:none;
}

.nav ul li a {
    color:white;
    text-decoration:none;
    padding:6px 10px;
}

.nav ul li a:hover {
    background:white;
    color:black;
}

/* TABLE */
.container {
    width:95%;
    margin:20px auto;
    background:white;
    padding:20px;
}

table {
    width:100%;
    border-collapse:collapse;
}

th, td {
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}

th {
    background:black;
    color:white;
}

.status { padding:5px 10px; border-radius:5px; color:white; }
.pending { background:orange; }
.completed { background:green; }
.failed { background:red; }

button {
    padding:5px 10px;
    border:none;
    background:black;
    color:white;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="header">
    <p>📦 Admin Panel</p>
    <div class="nav">
        <ul>
        

            <li><a href="adminDashboard.php">🏠 Home</a></li>
            <li><a href="viewStock.php">📊 View Stock</a></li>
            
        </ul>
    </div>
</div>

<div class="container">
<h2>💳 Payment Records</h2>

<table>
<tr>
    <th>User ID</th>
    <th>Payment ID</th>
    <th>Name</th>
    <th>Amount</th>
    <th>Method</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>

    <td><?php echo $row['USER_ID']; ?></td>

    <td>#PAY-<?php echo $row['PAYMENT_ID']; ?></td>

    <td><?php echo $row['NAME']; ?></td>

    <td>₹<?php echo number_format($row['TOTAL_AMOUNT'],2); ?></td>

    <td><?php echo $row['PAYMENT_METHOD']; ?></td>

    <td>
        <span class="status <?php echo strtolower($row['STATUS']); ?>">
            <?php echo $row['STATUS']; ?>
        </span>
    </td>

   
    <td>
    <?php if ($row['PAYMENT_METHOD'] == 'Cash on Delivery') { ?>
        
        <form method="POST">
            <input type="hidden" name="payment_id" value="<?php echo $row['PAYMENT_ID']; ?>">

            <select name="status">
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
                
            </select>

            <button type="submit" name="update_payment">Update</button>
        </form>

    <?php } else { ?>
        <span style="color:green;">Paid Online</span>
    <?php } ?>
    </td>

</tr>
<?php } ?>

</table>
</div>

</body>
</html>