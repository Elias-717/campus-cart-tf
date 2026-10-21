<?php
session_start();

if (!isset($_SESSION['USER_ID']) || !isset($_SESSION['ROLE_ID']) || (int)$_SESSION['ROLE_ID'] !== 3) {
  header("Location: ../login.html");
  exit;
}
