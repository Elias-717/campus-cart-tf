<?php
session_start();
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../utils/csrf.php";

/* Must be a logged-in customer */
if (!isset($_SESSION['USER_ID'])) {
  header("Location: ../../public/login.html");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: ../../public/cart.php");
  exit;
}

csrf_verify("../../public/cart.php");

$userId = (int)$_SESSION['USER_ID'];
$raw    = $_POST['cart'] ?? '[]';
$items  = json_decode($raw, true);

if (!is_array($items) || count($items) === 0) {
  header("Location: ../../public/cart.php?error=empty");
  exit;
}

/* Collapse duplicate product IDs and sanitise quantities */
$wanted = [];
foreach ($items as $it) {
  $pid = (int)($it['id'] ?? 0);
  $qty = (int)($it['quantity'] ?? 0);
  if ($pid <= 0 || $qty <= 0) continue;
  $wanted[$pid] = ($wanted[$pid] ?? 0) + $qty;
}

if (count($wanted) === 0) {
  header("Location: ../../public/cart.php?error=empty");
  exit;
}

$db = DB::connect();

try {
  $db->beginTransaction();

  /* Lock & load the real products we are ordering */
  $ids    = array_keys($wanted);
  $place  = implode(',', array_fill(0, count($ids), '?'));
  $stmt   = $db->prepare("
    SELECT p.PRODUCT_ID, p.PRICE, COALESCE(i.QUANTITY_AVAILABLE, 0) AS STOCK
    FROM PRODUCT p
    LEFT JOIN INVENTORY i ON i.PRODUCT_ID = p.PRODUCT_ID
    WHERE p.PRODUCT_ID IN ($place)
    FOR UPDATE
  ");
  $stmt->execute($ids);
  $found = [];
  foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $found[(int)$row['PRODUCT_ID']] = $row;
  }

  /* Reject items that are not real DB products (e.g. sample/static items) */
  $missing = array_diff($ids, array_keys($found));
  if (!empty($missing)) {
    $db->rollBack();
    header("Location: ../../public/cart.php?error=invalid_items");
    exit;
  }

  /* Stock check */
  foreach ($wanted as $pid => $qty) {
    if ((int)$found[$pid]['STOCK'] < $qty) {
      $db->rollBack();
      header("Location: ../../public/cart.php?error=out_of_stock&pid=" . $pid);
      exit;
    }
  }

  /* Compute total */
  $total = 0.0;
  foreach ($wanted as $pid => $qty) {
    $total += ((float)$found[$pid]['PRICE']) * $qty;
  }

  /* Create order (ORDER_DATE + ORDER_STATUS use schema defaults) */
  $ord = $db->prepare("INSERT INTO `ORDER` (USER_ID, TOTAL_AMOUNT) VALUES (?, ?)");
  $ord->execute([$userId, $total]);
  $orderId = (int)$db->lastInsertId();

  /* Insert items + decrement inventory */
  $itemStmt = $db->prepare("
    INSERT INTO ORDER_ITEM (QUANTITY, SUBTOTAL, ORDER_ID, PRODUCT_ID)
    VALUES (?, ?, ?, ?)
  ");
  $invStmt = $db->prepare("
    UPDATE INVENTORY SET QUANTITY_AVAILABLE = QUANTITY_AVAILABLE - ?
    WHERE PRODUCT_ID = ?
  ");

  foreach ($wanted as $pid => $qty) {
    $subtotal = ((float)$found[$pid]['PRICE']) * $qty;
    $itemStmt->execute([$qty, $subtotal, $orderId, $pid]);
    $invStmt->execute([$qty, $pid]);
  }

  $db->commit();

  header("Location: ../../public/order_success.php?order_id=" . $orderId);
  exit;

} catch (Throwable $e) {
  if ($db->inTransaction()) $db->rollBack();
  header("Location: ../../public/cart.php?error=server");
  exit;
}
