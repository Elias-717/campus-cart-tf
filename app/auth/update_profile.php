<?php
session_start();
require_once "../config/db.php";
require_once __DIR__ . "/../utils/csrf.php";

if (!isset($_SESSION['USER_ID'])) {
    header("Location: ../../public/login.html");
    exit;
}

csrf_verify("../../public/profile.php");

$db = DB::connect();
$user_id = $_SESSION['USER_ID'];

$name      = trim($_POST['name']);
$contact   = trim($_POST['contact']);
$new_pass  = trim($_POST['new_password']);

try {
    // Update basic info
    $stmt = $db->prepare("UPDATE `USER` SET NAME = ?, CONTACT_NUMBER = ? WHERE USER_ID = ?");
    $stmt->execute([$name, $contact, $user_id]);

    // Update password if provided
    if (!empty($new_pass)) {
        $newHash = password_hash($new_pass, PASSWORD_BCRYPT);
        $stmt2 = $db->prepare("UPDATE `USER` SET PASSWORD_HASH = ? WHERE USER_ID = ?");
        $stmt2->execute([$newHash, $user_id]);
    }

    // 🔥 Update session so index.php reflects new info
    $_SESSION['USER_NAME'] = $name;
    $_SESSION['CONTACT_NUMBER'] = $contact;

    // Redirect with success message
    header("Location: ../../public/profile.php?success=1");
    exit;

} catch (Exception $e) {
    header("Location: ../../public/profile.php?error=1");
    exit;
}
?>
