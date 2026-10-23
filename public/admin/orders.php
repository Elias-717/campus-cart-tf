<?php
$pageTitle = "Orders | Admin";
require_once "layout_top.php";
require_once "../../app/config/db.php";
$db = DB::connect();

$orders = $db->query("
  SELECT o.ORDER_ID, o.ORDER_DATE, o.ORDER_STATUS, o.USER_ID, o.TOTAL_AMOUNT,
         u.NAME AS USER_NAME, u.EMAIL
  FROM `ORDER` o
  JOIN `USER` u ON u.USER_ID = o.USER_ID
  ORDER BY o.ORDER_ID DESC
")->fetchAll(PDO::FETCH_ASSOC);

$statuses = ["pending","processing","delivered","cancelled"];
?>

<h1>Orders</h1>
<div class="sub">View orders and update order status.</div>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Order ID</th><th>Date</th><th>User</th><th>Email</th><th>Total</th><th>Status</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td>#<?= (int)$o['ORDER_ID'] ?></td>
          <td><?= htmlspecialchars(date("d M Y, h:i A", strtotime($o['ORDER_DATE']))) ?></td>
          <td><?= htmlspecialchars($o['USER_NAME']) ?></td>
          <td><?= htmlspecialchars($o['EMAIL']) ?></td>
          <td>RM <?= number_format((float)$o['TOTAL_AMOUNT'], 2) ?></td>
          <td>
            <?php
              $st = strtolower($o['ORDER_STATUS']);
              $cls = "badge-blue";
              if ($st === "delivered") $cls="badge-green";
              if ($st === "cancelled") $cls="badge-red";
            ?>
            <span class="badge-pill <?= $cls ?>"><?= htmlspecialchars($o['ORDER_STATUS']) ?></span>
          </td>
          <td>
            <form method="POST" action="../../app/admin/order_update_status.php" style="display:flex;gap:10px;align-items:center;margin:0;">
              <?= csrf_field() ?>
              <input type="hidden" name="order_id" value="<?= (int)$o['ORDER_ID'] ?>">
              <select name="status" style="max-width:180px;">
                <?php foreach ($statuses as $s): ?>
                  <option value="<?= $s ?>" <?= ($s === strtolower($o['ORDER_STATUS']))?'selected':'' ?>>
                    <?= ucfirst($s) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <button class="btn btn-primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> Update</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require_once "layout_bottom.php"; ?>
