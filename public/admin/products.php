<?php
$pageTitle = "Products | Admin";
require_once "admin_guard.php";
require_once "layout_top.php";
require_once "../../app/config/db.php";

$db = DB::connect();

/* Categories for dropdown */
$categories = $db->query("SELECT CATEGORY_ID, CATEGORY_NAME FROM CATEGORY ORDER BY CATEGORY_NAME ASC")
  ->fetchAll(PDO::FETCH_ASSOC);

/* Products list with category + inventory */
$products = $db->query("
  SELECT p.PRODUCT_ID, p.PRODUCT_NAME, p.PRICE, p.DESCRIPTION,p.IMAGE_PATH,
         c.CATEGORY_NAME, c.CATEGORY_ID,
         COALESCE(i.QUANTITY_AVAILABLE, 0) AS QTY
  FROM PRODUCT p
  JOIN CATEGORY c ON c.CATEGORY_ID = p.CATEGORY_ID
  LEFT JOIN INVENTORY i ON i.PRODUCT_ID = p.PRODUCT_ID
  ORDER BY p.PRODUCT_ID ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Products</h1>
<div class="sub">Add, edit, delete products and manage stock.</div>

<div class="card">
  <div class="form-row" style="align-items:center; justify-content:space-between;">
    <div style="font-weight:900;color:#1f2f5c;">Total Products: <?= count($products) ?></div>
    <button class="btn btn-primary" onclick="openAddModal()">
      <i class="fa-solid fa-plus"></i> Add Product
    </button>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Product</th>
          <th>Image</th>
          <th>Category</th>
          <th>Price</th>
          <th>Stock</th>
          <th style="min-width:220px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($products as $p): ?>
          <tr>
            <td><?= (int)$p['PRODUCT_ID'] ?></td>
            <td>
              <?php if (!empty($p['IMAGE_PATH'])): ?>
                <img 
                  src="../<?= htmlspecialchars($p['IMAGE_PATH']) ?>" 
                  style="width:60px;height:60px;object-fit:cover;border-radius:8px;"
                >
              <?php else: ?>
                <span style="color:#aaa;">No Image</span>
              <?php endif; ?>
            </td>

            
            <td style="font-weight:900;color:#1f2f5c;">
              <?= htmlspecialchars($p['PRODUCT_NAME']) ?>
              <?php if (!empty($p['DESCRIPTION'])): ?>
                <div style="font-weight:700;color:#666;font-size:.9rem;margin-top:4px;">
                  <?= htmlspecialchars($p['DESCRIPTION']) ?>
                </div>
              <?php endif; ?>
            </td>
            <td><span class="badge-pill badge-blue"><?= htmlspecialchars($p['CATEGORY_NAME']) ?></span></td>
            <td style="font-weight:900;">RM <?= number_format((float)$p['PRICE'], 2) ?></td>
            <td>
              <?php
                $qty = (int)$p['QTY'];
                $cls = $qty <= 0 ? "badge-red" : "badge-green";
              ?>
              <span class="badge-pill <?= $cls ?>"><?= $qty ?></span>
            </td>
            <td style="display:flex; gap:10px; flex-wrap:wrap;">
              <button class="btn btn-ghost"
                onclick="openEditModal(
                  <?= (int)$p['PRODUCT_ID'] ?>,
                  '<?= htmlspecialchars(addslashes($p['PRODUCT_NAME'])) ?>',
                  '<?= htmlspecialchars(addslashes($p['DESCRIPTION'])) ?>',
                  '<?= (float)$p['PRICE'] ?>',
                  <?= (int)$p['CATEGORY_ID'] ?>
                )">
                <i class="fa-solid fa-pen"></i> Edit
              </button>

              <form action="../../app/admin/product_delete.php" method="POST" style="margin:0;"
                    onsubmit="return confirm('Delete this product? (Inventory will also be deleted)');">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int)$p['PRODUCT_ID'] ?>">
                <button class="btn btn-danger" type="submit">
                  <i class="fa-solid fa-trash"></i> Delete
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>

        <?php if (count($products) === 0): ?>
          <tr><td colspan="6" style="padding:18px;font-weight:800;color:#666;">No products yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ADD MODAL -->
