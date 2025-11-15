<?php include '../includes/auth.php'; ?>
<?php include '../includes/db.php'; ?>

<?php $conn = db_connect(); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h1>Admin Dashboard</h1>
<p>Welcome, <?php echo $_SESSION['admin']; ?></p>

<a href="products.php">Manage Products</a> |
<a href="orders.php">View Orders</a> |
<a href="logout.php">Logout</a>

</body>
</html>
