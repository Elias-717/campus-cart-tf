// ============================================================
//  CampusCart - client-side cart helpers
//  NOTE: Real login/registration is handled by PHP
//  (app/auth/login.php & register.php). The old localStorage
//  "fake auth" prototype was removed to avoid conflicts.
// ============================================================

document.addEventListener("DOMContentLoaded", () => {
  updateCartBadge();
});

// --- CART SYSTEM LOGIC ---
function getCart() {
  return JSON.parse(localStorage.getItem("campusCart")) || [];
}

function saveCart(cart) {
  localStorage.setItem("campusCart", JSON.stringify(cart));
  updateCartBadge();
}

// Supports two call styles:
//   addToCart(productObject, quantity)           -> products.php / products_js.php
//   addToCart(id, name, price, img, quantity)    -> index.php
function addToCart(itemOrId, name, price, img, quantity) {
  let cart = getCart();
  let item;

  if (typeof itemOrId === "object") {
    item = {
      id: itemOrId.id,
      name: itemOrId.name,
      price: parseFloat(itemOrId.price),
      img: itemOrId.img,
      quantity: parseInt(name), // 2nd param is the quantity in this style
    };
  } else {
    item = {
      id: itemOrId,
      name: name,
      price: parseFloat(price),
      img: img,
      quantity: parseInt(quantity),
    };
  }

  if (item.quantity <= 0 || isNaN(item.quantity)) {
    alert("Please select a valid quantity!");
    return;
  }

  const existingItem = cart.find((i) => String(i.id) === String(item.id));
  if (existingItem) {
    existingItem.quantity += item.quantity;
  } else {
    if (cart.length >= 30) {
      alert("Cart full! Maximum 30 different items allowed.");
      return;
    }
    cart.push(item);
  }

  saveCart(cart);
  alert(`Added ${item.quantity} x ${item.name} to cart!`);
}

function updateCartBadge() {
  const cart = getCart();
  const totalItems = cart.reduce((sum, item) => sum + (parseInt(item.quantity) || 0), 0);
  const badges = document.querySelectorAll(".cart-badge");
  badges.forEach((badge) => {
    badge.innerText = totalItems;
    badge.style.display = totalItems > 0 ? "inline-block" : "none";
  });
}
