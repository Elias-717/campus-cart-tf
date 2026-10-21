<?php
session_start();
require_once __DIR__ . "/../app/config/db.php";

$db = DB::connect();

/* Cart badge from session (if you store cart in session) */
$cartCount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
  foreach ($_SESSION['cart'] as $item) {
    $cartCount += (int)($item['qty'] ?? 0);
  }
}

/* Helpers */
function slugify($text) {
  $text = strtolower(trim((string)$text));
  $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
  $text = preg_replace('/[\s-]+/', '-', $text);
  return $text;
}

/* =========================
   FETCH DB PRODUCTS (PDO)
   Tables: PRODUCT, CATEGORY, INVENTORY
   CATEGORY column: CATEGORY_NAME ✅
========================= */
$dbProducts = [];
try {
  $stmt = $db->prepare("
    SELECT
      p.PRODUCT_ID,
      p.PRODUCT_NAME,
      p.PRICE,
      p.DESCRIPTION,
      c.CATEGORY_NAME,
      COALESCE(i.QUANTITY_AVAILABLE, 0) AS STOCK
    FROM PRODUCT p
    JOIN CATEGORY c ON c.CATEGORY_ID = p.CATEGORY_ID
    LEFT JOIN INVENTORY i ON i.PRODUCT_ID = p.PRODUCT_ID
    ORDER BY p.PRODUCT_ID DESC
  ");
  $stmt->execute();
  $rows = $stmt->fetchAll();

  foreach ($rows as $row) {
    $catName = $row['CATEGORY_NAME'] ?? 'Others';
    $catSlug = slugify($catName);

    // Map DB category names → your frontend category slugs
    // (edit only if your CATEGORY_NAME values differ)
    $map = [
      'groceries' => 'groceries',
      'beverages' => 'beverages',
      'bakery' => 'bakery',
      'fresh-frozen-products' => 'fresh-frozen',
      'fresh-frozen' => 'fresh-frozen',
      'fresh-frozen-product' => 'fresh-frozen',
      'snacks' => 'snacks',
      'toiletries-personal-care' => 'toiletries',
      'toiletries-personal-care-products' => 'toiletries',
      'toiletries' => 'toiletries',
      'stationery' => 'stationery',
      'household' => 'household',
    ];

    if (isset($map[$catSlug])) $catSlug = $map[$catSlug];

    // Product table in your ERD has NO image column, so we use default.
    // If later you add PRODUCT.IMAGE_PATH, you can switch to it.
    $img = "Images/default.png";

    $dbProducts[] = [
      "id" => "db_" . (int)$row['PRODUCT_ID'],      // prefix to avoid conflict with sample IDs
      "cat" => $catSlug,
      "subcat" => $catName,                         // used for filtering label
      "name" => (string)$row['PRODUCT_NAME'],
      "price" => (float)$row['PRICE'],
      "img" => $img,
      "stock" => (int)$row['STOCK'],
      "source" => "db"
    ];
  }
} catch (Throwable $e) {
  // If DB fails, page still loads sample products.
  $dbProducts = [];
}

/* Auth header */
$isLoggedIn = isset($_SESSION['USER_ID']);
$userName = $isLoggedIn ? ($_SESSION['USER_NAME'] ?? "User") : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusCart | All Products</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link rel="stylesheet" href="css/products_styles.css"/>
</head>

<body>
  <div class="top-banner">🛒 Order Online. Delivered Directly to Your AIU Hostel!</div>

  <header>
    <div class="nav-container">
      <a href="index.php" class="logo-area">
        <div class="tf-logo-img">TF</div>
        <span class="brand-name">CampusCart</span>
      </a>

      <div class="search-bar">
        <input type="text" id="productSearch" onkeyup="handleLocalSearch()" placeholder="Search groceries, drinks, or daily essentials"/>
        <i class="fa-solid fa-magnifying-glass"
           style="position:absolute;right:20px;top:50%;transform:translateY(-50%);color:var(--royal-blue);"></i>
      </div>

      <div class="header-actions">
        <?php if (!$isLoggedIn): ?>
          <div class="user-nav" id="auth-status">
            <a href="login.html">Login</a> | <a href="register.html">Register</a>
          </div>
        <?php else: ?>
          <div class="user-nav">
            <a href="profile.php"><i class="fa-solid fa-user"></i> <?= htmlspecialchars($userName) ?></a>
          </div>
        <?php endif; ?>
      </div>

      <a href="cart.php" class="cart-btn">
        <i class="fa-solid fa-cart-shopping"></i>
        <span class="cart-badge" id="cartBadge"><?= (int)$cartCount ?></span>
      </a>
    </div>

    <nav class="category-nav">
      <div class="cat-trigger">
        <i class="fa-solid fa-bars"></i> CATEGORIES
      </div>

      <div class="mega-menu" id="megaMenu">
        <div class="main-cats" id="mainCatList"></div>
        <div id="subCatPanelContainer"></div>
      </div>

      <a href="index.php" class="back-home-link">
        <i class="fa-solid fa-house"></i> BACK TO HOME
      </a>
    </nav>
  </header>

  <div class="page-content">
    <div class="breadcrumbs">
      <a href="index.php">Homepage</a>
      <i class="fa-solid fa-chevron-right"></i>
      <span id="breadcrumb-current">All Products</span>
    </div>

    <div class="content-header">
      <h2 id="currentCatTitle">All Products</h2>
      <span id="itemCount"></span>
    </div>

    <div class="grid" id="productGrid"></div>
  </div>

  <footer>
    <div class="footer-grid">
      <div class="footer-col">
        <div class="logo-area" style="margin-bottom:20px">
          <div class="tf-logo-img">TF</div>
          <span class="brand-name">CampusCart</span>
        </div>
        <p>The official student-led delivery partner for TF Value-Mart University Delivery.</p>
      </div>

      <div class="footer-col">
        <h5>Information</h5>
        <ul>
          <li onclick="location.href='about.html'">About Us</li>
          <li onclick="location.href='faq.html'">FAQs</li>
          <li onclick="location.href='privacy.html'">Privacy Policy</li>
        </ul>
      </div>

      <div class="footer-col">
        <h5>Development Team</h5>
        <ul class="dev-list">
          <li>Kyaw Zin Win</li>
          <li>May Myat Noe Lwin</li>
          <li>Elias Nashwan</li>
          <li>Maryam Hussaina</li>
        </ul>
      </div>
    </div>
    <div class="dev-section">© 2025 CampusCart | All Rights Reserved</div>
  </footer>

  <!-- Inject DB products into JS -->
  <script>
    window.DB_PRODUCTS = <?= json_encode($dbProducts, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
  </script>

  <!-- Main products logic -->
  <script src="products_js.php"></script>

  <!-- Your existing cart/auth (optional, if it contains addToCart/updateHeader) -->
  <script src="./js/auth.js"></script>
</body>
</html>
