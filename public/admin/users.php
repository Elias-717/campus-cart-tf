<?php
$pageTitle = "Users | Admin";
require_once "layout_top.php";
require_once "../../app/config/db.php";

$db = DB::connect();

/* Fetch all users */
$users = $db->query("
    SELECT u.USER_ID, u.NAME, u.EMAIL, u.CONTACT_NUMBER, u.CREATED_AT,
           r.ROLE_NAME, r.ROLE_ID
    FROM USER u
    JOIN ROLE r ON r.ROLE_ID = u.ROLE_ID
    ORDER BY u.USER_ID ASC
")->fetchAll(PDO::FETCH_ASSOC);

/* Fetch roles for dropdown */
$roles = $db->query("SELECT ROLE_ID, ROLE_NAME FROM ROLE ORDER BY ROLE_ID")->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
.table-card {
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.09);
}

.user-row {
    background: #fff;
    padding: 18px;
    margin-bottom: 8px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    gap: 20px;
    justify-content: space-between;
    box-shadow: 0 4px 14px rgba(0,0,0,0.06);
}

.user-left {
    display: flex;
    flex-direction: column;
    min-width: 240px;
}

.user-name {
    font-size: 1.2rem;
    font-weight: 900;
    color: #1d2a57;
}

.user-email {
    color: #6b7280;
    font-size: 0.95rem;
}

.user-contact {
    font-size: 0.90rem;
    color: #374151;
    margin-top: 6px;
}

.role-badge {
    background: #eef2ff;
    padding: 8px 16px;
    border-radius: 12px;
    font-weight: 600;
    color: #1e3a8a;
    font-size: 0.9rem;
}

.role-select {
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    background: #fff;
}

.btn-save {
    padding: 10px 18px;
    background: #1e3a8a;
    color: #fff;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    font-weight: 700;
}

.btn-delete {
    padding: 10px 18px;
    background: #dc2626;
    color: #fff;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 700;
}

.btn-delete:disabled {
    background: #f1f5f9;
    color: #9ca3af;
    cursor: not-allowed;
}
</style>

<h1>Users</h1>
<div class="sub">Manage all registered users, roles, and permissions.</div>

<div class="table-card">

<?php foreach ($users as $u): ?>
    <div class="user-row">

        <!-- LEFT SIDE USER INFO -->
        <div class="user-left">
            <span class="user-name"><?= htmlspecialchars($u['NAME']) ?></span>
            <span class="user-email"><?= htmlspecialchars($u['EMAIL']) ?></span>
            <span class="user-contact">📞 <?= htmlspecialchars($u['CONTACT_NUMBER'] ?? '-') ?></span>
            <span class="user-contact">Joined: <?= date("d M Y", strtotime($u['CREATED_AT'])) ?></span>
        </div>

        <!-- ROLE BADGE -->
<div>
    <span class="role-badge"><?= htmlspecialchars($u['ROLE_NAME']) ?></span>
</div>

<!-- ONLY SHOW DROPDOWN IF NOT ADMIN -->
<?php if ($u['ROLE_ID'] != 3): ?>
    <form action="../../app/admin/user_update_role.php" method="POST" style="display:flex; gap:12px; align-items:center;">
        <?= csrf_field() ?>
        <input type="hidden" name="user_id" value="<?= $u['USER_ID'] ?>">

        <select name="role_id" class="role-select">
            <?php foreach ($roles as $r): ?>
                <?php if ($r['ROLE_ID'] != 3): ?>  <!-- HIDE ADMIN ROLE -->
                    <option value="<?= $r['ROLE_ID'] ?>" <?= $r['ROLE_ID'] == $u['ROLE_ID'] ? "selected" : "" ?>>
                        <?= htmlspecialchars($r['ROLE_NAME']) ?>
                    </option>
                <?php endif; ?>
            <?php endforeach; ?>
        </select>

        <button class="btn-save"><i class="fa-solid fa-floppy-disk"></i> Save</button>
    </form>
<?php else: ?>
    <!-- Admin cannot be modified -->
    <span style="font-size:0.9rem;color:#888;font-weight:600;">(Admin role locked)</span>
<?php endif; ?>

<!-- DELETE BUTTON -->
<form action="../../app/admin/user_delete.php" method="POST">
    <?= csrf_field() ?>
    <input type="hidden" name="user_id" value="<?= $u['USER_ID'] ?>">

    <button class="btn-delete"
        <?= ($u['ROLE_ID'] == 3) ? "disabled" : "" ?>>
        <i class="fa-solid fa-trash"></i> Delete
    </button>
</form>



    </div>
<?php endforeach; ?>

</div>

<?php require_once "layout_bottom.php"; ?>
