<?php
require_once __DIR__ . "/rider_guard.php";
require_once __DIR__ . "/../../app/config/db.php";

$db = DB::connect();
$active = 'dashboard';

// Active deliveries
$stmt = $db->prepare("
    SELECT COUNT(*) AS c
    FROM DELIVERY_ASSIGNMENT
    WHERE RIDER_ID = ? 
      AND DELIVERY_STATUS IN ('assigned','picked_up','on_the_way')
");
$stmt->execute([$riderId]);
$countAssigned = (int)$stmt->fetch()['c'];

// Waiting pickup
$stmt = $db->prepare("
    SELECT COUNT(*) AS c
    FROM DELIVERY_ASSIGNMENT
    WHERE RIDER_ID = ? 
      AND DELIVERY_STATUS = 'assigned'
");
$stmt->execute([$riderId]);
$pendingPick = (int)$stmt->fetch()['c'];

// On the way
$stmt = $db->prepare("
    SELECT COUNT(*) AS c
    FROM DELIVERY_ASSIGNMENT
    WHERE RIDER_ID = ? 
      AND DELIVERY_STATUS = 'on_the_way'
");
$stmt->execute([$riderId]);
$onTheWay = (int)$stmt->fetch()['c'];

// Completed
$stmt = $db->prepare("
    SELECT COUNT(*) AS c
    FROM DELIVERY_ASSIGNMENT
    WHERE RIDER_ID = ? 
      AND DELIVERY_STATUS = 'delivered'
");
$stmt->execute([$riderId]);
$completed = (int)$stmt->fetch()['c'];

// Recent
$stmt = $db->prepare("
  SELECT d.DELIVERY_ID, d.DELIVERY_STATUS, d.ASSIGNED_DATE,
         o.ORDER_ID, o.TOTAL_AMOUNT
  FROM DELIVERY_ASSIGNMENT d
  JOIN `ORDER` o ON o.ORDER_ID = d.ORDER_ID
  WHERE d.RIDER_ID = ?
  ORDER BY d.ASSIGNED_DATE DESC
  LIMIT 6
");
$stmt->execute([$riderId]);
$recent = $stmt->fetchAll();

include __DIR__ . "/_layout_top.php";
  
?>

<div class="page-head">
  <div>
    <h1>Dashboard</h1>
    <p>Quick overview of your assigned deliveries.</p>
  </div>
</div>

<div class="kpis">
  <div class="kpi">
    <div class="label">Active Deliveries</div>
    <div class="value"><?= ($pendingPick + $onTheWay + ($countAssigned ? 0 : 0)) ?></div>
  </div>
  <div class="kpi">
    <div class="label">Waiting Pickup</div>
    <div class="value"><?= $pendingPick ?></div>
  </div>
  <div class="kpi">
    <div class="label">On The Way</div>
    <div class="value"><?= $onTheWay ?></div>
  </div>
  <div class="kpi">
    <div class="label">Completed</div>
    <div class="value"><?= $completed ?></div>
  </div>
</div>

<div class="card">
  <div class="page-head" style="margin-bottom:12px;">
    <div>
      <h1 style="font-size:18px;">Recent Deliveries</h1>
      <p style="margin-top:4px;">Latest assigned deliveries for you.</p>
    </div>
    <div class="actions">
      <a class="btn btn-primary" href="deliveries.php">View All</a>
    </div>
  </div>

  <table class="table">
    <thead>
      <tr>
        <th>Delivery</th>
        <th>Order</th>
        <th>Status</th>
        <th>Assigned</th>
        <th>Total</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$recent): ?>
        <tr><td colspan="6">No deliveries yet.</td></tr>
      <?php else: ?>
        <?php foreach($recent as $r): ?>
          <tr>
            <td>#<?= (int)$r['DELIVERY_ID'] ?></td>
            <td>#<?= (int)$r['ORDER_ID'] ?></td>
            <td>
              <span class="pill <?= htmlspecialchars($r['DELIVERY_STATUS']) ?>">
                <?= htmlspecialchars($r['DELIVERY_STATUS']) ?>
              </span>
            </td>
            <td><?= htmlspecialchars($r['ASSIGNED_DATE']) ?></td>
            <td>RM <?= number_format((float)$r['TOTAL_AMOUNT'], 2) ?></td>
            <td><a class="btn btn-soft" href="delivery_view.php?id=<?= (int)$r['DELIVERY_ID'] ?>">Open</a></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . "/_layout_bottom.php"; ?>
