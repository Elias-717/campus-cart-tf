<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Must be logged in AND have the rider role (ROLE_ID = 2)
if (!isset($_SESSION['USER_ID']) || !isset($_SESSION['ROLE_ID']) || (int)$_SESSION['ROLE_ID'] !== 2) {
    header("Location: ../login.html");
    exit;
}

// define rider ID globally
$riderId = $_SESSION['USER_ID'];
