<?php
$pageTitle = "Inventory | Admin";
require_once "admin_guard.php";
require_once "layout_top.php";
require_once "../../app/config/db.php";

$db = DB::connect();

$rows = $db->query("
  SELECT p.PRODUCT_ID, p.PRODUCT_NAME, c.CATEGORY_NAME,
         COALESCE(i.QUANTITY_AVAILABLE,0) AS QTY
  FROM PRODUCT p
  JOIN CATEGORY c ON c.CATEGORY_ID = p.CATEGORY_ID
  LEFT JOIN INVENTORY i ON i.PRODUCT_ID = p.PRODUCT_ID
  ORDER BY p.PRODUCT_ID ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Inventory</h1>
<div class="sub">Update stock quantities for products.</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID</th><th>Product</th><th>Category</th><th>Stock</th><th>Update</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><?= (int)$r['PRODUCT_ID'] ?></td>
            <td style="font-weight:900;color:#1f2f5c;"><?= htmlspecialchars($r['PRODUCT_NAME']) ?></td>
            <td><span class="badge-pill badge-blue"><?= htmlspecialchars($r['CATEGORY_NAME']) ?></span></td>
            <td><span class="badge-pill <?= ((int)$r['QTY']<=0?'badge-red':'badge-green') ?>"><?= (int)$r['QTY'] ?></span></td>
            <td>
              <form method="POST" action="../../app/admin/inventory_update.php">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= $r['PRODUCT_ID'] ?>">
                <input type="number" name="quantity" value="<?= $r['QTY'] ?>" required>
                <button class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save</button>
</form>

            </td>
          </tr>
        <?php endforeach; ?>
        <?php if(count($rows)===0): ?>
          <tr><td colspan="5" style="padding:18px;font-weight:800;color:#666;">No products yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php if (isset($_GET['updated'])): ?>
<div class="toast success" id="toast">
  <i class="fa-solid fa-circle-check"></i> Stock updated successfully!
</div>
<script>
setTimeout(()=>{ document.getElementById('toast').remove(); },2000);
</script>
<?php endif; ?>

<?php require_once "layout_bottom.php"; ?>
