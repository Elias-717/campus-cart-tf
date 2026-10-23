<?php
session_start();
if (!isset($_SESSION['ROLE_ID']) || (int)$_SESSION['ROLE_ID'] !== 3) { header("Location: ../../public/login.html"); exit; }
require_once "../config/db.php";
require_once __DIR__ . "/../utils/csrf.php";
csrf_verify("../../public/admin/orders.php");
$db = DB::connect();

$order_id = (int)($_POST['order_id'] ?? 0);
$status = strtolower(trim($_POST['status'] ?? 'pending'));

$allowed = ["pending","processing","delivered","cancelled"];
if ($order_id <= 0 || !in_array($status, $allowed, true)) {
  header("Location: ../../public/admin/orders.php");
  exit;
}

$stmt = $db->prepare("UPDATE `ORDER` SET ORDER_STATUS=? WHERE ORDER_ID=?");
$stmt->execute([$status, $order_id]);

header("Location: ../../public/admin/orders.php");
exit;
