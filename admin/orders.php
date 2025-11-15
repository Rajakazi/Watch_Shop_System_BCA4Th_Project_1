<?php include '../includes/auth.php'; ?>
<?php include '../includes/db.php'; ?>

<?php 
$conn = db_connect();
$res = $conn->query("SELECT * FROM orders");
?>

<!DOCTYPE html>
<html>
<head>
<title>Orders</title>
</head>
<body>

<h2>All Orders</h2>

<table border="1" width="100%">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Product ID</th>
    <th>Qty</th>
    <th>Total</th>
    <th>Status</th>
</tr>

<?php while($row = $res->fetch_assoc()){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['user_name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['product_id']; ?></td>
    <td><?php echo $row['quantity']; ?></td>
    <td><?php echo $row['total']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
