<?php
session_start();
require_once "../config/db.php";
require_once __DIR__ . "/../utils/csrf.php";

// Must be a logged-in rider (ROLE_ID = 2)
if (!isset($_SESSION['USER_ID']) || (int)($_SESSION['ROLE_ID'] ?? 0) !== 2) {
    header("Location: ../../public/login.html");
    exit;
}

csrf_verify("../../public/rider/orders.php");

$riderId    = (int)$_SESSION['USER_ID'];
$deliveryId = (int)($_POST['delivery_id'] ?? 0);
$status     = trim($_POST['status'] ?? '');

$allowed = ['assigned','picked_up','on_the_way','delivered'];
if ($deliveryId <= 0 || !in_array($status, $allowed, true)) {
    header("Location: ../../public/rider/orders.php?error=invalid");
    exit;
}

$db = DB::connect();

$stmt = $db->prepare("
  UPDATE DELIVERY_ASSIGNMENT
  SET DELIVERY_STATUS = ?
  WHERE DELIVERY_ID = ? AND RIDER_ID = ?
");

$stmt->execute([$status, $deliveryId, $riderId]);

header("Location: ../../public/rider/orders.php?updated=1");
exit;
