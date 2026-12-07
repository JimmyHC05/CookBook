<?php
// Database connection (XAMPP defaults: user "root", empty password)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gathered_table');

mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Connection Failed ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
