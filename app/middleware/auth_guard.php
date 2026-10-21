<?php
// app/middleware/auth_guard.php
// Ensures a user is logged in. Session keys use UPPERCASE to match login.php.

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if (!isset($_SESSION["USER_ID"])) {
  header("Location: /public/login.html");
  exit;
}
