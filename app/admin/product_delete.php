<?php
require_once "../../public/admin/admin_guard.php";
require_once "../config/db.php";
require_once __DIR__ . "/../utils/csrf.php";
csrf_verify("../../public/admin/products.php");

$db = DB::connect();
$id = (int)($_POST['product_id'] ?? 0);

if ($id <= 0) {
  header("Location: ../../public/admin/products.php?error=" . urlencode("Invalid product."));
  exit;
}

try {
  // Inventory has FK ON DELETE CASCADE when PRODUCT deleted (your schema does)
  $stmt = $db->prepare("DELETE FROM PRODUCT WHERE PRODUCT_ID=?");
  $stmt->execute([$id]);

  header("Location: ../../public/admin/products.php?success=" . urlencode("Product deleted successfully."));
  exit;
} catch (Exception $e) {
  header("Location: ../../public/admin/products.php?error=" . urlencode("Cannot delete product (maybe used in orders)."));
  exit;
}
