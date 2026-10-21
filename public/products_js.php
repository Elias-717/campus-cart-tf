<?php
header("Content-Type: application/javascript; charset=UTF-8");
?>

/* ==========================
   SAMPLE STATIC PRODUCTS
   (keep yours — I’m leaving sample items)
========================== */
const sampleProducts = [
  {
    id: 101,
    cat: "groceries",
    subcat: "Rice & Grains",
    name: "Jasmine Super Rice 5kg",
    price: 18.5,
    img: "Images/groceries/jasmine.rice.png",
  },
  {
    id: 106,
    cat: "groceries",
    subcat: "Instant & Ready Food",
    name: "Maggi Curry 5-Pack",
    price: 4.9,
    img: "Images/groceries/maggi.jpg",
  },
  {
    id: 111,
    cat: "groceries",
    subcat: "Cooking Essentials",
    name: "Saji Cooking Oil 1kg",
    price: 6.9,
    img: "Images/groceries/oil.jpg",
  },
  {
    id: 112,
    cat: "groceries",
    subcat: "Cooking Essentials",
    name: "CSR Natural Brown Sugar 1kg",
    price: 6.96,
    img: "Images/groceries/sugar.png",
  },
  {
    id: 113,
    cat: "groceries",
    subcat: "Cooking Essentials",
    name: "Adabi Salt 400g",
    price: 2.0,
    img: "Images/groceries/salt.jpg",
  },
];

/* ==========================
   CATEGORY STRUCTURE
========================== */
const categoryData = [
  {
    name: "Groceries",
    slug: "groceries",
    subs: ["Rice & Grains", "Instant & Ready Food", "Cooking Essentials"],
  },
  {
    name: "Beverages",
    slug: "beverages",
    subs: ["Mineral Water", "Hot Beverages", "Cold Beverages", "Juices"],
  },
  {
    name: "Bakery",
    slug: "bakery",
    subs: ["Bread & Wraps", "Cakes & Buns", "Spreads"],
  },
  {
    name: "Fresh & Frozen Products",
    slug: "fresh-frozen",
    subs: ["Fresh Fruits", "Fresh Vegetables", "Eggs", "Frozen Ready Meals"],
  },
  {
    name: "Snacks",
    slug: "snacks",
    subs: ["Biscuits & Cookies", "Chips & Savoury Snacks"],
  },
  {
    name: "Toiletries & Personal Care",
    slug: "toiletries",
    subs: ["Hair Care", "Body Care", "Oral Care"],
  },
  {
    name: "Stationery",
    slug: "stationery",
    subs: ["Writing Tools", "Paper Products"],
  },
  {
    name: "Household",
    slug: "household",
    subs: ["Laundry Supplies", "Cleaning Tools"],
  },
];

/* ==========================
   MERGE SAMPLE + DB PRODUCTS
   DB products come from products.php:
   window.DB_PRODUCTS = [...]
========================== */
const dbProducts = Array.isArray(window.DB_PRODUCTS) ? window.DB_PRODUCTS : [];
let allProducts = [...sampleProducts, ...dbProducts];

/* ==========================
   MEGA MENU
========================== */
function initMenu() {
  const list = document.getElementById("mainCatList");
  const panelContainer = document.getElementById("subCatPanelContainer");
  if (!list || !panelContainer) return;

  list.innerHTML = "";
  panelContainer.innerHTML = "";

  categoryData.forEach((cat, i) => {
    const item = document.createElement("div");
    item.className = "cat-item";
    item.innerHTML = `${cat.name} <i class="fa-solid fa-chevron-right"></i>`;
    item.addEventListener("mouseenter", () => showPanel(i));
    item.addEventListener("click", () => updateFilter(cat.slug, cat.name));
    list.appendChild(item);

    const panel = document.createElement("div");
    panel.className = "sub-cats-panel";
    panel.id = `panel-${i}`;
    panel.style.display = "none";
    panel.innerHTML = `
      <div class="sub-cat-group">
        <h4 onclick="updateFilter('${cat.slug}', '${cat.name}')">${cat.name} Overview</h4>
        <ul>
          ${cat.subs.map(s => `<li onclick="updateFilter('sub', '${escapeHtml(s)}')">${escapeHtml(s)}</li>`).join("")}
        </ul>
      </div>
    `;
    panelContainer.appendChild(panel);
  });
}

function showPanel(index) {
  document.querySelectorAll(".sub-cats-panel").forEach(p => (p.style.display = "none"));
  const target = document.getElementById(`panel-${index}`);
  if (target) target.style.display = "grid";
}

