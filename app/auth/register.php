<?php
require_once __DIR__ . "/../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  http_response_code(405);
  exit("Method Not Allowed");
}

$name     = trim($_POST["name"] ?? "");
$email    = trim($_POST["email"] ?? "");
$phone    = trim($_POST["phone"] ?? null);
$password = $_POST["password"] ?? "";
$role     = $_POST["role"] ?? "customer";

if (!$name || !$email || !$password) {
  exit("Missing required fields");
}

$db = DB::connect();

/* 🔑 Map role name → ROLE_ID */
$roleStmt = $db->prepare("SELECT ROLE_ID FROM ROLE WHERE ROLE_NAME = ?");
$roleStmt->execute([$role]);
$roleRow = $roleStmt->fetch();

if (!$roleRow) {
  exit("Invalid role selected");
}

$roleId = $roleRow["ROLE_ID"];

/* 🔒 Hash password */
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

try {
  $stmt = $db->prepare("
    INSERT INTO USER (NAME, EMAIL, CONTACT_NUMBER, PASSWORD_HASH, ROLE_ID)
    VALUES (?, ?, ?, ?, ?)
  ");

  $stmt->execute([
    $name,
    $email,
    $phone,
    $hashedPassword,
    $roleId
  ]);

  echo "REGISTER_SUCCESS";

} catch (PDOException $e) {
  if ($e->getCode() == 23000) {
    echo "EMAIL_EXISTS";
  } else {
    echo "ERROR";
  }
}
