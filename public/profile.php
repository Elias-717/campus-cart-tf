<?php
session_start();


if (!isset($_SESSION['USER_ID'])) {
    header("Location: login.html");
    exit;
}

require_once "../app/config/db.php";
require_once "../app/utils/csrf.php";
$db = DB::connect();

$user_id = $_SESSION['USER_ID'];

// Get user + role name
$stmt = $db->prepare("
    SELECT u.USER_ID, u.NAME, u.EMAIL, u.CONTACT_NUMBER, u.ROLE_ID, r.ROLE_NAME, u.CREATED_AT
    FROM `USER` u
    JOIN ROLE r ON u.ROLE_ID = r.ROLE_ID
    WHERE u.USER_ID = ?
");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    // session exists but user missing
    session_destroy();
    header("Location: login.html");
    exit;
}

// Fetch ONLY default address
$addrStmt = $db->prepare("
    SELECT ADDRESS_ID, ADDRESS_DETAILS, HOSTEL_NAME, ROOM_NUMBER
    FROM DELIVERY_ADDRESS
    WHERE USER_ID = ? AND IS_DEFAULT = 1
    LIMIT 1
");
$addrStmt->execute([$user_id]);
$defaultAddress = $addrStmt->fetch(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>My Account | CampusCart</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

<style>
  :root{
    --royal-blue:#2f4fa2;
    --brand-yellow:#f6ee59;
    --muted-navy:#1f2f5c;
    --soft-white:#fafafa;
    --light-gray:#e6e6e6;
    --charcoal:#333;
    --card:#ffffff;
    --shadow: 0 12px 28px rgba(0,0,0,0.08);
    --radius: 16px;
    --transition: all .25s ease;
  }

  *{box-sizing:border-box;font-family: Inter, sans-serif;}
  body{
    margin:0;
    background: linear-gradient(180deg, #f4f7ff, #ffffff);
    color: var(--charcoal);
  }

  /* Top Header inside Profile page */
  .account-topbar{
    background: var(--royal-blue);
    color: white;
    padding: 18px 18px;
    position: sticky;
    top: 0;
    z-index: 20;
    box-shadow: 0 6px 18px rgba(0,0,0,.12);
  }

  .account-topbar .wrap{
    max-width: 1100px;
    margin: 0 auto;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap: 16px;
  }

  .brand{
    display:flex;
    align-items:center;
    gap: 12px;
  }
  .brand-badge{
    width: 44px; height:44px;
    background: var(--brand-yellow);
    color: var(--royal-blue);
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:900;
    border-radius: 10px;
    border: 2px solid rgba(255,255,255,.9);
  }
  .brand-title{
    font-weight: 900;
    letter-spacing: -0.5px;
    font-size: 1.2rem;
  }
  .top-actions{
    display:flex;
    align-items:center;
    gap: 10px;
  }
  .pill{
    display:inline-flex;
    align-items:center;
    gap:10px;
    padding: 10px 14px;
    border-radius: 999px;
    background: rgba(255,255,255,.15);
    border: 1px solid rgba(255,255,255,.25);
    color:white;
    text-decoration:none;
    transition: var(--transition);
    cursor:pointer;
    font-weight: 700;
    font-size: .92rem;
  }
  .pill:hover{ transform: translateY(-1px); background: rgba(255,255,255,.22); }

  /* Layout */
  .container{
    max-width: 1100px;
    margin: 26px auto;
    padding: 0 18px 30px;
    display:grid;
    grid-template-columns: 320px 1fr;
    gap: 18px;
  }

  .card{
    background: var(--card);
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
  }

  /* Left sidebar */
  .sidebar{
    padding: 18px;
    position: sticky;
    top: 92px;
    height: fit-content;
  }
  .avatar-row{
    display:flex;
    align-items:center;
    gap: 12px;
    padding: 14px;
    border-radius: 14px;
    background: linear-gradient(135deg, rgba(47,79,162,.10), rgba(246,238,89,.18));
    border: 1px solid rgba(47,79,162,.12);
  }
  .avatar{
    width: 54px; height:54px;
    border-radius: 16px;
    background: var(--royal-blue);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-weight:900;
    font-size: 1.2rem;
    box-shadow: 0 10px 18px rgba(47,79,162,.25);
  }
  .avatar-meta{ flex:1; }
  .avatar-meta .name{
    font-weight: 900;
    font-size: 1.05rem;
    color: var(--muted-navy);
    line-height: 1.1;
  }
  .avatar-meta .role{
    margin-top: 4px;
    display:inline-flex;
    align-items:center;
    gap: 6px;
    font-size: .82rem;
    font-weight: 800;
    color: var(--royal-blue);
    background: rgba(47,79,162,.10);
    padding: 6px 10px;
    border-radius: 999px;
    border: 1px solid rgba(47,79,162,.16);
  }

  .menu{
    margin-top: 14px;
    display:flex;
    flex-direction:column;
    gap: 8px;
  }
  .menu a{
    text-decoration:none;
    color: var(--charcoal);
    padding: 12px 12px;
    border-radius: 12px;
    display:flex;
    align-items:center;
    gap: 10px;
    font-weight: 700;
    border: 1px solid rgba(0,0,0,0.06);
    background: #fff;
    transition: var(--transition);
  }
  .menu a:hover{
    transform: translateX(2px);
    border-color: rgba(47,79,162,.25);
    box-shadow: 0 10px 18px rgba(0,0,0,.06);
  }
  .menu a.active{
    background: rgba(47,79,162,.10);
    border-color: rgba(47,79,162,.25);
    color: var(--muted-navy);
  }
  .menu a.logout{
    border-color: rgba(255,0,0,.18);
    color: #b10000;
  }

  /* Main content */
  .main{
    padding: 18px;
  }

  .headline{
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap: 12px;
    padding: 16px 16px 0;
  }
  .headline h2{
    margin:0;
    font-size: 1.5rem;
    color: var(--muted-navy);
    letter-spacing: -0.6px;
  }
  .headline p{
    margin: 6px 0 0;
    color:#666;
    font-weight:600;
    font-size: .95rem;
  }

  .grid{
    display:grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    padding: 16px;
  }

  .mini{
    padding: 14px;
    border-radius: 14px;
    border: 1px solid rgba(0,0,0,0.06);
    background: #fff;
  }
  .mini .k{
    font-size: .78rem;
    color:#777;
    font-weight:800;
    text-transform: uppercase;
    letter-spacing: .5px;
  }
  .mini .v{
    margin-top: 6px;
    font-size: 1.05rem;
    font-weight: 900;
    color: var(--muted-navy);
  }

  /* Form card */
  .form-card{
    margin: 0 16px 16px;
    padding: 16px;
    border-radius: 16px;
    border: 1px solid rgba(0,0,0,0.06);
    /* background: linear-gradient(180deg, rgba(47,79,162,.06), rgba(255,255,255,1)); */
    background: #ffffff;
  }

  .form-title{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap: 10px;
    margin-bottom: 12px;
  }
  .form-title h3{
    margin:0;
    color: var(--muted-navy);
    font-size: 1.15rem;
    letter-spacing: -0.3px;
  }
  .note{
    font-size: .85rem;
    color:#666;
    font-weight: 600;
  }

  .row{
    display:grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
  }
  .field{
    display:flex;
    flex-direction:column;
    gap: 6px;
    margin-bottom: 12px;
  }
  label{
    font-size: .86rem;
    font-weight: 800;
    color:#555;
  }
  input{
    width: 100%;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid rgba(0,0,0,0.14);
    outline: none;
    font-size: 0.95rem;
    background: rgba(255,255,255,.9);
    transition: var(--transition);
  }
  input:focus{
    border-color: rgba(47,79,162,.7);
    box-shadow: 0 0 0 4px rgba(47,79,162,.14);
  }
  input[disabled]{
    opacity: .75;
    cursor: not-allowed;
    background: #f6f6f6;
  }

  .actions{
    display:flex;
    justify-content:space-between;
    gap: 10px;
    margin-top: 10px;
  }
  .btn{
    border:none;
    padding: 12px 16px;
    border-radius: 999px;
    cursor:pointer;
    font-weight: 900;
    transition: var(--transition);
    display:inline-flex;
    align-items:center;
    gap: 10px;
  }
  .btn-primary{
    background: linear-gradient(135deg, #2f4fa2, #1c3b8a);
    color:white;
    box-shadow: 0 10px 20px rgba(47,79,162,.28);
  }
  .btn-primary:hover{ transform: translateY(-1px); box-shadow: 0 14px 26px rgba(47,79,162,.36); }
  .btn-ghost{
    background: rgba(0,0,0,0.04);
    color: var(--muted-navy);
    border: 1px solid rgba(0,0,0,0.08);
  }
  .btn-ghost:hover{ background: rgba(0,0,0,0.06); }

  /* Address preview */
  .section{
    margin: 0 16px 16px;
    padding: 16px;
    border-radius: 16px;
    border: 1px solid rgba(0,0,0,0.06);
    background: #fff;
  }
  .section h3{
    margin:0 0 10px;
    color: var(--muted-navy);
    font-size: 1.05rem;
  }
  .addr{
    padding: 12px;
    border-radius: 14px;
    border: 1px solid rgba(0,0,0,0.06);
    background: #fafbff;
    margin-bottom: 10px;
  }
  .addr .line1{ font-weight: 900; color: var(--muted-navy); }
  .addr .line2{ color:#666; font-weight: 600; margin-top: 4px; font-size: .92rem; }

  /* Responsive */
  @media (max-width: 900px){
    .container{ grid-template-columns: 1fr; }
    .sidebar{ position: relative; top: auto; }
  }
  @media (max-width: 640px){
    .row{ grid-template-columns: 1fr; }
    .grid{ grid-template-columns: 1fr; }
    .headline{ padding: 16px 16px 0; }
  }

  /* =========================================
   📱 MOBILE SIDEBAR (BURGER MENU)
========================================= */

.burger-btn {
  display: none;
}

/* Mobile only */
@media (max-width: 900px) {
  .burger-btn {
    display: inline-flex;
  }

  /* Hide sidebar by default */
  .sidebar {
    position: fixed;
    top: 0;
    left: -100%;
    width: 280px;
    height: 100vh;
    z-index: 9999;
    transition: left 0.3s ease;
    overflow-y: auto;
  }

  /* Show sidebar when active */
  .sidebar.active {
    left: 0;
  }

  /* Dark overlay */
  .sidebar-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.45);
    z-index: 9998;
    display: none;
  }

  .sidebar-overlay.active {
    display: block;
  }
}

.form-title {
  flex-direction: column;
  align-items: flex-start;
}

input {
  border-radius: 10px;
}

.btn{
  padding: 10px 14px;
  font-size: 0.9rem;
}
.success-alert {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 14px 18px;
  margin: 16px;
  border-radius: 14px;
  background: linear-gradient(135deg, #e8f7ef, #f4fff8);
  border: 1px solid #b7e4c7;
  color: #1b7f4d;
  font-weight: 800;
  box-shadow: 0 8px 18px rgba(0,0,0,0.06);
}

.success-alert i {
  font-size: 1.3rem;
  color: #2d9c5a;
}

.manage-btn {
    text-decoration: none !important;
}
.manage-btn:hover {
    text-decoration: none !important;
}


</style>
</head>

<body>

<div class="account-topbar">
  <div class="wrap">
    <div class="brand">
      <div class="brand-badge">TF</div>
      <div class="brand-title">CampusCart</div>
    </div>

    <div class="top-actions">
  <button class="pill burger-btn" onclick="toggleSidebar()">
    <i class="fa-solid fa-bars"></i>
  </button>
  <a class="pill" href="index.php"><i class="fa-solid fa-house"></i> Go to Home</a>
  
</div>




  </div>
</div>

<div class="sidebar-overlay" onclick="toggleSidebar()"></div>

<div class="container">

  <!-- LEFT SIDEBAR -->
  <div class="card sidebar">
    <div class="avatar-row">
      <div class="avatar">
        <?php echo strtoupper(substr($user['NAME'],0,1)); ?>
      </div>
      <div class="avatar-meta">
        <div class="name"><?php echo htmlspecialchars($user['NAME']); ?></div>
        <div class="role"><i class="fa-solid fa-badge-check"></i> <?php echo htmlspecialchars($user['ROLE_NAME']); ?></div>
      </div>
    </div>

    <div class="menu">
      <a class="active" href="profile.php"><i class="fa-solid fa-user"></i> Profile</a>
      <a href="addresses.php"><i class="fa-solid fa-location-dot"></i> Addresses</a>
      <a href="#"><i class="fa-solid fa-box"></i> Orders <span style="margin-left:auto;color:#888;font-weight:900;">Soon</span></a>
      <a href="#"><i class="fa-solid fa-shield"></i> Security <span style="margin-left:auto;color:#888;font-weight:900;">Soon</span></a>
      <a class="logout" href="../app/auth/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
  </div>

  <!-- MAIN -->
  <div class="card main">

    <div class="headline">
      <div>
        <h2>Account Overview</h2>
        <p>Update your details and manage your CampusCart account.</p>
      </div>
      <div style="text-align:right;">
        <div style="font-weight:900;color:var(--muted-navy);">
          ID: <?php echo (int)$user['USER_ID']; ?>
        </div>
        <div style="color:#666;font-weight:700;font-size:.9rem;">
          Joined: <?php echo date("d M Y", strtotime($user['CREATED_AT'])); ?>
        </div>
      </div>
    </div>

    <div class="grid">
      <div class="mini">
        <div class="k">Email</div>
        <div class="v"><?php echo htmlspecialchars($user['EMAIL']); ?></div>
      </div>
      <div class="mini">
        <div class="k">Contact</div>
        <div class="v"><?php echo htmlspecialchars($user['CONTACT_NUMBER'] ?: "-"); ?></div>
      </div>
    </div>


    <?php if (isset($_GET['address_added'])): ?>
  <div class="success-alert">
    <i class="fa-solid fa-circle-check"></i>
    <span>New address added successfully.</span>
  </div>
<?php endif; ?>

<?php if (isset($_GET['address_deleted'])): ?>
  <div class="success-alert">
    <i class="fa-solid fa-circle-check"></i>
    <span>Address deleted successfully.</span>
  </div>
<?php endif; ?>

<?php if (isset($_GET['address_error'])): ?>
  <div class="success-alert" style="border-color:#ffb3b3;background:#fff2f2;color:#b10000;">
    <i class="fa-solid fa-triangle-exclamation"></i>
    <span>Please fill Address Details.</span>
  </div>
<?php endif; ?>


    <?php if (isset($_GET['success'])): ?>
  <div class="success-alert">
    <i class="fa-solid fa-circle-check"></i>
    <span>Your profile has been updated successfully.</span>
  </div>
<?php endif; ?>

    <!-- FORM -->
    <div class="form-card">
        <div class="form-title">
            <h3>Edit Profile</h3>
             <p class="note">Email cannot be changed</p>
        </div>


      <form action="../app/auth/update_profile.php" method="POST">
        <?= csrf_field() ?>
        <div class="row">
          <div class="field">
            <label>Full Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($user['NAME']); ?>" required>
          </div>

          <div class="field">
            <label>Email</label>
            <input type="email" value="<?php echo htmlspecialchars($user['EMAIL']); ?>" disabled>
          </div>
        </div>

        <div class="row">
          <div class="field">
            <label>Contact Number</label>
            <input type="text" name="contact" value="<?php echo htmlspecialchars($user['CONTACT_NUMBER']); ?>" placeholder="e.g. 0123456789">
          </div>

          <div class="field">
            <label>New Password (optional)</label>
            <input type="password" name="new_password" placeholder="Leave blank to keep current password">
          </div>
        </div>

        <hr style="border:none;border-top:1px solid #eee;margin:16px 0;">
        <div class="actions">
          <button type="reset" class="btn btn-ghost"><i class="fa-solid fa-rotate-left"></i> Reset</button>
          <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
        </div>
      </form>
    </div>

    <!-- ADDRESS PREVIEW -->
<div class="section">
  <h3>Address</h3>

  <?php if (!$defaultAddress): ?>
    <div style="background:#fafbff;border:1px dashed rgba(47,79,162,.3);border-radius:14px;padding:28px 20px;text-align:center;">
      <i class="fa-solid fa-location-dot" style="font-size:1.6rem;color:var(--royal-blue);margin-bottom:10px;"></i>
      <div style="font-weight:800;color:var(--muted-navy);margin-bottom:4px;">No delivery address yet</div>
      <div style="color:#666;font-weight:600;font-size:.92rem;">Add your hostel and room so we can deliver your orders.</div>
    </div>

  <?php else: ?>
    <div class="addr" style="background:#fafbff;padding:16px;border-radius:14px;border:1px solid rgba(0,0,0,0.06);">

      <div style="font-weight:800;color:#555;font-size:.85rem;">Address Details</div>
      <div style="font-weight:900;color:#2f4fa2;font-size:1.05rem;margin-top:4px;">
        <?= htmlspecialchars($defaultAddress['ADDRESS_DETAILS']) ?>
      </div>

      <div style="margin-top:12px;font-weight:800;color:#555;font-size:.85rem;">Hostel</div>
      <div style="font-weight:900;color:#2f4fa2;font-size:1.05rem;margin-top:4px;">
        <?= htmlspecialchars($defaultAddress['HOSTEL_NAME'] ?: '-') ?>
      </div>

      <div style="margin-top:12px;font-weight:800;color:#555;font-size:.85rem;">Room Number / Floor</div>
      <div style="font-weight:900;color:#2f4fa2;font-size:1.05rem;margin-top:4px;">
        <?= htmlspecialchars($defaultAddress['ROOM_NUMBER'] ?: '-') ?>
      </div>

    </div>
  <?php endif; ?>

  <a href="addresses.php"
     class="btn btn-primary manage-btn"
     style="margin-top:15px; display:inline-flex; align-items:center; gap:8px;">
      <i class="fa-solid fa-location-dot"></i> Manage Addresses
  </a>
</div>
    </div>
<script>
function toggleSidebar() {
  const sidebar = document.querySelector('.sidebar');
  const overlay = document.querySelector('.sidebar-overlay');

  sidebar.classList.toggle('active');
  overlay.classList.toggle('active');
}
</script>

<script>
  setTimeout(() => {
    const alert = document.querySelector('.success-alert');
    if (alert) {
      alert.style.opacity = '0';
      alert.style.transform = 'translateY(-6px)';
      setTimeout(() => alert.remove(), 400);
    }
  }, 2000);
</script>

<div id="addressModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.45); z-index:999999; padding:20px;">
  <div style="max-width:420px; margin:60px auto; background:#fff; padding:20px; border-radius:14px; box-shadow:0 12px 28px rgba(0,0,0,.15);">
    <h3 style="margin-top:0;color:#1f2f5c;">Add Delivery Address</h3>

    <form action="../app/address/add_address.php" method="POST">
      <?= csrf_field() ?>
      <label style="font-weight:800;color:#555;">Address Details *</label>
      <input type="text" name="address_details" required placeholder="Example: AIU Hostel Block A, Level 2">

      <label style="font-weight:800;color:#555;">Hostel Name</label>
      <input type="text" name="hostel" placeholder="Example: Men Hostel A">

      <label style="font-weight:800;color:#555;">Room Number</label>
      <input type="text" name="room" placeholder="Example: 210">

      <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:14px;">
        <button type="button" class="btn btn-ghost" onclick="closeAddressForm()">Cancel</button>
        <button type="submit" class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
function openAddressForm(){ document.getElementById('addressModal').style.display='block'; }
function closeAddressForm(){ document.getElementById('addressModal').style.display='none'; }
</script>

</body>
</html>

