<?php
session_start();
require_once "../../../app/config/db.php";

if (!isset($_SESSION['ROLE_ID']) || $_SESSION['ROLE_ID'] != 3) {
    header("Location: ../../login.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $order_id = $_POST['order_id'];
    $status = $_POST['order_status'];

    $allowed = ["pending", "processing", "completed", "cancelled"];

    if (!in_array($status, $allowed)) {
        die("Invalid status!");
    }

    $db = DB::connect();
    $stmt = $db->prepare("UPDATE `ORDER` SET ORDER_STATUS = ? WHERE ORDER_ID = ?");
    $stmt->execute([$status, $order_id]);

    header("Location: ../orders.php?updated=1");
    exit;
}
?>
