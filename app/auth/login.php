<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $pdo = DB::connect();   // ✅ FIX: Create database connection

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // 1. Find user by email
    $stmt = $pdo->prepare("SELECT USER_ID, NAME, EMAIL, PASSWORD_HASH, ROLE_ID 
                           FROM `USER` 
                           WHERE EMAIL = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo "<script>alert('Invalid email or password.'); window.location.href='../../public/login.html';</script>";
        exit;
    }

    // 2. Verify password hash
    if (!password_verify($password, $user['PASSWORD_HASH'])) {
        echo "<script>alert('Invalid email or password.'); window.location.href='../../public/login.html';</script>";
        exit;
    }

    // 3. Login success → Save session
    $_SESSION['USER_ID'] = $user['USER_ID'];
    $_SESSION['USER_NAME'] = $user['NAME'];
    $_SESSION['ROLE_ID'] = $user['ROLE_ID'];



    // 4. Redirect based on role
   // Redirect based on role
if ($user['ROLE_ID'] == 3 ) {
    header("Location: ../../public/admin/dashboard.php"); // admin
    exit;
}

if ($user['ROLE_ID'] == 1) {
    header("Location: ../../public/index.php"); // customer
    exit;
}

if ($user['ROLE_ID'] == 2) {
    header("Location: ../../public/rider/dashboard.php"); // rider
    exit;
}



}
?>
