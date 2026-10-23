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
$address = trim($_POST['address_details'] ?? '');
$hostel  = trim($_POST['hostel'] ?? '');
$room    = trim($_POST['room'] ?? '');

if ($address === '') {
  header("Location: ../../public/addresses.php?error=empty");
  exit;
}

try {
  $db = DB::connect();

  // If user has zero addresses, make this one default
  $countStmt = $db->prepare("SELECT COUNT(*) FROM DELIVERY_ADDRESS WHERE USER_ID = ?");
  $countStmt->execute([$user_id]);
  $hasAny = (int)$countStmt->fetchColumn() > 0;

  $isDefault = $hasAny ? 0 : 1;

  $stmt = $db->prepare("
    INSERT INTO DELIVERY_ADDRESS (USER_ID, ADDRESS_DETAILS, HOSTEL_NAME, ROOM_NUMBER, IS_DEFAULT)
    VALUES (?, ?, ?, ?, ?)
  ");
  $stmt->execute([$user_id, $address, $hostel, $room, $isDefault]);

  header("Location: ../../public/addresses.php?added=1");
  exit;

} catch (Exception $e) {
  header("Location: ../../public/addresses.php?error=db");
  exit;
}
