<?php
// includes/db_connect.php
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = 'Milan@1234';
$DB_NAME = 'watch_shop_project_1';

function db_connect() {
    global $DB_HOST, $DB_USER, $DB_PASS, $DB_NAME;
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}
