<?php
require_once "../../public/admin/admin_guard.php";
require_once "../config/db.php";
$db = DB::connect();

$name = trim($_POST['category_name'] ?? '');
if ($name === '') {
  header("Location: ../../public/admin/categories.php?error=" . urlencode("Category name required."));
  exit;
}

try {
  $stmt = $db->prepare("INSERT INTO CATEGORY (CATEGORY_NAME) VALUES (?)");
  $stmt->execute([$name]);
  header("Location: ../../public/admin/categories.php?success=" . urlencode("Category added successfully."));
  exit;
} catch (Exception $e) {
  header("Location: ../../public/admin/categories.php?error=" . urlencode("Category already exists."));
  exit;
}
