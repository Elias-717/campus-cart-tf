<?php
session_start();
require_once __DIR__ . "/../app/config/db.php";
require_once __DIR__ . "/../app/utils/csrf.php";

$db = DB::connect();

$isLoggedIn = isset($_SESSION['USER_ID']);
$userName   = $isLoggedIn ? ($_SESSION['USER_NAME'] ?? "User") : null;

/* Default delivery address (for logged-in customers) */
$defaultAddress = null;
if ($isLoggedIn) {
  $a = $db->prepare("
    SELECT ADDRESS_DETAILS, HOSTEL_NAME, ROOM_NUMBER
    FROM DELIVERY_ADDRESS
    WHERE USER_ID = ? AND IS_DEFAULT = 1
    LIMIT 1
  ");
  $a->execute([$_SESSION['USER_ID']]);
  $defaultAddress = $a->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusCart | My Cart</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    :root{ --royal-blue:#2f4fa2; --brand-yellow:#f6ee59; --muted-navy:#1f2f5c; --charcoal:#333; }
    *{box-sizing:border-box;font-family:Inter,sans-serif;}
    body{margin:0;background:linear-gradient(180deg,#f4f7ff,#fff);color:var(--charcoal);}
    .top-banner{background:var(--muted-navy);color:#fff;text-align:center;padding:8px;font-size:.9rem;}
    header{background:var(--royal-blue);color:#fff;padding:16px 18px;box-shadow:0 6px 18px rgba(0,0,0,.12);}
    .nav{max-width:1100px;margin:auto;display:flex;align-items:center;justify-content:space-between;gap:16px;}
    .logo-area{display:flex;align-items:center;gap:12px;text-decoration:none;color:#fff;}
    .tf-logo-img{background:var(--brand-yellow);color:var(--royal-blue);width:42px;height:42px;display:flex;align-items:center;justify-content:center;font-weight:900;border-radius:10px;}
    .brand-name{font-weight:900;font-size:1.2rem;}
    .pill{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:999px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);color:#fff;text-decoration:none;font-weight:800;}
    .container{max-width:1100px;margin:24px auto;padding:0 18px 50px;display:grid;grid-template-columns:1fr 340px;gap:18px;}
    .card{background:#fff;border:1px solid rgba(0,0,0,.06);border-radius:16px;box-shadow:0 12px 28px rgba(0,0,0,.08);padding:18px;}
    h1{color:var(--muted-navy);margin:0 0 4px;}
    .muted{color:#666;font-weight:600;}
    .cart-item{display:flex;align-items:center;gap:14px;padding:14px 0;border-bottom:1px solid #eee;}
    .cart-item img{width:64px;height:64px;object-fit:cover;border-radius:10px;background:#f2f2f2;}
    .ci-name{font-weight:900;color:var(--muted-navy);}
    .ci-price{color:#666;font-weight:700;font-size:.9rem;}
    .qty{display:inline-flex;align-items:center;gap:8px;}
    .qty button{width:30px;height:30px;border-radius:8px;border:1px solid #ccc;background:#fff;font-weight:900;cursor:pointer;}
    .qty span{min-width:28px;text-align:center;font-weight:900;}
    .remove{margin-left:auto;background:none;border:none;color:#b10000;font-weight:800;cursor:pointer;}
    .line-total{font-weight:900;color:var(--muted-navy);min-width:90px;text-align:right;}
    .summary-row{display:flex;justify-content:space-between;margin:10px 0;font-weight:700;}
    .summary-total{display:flex;justify-content:space-between;margin-top:12px;padding-top:12px;border-top:1px solid #eee;font-weight:900;font-size:1.15rem;color:var(--muted-navy);}
    .btn{width:100%;border:none;padding:14px;border-radius:999px;font-weight:900;cursor:pointer;margin-top:14px;}
    .btn-primary{background:linear-gradient(135deg,#2f4fa2,#1c3b8a);color:#fff;}
    .btn-primary:disabled{opacity:.5;cursor:not-allowed;}
    .btn-ghost{background:rgba(0,0,0,.04);color:var(--muted-navy);border:1px solid rgba(0,0,0,.08);text-decoration:none;display:block;text-align:center;}
    .empty{text-align:center;padding:50px 20px;color:#666;font-weight:700;}
    .addr-box{background:#fafbff;border:1px solid rgba(0,0,0,.06);border-radius:12px;padding:12px;margin-top:10px;font-size:.92rem;}
    .warn{background:#fff2f2;border:1px solid #ffb3b3;color:#b10000;border-radius:10px;padding:10px;font-weight:700;font-size:.88rem;margin-top:10px;}
    @media(max-width:860px){ .container{grid-template-columns:1fr;} }
  </style>
</head>
<body>
  <div class="top-banner">🛒 Order Online. Delivered Directly to Your AIU Hostel!</div>
  <header>
    <div class="nav">
      <a href="index.php" class="logo-area">
        <div class="tf-logo-img">TF</div><span class="brand-name">CampusCart</span>
      </a>
      <div style="display:flex;gap:10px;align-items:center;">
        <a class="pill" href="products.php"><i class="fa-solid fa-store"></i> Continue Shopping</a>
        <?php if ($isLoggedIn): ?>
          <a class="pill" href="profile.php"><i class="fa-solid fa-user"></i> <?= htmlspecialchars($userName) ?></a>
        <?php else: ?>
          <a class="pill" href="login.html"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <?php
    $errMsg = null;
    if (isset($_GET['error'])) {
      switch ($_GET['error']) {
        case 'empty':         $errMsg = "Your cart is empty."; break;
        case 'invalid_items': $errMsg = "Some items are no longer available and were not ordered. Please re-add them from the catalog."; break;
        case 'out_of_stock':  $errMsg = "One of your items is out of stock. Please reduce the quantity."; break;
        case 'server':        $errMsg = "Something went wrong placing your order. Please try again."; break;
        case 'csrf':          $errMsg = "Security check failed. Please try again."; break;
        default:              $errMsg = "Something went wrong."; break;
      }
    }
  ?>
  <div class="container">
    <div class="card">
      <h1>My Cart</h1>
      <p class="muted">Review your items before checkout.</p>
      <?php if ($errMsg): ?>
        <div class="warn" style="display:block;"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($errMsg) ?></div>
      <?php endif; ?>
      <div id="cartList"></div>
      <div id="emptyState" class="empty" style="display:none;">
        <i class="fa-solid fa-cart-shopping" style="font-size:2rem;"></i>
        <p>Your cart is empty.</p>
        <a class="pill" style="background:var(--royal-blue);" href="products.php">Browse Products</a>
      </div>
    </div>

    <div class="card" style="height:fit-content;">
      <h3 style="margin-top:0;color:var(--muted-navy);">Order Summary</h3>
      <div class="summary-row"><span>Items</span><span id="sumCount">0</span></div>
      <div class="summary-row"><span>Subtotal</span><span id="sumSubtotal">RM 0.00</span></div>
      <div class="summary-total"><span>Total</span><span id="sumTotal">RM 0.00</span></div>

      <?php if ($isLoggedIn): ?>
        <div class="addr-box">
          <strong>Deliver to:</strong><br>
          <?php if ($defaultAddress): ?>
            <?= htmlspecialchars($defaultAddress['ADDRESS_DETAILS']) ?><br>
            <?= htmlspecialchars($defaultAddress['HOSTEL_NAME'] ?: '') ?>
            <?= $defaultAddress['ROOM_NUMBER'] ? ' · Room ' . htmlspecialchars($defaultAddress['ROOM_NUMBER']) : '' ?>
          <?php else: ?>
            <span style="color:#b10000;">No default address.</span>
            <a href="addresses.php">Add one</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <div id="invalidWarn" class="warn" style="display:none;"></div>

      <form id="checkoutForm" method="POST" action="../app/order/checkout.php">
        <?= csrf_field() ?>
        <input type="hidden" name="cart" id="cartField">
        <?php if ($isLoggedIn): ?>
          <button class="btn btn-primary" id="checkoutBtn" type="submit">
            <i class="fa-solid fa-bag-shopping"></i> Place Order (COD)
          </button>
        <?php else: ?>
          <a class="btn btn-ghost" href="login.html">Login to Checkout</a>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <script src="./js/auth.js"></script>
  <script>
    // Sample/static product IDs are not real DB rows, so they cannot be ordered.
    // Real DB products carry a numeric id (homepage) or "db_<id>" (catalog page).
    function normalizeId(rawId) {
      const s = String(rawId);
      if (s.startsWith("db_")) return { ok: true, id: parseInt(s.slice(3), 10) };
      const n = parseInt(s, 10);
      // Heuristic: sample products use fixed small IDs (101,106,201,...) that
      // don't exist in the DB. We still send them; server validates against PRODUCT.
      if (!isNaN(n)) return { ok: true, id: n };
      return { ok: false, id: null };
    }

    function renderCart() {
      const cart = getCart();
      const list = document.getElementById("cartList");
      const empty = document.getElementById("emptyState");
      const checkoutBtn = document.getElementById("checkoutBtn");

      if (!cart.length) {
        list.innerHTML = "";
        empty.style.display = "block";
        document.getElementById("sumCount").innerText = "0";
        document.getElementById("sumSubtotal").innerText = "RM 0.00";
        document.getElementById("sumTotal").innerText = "RM 0.00";
        if (checkoutBtn) checkoutBtn.disabled = true;
        document.getElementById("cartField").value = "[]";
        return;
      }

      empty.style.display = "none";
      let total = 0, count = 0;

      list.innerHTML = cart.map((item, idx) => {
        const price = parseFloat(item.price) || 0;
        const qty = parseInt(item.quantity) || 0;
        const line = price * qty;
        total += line; count += qty;
        return `
          <div class="cart-item">
            <img src="${item.img || 'Images/default.png'}" onerror="this.src='Images/default.png'">
            <div>
              <div class="ci-name">${item.name}</div>
              <div class="ci-price">RM ${price.toFixed(2)} each</div>
              <div class="qty">
                <button onclick="changeQty(${idx},-1)">-</button>
                <span>${qty}</span>
                <button onclick="changeQty(${idx},1)">+</button>
              </div>
            </div>
            <div class="line-total">RM ${line.toFixed(2)}</div>
            <button class="remove" onclick="removeItem(${idx})"><i class="fa-solid fa-trash"></i></button>
          </div>`;
      }).join("");

      document.getElementById("sumCount").innerText = count;
      document.getElementById("sumSubtotal").innerText = "RM " + total.toFixed(2);
      document.getElementById("sumTotal").innerText = "RM " + total.toFixed(2);

      // Build the payload sent to the server (real product IDs + qty)
      const payload = cart.map(i => ({ id: normalizeId(i.id).id, quantity: parseInt(i.quantity) || 0 }));
      document.getElementById("cartField").value = JSON.stringify(payload);
      if (checkoutBtn) checkoutBtn.disabled = false;
    }

    function changeQty(index, delta) {
      const cart = getCart();
      if (!cart[index]) return;
      cart[index].quantity = (parseInt(cart[index].quantity) || 0) + delta;
      if (cart[index].quantity <= 0) cart.splice(index, 1);
      saveCart(cart);
      renderCart();
    }

    function removeItem(index) {
      const cart = getCart();
      cart.splice(index, 1);
      saveCart(cart);
      renderCart();
    }

    document.addEventListener("DOMContentLoaded", renderCart);
  </script>
</body>
</html>
