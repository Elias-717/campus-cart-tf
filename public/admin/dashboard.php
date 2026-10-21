<?php
$pageTitle = "Dashboard | Admin";
require_once "layout_top.php";
require_once "../../app/config/db.php";

$db = DB::connect();

$totalUsers = (int)$db->query("SELECT COUNT(*) FROM `USER`")->fetchColumn();
$totalProducts = (int)$db->query("SELECT COUNT(*) FROM PRODUCT")->fetchColumn();
$totalOrders = (int)$db->query("SELECT COUNT(*) FROM `ORDER`")->fetchColumn();
$totalAddresses = (int)$db->query("SELECT COUNT(*) FROM DELIVERY_ADDRESS")->fetchColumn();
?>

<h1>Dashboard</h1>
<div class="sub">Quick overview of your database.</div>

<div class="grid4">
  <div class="kpi"><i class="fa-solid fa-users icon"></i><div class="label">Total Users</div><div class="num"><?= $totalUsers ?></div></div>
  <div class="kpi"><i class="fa-solid fa-box icon"></i><div class="label">Total Products</div><div class="num"><?= $totalProducts ?></div></div>
  <div class="kpi"><i class="fa-solid fa-receipt icon"></i><div class="label">Total Orders</div><div class="num"><?= $totalOrders ?></div></div>
  <div class="kpi"><i class="fa-solid fa-location-dot icon"></i><div class="label">Total Addresses</div><div class="num"><?= $totalAddresses ?></div></div>
</div>

<?php require_once "layout_bottom.php"; ?>
