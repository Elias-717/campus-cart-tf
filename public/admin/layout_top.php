<?php
require_once "admin_guard.php";
require_once __DIR__ . "/../../app/utils/csrf.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : "Admin Panel" ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

<style>
:root{
  --royal-blue:#2f4fa2;
  --brand-yellow:#f6ee59;
  --muted-navy:#1f2f5c;
  --text:#2a2a2a;
  --bg:#f4f7ff;
  --card:#ffffff;
  --shadow: 0 12px 28px rgba(0,0,0,0.08);
  --radius: 16px;
}
*{box-sizing:border-box;font-family:Inter,system-ui,Arial,sans-serif;}
body{margin:0;background:var(--bg);color:var(--text);}

.topbar{
  position:sticky;top:0;z-index:50;
  background:var(--royal-blue);color:white;
  padding:14px 16px;
  box-shadow:0 6px 18px rgba(0,0,0,.12);
}
.topbar .wrap{
  max-width:1200px;margin:0 auto;
  display:flex;align-items:center;justify-content:space-between;gap:12px;
}
.brand{display:flex;align-items:center;gap:12px;font-weight:900;}
.badge{
  width:44px;height:44px;border-radius:10px;
  display:flex;align-items:center;justify-content:center;
  background:var(--brand-yellow);color:var(--royal-blue);
  border:2px solid rgba(255,255,255,.9);
}
.pill{
  display:inline-flex;align-items:center;gap:10px;
  padding:10px 14px;border-radius:999px;
  background:rgba(255,255,255,.16);
  border:1px solid rgba(255,255,255,.25);
  color:white;text-decoration:none;font-weight:800;
}

