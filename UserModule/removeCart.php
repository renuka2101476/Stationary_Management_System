
<?php
session_start();
require_once "dbconnection.php";

if (!isset($_SESSION['username']) || !isset($_POST['product_id'])) {
    header("Location: cart.php");
    exit();
}

$username = $_SESSION['username'];
$product_id = intval($_POST['product_id']);


$con->begin_transaction();

try {

   
    $sql = "SELECT QUANTITY FROM cart
            WHERE USERNAME = ? AND PRODUCT_ID = ?
            FOR UPDATE";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("si", $username, $product_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $cartItem = $result->fetch_assoc();

    if ($cartItem) {

        $quantity = (int)$cartItem['QUANTITY'];

        
        $sql = "DELETE FROM cart
                WHERE USERNAME = ? AND PRODUCT_ID = ?";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("si", $username, $product_id);

        if (!$stmt->execute()) {
            throw new Exception("Unable to remove product from cart.");
        }

       
        $sql = "UPDATE products
                SET STOCK_QUANTITY = STOCK_QUANTITY + ?
                WHERE PRODUCT_ID = ?";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("ii", $quantity, $product_id);

        if (!$stmt->execute()) {
            throw new Exception("Unable to update product stock.");
        }

      
        $con->commit();

        
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
        }

        echo "<script>
                alert('Product removed from cart successfully!');
                window.location.href='cart.php';
              </script>";
        exit();

    } else {
        throw new Exception("Product not found in your cart.");
    }

} catch (Exception $e) {

    $con->rollback();

    $error = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');

    echo "<script>
            alert('$error');
            window.location.href='cart.php';
          </script>";
    exit();
}
?>
