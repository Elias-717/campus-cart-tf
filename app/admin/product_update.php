<?php
require_once "../config/db.php";
$db = DB::connect();

$id = $_POST['product_id'];
$name = $_POST['product_name'];
$desc = $_POST['description'];
$price = $_POST['price'];
$catId = $_POST['category_id'];

$params = [$name, $desc, $price, $catId];
$imageSql = "";

/* OPTIONAL IMAGE */
if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    $imgName = time() . "_" . basename($_FILES['image']['name']);
    $uploadDir = "../../public/Images/products/";
    $targetPath = $uploadDir . $imgName;

    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    move_uploaded_file($_FILES['image']['tmp_name'], $targetPath);
    $imagePath = "Images/products/" . $imgName;

    $imageSql = ", IMAGE_PATH = ?";
    $params[] = $imagePath;
}

$params[] = $id;

$sql = "
  UPDATE PRODUCT
  SET PRODUCT_NAME = ?, DESCRIPTION = ?, PRICE = ?, CATEGORY_ID = ?
  $imageSql
  WHERE PRODUCT_ID = ?
";

$stmt = $db->prepare($sql);
$stmt->execute($params);

header("Location: ../../public/admin/products.php");
exit;
