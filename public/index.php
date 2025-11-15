<?php
require_once __DIR__ . '/../includes/db_connect.php';
$conn = db_connect();
include __DIR__ . '/../includes/header.php';

// Fetch products safely
$sql = "SELECT * FROM products ORDER BY created_at DESC";
$res = $conn->query($sql);

// Check if query failed
if (!$res) {
    die("<h2 style='color:red; text-align:center;'>QUERY ERROR: " . $conn->error . "</h2>");
}
?>

<h1>Watch Shop</h1>

<div class="products">

<?php if ($res->num_rows == 0): ?>
    <p>No products found.</p>
<?php else: ?>
    <?php while ($p = $res->fetch_assoc()): ?>
        <div class="product-card">

            <!-- Product Image -->
            <img src="../uploads/product_images/<?php echo htmlspecialchars($p['image']); ?>"
     alt="<?php echo htmlspecialchars($p['name']); ?>"
     >

            <!-- Product Name -->
            <h3><?php echo htmlspecialchars($p['name']); ?></h3>

            <!-- Product Price -->
            <p>Price: Rs <?php echo number_format($p['price'], 2); ?></p>

            <!-- View Product -->
            <a href="product.php?id=<?php echo $p['id']; ?>">View</a>

            <!-- Add to Cart -->
            <form method="post" action="cart.php">
                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                <input type="number" name="qty" value="1" min="1" max="<?php echo isset($p['stock']) ? $p['stock'] : 10; ?>">
                <button type="submit" name="add_to_cart">Add to Cart</button>
            </form>

        </div>
    <?php endwhile; ?>
<?php endif; ?>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<!-- ====================== CSS ====================== -->
<style>
/* -------- GLOBAL -------- */




/* -------- PRODUCT GRID -------- */
.product-card {
    
   width:280px;
    background: #ffffff;
    border-radius: 12px;
   height: 440px;
    margin: 15px;
    text-align: center;
  object-fit:cover;
   ...
}
.product-card img {
   width:100%;
   height:250px;
   object-fit:cover;
}
.products {
    gap:18px;
    width: 100%;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
}


.product-card:hover img {
    transform: scale(1.01);
}

/* -------- PRODUCT TEXT -------- */
.product-card h3 {
    font-size: 20px;
    margin: 10px 0 5px;
    color: #333;
}

.product-card p {
    font-size: 17px;
    margin: 5px 0 15px;
    color: #666;
}

/* -------- VIEW BUTTON -------- */
.product-card a {
    display: inline-block;
    padding: 8px 16px;
    background: #005eff;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 15px;
    margin-bottom: 12px;
    transition: 0.3s;
}

.product-card a:hover {
    background: #003dba;
}

/* -------- ADD TO CART FORM -------- */
.product-card form {
    margin-top: 10px;
}

.product-card input[type="number"] {
    width: 70px;
    padding: 6px;
    border-radius: 6px;
    border: 1px solid #ccc;
    margin-right: 8px;
    font-size: 15px;
}

.product-card button {
    padding: 8px 16px;
    border: none;
    background: #28a745;
    color: white;
    font-size: 15px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

.product-card button:hover {
    background: #1c7c32;
}

/* -------- RESPONSIVE -------- */
@media(max-width: 600px) {
    .product-card img {
        width: 150px !important;
        height: 150px !important;
    }
}
</style>
