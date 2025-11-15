<?php 
include '../includes/auth.php'; 
include '../includes/db.php';

$conn = db_connect();

if(isset($_POST['add'])){
    
    $name = trim($_POST['name']);
    $brand = trim($_POST['brand']);
    $price = floatval($_POST['price']);
    $desc = trim($_POST['description']);

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        // sanitize filename
        $image_name = preg_replace("/[^a-zA-Z0-9\.\-_]/", "", $_FILES['image']['name']);
        $upload_dir = "../uploads/product_images/";
        $target_path = $upload_dir . $image_name;

        if(move_uploaded_file($_FILES['image']['tmp_name'], $target_path)){
            // use prepared statement to prevent SQL injection
            $stmt = $conn->prepare("INSERT INTO products (name, brand, price, description, image) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdss", $name, $brand, $price, $desc, $image_name);
            $stmt->execute();
            $stmt->close();

            header("Location: products.php");
            exit;
        } else {
            echo "<p style='color:red;'>Failed to upload image!</p>";
        }
    } else {
        echo "<p style='color:red;'>Please select a valid image!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>

<h2>Add Product</h2>

<form method="post" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="text" name="brand" placeholder="Brand" required><br><br>
    <input type="number" step="0.01" name="price" placeholder="Price" required><br><br>
    <textarea name="description" placeholder="Description"></textarea><br><br>
    <input type="file" name="image" accept="image/*" required><br><br>
    <button type="submit" name="add">Add Product</button>
</form>

</body>
</html>
