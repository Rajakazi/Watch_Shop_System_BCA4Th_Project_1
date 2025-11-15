<?php
require_once __DIR__ . '/../includes/db_connect.php';
$conn = db_connect();
session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    if(!$name || !$email || !$password) {
        $err = "Name, email, password आवश्यक छन्।";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows > 0) {
            $err = "Email पहिलैबाट प्रयोग भइसकेको छ।";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users (name,email,phone,password) VALUES (?,?,?,?)");
            $ins->bind_param('ssss', $name, $email, $phone, $hash);
            if($ins->execute()) {
                $_SESSION['user'] = ['id' => $ins->insert_id, 'name' => $name, 'email' => $email];
                header("Location: index.php");
                exit;
            } else {
                $err = "Registration failed.";
            }
        }
    }
}
include __DIR__ . '/../includes/header.php';
?>
<h2>Register</h2>
<?php if(!empty($err)) echo "<p style='color:red;'>$err</p>"; ?>
<form method="post">
  <input name="name" placeholder="Name" required><br>
  <input name="email" type="email" placeholder="Email" required><br>
  <input name="phone" placeholder="Phone"><br>
  <input name="password" type="password" placeholder="Password" required><br>
  <button type="submit">Register</button>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
