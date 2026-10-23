<?php
require_once "../../public/admin/admin_guard.php";
require_once "../config/db.php";
require_once __DIR__ . "/../utils/csrf.php";
csrf_verify("../../public/admin/categories.php");
$db = DB::connect();

$id = (int)($_POST['category_id'] ?? 0);
if ($id <= 0) {
  header("Location: ../../public/admin/categories.php?error=" . urlencode("Invalid category."));
  exit;
}

try {
  $stmt = $db->prepare("DELETE FROM CATEGORY WHERE CATEGORY_ID=?");
  $stmt->execute([$id]);
  header("Location: ../../public/admin/categories.php?success=" . urlencode("Category deleted successfully."));
  exit;
} catch (Exception $e) {
  header("Location: ../../public/admin/categories.php?error=" . urlencode("Cannot delete: category used by products."));
  exit;
}
