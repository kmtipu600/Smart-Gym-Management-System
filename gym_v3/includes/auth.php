<?php
session_start();

// Call this at the top of any page that requires login
function require_login() {
    if (!isset($_SESSION['member_id'])) {
        header("Location: login.php");
        exit();
    }
}
