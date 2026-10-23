<?php
session_start();

if (!isset($_SESSION['USER_ID'])) {
    header("Location: ../../public/login.html");
    exit;
}

require_once "../config/db.php";
require_once __DIR__ . "/../utils/csrf.php";
csrf_verify("../../public/addresses.php");

$db = DB::connect();

$user_id = $_SESSION['USER_ID'];
$address_id = $_POST['address_id'] ?? null;

if (!$address_id) {
    header("Location: ../../public/addresses.php?error=notfound");
    exit;
}

try {
    $db->beginTransaction();

    // 1️⃣ Reset ALL defaults for this user
    $stmt = $db->prepare("
        UPDATE DELIVERY_ADDRESS
        SET IS_DEFAULT = 0
        WHERE USER_ID = ?
    ");
    $stmt->execute([$user_id]);

    // 2️⃣ Set selected address as default
    $stmt = $db->prepare("
        UPDATE DELIVERY_ADDRESS
        SET IS_DEFAULT = 1
        WHERE ADDRESS_ID = ? AND USER_ID = ?
    ");
    $stmt->execute([$address_id, $user_id]);

    $db->commit();

    header("Location: ../../public/addresses.php?default_set=1");
    exit;

} catch (Exception $e) {
    $db->rollBack();
    header("Location: ../../public/addresses.php?error=db");
    exit;
}
