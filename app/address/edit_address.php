<?php
session_start();

if (!isset($_SESSION['USER_ID'])) {
    header("Location: login.html");
    exit;
}

require_once "../config/db.php";
require_once __DIR__ . "/../utils/csrf.php";

$db = DB::connect();
$user_id = $_SESSION['USER_ID'];

if (!isset($_GET['id'])) {
    header("Location: addresses.php");
    exit;
}

$address_id = $_GET['id'];

/* Verify address belongs to user */
$stmt = $db->prepare("
    SELECT * FROM DELIVERY_ADDRESS
    WHERE ADDRESS_ID = ? AND USER_ID = ?
");
$stmt->execute([$address_id, $user_id]);
$address = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$address) {
    header("Location: addresses.php?error=unauthorized");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Address | CampusCart</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<style>
    body{background:#f4f7ff;font-family:Inter,sans-serif;}
    .container{max-width:600px;margin:40px auto;background:#fff;
        padding:20px;border-radius:16px;box-shadow:0 12px 26px rgba(0,0,0,0.08);}
    h2{margin:0 0 14px;color:#2f4fa2;}
    label{font-weight:800;margin-bottom:6px;display:block;color:#555;}
    input{
        width:100%;padding:12px;
        border-radius:10px;border:1px solid #ccc;margin-bottom:12px;
    }
    input:focus{
        border-color:#2f4fa2;
        box-shadow:0 0 0 3px rgba(47,79,162,.2);
        outline:none;
    }
    .btn-save{
        padding:12px 20px;background:#2f4fa2;color:white;
        border:none;border-radius:999px;font-weight:900;
        cursor:pointer;box-shadow:0 6px 16px rgba(0,0,0,0.1);
    }
    .btn-back{
        padding:12px 18px;border-radius:999px;
        background:#eee;font-weight:900;border:none;margin-right:10px;
        cursor:pointer;color:#2f4fa2;
    }

    
</style>
</head>

<body>
<div class="container">
    <h2>Edit Address</h2>

    <form action="../app/address/update_address.php" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="address_id" value="<?php echo $address_id; ?>">

        <label>Address Details *</label>
        <input type="text" name="address_details" required
               value="<?php echo htmlspecialchars($address['ADDRESS_DETAILS']); ?>">

        <label>Hostel Name</label>
        <input type="text" name="hostel"
               value="<?php echo htmlspecialchars($address['HOSTEL_NAME']); ?>">

        <label>Room Number</label>
        <input type="text" name="room"
               value="<?php echo htmlspecialchars($address['ROOM_NUMBER']); ?>">

        <button class="btn-back" onclick="history.back()" type="button">Cancel</button>
        <button type="submit" class="btn-save">
            <i class="fa-solid fa-floppy-disk"></i> Save Changes
        </button>
    </form>
</div>  
</body>
</html>
