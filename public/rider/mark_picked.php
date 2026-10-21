<?php
require_once __DIR__ . "/rider_guard.php";
$db = DB::connect();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: deliveries.php"); exit; }

$stmt = $db->prepare("
  UPDATE DELIVERY_ASSIGNMENT
  SET DELIVERY_STATUS = 'picked_up'
  WHERE DELIVERY_ID = ? AND RIDER_ID = ?
");
$stmt->execute([$id, $riderId]);

header("Location: delivery_view.php?id=" . $id);
exit;
