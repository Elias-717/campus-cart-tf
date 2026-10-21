<?php
session_start();
require_once __DIR__ . "/../app/config/db.php";

if (!isset($_SESSION['USER_ID'])) {
  header("Location: login.html");
  exit;
}

$orderId = (int)($_GET['order_id'] ?? 0);
$db = DB::connect();

/* Load the order (only if it belongs to this user) */
$stmt = $db->prepare("
  SELECT ORDER_ID, ORDER_DATE, ORDER_STATUS, TOTAL_AMOUNT
  FROM `ORDER`
  WHERE ORDER_ID = ? AND USER_ID = ?
  LIMIT 1
");
$stmt->execute([$orderId, $_SESSION['USER_ID']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
  header("Location: index.php");
  exit;
}

/* Order items */
$itemsStmt = $db->prepare("
  SELECT oi.QUANTITY, oi.SUBTOTAL, p.PRODUCT_NAME, p.PRICE
  FROM ORDER_ITEM oi
  JOIN PRODUCT p ON p.PRODUCT_ID = oi.PRODUCT_ID
  WHERE oi.ORDER_ID = ?
");
$itemsStmt->execute([$orderId]);
$items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Order Confirmed | CampusCart</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    *{box-sizing:border-box;font-family:Inter,sans-serif;}
    body{margin:0;background:linear-gradient(180deg,#f4f7ff,#fff);color:#333;}
    .wrap{max-width:640px;margin:40px auto;padding:0 18px;}
    .card{background:#fff;border:1px solid rgba(0,0,0,.06);border-radius:16px;box-shadow:0 12px 28px rgba(0,0,0,.08);padding:28px;text-align:center;}
    .tick{width:72px;height:72px;border-radius:50%;background:#e8f7ef;color:#2d9c5a;display:flex;align-items:center;justify-content:center;font-size:2rem;margin:0 auto 14px;}
    h1{color:#1f2f5c;margin:0 0 6px;}
    .muted{color:#666;}
    table{width:100%;border-collapse:collapse;margin-top:20px;text-align:left;}
    th,td{padding:10px;border-bottom:1px solid #eee;}
    th{color:#1f2f5c;font-size:.85rem;text-transform:uppercase;}
    .total{font-weight:900;color:#1f2f5c;font-size:1.2rem;text-align:right;margin-top:14px;}
    .btn{display:inline-block;margin-top:20px;padding:12px 22px;border-radius:999px;background:linear-gradient(135deg,#2f4fa2,#1c3b8a);color:#fff;text-decoration:none;font-weight:900;}
    .pill{display:inline-block;padding:6px 12px;border-radius:999px;background:rgba(47,79,162,.1);color:#2f4fa2;font-weight:800;font-size:.85rem;}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <div class="tick"><i class="fa-solid fa-check"></i></div>
      <h1>Order Confirmed!</h1>
      <p class="muted">Thank you for your order. Payment method: Cash on Delivery.</p>

      <p>
        <span class="pill">Order #<?= (int)$order['ORDER_ID'] ?></span>
        <span class="pill"><?= htmlspecialchars(ucfirst($order['ORDER_STATUS'])) ?></span>
      </p>
      <p class="muted"><?= htmlspecialchars(date("d M Y, h:i A", strtotime($order['ORDER_DATE']))) ?></p>

      <table>
        <thead><tr><th>Item</th><th>Qty</th><th style="text-align:right;">Subtotal</th></tr></thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr>
              <td><?= htmlspecialchars($it['PRODUCT_NAME']) ?></td>
              <td><?= (int)$it['QUANTITY'] ?></td>
              <td style="text-align:right;">RM <?= number_format((float)$it['SUBTOTAL'], 2) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div class="total">Total: RM <?= number_format((float)$order['TOTAL_AMOUNT'], 2) ?></div>

      <a class="btn" href="index.php"><i class="fa-solid fa-house"></i> Back to Home</a>
    </div>
  </div>

  <script>
    // Order is now stored in the DB — clear the client-side cart.
    localStorage.removeItem("campusCart");
  </script>
</body>
</html>
