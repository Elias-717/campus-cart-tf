<?php
require_once __DIR__ . "/rider_guard.php";
require_once "../../app/config/db.php";

$db = DB::connect();

$tab = $_GET['tab'] ?? 'active';
$active = ($tab === 'completed') ? 'completed' : 'deliveries';

if ($tab === 'completed') {
  $statusSql = "d.DELIVERY_STATUS = 'delivered'";
} else {
  $statusSql = "d.DELIVERY_STATUS IN ('assigned','picked_up','on_the_way')";
}

$stmt = $db->prepare("
  SELECT
    d.DELIVERY_ID, d.DELIVERY_STATUS, d.ASSIGNED_DATE,
    o.ORDER_ID, o.ORDER_DATE, o.TOTAL_AMOUNT, o.ORDER_STATUS,
    u.NAME AS customer_name, u.CONTACT_NUMBER AS customer_phone,
    a.HOSTEL_NAME, a.ROOM_NUMBER, a.ADDRESS_DETAILS
  FROM DELIVERY_ASSIGNMENT d
  JOIN `ORDER` o ON o.ORDER_ID = d.ORDER_ID
  JOIN `USER` u ON u.USER_ID = o.USER_ID
  LEFT JOIN DELIVERY_ADDRESS a ON a.USER_ID = u.USER_ID
  WHERE d.RIDER_ID = ? AND $statusSql
  ORDER BY d.ASSIGNED_DATE DESC
");
$stmt->execute([$riderId]);
$rows = $stmt->fetchAll();

include __DIR__ . "/_layout_top.php";
?>

<div class="page-head">
  <div>
    <h1><?= $tab === 'completed' ? "Completed Deliveries" : "My Deliveries" ?></h1>
    <p><?= $tab === 'completed' ? "All delivered orders history." : "Pick up and update delivery progress." ?></p>
  </div>
  <div class="actions">
    <?php if ($tab === 'completed'): ?>
      <a class="btn btn-soft" href="deliveries.php">View Active</a>
    <?php else: ?>
      <a class="btn btn-soft" href="deliveries.php?tab=completed">View Completed</a>
    <?php endif; ?>
  </div>
</div>

<table class="table">
  <thead>
    <tr>
      <th>Delivery</th>
      <th>Customer</th>
      <th>Hostel / Room</th>
      <th>Status</th>
      <th>Total</th>
      <th>Assigned</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
    <?php if (!$rows): ?>
      <tr><td colspan="7">No deliveries found.</td></tr>
    <?php else: ?>
      <?php foreach($rows as $d): ?>
        <tr>
          <td>#<?= (int)$d['DELIVERY_ID'] ?> <div class="small">Order #<?= (int)$d['ORDER_ID'] ?></div></td>
          <td>
            <strong><?= htmlspecialchars($d['customer_name']) ?></strong>
            <div class="small">📞 <?= htmlspecialchars($d['customer_phone'] ?? '-') ?></div>
          </td>
          <td>
            <?= htmlspecialchars($d['HOSTEL_NAME'] ?? '-') ?> / <?= htmlspecialchars($d['ROOM_NUMBER'] ?? '-') ?>
            <div class="small"><?= htmlspecialchars($d['ADDRESS_DETAILS'] ?? '') ?></div>
          </td>
          <td>
            <span class="pill <?= htmlspecialchars($d['DELIVERY_STATUS']) ?>">
              <?= htmlspecialchars($d['DELIVERY_STATUS']) ?>
            </span>
          </td>
          <td>RM <?= number_format((float)$d['TOTAL_AMOUNT'], 2) ?></td>
          <td><?= htmlspecialchars($d['ASSIGNED_DATE']) ?></td>
          <td><a class="btn btn-primary" href="delivery_view.php?id=<?= (int)$d['DELIVERY_ID'] ?>">Manage</a></td>
        </tr>
      <?php endforeach; ?>
    <?php endif; ?>
  </tbody>
</table>

<?php include __DIR__ . "/_layout_bottom.php"; ?>
