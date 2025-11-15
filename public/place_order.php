<?php
// public/place_order.php
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../vendor/autoload.php'; // PHPMailer
$conn = db_connect();
session_start();

if($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
if(empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$name = trim($_POST['name']);
$phone = trim($_POST['phone']);
$address = trim($_POST['address']);
$total = 0;
foreach($_SESSION['cart'] as $it) $total += $it['price'] * $it['qty'];

$conn->begin_transaction();
try {
    $ins = $conn->prepare("INSERT INTO orders (user_id,total_amount,address,phone) VALUES (?,?,?,?)");
    $ins->bind_param('idss', $user_id, $total, $address, $phone);
    $ins->execute();
    $order_id = $ins->insert_id;

    $stmt_item = $conn->prepare("INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)");
    foreach($_SESSION['cart'] as $item) {
        $stmt_item->bind_param('iiid', $order_id, $item['id'], $item['qty'], $item['price']);
        $stmt_item->execute();
        // optionally reduce stock
        $upd = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        $upd->bind_param('ii', $item['qty'], $item['id']);
        $upd->execute();
    }
    $conn->commit();

    // Prepare email content
    $email = $_SESSION['user']['email'];
    $subject = "Order #{$order_id} Confirmed - Watch Shop";
    $body = "<p>नमस्ते ".htmlspecialchars($name).",</p>";
    $body .= "<p>तपाईंको Order ID: <strong>{$order_id}</strong></p>";
    $body .= "<p>कुल रकम: Rs ".number_format($total,2)."</p>";
    $body .= "<p>Address: ".nl2br(htmlspecialchars($address))."</p>";
    $body .= "<h4>Items:</h4><ul>";
    foreach($_SESSION['cart'] as $it) {
        $body .= "<li>".htmlspecialchars($it['name'])." x ".$it['qty']." @ Rs ".number_format($it['price'],2)."</li>";
    }
    $body .= "</ul><p>धन्यवाद।</p>";

    // Send Email using PHPMailer
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    $mail = new PHPMailer(true);
    try {
        // mailer config - use your Gmail app password
        // create a separate config file or environment variables for credentials in real projects
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'yourgmail@gmail.com';    // Gmail address
        $mail->Password = 'your_app_password';      // App password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('yourgmail@gmail.com', 'Watch Shop');
        $mail->addAddress($email, $name);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->send();
        $email_sent = true;
    } catch (Exception $e) {
        $email_sent = false;
        // log error: $mail->ErrorInfo
    }

    // Optional: send SMS via Twilio (if you have credentials)
    // Uncomment and configure if you want SMS:
    /*
    require_once __DIR__ . '/../vendor/autoload.php';
    use Twilio\Rest\Client;
    $sid = 'TWILIO_SID';
    $token = 'TWILIO_TOKEN';
    $twilio_number = '+1XXXXXXXXXX';
    $client = new Client($sid, $token);
    $sms_body = "Order #{$order_id} confirmed. Total Rs ".number_format($total,2).". Thank you!";
    try {
        $client->messages->create(
            $phone,
            ['from' => $twilio_number, 'body' => $sms_body]
        );
        $sms_sent = true;
    } catch(Exception $e) {
        $sms_sent = false;
    }
    */

    // Clear cart
    $_SESSION['cart'] = [];

    // redirect to a success page or show message
    header("Location: index.php?order_success=1&order_id={$order_id}");
    exit;

} catch(Exception $e) {
    $conn->rollback();
    // handle error
    echo "Order failed: " . $e->getMessage();
}
