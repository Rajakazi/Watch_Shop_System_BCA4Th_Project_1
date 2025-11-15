<?php
function db_connect() {
    $conn = new mysqli("localhost", "root", "Milan@1234", "watch_shop_project_1");

    if($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}
?>
