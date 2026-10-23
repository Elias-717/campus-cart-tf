<?php
session_start();
require_once "../../public/admin/admin_guard.php"; 
require_once "../config/db.php";
require_once __DIR__ . "/../utils/csrf.php";
csrf_verify("../../public/admin/inventory.php");

$db = DB::connect();

if (!isset($_POST['product_id']) || !isset($_POST['quantity'])) {
    header("Location: ../../public/admin/inventory.php?error=invalid");
    exit;
}

$product_id = (int)$_POST['product_id'];
$qty = (int)$_POST['quantity'];

try {
    $stmt = $db->prepare("UPDATE INVENTORY SET QUANTITY_AVAILABLE = ? WHERE PRODUCT_ID = ?");
    $stmt->execute([$qty, $product_id]);

    header("Location: ../../public/admin/inventory.php?updated=1");
    exit;

} catch (Exception $e) {
    header("Location: ../../public/admin/inventory.php?error=db");
    exit;
}
