<?php
require_once __DIR__ . '/../includes/db_connect.php';
$conn = db_connect();
session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id,name,password,user_type FROM users WHERE email=?");
    $stmt->bind_param('s',$email);
    $stmt->execute();
    $res = $stmt->get_result();
    if($row = $res->fetch_assoc()){
        if(password_verify($password, $row['password'])) {
            $_SESSION['user'] = ['id'=>$row['id'],'name'=>$row['name'],'email'=>$email,'user_type'=>$row['user_type']];
            header("Location: index.php");
            exit;
        } else $err = "Invalid credentials.";
    } else $err = "User not found.";
}
include __DIR__ . '/../includes/header.php';
?>
<h2>Login</h2>
<?php if(!empty($err)) echo "<p style='color:red;'>$err</p>"; ?>
<form method="post">
  <input name="email" type="email" placeholder="Email" required><br>
  <input name="password" type="password" placeholder="Password" required><br>
  <button type="submit">Login</button>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
