<?php
// ============================================
// Database Connection
// Update these if your XAMPP/WAMP MySQL settings differ
// ============================================
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";          // default XAMPP password is empty
$DB_NAME = "gym_management";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
