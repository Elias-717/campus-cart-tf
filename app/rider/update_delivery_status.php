<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['RIDER_ID'])) {
    header("Location: ../../public/login.php");
    exit;
}

$deliveryId = $_POST['delivery_id'] ?? null;
$status = $_POST['status'] ?? null;

if (!$deliveryId || !$status) {
    die("Invalid input");
}

$db = DB::connect();

$stmt = $db->prepare("
  UPDATE DELIVERY_ASSIGNMENT
  SET DELIVERY_STATUS = ?
  WHERE DELIVERY_ID = ? AND RIDER_ID = ?
");

$stmt->execute([
  $status,
  $deliveryId,
  $_SESSION['RIDER_ID']
]);

header("Location: ../../public/rider/orders.php?updated=1");
exit;
