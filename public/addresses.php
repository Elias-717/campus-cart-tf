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

/* Fetch all addresses for user */
$stmt = $db->prepare("
  SELECT ADDRESS_ID, ADDRESS_DETAILS, HOSTEL_NAME, ROOM_NUMBER, IS_DEFAULT
  FROM DELIVERY_ADDRESS
  WHERE USER_ID = ?
  ORDER BY IS_DEFAULT DESC, ADDRESS_ID ASC

");
$stmt->execute([$user_id]);
$addresses = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Toast helper */
function toastMessage() {
  if (isset($_GET['added'])) return ["success", "Address added successfully."];
  if (isset($_GET['updated'])) return ["success", "Address updated successfully."];
  if (isset($_GET['deleted'])) return ["success", "Address deleted successfully."];
  if (isset($_GET['default_set'])) return ["success", "Default address updated."];

  if (isset($_GET['error'])) {
    $e = $_GET['error'];
    if ($e === "empty") return ["error", "Please fill all required fields."];
    if ($e === "db") return ["error", "Database error. Try again."];
    if ($e === "notfound") return ["error", "Address not found."];
    if ($e === "unauthorized") return ["error", "Unauthorized action."];
    if ($e === "default_delete") return ["error", "Default address cannot be deleted. Set another default first."];
    if ($e === "csrf") return ["error", "Security check failed. Please try again."];
    return ["error", "Something went wrong."];
  }

 

  return null;
}

$toast = toastMessage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Manage Addresses | CampusCart</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

<style>
  :root{
    --royal-blue:#2f4fa2;
    --brand-yellow:#f6ee59;
    --muted-navy:#1f2f5c;
    --charcoal:#333;
    --card:#ffffff;
    --shadow: 0 12px 28px rgba(0,0,0,0.08);
    --radius: 16px;
    --transition: all .25s ease;
  }

  body{
    margin:0;
    background: linear-gradient(180deg, #f4f7ff, #ffffff);
    font-family: Inter, sans-serif;
    color: var(--charcoal);
  }

  .topbar{
    background: var(--royal-blue);
    color:white;
    padding:16px 18px;
    box-shadow:0 6px 18px rgba(0,0,0,.12);
    position:sticky;
    top:0; z-index:50;
  }
  .topbar .wrap{
    max-width:1100px;
    margin:auto;
    display:flex;
    justify-content:space-between;
    align-items:center;
  }

  .pill{
    display:inline-flex;
    align-items:center;
    gap:10px;
    padding:10px 14px;
    border-radius:999px;
    background:rgba(255,255,255,.15);
    border:1px solid rgba(255,255,255,.25);
    color:white;
    font-weight:800;
    text-decoration:none;
  }

  .container{
    max-width:1100px;
    margin:22px auto;
    padding:0 18px 40px;
  }

  .grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:16px;
  }

  .card{
    padding:18px;
    background:white;
    border-radius:var(--radius);
    border:1px solid rgba(0,0,0,0.06);
    box-shadow:var(--shadow);
  }

  .addr-label{
    font-weight:900;
    margin-bottom:12px;
    font-size:1rem;
    color:var(--muted-navy);
  }

  .chip{
    padding:6px 12px;
    background:rgba(47,79,162,.10);
    border:1px solid rgba(47,79,162,.18);
    border-radius:999px;
    font-weight:900;
    color:var(--royal-blue);
    font-size:.85rem;
  }

  .field-label{
    margin-top:10px;
    font-weight:800;
    color:#555;
    font-size:.85rem;
  }

  .field-value{
    font-weight:900;
    color:var(--muted-navy);
    margin-top:4px;
  }

  .card-actions{
    display:flex;
    gap:10px;
    margin-top:16px;
    flex-wrap:wrap;
  }

  .small{ padding:9px 12px; border-radius:999px; font-weight:900; border:1px solid rgba(0,0,0,.12); cursor:pointer; }

  .danger{ color:#b10000; border-color:rgba(255,0,0,.25); }

  .default-badge{
    background:rgba(47,79,162,.10);
    padding:6px 10px;
    border:1px solid rgba(47,79,162,.15);
    border-radius:999px;
    font-size:.8rem;
    color:var(--royal-blue);
    font-weight:900;
    position:absolute;
    top:14px; right:14px;
  }

  /* Modal */
  .modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.45);
    padding:20px;
    z-index:999999;
  }

  .modal .box{
    max-width:500px;
    margin:60px auto;
    background:white;
    padding:20px;
    border-radius:16px;
    box-shadow:0 12px 28px rgba(0,0,0,.2);
  }
  label{font-weight:900;margin-top:10px;display:block;}
  input{
    width:100%;
    padding:12px;
    border-radius:12px;
    border:1px solid rgba(0,0,0,0.2);
    margin-top:6px;
  }
  
  /* 🔒 Prevent input overflow in modal */
.modal .box,
.modal .box * {
  box-sizing: border-box;
}


