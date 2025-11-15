<?php
require_once __DIR__ . '/../includes/db_connect.php';
$conn = db_connect();
session_start();

// Initialize cart
if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// ------------------- ADD TO CART -------------------
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $pid = intval($_POST['product_id']);
    $qty = max(1, intval($_POST['qty']));

    // Fetch product from database
    $stmt = $conn->prepare("SELECT id,name,price,image FROM products WHERE id=?");
    $stmt->bind_param('i',$pid);
    $stmt->execute();
    $res = $stmt->get_result();

    if($p = $res->fetch_assoc()){
        if(isset($_SESSION['cart'][$pid])){
            $_SESSION['cart'][$pid]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$pid] = [
                'id' => $p['id'],
                'name'=> $p['name'],
                'price'=> $p['price'],
                'image'=> $p['image'],
                'qty'=> $qty
            ];
        }
    }

    header("Location: cart.php");
    exit;
}

// ------------------- REMOVE ITEM -------------------
if(isset($_GET['remove'])){
    $rid = intval($_GET['remove']);
    unset($_SESSION['cart'][$rid]);
    header("Location: cart.php");
    exit;
}

include __DIR__ . '/../includes/header.php';
?>

<h2 style="text-align:center; margin-top:30px;">Your Cart</h2>

<div class="cart-container">
<?php if(empty($_SESSION['cart'])): ?>
    <p style="text-align:center; font-size:18px;">Cart is empty.</p>
<?php else: ?>
    <table class="cart-table">
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Subtotal</th>
            <th>Action</th>
        </tr>
        <?php 
        $total = 0; 
        foreach($_SESSION['cart'] as $item): 
            $subtotal = $item['price'] * $item['qty'];
            $total += $subtotal;
        ?>
        <tr>
            <td>
                <img src="/assets/images/<?php echo htmlspecialchars($item['image']); ?>" alt="" style="width:60px;height:60px; object-fit:cover; border-radius:5px;">
                <?php echo htmlspecialchars($item['name']); ?>
            </td>
            <td><?php echo $item['qty']; ?></td>
            <td>Rs <?php echo number_format($item['price'],2); ?></td>
            <td>Rs <?php echo number_format($subtotal,2); ?></td>
            <td><a class="remove-btn" href="cart.php?remove=<?php echo $item['id']; ?>">Remove</a></td>
        </tr>
        <?php endforeach; ?>
        <tr class="total-row">
            <td colspan="3"><strong>Total</strong></td>
            <td><strong>Rs <?php echo number_format($total,2); ?></strong></td>
            <td><a class="checkout-btn" href="checkout.php">Checkout</a></td>
        </tr>
    </table>
<?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<!-- ==================== CSS ==================== -->
<style>
.cart-container {
    width: 90%;
    margin: 30px auto;
    overflow-x: auto;
}

.cart-table {
    width: 100%;
    border-collapse: collapse;
    text-align: center;
}

.cart-table th, .cart-table td {
    border: 1px solid #ddd;
    padding: 10px;
}

.cart-table th {
    background-color: #005eff;
    color: white;
}

.cart-table tr:nth-child(even){background-color: #f9f9f9;}

.cart-table tr:hover {background-color: #f1f1f1;}

.remove-btn {
    display: inline-block;
    padding: 5px 10px;
    background-color: #dc3545;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.remove-btn:hover {
    background-color: #a71d2a;
}

.checkout-btn {
    display: inline-block;
    padding: 6px 12px;
    background-color: #28a745;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.checkout-btn:hover {
    background-color: #1c7c32;
}

.total-row td {
    font-size: 18px;
    background-color: #eee;
}
</style>
