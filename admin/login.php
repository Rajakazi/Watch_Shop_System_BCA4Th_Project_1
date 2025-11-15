<?php
session_start();
include '../includes/db.php';

$conn = db_connect();

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
    $res = $conn->query($sql);

    if($res->num_rows > 0){
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
    } else {
        $error = "Invalid Credentials!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body style="font-family: Arial; text-align:center;">
    <h2>Watch Shop Admin Login</h2>

    <form method="post">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button name="login">Login</button>
    </form>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
</body>
</html>
