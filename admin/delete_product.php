<?php
include '../includes/auth.php';
include '../includes/db.php';

$conn = db_connect();

$id = $_GET['id'];
$conn->query("DELETE FROM products WHERE id=$id");

header("Location: products.php");
?>
