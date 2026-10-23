<?php
session_start();
require_once "../config/db.php";
require_once __DIR__ . "/../utils/csrf.php";

if (!isset($_SESSION['USER_ID'])) {
  header("Location: ../../public/login.html");
  exit;
}

csrf_verify("../../public/addresses.php");

$user_id = $_SESSION['USER_ID'];
$address_id = (int)($_POST['address_id'] ?? 0);

if ($address_id <= 0) {
  header("Location: ../../public/addresses.php?error=notfound");
  exit;
}

try {
  $db = DB::connect();

  // Check ownership + get is_default
  $check = $db->prepare("
    SELECT IS_DEFAULT
    FROM DELIVERY_ADDRESS
    WHERE ADDRESS_ID = ? AND USER_ID = ?
  ");
  $check->execute([$address_id, $user_id]);
  $row = $check->fetch(PDO::FETCH_ASSOC);

  if (!$row) {
    header("Location: ../../public/addresses.php?error=unauthorized");
    exit;
  }

  $wasDefault = ((int)$row['IS_DEFAULT'] === 1);

  // Delete
  $del = $db->prepare("DELETE FROM DELIVERY_ADDRESS WHERE ADDRESS_ID = ? AND USER_ID = ?");
  $del->execute([$address_id, $user_id]);

  // If deleted default, set newest one as default (if any left)
  if ($wasDefault) {
    $pick = $db->prepare("
      SELECT ADDRESS_ID
      FROM DELIVERY_ADDRESS
      WHERE USER_ID = ?
      ORDER BY ADDRESS_ID DESC
      LIMIT 1
    ");
    $pick->execute([$user_id]);
    $newId = $pick->fetchColumn();

    if ($newId) {
      $set = $db->prepare("UPDATE DELIVERY_ADDRESS SET IS_DEFAULT = 1 WHERE ADDRESS_ID = ? AND USER_ID = ?");
      $set->execute([$newId, $user_id]);
    }
  }

  header("Location: ../../public/addresses.php?deleted=1");
  exit;

} catch (Exception $e) {
  header("Location: ../../public/addresses.php?error=db");
  exit;
}
