<?php
// ============================================
// Database Connection (Staff Back Office)
// Same database as the member portal — update if your
// XAMPP/WAMP MySQL settings differ
// ============================================
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "gym_management";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