<div class="modal" id="addModal" onclick="modalBackdropClose(event,'addModal')">
  <div class="box">
    <h3>Add Product</h3>

    <form action="../../app/admin/product_create.php" method="POST" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <label>Product Name *</label>
      <input class="input" type="text" name="product_name" required>

      <label>Description (optional)</label>
      <textarea class="input" name="description" placeholder="Example: 500ml, halal, etc"></textarea>

      <label>Product Image *</label>
      <input class="input" type="file" name="image" accept="image/*" required>

      <div class="form-row">
        <div style="flex:1;min-width:220px;">
          <label>Category *</label>
          <select name="category_id" required>
            <option value="">-- Select Category --</option>
            <?php foreach($categories as $c): ?>
              <option value="<?= (int)$c['CATEGORY_ID'] ?>"><?= htmlspecialchars($c['CATEGORY_NAME']) ?></option>
            <?php endforeach; ?>
          </select>
          <div style="margin-top:8px;">
            <a href="categories.php" style="font-weight:900;color:#2f4fa2;text-decoration:none;">
              + Manage categories
            </a>
          </div>
        </div>

        <div style="flex:1;min-width:220px;">
          <label>Price (RM) *</label>
          <input class="input" type="number" step="0.01" min="0" name="price" required>
        </div>
      </div>

      <div class="form-row">
        <div style="flex:1;min-width:220px;">
          <label>Initial Stock *</label>
          <input class="input" type="number" min="0" name="qty" required value="0">
        </div>
      </div>

      <div class="actions">
        <button type="button" class="btn btn-ghost" onclick="closeModal('addModal')">Cancel</button>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save</button>
      </div>
    </form>
  </div>
</div>

<!-- EDIT MODAL -->
<div class="modal" id="editModal" onclick="modalBackdropClose(event,'editModal')">
  <div class="box">
    <h3>Edit Product</h3>

    <form action="../../app/admin/product_update.php" method="POST" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" id="edit_product_id" name="product_id">

      <label>Product Name *</label>
      <input class="input" type="text" id="edit_product_name" name="product_name" required>

      <label>Description (optional)</label>
      <textarea class="input" id="edit_description" name="description"></textarea>

      <label>Change Image (optional)</label>
      <input class="input" type="file" name="image" accept="image/*">

      <div class="form-row">
        <div style="flex:1;min-width:220px;">
          <label>Category *</label>
          <select name="category_id" id="edit_category_id" required>
            <?php foreach($categories as $c): ?>
              <option value="<?= (int)$c['CATEGORY_ID'] ?>"><?= htmlspecialchars($c['CATEGORY_NAME']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div style="flex:1;min-width:220px;">
          <label>Price (RM) *</label>
          <input class="input" type="number" step="0.01" min="0" id="edit_price" name="price" required>
        </div>
      </div>

      <div class="actions">
        <button type="button" class="btn btn-ghost" onclick="closeModal('editModal')">Cancel</button>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Update</button>
      </div>
    </form>
  </div>
</div>

<script>
function openAddModal(){ document.getElementById('addModal').style.display='block'; }
function openEditModal(id, name, desc, price, catId){
  document.getElementById('edit_product_id').value = id;
  document.getElementById('edit_product_name').value = name;
  document.getElementById('edit_description').value = desc || '';
  document.getElementById('edit_price').value = price;
  document.getElementById('edit_category_id').value = catId;
  document.getElementById('editModal').style.display='block';
}
function closeModal(id){ document.getElementById(id).style.display='none'; }
function modalBackdropClose(e, id){ if(e.target.id === id) closeModal(id); }
</script>

<?php require_once "layout_bottom.php"; ?>