/* ==========================
   FILTERING
========================== */
function updateFilter(type, value) {
  let filtered = [];

  if (type === "sub") {
    filtered = allProducts.filter(p => (p.subcat || "").trim().toLowerCase() === String(value).trim().toLowerCase());
  } else if (type === "all") {
    filtered = allProducts;
  } else {
    filtered = allProducts.filter(p => p.cat === type);
  }

  renderProducts(filtered, value);
  const bc = document.getElementById("breadcrumb-current");
  if (bc) bc.innerText = value;

  document.querySelectorAll(".sub-cats-panel").forEach(p => (p.style.display = "none"));
}

/* ==========================
   SEARCH
========================== */
function handleLocalSearch(query) {
  const input = document.getElementById("productSearch");
  const val = (query ?? (input ? input.value : "")).toLowerCase();

  const filtered = allProducts.filter(p => (p.name || "").toLowerCase().includes(val));
  renderProducts(filtered, val === "" ? "All Products" : `Results for "${val}"`);

  if (query && input) input.value = query;
}

/* ==========================
   RENDER PRODUCTS
========================== */
function renderProducts(products, title) {
  const grid = document.getElementById("productGrid");
  const head = document.getElementById("currentCatTitle");
  const count = document.getElementById("itemCount");

  if (head) head.innerText = title;
  if (!grid) return;

  if (!products || products.length === 0) {
    grid.innerHTML = `<p style="grid-column:1/-1;text-align:center;padding:40px;">No items found.</p>`;
    if (count) count.innerText = `Showing 0 items`;
    return;
  }

  grid.innerHTML = products.map(p => {
    const pid = String(p.id);
    const price = Number(p.price || 0);

    return `
      <div class="p-card">
        <div class="p-img">
          <img src="${escapeAttr(p.img || 'Images/default.png')}"
               onerror="this.src='Images/default.png'">
        </div>
        <div class="p-name" data-product-id="${escapeAttr(pid)}">${escapeHtml(p.name || '')}</div>
        <div class="p-price">RM <span data-price="${price.toFixed(2)}">${price.toFixed(2)}</span></div>

        <div class="qty-selector">
          <button class="qty-btn" onclick="changeQty('${escapeAttr(pid)}', -1)">-</button>
          <span class="qty-num" id="qty-${escapeAttr(pid)}">0</span>
          <button class="qty-btn" onclick="changeQty('${escapeAttr(pid)}', 1)">+</button>
        </div>

        <button class="add-cart-btn" onclick="localAddToCart('${escapeAttr(pid)}')">Add to Cart</button>
      </div>
    `;
  }).join("");

  if (count) count.innerText = `Showing ${products.length} items`;
}

/* ==========================
   QTY BUTTONS (FIXED)
========================== */
function changeQty(id, delta) {
  const el = document.getElementById(`qty-${id}`);
  if (!el) return;

  let current = parseInt(el.innerText || "0", 10);
  let next = current + delta;
  if (next < 0) next = 0;
  el.innerText = String(next);
}

/* ==========================
   ADD TO CART (BRIDGE)
   If auth.js has addToCart(product, qty) use it.
   Else show alert as fallback.
========================== */
function localAddToCart(id) {
  const qtyEl = document.getElementById(`qty-${id}`);
  if (!qtyEl) return;

  const qty = parseInt(qtyEl.innerText || "0", 10);
  if (!qty || qty <= 0) {
    alert("Please select a quantity greater than 0.");
    return;
  }

  const product = allProducts.find(p => String(p.id) === String(id));
  if (!product) return;

  if (typeof addToCart === "function") {
    addToCart(product, qty);
    qtyEl.innerText = "0";
    if (typeof updateHeader === "function") updateHeader();
  } else {
    alert(`Added ${qty} x ${product.name} to cart!`);
    qtyEl.innerText = "0";
  }
}

/* ==========================
   OPTIONAL: URL PARAM support
   products.php?cat=groceries or ?search=Rice
========================== */
function checkUrlParams() {
  const params = new URLSearchParams(window.location.search);
  const catParam = params.get("cat");
  const searchParam = params.get("search");

  if (searchParam) {
    const decoded = decodeURIComponent(searchParam);
    handleLocalSearch(decoded);
    return;
  }

  if (catParam) {
    const catObj = categoryData.find(c => c.slug === catParam);
    updateFilter(catParam, catObj ? catObj.name : "Products");
    return;
  }

  renderProducts(allProducts, "All Products");
}

/* ==========================
   SAFE HELPERS
========================== */
function escapeHtml(str) {
  return String(str).replace(/[&<>"']/g, s => ({
    "&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#039;"
  }[s]));
}
function escapeAttr(str) {
  return escapeHtml(str).replace(/`/g, "");
}

/* ==========================
   INIT
========================== */
window.onload = () => {
  initMenu();
  checkUrlParams();
  if (typeof updateHeader === "function") updateHeader();
};
