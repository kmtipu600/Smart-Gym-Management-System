<?php
// Uses its own session key (staff_id) so a staff login is completely
// independent from a member login, even in the same browser.
session_start();

function require_staff() {
    if (!isset($_SESSION['staff_id'])) {
        header("Location: login.php");
        exit();
    }
}
