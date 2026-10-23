<?php
require_once "rider_guard.php";
require_once "../../app/config/db.php";
require_once __DIR__ . "/../../app/utils/csrf.php";

$db = DB::connect();
// $riderId is already set by rider_guard.php (from the logged-in rider's USER_ID)

$stmt = $db->prepare("
  SELECT d.DELIVERY_ID, d.DELIVERY_STATUS, d.ASSIGNED_DATE,
         o.ORDER_ID, o.TOTAL_AMOUNT,
         u.NAME AS CUSTOMER_NAME
  FROM DELIVERY_ASSIGNMENT d
  JOIN `ORDER` o ON o.ORDER_ID = d.ORDER_ID
  JOIN `USER` u ON u.USER_ID = o.USER_ID
  WHERE d.RIDER_ID = ?
  ORDER BY d.ASSIGNED_DATE DESC
");
$stmt->execute([$riderId]);
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>My Deliveries</title>
<style>
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #ddd}
button{padding:6px 10px}
</style>
</head>
<body>

<h2>My Assigned Deliveries</h2>

<table>
<tr>
<th>Order</th>
<th>Customer</th>
<th>Total</th>
<th>Status</th>
<th>Update</th>
</tr>

<?php foreach($rows as $r): ?>
<tr>
<td>#<?= $r['ORDER_ID'] ?></td>
<td><?= htmlspecialchars($r['CUSTOMER_NAME']) ?></td>
<td>RM <?= number_format($r['TOTAL_AMOUNT'],2) ?></td>
<td><?= $r['DELIVERY_STATUS'] ?></td>
<td>
<form method="POST" action="../../app/rider/update_delivery_status.php">
<?= csrf_field() ?>
<input type="hidden" name="delivery_id" value="<?= $r['DELIVERY_ID'] ?>">
<select name="status">
<option value="assigned">Assigned</option>
<option value="picked_up">Picked Up</option>
<option value="on_the_way">On The Way</option>
<option value="delivered">Delivered</option>
</select>
<button>Save</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>
