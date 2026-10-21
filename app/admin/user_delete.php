<?php
session_start();
if (!isset($_SESSION['ROLE_ID']) || (int)$_SESSION['ROLE_ID'] !== 3) { header("Location: ../../public/login.html"); exit; }

require_once "../config/db.php";
$db = DB::connect();

$user_id = (int)($_POST['user_id'] ?? 0);
if ($user_id <= 0) { header("Location: ../../public/admin/users.php"); exit; }

$stmt = $db->prepare("DELETE FROM `USER` WHERE USER_ID = ?");
$stmt->execute([$user_id]);

header("Location: ../../public/admin/users.php");
exit;
