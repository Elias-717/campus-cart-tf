<?php
session_start();
require_once "../app/config/db.php";

$db = DB::connect();

/**
 * Load latest DB products by category name (matches CATEGORY.CATEGORY_NAME)
 * We keep sample products and we merge DB products into homepage sliders.
 */
function loadCategoryProducts(PDO $db, string $categoryName, int $limit = 12): array {
  $stmt = $db->prepare("
    SELECT 
      p.PRODUCT_ID,
      p.PRODUCT_NAME,
      p.PRICE,
      p.DESCRIPTION,
      p.IMAGE_PATH,
      c.CATEGORY_NAME
    FROM PRODUCT p
    JOIN CATEGORY c ON c.CATEGORY_ID = p.CATEGORY_ID
    WHERE c.CATEGORY_NAME = ?
    ORDER BY p.PRODUCT_ID DESC
    LIMIT $limit
  ");
  $stmt->execute([$categoryName]);
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$dbGroceries = loadCategoryProducts($db, "Groceries", 12);
$dbBeverages = loadCategoryProducts($db, "Beverages", 12);
$dbBakery    = loadCategoryProducts($db, "Bakery", 12);

/**
 * Recommended products = best sellers (most ordered).
 * Ranks products by total quantity sold in ORDER_ITEM.
 * Falls back to in-stock products that have a real image when there
 * are no orders yet, so the section is never empty on a fresh install.
 */
function loadRecommended(PDO $db, int $limit = 8): array {
  // 1) Best sellers by quantity ordered
  $sql = "
    SELECT p.PRODUCT_ID, p.PRODUCT_NAME, p.PRICE, p.IMAGE_PATH,
           COALESCE(SUM(oi.QUANTITY), 0) AS SOLD,
           COALESCE(inv.QUANTITY_AVAILABLE, 0) AS STOCK
    FROM PRODUCT p
    LEFT JOIN ORDER_ITEM oi ON oi.PRODUCT_ID = p.PRODUCT_ID
    LEFT JOIN INVENTORY inv ON inv.PRODUCT_ID = p.PRODUCT_ID
    GROUP BY p.PRODUCT_ID, p.PRODUCT_NAME, p.PRICE, p.IMAGE_PATH, inv.QUANTITY_AVAILABLE
    HAVING SOLD > 0
    ORDER BY SOLD DESC, p.PRODUCT_ID DESC
    LIMIT $limit
  ";
  $rows = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
  if (!empty($rows)) return $rows;

  // 2) Fallback: featured = has image + in stock (nicely presentable items first)
  $fallback = "
    SELECT p.PRODUCT_ID, p.PRODUCT_NAME, p.PRICE, p.IMAGE_PATH,
           0 AS SOLD,
           COALESCE(inv.QUANTITY_AVAILABLE, 0) AS STOCK
    FROM PRODUCT p
    LEFT JOIN INVENTORY inv ON inv.PRODUCT_ID = p.PRODUCT_ID
    ORDER BY
      (p.IMAGE_PATH IS NOT NULL AND p.IMAGE_PATH <> '') DESC,
      (COALESCE(inv.QUANTITY_AVAILABLE,0) > 0) DESC,
      p.PRODUCT_ID DESC
    LIMIT $limit
  ";
  return $db->query($fallback)->fetchAll(PDO::FETCH_ASSOC);
}

$dbRecommended = loadRecommended($db, 8);
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CampusCart | TF Value-Mart University Delivery</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <link rel="stylesheet" href="./css/index_styles.css" />
  </head>

  <body>
    <div class="top-banner">
      🛒 Order Online. Delivered Directly to Your AIU Hostel!
    </div>

    <header>
      <div class="nav-container">
        <a href="index.php" class="logo-area">
          <div class="tf-logo-img">TF</div>
          <span class="brand-name">CampusCart</span>
        </a>

        <div class="search-bar">
          <input
            type="text"
            id="homeSearchInput"
            placeholder="Search groceries, drinks, or daily essentials"
            autocomplete="off"
          />
          <i class="fa-solid fa-magnifying-glass" onclick="executeHomeSearch()"></i>
          <div id="searchSuggestions" class="search-suggestions"></div>
        </div>

        <div class="header-actions">
          <?php if (!isset($_SESSION['USER_ID'])): ?>
            <a href="login.html" class="nav-btn" style="color:white;">Login</a> |
            <a href="register.html" class="nav-btn" style="color:white;">Register</a>
          <?php else: ?>
            <div class="user-menu">
              <span class="user-name">👤 <?= htmlspecialchars($_SESSION['USER_NAME'] ?? "User") ?></span>
              <div class="user-dropdown">
                <a href="profile.php">My Profile</a>
                <a href="../app/auth/logout.php" style="color:red;">Logout</a>
              </div>
            </div>
          <?php endif; ?>

          <a href="cart.php" class="cart-btn">
            <i class="fa-solid fa-cart-shopping"></i>
            <span class="cart-badge">0</span>
          </a>
        </div>
      </div>

      <nav class="category-nav">
        <div class="cat-trigger">
          <i class="fa-solid fa-bars"></i> CATEGORIES
        </div>
        <div class="mega-menu" id="megaMenu">
          <div class="main-cats" id="mainCatList"></div>
          <div id="subCatPanelContainer"></div>
        </div>
      </nav>
    </header>

    <section class="carousel-section">
      <div class="carousel-container" onclick="location.href='./products.php'">
        <div
          class="slide active"
          style="
            background-image: linear-gradient(rgba(0,0,0,.4), rgba(0,0,0,.4)),
              url('Images/carousel/download.png');
          "
        >
          <div class="slide-content">
            <h2>Daily Groceries</h2>
            <p>Restock your pantry for the week.</p>
          </div>
        </div>

        <div
          class="slide"
          style="
            background-image: linear-gradient(rgba(0,0,0,.4), rgba(0,0,0,.4)),
              url('Images/carousel/exam supplies.png');
          "
        >
          <div class="slide-content">
            <h2>Exam Supplies</h2>
            <p>Pens, Papers, and Coffee on demand.</p>
          </div>
        </div>

        <div
          class="slide"
          style="
            background-image: linear-gradient(rgba(0,0,0,.4), rgba(0,0,0,.4)),
              url('Images/carousel/dorm.png');
          "
        >
          <div class="slide-content">
            <h2>Dorm Essentials</h2>
            <p>Everything you need for campus life.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="highlight-section">
      <div class="section-title">
        <h3>⭐ Recommended for You</h3>
        <a href="products.php" class="view-all">See All Products</a>
      </div>
      <div class="product-slider" id="recommended-highlights"></div>
    </section>

    <section class="highlight-section">
      <div class="section-title">
        <h3>Grocery Essentials</h3>
        <a href="products.php?cat=groceries" class="view-all">See All Groceries</a>
      </div>
      <div class="product-slider" id="grocery-highlights"></div>
    </section>

    <section class="highlight-section">
      <div class="section-title">
        <h3>Refreshments & Drinks</h3>
        <a href="products.php?cat=beverages" class="view-all">See All Beverages</a>
      </div>
      <div class="product-slider" id="beverage-highlights"></div>
    </section>

    <section class="highlight-section">
      <div class="section-title">
        <h3>Bakery Selection</h3>
        <a href="products.php?cat=bakery" class="view-all">See All Bakery</a>
      </div>
      <div class="product-slider" id="bakery-highlights"></div>
    </section>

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
            <li><a href="https://github.com/KyawZinWin999333" target="_blank" rel="noopener"><i class="fa-brands fa-github"></i> Kyaw Zin Win</a></li>
            <li><a href="https://github.com/maymyatnoe25" target="_blank" rel="noopener"><i class="fa-brands fa-github"></i> May Myat Noe Lwin</a></li>
            <li><a href="https://github.com/eliasnashwan" target="_blank" rel="noopener"><i class="fa-brands fa-github"></i> Elias Nashwan</a></li>
            <li><a href="https://github.com/maryamhussaina" target="_blank" rel="noopener"><i class="fa-brands fa-github"></i> Maryam Hussaina</a></li>
          </ul>
        </div>
      </div>
      <div class="dev-section">© 2025 CampusCart | All Rights Reserved</div>
    </footer>

    <!-- ✅ DB PRODUCTS injected to JS -->
    <script>
      const dbProducts = {
        grocery: <?= json_encode($dbGroceries, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>,
        beverage: <?= json_encode($dbBeverages, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>,
        bakery: <?= json_encode($dbBakery, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>,
        recommended: <?= json_encode($dbRecommended, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
      };
    </script>

    <script>
      // ===== SAMPLE PRODUCTS (KEEP) =====
      const products = {
        grocery: [
          { id: 101, name: "Jasmine Super 5kg", price: "18.50", img: "Images/groceries/jasmine.rice.png", subcat: "Rice & Grains" },
          { id: 106, name: "Maggi Curry 5-pack", price: "4.90", img: "Images/groceries/maggi.jpg", subcat: "Instant & Ready Food" },
          { id: 111, name: "Saji Cooking Oil 1kg", price: "6.90", img: "Images/groceries/oil.jpg", subcat: "Cooking Essentials" },
          { id: 112, name: "CSR Natural Brown Sugar 1kg", price: "6.96", img: "Images/groceries/sugar.png", subcat: "Cooking Essentials" },
          { id: 113, name: "Adabi Salt 400g", price: "2.00", img: "Images/groceries/salt.jpg", subcat: "Cooking Essentials" },
        ],
        beverage: [
          { id: 211, name: "Milo (Softpack) 900g", price: "19.95", img: "Images/refreshment/milo.png", subcat: "Hot Beverages" },
          { id: 201, name: "Spritzer Mineral Water 1.5L", price: "2.50", img: "Images/refreshment/spritzer.png", subcat: "Mineral Water" },
          { id: 206, name: "100 Plus 1.5L", price: "2.88", img: "Images/refreshment/100plus.png", subcat: "Cold Beverages" },
        ],
        bakery: [
          { id: 302, name: "Massimo White Sandwich Loaf", price: "3.00", img: "Images/bakery/massimo sandwich.png", subcat: "Bread & Wraps" },
          { id: 306, name: "7 Days Croissant Chocolate", price: "1.80", img: "Images/bakery/7days croissant.png", subcat: "Cakes & Buns" },
          { id: 313, name: "Lady's Choice Strawberry Jam", price: "9.80", img: "Images/bakery/strawberry jam.jpg", subcat: "Spreads" },
        ],
      };

      const categoryData = [
        { name: "Groceries", slug: "groceries", subs: ["Rice & Grains", "Instant & Ready Food", "Cooking Essentials"] },
        { name: "Beverages", slug: "beverages", subs: ["Mineral Water", "Hot Beverages", "Cold Beverages", "Juices"] },
        { name: "Bakery", slug: "bakery", subs: ["Bread & Wraps", "Cakes & Buns", "Spreads"] },
        { name: "Fresh & Frozen Products", slug: "fresh-frozen", subs: ["Fresh Fruits", "Fresh Vegetables", "Eggs", "Frozen Ready Meals"] },
        { name: "Snacks", slug: "snacks", subs: ["Biscuits & Cookies", "Chips & Savoury Snacks"] },
        { name: "Toiletries & Personal Care", slug: "toiletries", subs: ["Hair Care", "Body Care", "Oral Care"] },
        { name: "Stationery", slug: "stationery", subs: ["Writing Tools", "Paper Products"] },
        { name: "Household", slug: "household", subs: ["Laundry Supplies", "Cleaning Tools"] },
      ];

      // ✅ Merge sample + DB and render
      const DEFAULT_IMG = "Images/default.svg";

      function renderSection(sectionId, sampleList, dbList) {
        const container = document.getElementById(sectionId);
        container.innerHTML = "";

        // Convert DB rows into same structure as sample.
        // hasImage = true only when the product ships a real image path.
        const convertedDb = (dbList || []).map(p => {
          const hasImage = p.IMAGE_PATH && String(p.IMAGE_PATH).trim() !== "";
          return {
            id: parseInt(p.PRODUCT_ID),
            name: p.PRODUCT_NAME,
            price: String(parseFloat(p.PRICE).toFixed(2)),
            img: hasImage ? p.IMAGE_PATH : DEFAULT_IMG,
            hasImage: !!hasImage
          };
        });

        const sampleItems = (sampleList || []).map(p => ({
          id: p.id, name: p.name, price: p.price, img: p.img, hasImage: true
        }));

        // Merge, then de-duplicate by (case-insensitive) name. DB wins over sample.
        const byName = new Map();
        [...sampleItems, ...convertedDb].forEach(p => {
          byName.set(String(p.name).trim().toLowerCase(), p);
        });
        let merged = [...byName.values()];

        // "Interesting first": products with a real image come before placeholders.
        merged.sort((a, b) => (b.hasImage === true) - (a.hasImage === true));

        if (merged.length === 0) {
          container.innerHTML = `
            <div style="padding:30px 20px;color:#888;font-weight:600;text-align:center;width:100%;">
              <i class="fa-solid fa-box-open" style="font-size:1.6rem;color:#c3cbe6;margin-bottom:8px;display:block;"></i>
              No items in this category yet. Check back soon!
            </div>`;
          return;
        }

        merged.forEach((p) => {
          container.innerHTML += `
            <div class="product-card">
              <div class="product-img" onclick="window.location.href='products.php?id=${p.id}'">
                <img src="${p.img}" alt="${p.name}" loading="lazy" onerror="this.onerror=null;this.src='${DEFAULT_IMG}'">
              </div>

              <div class="product-name">${p.name}</div>
              <div class="product-price">RM ${p.price}</div>

              <div class="qty-controls" onclick="event.stopPropagation()">
                <button class="qty-btn" onclick="updateValue(this, -1)">-</button>
                <input type="text" class="qty-input" value="0" readonly>
                <button class="qty-btn" onclick="updateValue(this, 1)">+</button>
              </div>

              <button class="add-cart-btn" onclick="event.stopPropagation(); localAddToCart(${p.id}, '${sectionId}')">
                Add to Cart
              </button>
            </div>`;
        });
      }

      // ✅ Find product from merged lists (sample + db)
      function findProductById(productId) {
        const allSample = [...products.grocery, ...products.beverage, ...products.bakery];

        const allDb = [
          ...(dbProducts.grocery || []),
          ...(dbProducts.beverage || []),
          ...(dbProducts.bakery || [])
        ].map(p => ({
          id: parseInt(p.PRODUCT_ID),
          name: p.PRODUCT_NAME,
          price: String(parseFloat(p.PRICE).toFixed(2)),
          img: (p.IMAGE_PATH && String(p.IMAGE_PATH).trim() !== "") ? p.IMAGE_PATH : "Images/default.svg"
        }));

        const sampleFound = allSample.find(p => parseInt(p.id) === parseInt(productId));
        if (sampleFound) return sampleFound;

        return allDb.find(p => parseInt(p.id) === parseInt(productId));
      }

      function localAddToCart(productId, sectionId) {
        const product = findProductById(productId);
        if (!product) return alert("Product not found");

        const btn = window.event.target;
        const card = btn.closest(".product-card");
        const quantity = parseInt(card.querySelector(".qty-input").value);

        if (quantity <= 0) return alert("Please select a quantity!");

        if (typeof addToCart === "function") {
          addToCart(product.id, product.name, product.price, product.img, quantity);
          card.querySelector(".qty-input").value = 0;
        } else {
          alert("Error: Cart system not loaded (Check auth.js link)");
        }
      }

      function updateValue(btn, change) {
        const input = change === 1 ? btn.previousElementSibling : btn.nextElementSibling;
        let val = parseInt(input.value) + change;
        if (val >= 0) input.value = val;
      }

      function updateCartBadge() {
        const cart = JSON.parse(localStorage.getItem("campusCart")) || [];
        const totalItems = cart.reduce((sum, item) => sum + (parseInt(item.quantity) || 0), 0);
        const badge = document.querySelector(".cart-badge");
        if (badge) {
          badge.innerText = totalItems;
          badge.style.display = totalItems > 0 ? "inline-block" : "none";
        }
        if (typeof updateHeader === "function") updateHeader();
      }

      function initMenu() {
        const list = document.getElementById("mainCatList");
        const panelContainer = document.getElementById("subCatPanelContainer");

        categoryData.forEach((cat, i) => {
          list.innerHTML += `<div class="cat-item" onmouseenter="showPanel(${i})">${cat.name} <i class="fa-solid fa-chevron-right"></i></div>`;
          panelContainer.innerHTML += `
            <div class="sub-cats-panel" id="panel-${i}" onmouseleave="this.style.display='none'">
              <div class="sub-cat-group">
                <h4 onclick="location.href='products.php?cat=${cat.slug}'">${cat.name} Overview</h4>
                <ul>
                  ${cat.subs.map(s => `<li onclick="location.href='products.php?search=${encodeURIComponent(s)}'">${s}</li>`).join("")}
                </ul>
              </div>
            </div>`;
        });
      }

      function showPanel(index) {
        document.querySelectorAll(".sub-cats-panel").forEach((p) => (p.style.display = "none"));
        document.getElementById(`panel-${index}`).style.display = "grid";
      }

      function executeHomeSearch() {
        const query = document.getElementById("homeSearchInput").value.trim();
        if (query !== "") window.location.href = `products.php?search=${encodeURIComponent(query)}`;
      }

      // Carousel
      let slideIdx = 0;
      function rotate() {
        const slides = document.querySelectorAll(".slide");
        if (slides.length > 0) {
          slides.forEach((s) => s.classList.remove("active"));
          slideIdx = (slideIdx + 1) % slides.length;
          slides[slideIdx].classList.add("active");
        }
      }

      window.onload = () => {
        renderSection("recommended-highlights", [], dbProducts.recommended);
        renderSection("grocery-highlights", products.grocery, dbProducts.grocery);
        renderSection("beverage-highlights", products.beverage, dbProducts.beverage);
        renderSection("bakery-highlights", products.bakery, dbProducts.bakery);

        initMenu();
        updateCartBadge();
        setInterval(rotate, 4000);
      };
    </script>

    <script src="./js/auth.js"></script>
  </body>
</html>
