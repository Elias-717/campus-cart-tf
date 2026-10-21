<?php
require_once "../config/db.php";
$db = DB::connect();

$productName = $_POST['product_name'];
$description = $_POST['description'];
$price = $_POST['price'];
$categoryId = $_POST['category_id'];
$qty = $_POST['qty'];

$imagePath = null;

if (!empty($_FILES['image']['name'])) {
    $uploadDir = "../../public/Images/products/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $fileName = uniqid("product_") . "." . $ext;

    move_uploaded_file(
        $_FILES['image']['tmp_name'],
        $uploadDir . $fileName
    );

    $imagePath = "Images/products/" . $fileName;
}

/* Insert product */
$stmt = $db->prepare("
    INSERT INTO PRODUCT (PRODUCT_NAME, DESCRIPTION, PRICE, CATEGORY_ID, IMAGE_PATH)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->execute([$productName, $description, $price, $categoryId, $imagePath]);

$productId = $db->lastInsertId();

/* Insert inventory */
$stmt = $db->prepare("
    INSERT INTO INVENTORY (PRODUCT_ID, QUANTITY_AVAILABLE)
    VALUES (?, ?)
");
$stmt->execute([$productId, $qty]);

header("Location: ../../public/admin/products.php");
exit;
