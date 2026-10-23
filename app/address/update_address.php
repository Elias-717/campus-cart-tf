<?php
session_start();

if (!isset($_SESSION['USER_ID'])) {
    header("Location: ../../public/login.html");
    exit;
}

require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../utils/csrf.php";
csrf_verify("../../public/addresses.php");

$db = DB::connect();

$user_id = $_SESSION['USER_ID'];

$address_id = $_POST['address_id'] ?? null;
$details    = trim($_POST['address_details'] ?? "");
$hostel     = trim($_POST['hostel'] ?? "");
$room       = trim($_POST['room'] ?? "");

if (!$address_id || !$details) {
    header("Location: ../../public/addresses.php?error=empty");
    exit;
}

/* Security: ensure address belongs to logged-in user */
$check = $db->prepare("
    SELECT ADDRESS_ID 
    FROM DELIVERY_ADDRESS 
    WHERE ADDRESS_ID = ? AND USER_ID = ?
");
$check->execute([$address_id, $user_id]);

if (!$check->fetch()) {
    header("Location: ../../public/addresses.php?error=unauthorized");
    exit;
}

/* Update address */
$stmt = $db->prepare("
    UPDATE DELIVERY_ADDRESS
    SET ADDRESS_DETAILS = ?, HOSTEL_NAME = ?, ROOM_NUMBER = ?
    WHERE ADDRESS_ID = ? AND USER_ID = ?
");

$ok = $stmt->execute([
    $details,
    $hostel ?: null,
    $room ?: null,
    $address_id,
    $user_id
]);

if ($ok) {
    header("Location: ../../public/addresses.php?updated=1");
} else {
    header("Location: ../../public/addresses.php?error=db");
}

exit;
