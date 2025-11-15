<?php
require_once __DIR__ . '/../includes/db_connect.php';
$conn = db_connect();
session_start();
if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
if(empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}
include __DIR__ . '/../includes/header.php';

$user = $_SESSION['user'];
$total = 0;
foreach($_SESSION['cart'] as $i) $total += $i['price'] * $i['qty'];
?>
<h2>Checkout</h2>
<form method="post" action="place_order.php">
  <label>Name</label><input name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required><br>
  <label>Phone</label><input name="phone" required><br>
  <label>Address</label><textarea name="address" required></textarea><br>
  <p>Total: Rs <?php echo number_format($total,2); ?></p>
  <button type="submit" name="place_order">Place Order</button>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
