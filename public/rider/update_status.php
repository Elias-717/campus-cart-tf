<?php
require_once __DIR__ . "/rider_guard.php";
require_once "../../app/config/db.php";
require_once __DIR__ . "/../../app/utils/csrf.php";
csrf_verify("deliveries.php");

$db = DB::connect();

$deliveryId = (int)($_POST['delivery_id'] ?? 0);
$newStatus  = trim($_POST['new_status'] ?? '');

$allowed = ['assigned','picked_up','on_the_way','delivered'];
if ($deliveryId <= 0 || !in_array($newStatus, $allowed, true)) {
  header("Location: deliveries.php");
  exit;
}

$stmt = $db->prepare("
  UPDATE DELIVERY_ASSIGNMENT
  SET DELIVERY_STATUS = ?
  WHERE DELIVERY_ID = ? AND RIDER_ID = ?
");
$stmt->execute([$newStatus, $deliveryId, $riderId]);

header("Location: delivery_view.php?id=" . $deliveryId);
exit;