.modal .box{
  max-width: 520px;
  width: 100%;
  margin: 70px auto;
  background: #fff;
  border-radius: 16px;
  padding: 20px;
  box-shadow: 0 12px 28px rgba(0,0,0,.16);
  border: 1px solid rgba(0,0,0,0.06);
}

.modal input{
  width: 100%;
  max-width: 100%;
  padding: 12px 14px;
  border-radius: 12px;
  border: 1px solid rgba(0,0,0,0.14);
  outline:none;
  font-size: .95rem;
}

@media (max-width: 480px){
  .modal .box{
    margin: 40px auto;
    padding: 16px;
  }
}

.toast{
  position: fixed;
  top: 18px;
  right: 18px;
  z-index: 999999;
  min-width: 280px;
  max-width: 360px;
  padding: 14px 16px;
  border-radius: 14px;
  box-shadow: 0 12px 28px rgba(0,0,0,.14);
  display:flex;
  align-items:flex-start;
  gap: 12px;
  animation: slideIn .25s ease;
}

.toast.success{
  background: linear-gradient(135deg,#e8f7ef,#f4fff8);
  border: 1px solid #b7e4c7;
  color:#1b7f4d;
}

.toast.error{
  background: linear-gradient(135deg,#fff0f0,#fff8f8);
  border:1px solid #ffb3b3;
  color:#b10000;
}

.toast .icon{ font-size:1.2rem; }
.toast .msg{ font-weight:900; line-height:1.25; }
.toast .close{
  margin-left:auto;
  background:none;
  border:none;
  font-size:1.1rem;
  cursor:pointer;
  color:inherit;
}

@media (max-width:480px){
  .pill{ padding:9px 12px; font-size:.85rem; }
  .card{ padding:16px; }
  .field-value{ font-size:1rem; }
  .default-badge{ font-size:.75rem; }
  .header-row h1{ font-size:1.3rem; }
}

@keyframes slideIn{
  from{ transform:translateY(-6px); opacity:0; }
  to{ transform:translateY(0); opacity:1; }
}


/* @media (max-width: 992px) {
  .grid {
    grid-template-columns: 1fr;
  }

  .card {
    padding: 16px;
  }

  .addr-label {
    font-size: .95rem;
  }

  .field-label {
    font-size: .8rem;
  }

  .field-value {
    font-size: .95rem;
  }

  .small {
    padding: 9px 12px;
    font-size: .85rem;
  }

  .chip {
    padding: 5px 10px;
    font-size: .8rem;
  }

  .default-badge {
    font-size: .7rem;
    padding: 5px 9px;
  }
} */

@media (max-width: 600px) {
  .grid {
    grid-template-columns: 1fr;
    gap: 12px;
  }

  .small {
    width: 100%;
    justify-content: center;
  }

  .card-actions {
    flex-direction: column;
  }
}

</style>
</head>

<body>

<div class="topbar">
  <div class="wrap">
    <div style="display:flex;align-items:center;gap:12px;">
      <div style="background:#f6ee59;color:#2f4fa2;width:44px;height:44px;display:flex;align-items:center;justify-content:center;border-radius:10px;font-weight:900;">TF</div>
      <div style="font-weight:900;font-size:1.2rem;">CampusCart</div>
    </div>

    <div>
      <a class="pill" href="profile.php">
        <i class="fa-solid fa-user"></i> Back to Profile
      </a>
      <button class="pill" onclick="openAddModal()">
        <i class="fa-solid fa-plus"></i> Add Address
      </button>
    </div>
  </div>
</div>

<div class="container">
  <h1 style="color:var(--muted-navy); margin-bottom:4px;">Manage Addresses</h1>
  <p style="color:#666;font-weight:600;">Add, edit, or set your default delivery address.</p>

  <?php if (empty($addresses)): ?>
    <div style="background:#fff;border:1px dashed rgba(47,79,162,.3);border-radius:16px;padding:50px 24px;text-align:center;margin-top:10px;box-shadow:0 12px 28px rgba(0,0,0,.05);">
      <div style="width:72px;height:72px;border-radius:50%;background:rgba(47,79,162,.08);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
        <i class="fa-solid fa-location-dot" style="font-size:1.8rem;color:var(--royal-blue);"></i>
      </div>
      <h2 style="color:var(--muted-navy);margin-bottom:6px;">No addresses yet</h2>
      <p style="color:#666;font-weight:600;margin-bottom:20px;max-width:420px;margin-left:auto;margin-right:auto;">
        Add your hostel and room details so riders know where to deliver your orders.
      </p>
      <button class="pill" style="background:var(--royal-blue);" onclick="openAddModal()">
        <i class="fa-solid fa-plus"></i> Add Your First Address
      </button>
    </div>
  <?php endif; ?>

  <div class="grid">
    <?php $i=1; foreach ($addresses as $a): ?>
      <div class="card" style="position:relative;">

        <?php if ($a['IS_DEFAULT'] == 1): ?>
          <div class="default-badge"><i class="fa-solid fa-star"></i> Default</div>
        <?php endif; ?>

        <div class="addr-label">
          <span class="chip">Address <?= $i ?></span>
          <?php if($a['IS_DEFAULT']==1): ?>
            <span style="color:#2f4fa2;font-weight:900;">(Used for checkout)</span>
          <?php endif; ?>
        </div>

        <div class="field-label">Address Details</div>
        <div class="field-value"><?= htmlspecialchars($a['ADDRESS_DETAILS']) ?></div>

        <div class="field-label">Hostel</div>
        <div class="field-value"><?= $a['HOSTEL_NAME'] ?: "-" ?></div>

        <div class="field-label">Room Number / Floor</div>
        <div class="field-value"><?= $a['ROOM_NUMBER'] ?: "-" ?></div>

        <div class="card-actions">

          <!-- Edit Button -->
          <button class="small" onclick="openEditModal(
            <?= $a['ADDRESS_ID'] ?>,
            '<?= htmlspecialchars(addslashes($a['ADDRESS_DETAILS'])) ?>',
            '<?= htmlspecialchars(addslashes($a['HOSTEL_NAME'])) ?>',
            '<?= htmlspecialchars(addslashes($a['ROOM_NUMBER'])) ?>'
          )">
            <i class="fa-solid fa-pen"></i> Edit
          </button>

          <?php if ($a['IS_DEFAULT'] != 1): ?>
            <form action="../app/address/set_default_address.php" method="POST">
              <?= csrf_field() ?>
              <input type="hidden" name="address_id" value="<?= $a['ADDRESS_ID'] ?>">
              <button class="small"><i class="fa-solid fa-star"></i> Set Default</button>
            </form>

            <form action="../app/address/delete_address.php" method="POST" onsubmit="return confirm('Delete this address?')">
              <?= csrf_field() ?>
              <input type="hidden" name="address_id" value="<?= $a['ADDRESS_ID'] ?>">
              <button class="small danger"><i class="fa-solid fa-trash"></i> Delete</button>
            </form>
          <?php else: ?>
            <button class="small danger" disabled style="opacity:.5;cursor:not-allowed;">
              <i class="fa-solid fa-ban"></i> Can't Delete Default
            </button>
          <?php endif; ?>
        </div>
      </div>
    <?php $i++; endforeach; ?>
  </div>
</div>

<!-- Add Modal -->
<div class="modal" id="addModal">
  <div class="box">
    <h3>Add New Address</h3>
    <form action="../app/address/add_address.php" method="POST">
      <?= csrf_field() ?>
      <label>Address Details *</label>
      <input type="text" name="address_details" required>

      <label>Hostel Name</label>
      <input type="text" name="hostel">

      <label>Room Number / Floor</label>
      <input type="text" name="room">

      <div style="margin-top:12px;text-align:right;">
        <button type="button" class="small" onclick="closeAddModal()">Cancel</button>
        <button type="submit" class="small" style="background:#2f4fa2;color:white;">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal" id="editModal">
  <div class="box">
    <h3>Edit Address</h3>
    <form action="../app/address/update_address.php" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" id="edit_id" name="address_id">

      <label>Address Details *</label>
      <input type="text" id="edit_details" name="address_details" required>

      <label>Hostel Name</label>
      <input type="text" id="edit_hostel" name="hostel">

      <label>Room Number / Floor</label>
      <input type="text" id="edit_room" name="room">

      <div style="margin-top:12px;text-align:right;">
        <button type="button" class="small" onclick="closeEditModal()">Cancel</button>
        <button type="submit" class="small" style="background:#2f4fa2;color:white;">Update</button>
      </div>
    </form>
  </div>
</div>

<script>
function openAddModal(){ document.getElementById('addModal').style.display='block'; }
function closeAddModal(){ document.getElementById('addModal').style.display='none'; }

function openEditModal(id, details, hostel, room){
  document.getElementById('edit_id').value = id;
  document.getElementById('edit_details').value = details;
  document.getElementById('edit_hostel').value = hostel;
  document.getElementById('edit_room').value = room;
  document.getElementById('editModal').style.display='block';
}
function closeEditModal(){ document.getElementById('editModal').style.display='none'; }

function closeToast(){
  const toast = document.getElementById('toast');
  if (toast) {
    toast.style.display = 'none';
  }
}

function closeToast(){
  const t = document.getElementById('toast');
  if (!t) return;

  t.style.opacity = '0';
  t.style.transform = 'translateY(-6px)';
  setTimeout(() => t.remove(), 250);

  // remove query AFTER toast
  history.replaceState({}, "", window.location.pathname);
}

// auto close after 2.5s
setTimeout(() => {
  if (document.getElementById('toast')) {
    closeToast();
  }
}, 2500);
</script>


</body>

<?php if ($toast): ?>
  <div class="toast <?= $toast[0] ?>" id="toast">
    <div class="icon">
      <?php if ($toast[0] === 'success'): ?>
        <i class="fa-solid fa-circle-check"></i>
      <?php else: ?>
        <i class="fa-solid fa-triangle-exclamation"></i>
      <?php endif; ?>
    </div>
    <div class="msg"><?= htmlspecialchars($toast[1]) ?></div>
    <button class="close" onclick="closeToast()">&times;</button>
  </div>
<?php endif; ?>

</html>