.layout{
  max-width:1200px;
  margin:18px auto;
  padding:0 16px 36px;
  display:grid;
  grid-template-columns: 260px 1fr;
  gap:14px;
}
.side{
  background:var(--card);border-radius:var(--radius);
  box-shadow:var(--shadow);
  padding:14px;
  height:fit-content;
}
.side a{
  display:flex;align-items:center;gap:12px;
  padding:12px 12px;border-radius:12px;
  text-decoration:none;color:#333;font-weight:800;
  border:1px solid rgba(0,0,0,0.06);
  background:#fff;margin-bottom:10px;
}
.side a:hover{background:#edf0ff;}
.side a.active{
  background:rgba(47,79,162,.10);
  border-color:rgba(47,79,162,.25);
  color:var(--muted-navy);
}
.side a.danger{border-color:rgba(255,0,0,.18);color:#b10000;}

.main{
  background:var(--card);border-radius:var(--radius);
  box-shadow:var(--shadow);
  padding:16px;
}

h1{margin:0;color:var(--muted-navy);letter-spacing:-0.6px;}
.sub{color:#666;font-weight:700;margin:6px 0 0;}

.grid4{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-top:14px;}
.kpi{
  padding:16px;border-radius:14px;border:1px solid rgba(0,0,0,0.06);
  background:#fff;
}
.kpi .label{font-weight:900;color:#666;font-size:.9rem;}
.kpi .num{font-weight:900;color:var(--royal-blue);font-size:2rem;margin-top:8px;}
.kpi .icon{float:right;color:rgba(47,79,162,.35);font-size:1.3rem;}

.table-wrap{margin-top:14px;overflow:auto;border-radius:14px;border:1px solid rgba(0,0,0,0.08);background:#fff;}
table{width:100%;border-collapse:collapse;min-width:820px;}
th,td{padding:12px 12px;border-bottom:1px solid rgba(0,0,0,0.06);text-align:left;}
th{background:#f7f8ff;color:#333;font-weight:900;}
td{font-weight:700;color:#444;}
.badge-pill{
  display:inline-flex;align-items:center;gap:8px;
  padding:6px 10px;border-radius:999px;
  font-weight:900;font-size:.82rem;border:1px solid rgba(0,0,0,0.08);
  background:#fff;
}
.badge-green{border-color:#b7e4c7;background:#e8f7ef;color:#1b7f4d;}
.badge-blue{border-color:rgba(47,79,162,.25);background:rgba(47,79,162,.10);color:var(--royal-blue);}
.badge-red{border-color:#ffb3b3;background:#fff0f0;color:#b10000;}

.btn{
    text-decoration :none;
  display:inline-flex;align-items:center;gap:10px;
  padding:10px 12px;border-radius:999px;
  cursor:pointer;font-weight:900;
  border:1px solid rgba(0,0,0,0.10);
  background:#fff;color:var(--muted-navy);
}
.btn-primary{
  border:none;background:linear-gradient(135deg,#2f4fa2,#1c3b8a);
  color:#fff;
  box-shadow:0 10px 20px rgba(47,79,162,.25);
}
.btn-danger{border-color:rgba(255,0,0,.25);color:#b10000;}
.btn:disabled{opacity:.55;cursor:not-allowed;}
.actions{display:flex;gap:10px;flex-wrap:wrap;}
.input, select{
  width:100%;padding:12px 14px;border-radius:12px;
  border:1px solid rgba(0,0,0,0.14);
  outline:none;font-weight:700;

}

.input:focus, select:focus{border-color:rgba(47,79,162,.7);box-shadow:0 0 0 4px rgba(47,79,162,.14);}
.row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
@media (max-width: 980px){
  .layout{grid-template-columns:1fr;}
  table{min-width:700px;}
  .grid4{grid-template-columns:repeat(2,minmax(0,1fr));}
}
@media (max-width: 520px){
  .grid4{grid-template-columns:1fr;}
  .row{grid-template-columns:1fr;}
}

/* ------------------------------
   Admin Global Layout
------------------------------- */

body {
  margin: 0;
  font-family: Inter, sans-serif;
  background: #f4f7ff;
  color: #1f2f5c;
}

.topbar {
  background: #2f4fa2;
  padding: 16px 28px;
  color: white;
  font-weight: 900;
  font-size: 1.2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.topbar .view-btn {
  background: white;
  padding: 10px 16px;
  border-radius: 999px;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 8px;
  color: #2f4fa2;
  text-decoration: none;
}

/* ------------------------------
   Sidebar
------------------------------- */

.layout {
  display: grid;
  grid-template-columns: 240px 1fr;
  min-height: 100vh;
}

.sidebar {
  background: #ffffff;
  padding: 20px;
  border-right: 1px solid #e5e7eb;
}

.sidebar a {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 14px 16px;
  border-radius: 12px;
  margin-bottom: 10px;
  text-decoration: none;
  color: #333;
  font-weight: 800;
  transition: 0.2s ease;
}

.sidebar a:hover,
.sidebar a.active {
  background: #e9edff;
  color: #2f4fa2;
}

.sidebar a.logout {
  background: #ffe9e9;
  color: #c10000;
  border: 1px solid #ffc4c4;
}

.sidebar a.logout:hover {
  background: #ffdcdc;
}

/* ------------------------------
   Content Area
------------------------------- */

.main {
  padding: 30px;
}

h2 {
  margin-top: 0;
  font-size: 1.9rem;
  font-weight: 900;
  color: #1f2f5c;
}

/* ------------------------------
   Cards on Dashboard
------------------------------- */

.dashboard-cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 16px;
}

.card {
  background: #ffffff;
  padding: 22px;
  border-radius: 16px;
  text-align: center;
  font-weight: 800;
  box-shadow: 0 10px 20px rgba(0,0,0,0.06);
}

.card .number {
  margin-top: 8px;
  font-size: 2.4rem;
  color: #2f4fa2;
}

/* ------------------------------
   Tables
------------------------------- */

.table-wrapper {
  width: 100%;
  overflow-x: auto;
  background: white;
  border-radius: 16px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.05);
  padding: 10px;
}

.admin-table {
  width: 100%;
  border-collapse: collapse;
}

.admin-table th {
  background: #f0f3ff;
  padding: 14px;
  text-align: left;
  text-transform: uppercase;
  font-size: .85rem;
  color: #555;
  font-weight: 900;
}

.admin-table td {
  padding: 16px;
  border-bottom: 1px solid #eee;
  font-weight: 700;
}

/* ------------------------------
   Dropdown + Buttons
------------------------------- */

.role-select {
  padding: 10px;
  border-radius: 10px;
  background: #f8f9ff;
  border: 1px solid #cdd4ff;
  font-weight: 800;
}

.btn-save {
  padding: 10px 18px;
  border-radius: 999px;
  background: #2f4fa2;
  color: white;
  font-weight: 900;
  border: none;
  cursor: pointer;
}

.btn-save:hover {
  background: #253d7e;
}

.btn-delete {
  padding: 10px 18px;
  border-radius: 999px;
  background: #ffe8e8;
  color: #bb0000;
  border: 1px solid #ffb3b3;
  font-weight: 900;
  cursor: pointer;
}

.btn-delete:hover {
  background: #ffd3d3;
}

.actions-cell {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

/* ------------------------------
   Responsive Enhancements
------------------------------- */

@media (max-width: 900px) {
  .layout {
    grid-template-columns: 1fr;
  }
  .sidebar {
    display: none;
  }
}

@media (max-width: 600px) {
  .btn-save, .btn-delete {
    padding: 8px 14px;
    font-size: .8rem;
  }
  .role-select {
    width: 110px;
  }
}
   
   
/* =========================================
   Admin Responsive + Table + Toast + Modal
========================================= */
.table-wrap{ overflow:auto; border-radius:14px; border:1px solid rgba(0,0,0,.08); background:#fff; }
table{ width:100%; border-collapse:collapse; min-width: 820px; }
thead th{
  text-align:left; padding:14px 12px; font-weight:900; color:#1f2f5c;
  background:#f6f8ff; border-bottom:1px solid rgba(0,0,0,.08);
}
tbody td{ padding:14px 12px; border-bottom:1px solid rgba(0,0,0,.06); vertical-align:middle; }
tbody tr:hover{ background:#fafbff; }

.badge-pill{
  display:inline-flex; align-items:center; gap:6px;
  padding:6px 10px; border-radius:999px; font-weight:900; font-size:.82rem;
  border:1px solid rgba(0,0,0,.08);
}
.badge-blue{ background:rgba(47,79,162,.10); color:#2f4fa2; border-color:rgba(47,79,162,.18); }
.badge-green{ background:rgba(27,127,77,.10); color:#1b7f4d; border-color:rgba(27,127,77,.18); }
.badge-red{ background:rgba(177,0,0,.10); color:#b10000; border-color:rgba(177,0,0,.18); }

.form-row{ display:flex; gap:12px; flex-wrap:wrap; margin:14px 0; }
.input, select, textarea{
  width:100%; padding:12px 14px; border-radius:12px;
  border:1px solid rgba(0,0,0,.14); outline:none; font-weight:700;
  background:#fff;
}
.input:focus, select:focus, textarea:focus{
  border-color: rgba(47,79,162,.65);
  box-shadow: 0 0 0 4px rgba(47,79,162,.12);
}
textarea{ resize:vertical; min-height: 88px; }

.btn{ border:none; padding:11px 14px; border-radius:999px; cursor:pointer; font-weight:900; display:inline-flex; align-items:center; gap:10px; }
.btn-primary{ background:linear-gradient(135deg,#2f4fa2,#1c3b8a); color:#fff; box-shadow:0 10px 20px rgba(47,79,162,.25); }
.btn-ghost{ background:rgba(0,0,0,.04); border:1px solid rgba(0,0,0,.10); color:#1f2f5c; }
.btn-danger{ background:rgba(177,0,0,.10); border:1px solid rgba(177,0,0,.20); color:#b10000; }
.btn:disabled{ opacity:.55; cursor:not-allowed; }

.card{
  background:#fff; border:1px solid rgba(0,0,0,.06);
  border-radius:16px; box-shadow:0 12px 28px rgba(0,0,0,.08);
  padding:16px;
}

/* Toast */
.toast{
  position: fixed; top: 18px; right: 18px; z-index: 999999;
  min-width: 280px; max-width: 380px;
  padding: 14px 16px; border-radius: 14px;
  box-shadow: 0 12px 28px rgba(0,0,0,.14);
  display:flex; align-items:flex-start; gap: 12px;
  animation: slideIn .25s ease;
}
.toast.success{ background:linear-gradient(135deg,#e8f7ef,#f4fff8); border:1px solid #b7e4c7; color:#1b7f4d; }
.toast.error{ background:linear-gradient(135deg,#fff0f0,#fff8f8); border:1px solid #ffb3b3; color:#b10000; }
.toast .icon{ font-size:1.2rem; margin-top:2px; }
.toast .msg{ font-weight:900; line-height:1.25; }
.toast .close{ margin-left:auto; border:none; background:transparent; font-size:1.1rem; cursor:pointer; color:inherit; opacity:.85; }

@keyframes slideIn{ from{ transform:translateY(-6px); opacity:0; } to{ transform:translateY(0); opacity:1; } }

/* Modal */
.modal{
  display:none; position:fixed; inset:0; background:rgba(0,0,0,.45);
  z-index: 999998; padding:18px;
}
.modal .box{
  max-width: 620px; width:100%;
  margin: 70px auto;
  background:#fff; border-radius:16px;
  padding:18px; box-shadow:0 12px 28px rgba(0,0,0,.16);
  border:1px solid rgba(0,0,0,.06);
}
.modal h3{ margin:0 0 10px; color:#1f2f5c; }
.modal .actions{ display:flex; justify-content:flex-end; gap:10px; margin-top:12px; }

/* Responsive */
@media (max-width: 900px){
  table{ min-width: 760px; }
}
@media (max-width: 520px){
  .toast{ left: 12px; right: 12px; max-width: unset; }
  .modal .box{ margin: 40px auto; padding: 16px; }
}

</style>
</head>
<body>

<div class="topbar">
  <div class="wrap">
    <div class="brand">
      <div class="badge">TF</div>
      <div>CampusCart Admin</div>
    </div>
    
  </div>
</div>

<div class="layout">
    <div class="side">
    <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])==='dashboard.php'?'active':'' ?>">
      <i class="fa-solid fa-gauge"></i> Dashboard
    </a>
    <a href="users.php" class="<?= basename($_SERVER['PHP_SELF'])==='users.php'?'active':'' ?>">
      <i class="fa-solid fa-users"></i> Users
    </a>
    <a href="products.php" class="<?= basename($_SERVER['PHP_SELF'])==='products.php'?'active':'' ?>">
      <i class="fa-solid fa-box"></i> Products
    </a>

    <a href="categories.php" class="<?= basename($_SERVER['PHP_SELF'])==='categories.php'?'active':'' ?>">
      <i class="fa-solid fa-tags"></i> Categories
    </a>

    <a href="inventory.php" class="<?= basename($_SERVER['PHP_SELF'])==='inventory.php'?'active':'' ?>">
      <i class="fa-solid fa-warehouse"></i> Inventory
    </a>
    
    <a href="orders.php" class="<?= basename($_SERVER['PHP_SELF'])==='orders.php'?'active':'' ?>">
      <i class="fa-solid fa-receipt"></i> Orders
    </a>


   
   
    <hr style="margin:12px 0; border:none; border-top:1px solid rgba(0,0,0,0.08);">
    
    <a href="logout_admin.php" class="danger">
      <i class="fa-solid fa-right-from-bracket"></i> Logout
    </a>

  </div>

<?php
// Toast message from query string
$toast = null;
if (isset($_GET['success'])) $toast = ["success", $_GET['success']];
if (isset($_GET['error'])) $toast = ["error", $_GET['error']];
?>

<?php if ($toast): ?>
  <div class="toast <?= $toast[0] ?>" id="toast">
    <div class="icon">
      <?php if ($toast[0] === "success"): ?>
        <i class="fa-solid fa-circle-check"></i>
      <?php else: ?>
        <i class="fa-solid fa-triangle-exclamation"></i>
      <?php endif; ?>
    </div>
    <div class="msg"><?= htmlspecialchars($toast[1]) ?></div>
    <button class="close" onclick="closeToast()">&times;</button>
  </div>

  <script>
    function closeToast(){
      const t = document.getElementById('toast');
      if(!t) return;
      t.style.opacity='0';
      t.style.transform='translateY(-6px)';
      setTimeout(()=>t.remove(),250);
      history.replaceState({}, "", window.location.pathname); // remove query so refresh won't show again
    }
    setTimeout(()=>{ if(document.getElementById('toast')) closeToast(); }, 2500);
  </script>
<?php endif; ?>

  <div class="main">
