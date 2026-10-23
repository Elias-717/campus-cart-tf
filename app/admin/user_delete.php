<?php
session_start();
if (!isset($_SESSION['ROLE_ID']) || (int)$_SESSION['ROLE_ID'] !== 3) { header("Location: ../../public/login.html"); exit; }

require_once "../config/db.php";
require_once __DIR__ . "/../utils/csrf.php";
csrf_verify("../../public/admin/users.php");
$db = DB::connect();

$user_id = (int)($_POST['user_id'] ?? 0);
if ($user_id <= 0) { header("Location: ../../public/admin/users.php"); exit; }

/* Never allow deleting an admin (role 3), including self */
$roleCheck = $db->prepare("SELECT ROLE_ID FROM `USER` WHERE USER_ID = ?");
$roleCheck->execute([$user_id]);
$targetRole = (int)$roleCheck->fetchColumn();
if ($targetRole === 3) { header("Location: ../../public/admin/users.php?error=" . urlencode("Admin accounts cannot be deleted.")); exit; }

$stmt = $db->prepare("DELETE FROM `USER` WHERE USER_ID = ?");
$stmt->execute([$user_id]);

header("Location: ../../public/admin/users.php");
exit;
