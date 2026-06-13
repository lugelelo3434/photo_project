<?php
// admin/includes/admin-header.php
require_once '../../includes/config.php';
requireLogin();
requireAdmin();
$flash = getFlash();
$adminPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin – <?= $pageTitle ?? '' ?> | <?= SITE_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/main.css">
</head>
<body>

<nav class="navbar">
  <a href="<?= SITE_URL ?>/index.php" class="nav-brand">
    <span class="brand-icon">◈</span> <?= SITE_NAME ?> <span style="color:var(--accent);font-size:0.75rem;margin-left:4px">ADMIN</span>
  </a>
  <div class="nav-links">
    <a href="<?= SITE_URL ?>/index.php">← Gallery</a>
    <a href="<?= SITE_URL ?>/logout.php" class="logout-link">Toka</a>
  </div>
</nav>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>">
  <?= sanitize($flash['message']) ?>
  <button class="alert-close" onclick="this.parentElement.remove()">×</button>
</div>
<?php endif; ?>

<div class="admin-layout">
<aside class="admin-sidebar">
  <h3>Menyu</h3>
  <a href="dashboard.php" class="<?= $adminPage==='dashboard.php'?'active':'' ?>">📊 Dashboard</a>
  <a href="photos.php"    class="<?= $adminPage==='photos.php'?'active':'' ?>">🖼️ Picha</a>
  <a href="users.php"     class="<?= $adminPage==='users.php'?'active':'' ?>">👥 Watumiaji</a>
  <a href="categories.php" class="<?= $adminPage==='categories.php'?'active':'' ?>">🗂️ Kategoria</a>
  <a href="comments.php"  class="<?= $adminPage==='comments.php'?'active':'' ?>">💬 Maoni</a>
</aside>

<div class="admin-body">
