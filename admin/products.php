<?php include '../includes/auth.php'; ?>
<?php include '../includes/db.php'; ?>

<?php 
$conn = db_connect();
$res = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>Products</title>
</head>
<body>

<h2>All Products <a href="add_product.php">[Add New]</a></h2>

<table border="1" width="100%">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Brand</th>
    <th>Price</th>
    <th>Image</th>
    <th>Action</th>
</tr>

<?php while($row = $res->fetch_assoc()){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['brand']; ?></td>
    <td>Rs. <?php echo $row['price']; ?></td>
    <td><img src="../uploads/product_images/<?php echo $row['image']; ?>" width="70"></td>
    <td>
        <a href="edit_product.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete_product.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
