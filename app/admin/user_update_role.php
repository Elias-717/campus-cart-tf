<?php
session_start();
if (!isset($_SESSION['ROLE_ID']) || (int)$_SESSION['ROLE_ID'] !== 3) { header("Location: ../../public/login.html"); exit; }

require_once "../config/db.php";
$db = DB::connect();

$user_id = (int)($_POST['user_id'] ?? 0);
$role_id = (int)($_POST['role_id'] ?? 0);

if ($user_id <= 0 || $role_id <= 0) { header("Location: ../../public/admin/users.php"); exit; }

$stmt = $db->prepare("UPDATE `USER` SET ROLE_ID = ? WHERE USER_ID = ?");
$stmt->execute([$role_id, $user_id]);

header("Location: ../../public/admin/users.php");
exit;
