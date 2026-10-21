<?php
// expects: $active = 'dashboard'|'deliveries'|'completed'
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusCart | Rider</title>
  <link rel="stylesheet" href="../css/rider_styles.css" />
</head>
<body>

<div class="topbar">
  <div class="brand">
    <div class="badge">TF</div>
    <div>CampusCart Rider</div>
  </div>
</div>

<div class="shell">
  <div class="layout">

    <aside class="sidebar">
      <div class="side-title">
        <h3>Rider Panel</h3>
      </div>
      <!-- <div class="user-pill">👤 <?= htmlspecialchars($riderName) ?></div> -->

      <div class="nav">
        <a class="<?= ($active==='dashboard'?'active':'') ?>" href="dashboard.php">
          <span class="icon">🏠</span> Dashboard
        </a>
        <a class="<?= ($active==='deliveries'?'active':'') ?>" href="deliveries.php">
          <span class="icon">📦</span> My Deliveries
        </a>
        <a class="<?= ($active==='completed'?'active':'') ?>" href="deliveries.php?tab=completed">
          <span class="icon">✅</span> Completed
        </a>

        <a class="logout" href="logout.php">
          <span class="icon">⎋</span> Logout
        </a>
      </div>
    </aside>

    <main class="main">
