<?php
$pageTitle = "Categories | Admin";
require_once "admin_guard.php";
require_once "layout_top.php";
require_once "../../app/config/db.php";

$db = DB::connect();

$cats = $db->query("SELECT CATEGORY_ID, CATEGORY_NAME FROM CATEGORY ORDER BY CATEGORY_ID ASC")
  ->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Categories</h1>
<div class="sub">Create and delete categories used by products.</div>

<div class="card">
  <form class="form-row" action="../../app/admin/category_create.php" method="POST" style="margin:0;">
    <?= csrf_field() ?>
    <div style="flex:1;min-width:220px;">
      <input class="input" name="category_name" placeholder="New category name..." required>
    </div>
    <button class="btn btn-primary" type="submit"><i class="fa-solid fa-plus"></i> Add</button>
    <a class="btn btn-ghost" href="products.php"><i class="fa-solid fa-arrow-left"></i> Back</a>
  </form>
</div>

<div class="card" style="margin-top:14px;">
  <div class="table-wrap">
    <table>
      <thead><tr><th>ID</th><th>Name</th><th style="width:160px;">Action</th></tr></thead>
      <tbody>
        <?php foreach($cats as $c): ?>
          <tr>
            <td><?= (int)$c['CATEGORY_ID'] ?></td>
            <td style="font-weight:900;color:#1f2f5c;"><?= htmlspecialchars($c['CATEGORY_NAME']) ?></td>
            <td>
              <form action="../../app/admin/category_delete.php" method="POST" style="margin:0;"
                    onsubmit="return confirm('Delete this category? Products using it cannot exist.');">
                <?= csrf_field() ?>
                <input type="hidden" name="category_id" value="<?= (int)$c['CATEGORY_ID'] ?>">
                <button class="btn btn-danger" type="submit"><i class="fa-solid fa-trash"></i> Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if(count($cats)===0): ?>
          <tr><td colspan="3" style="padding:18px;font-weight:800;color:#666;">No categories yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once "layout_bottom.php"; ?>
