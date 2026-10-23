<?php
require_once __DIR__ . "/../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  http_response_code(405);
  exit("Method Not Allowed");
}

$name            = trim($_POST["name"] ?? "");
$email           = trim($_POST["email"] ?? "");
$phone           = trim($_POST["phone"] ?? "");
$password        = $_POST["password"] ?? "";
$passwordConfirm = $_POST["password_confirm"] ?? "";
$role            = $_POST["role"] ?? "customer";

if (!$name || !$email || !$password) {
  exit("Missing required fields");
}

/* Server-side validation (never trust the browser) */
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  exit("Invalid email address");
}
if (strlen($password) < 6) {
  exit("Password must be at least 6 characters");
}
if ($passwordConfirm !== "" && $password !== $passwordConfirm) {
  exit("PASSWORD_MISMATCH");
}

/* Only customers and riders may self-register. Admin can never be created here. */
$allowedRoles = ["customer", "rider"];
if (!in_array($role, $allowedRoles, true)) {
  $role = "customer";
}

$db = DB::connect();

/* Map role name → ROLE_ID */
$roleStmt = $db->prepare("SELECT ROLE_ID FROM ROLE WHERE ROLE_NAME = ?");
$roleStmt->execute([$role]);
$roleRow = $roleStmt->fetch();

if (!$roleRow) {
  exit("Invalid role selected");
}

$roleId = (int)$roleRow["ROLE_ID"];

/* Extra guard: never allow admin role (3) through self-registration */
if ($roleId === 3) {
  exit("Invalid role selected");
}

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
    $phone !== "" ? $phone : null,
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
