<?php
require_once __DIR__ . '/../includes/db_connect.php';
$conn = db_connect();
include __DIR__ . '/../includes/header.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param('i',$id);
$stmt->execute();
$res = $stmt->get_result();
if(!$product = $res->fetch_assoc()){
    echo "<p>Product not found.</p>";
    include __DIR__ . '/../includes/footer.php';
    exit;
}
?>
<div class="product-detail">
  <img src="/assets/images/<?php echo htmlspecialchars($product['image']); ?>" alt="" style="width:250px;height:250px;">
  <h2><?php echo htmlspecialchars($product['name']); ?></h2>
  <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
  <p>Price: Rs <?php echo number_format($product['price'],2); ?></p>
  <form method="post" action="cart.php">
    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
    <input type="number" name="qty" value="1" min="1" max="<?php echo $product['stock']; ?>">
    <button type="submit" name="add_to_cart">Add to Cart</button>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
