<?php
// includes/header.php
require_once __DIR__ . '/config.php';
$flash = getFlash();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= SITE_NAME ?> – <?= $pageTitle ?? 'Gallery' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/main.css">
</head>
<body>

<nav class="navbar">
  <a href="<?= SITE_URL ?>/index.php" class="nav-brand">
    <span class="brand-icon">◈</span> <?= SITE_NAME ?>
  </a>
  <div class="nav-links">
    <a href="<?= SITE_URL ?>/index.php" class="<?= $currentPage==='index.php'?'active':'' ?>">Gallery</a>
    <?php if (isLoggedIn()): ?>
      <a href="<?= SITE_URL ?>/user/upload.php" class="<?= $currentPage==='upload.php'?'active':'' ?>">Upload</a>
      <a href="<?= SITE_URL ?>/user/my-photos.php" class="<?= $currentPage==='my-photos.php'?'active':'' ?>">Picha Zangu</a>
      <?php if (isAdmin()): ?>
        <a href="<?= SITE_URL ?>/admin/dashboard.php" class="nav-admin">⚙ Admin</a>
      <?php endif; ?>
      <div class="nav-user">
        <img src="<?= UPLOAD_URL . sanitize($_SESSION['avatar']) ?>" class="nav-avatar" alt="avatar">
        <div class="nav-dropdown">
          <a href="<?= SITE_URL ?>/user/profile.php">Profile</a>
          <a href="<?= SITE_URL ?>/logout.php" class="logout-link">Toka</a>
        </div>
      </div>
    <?php else: ?>
      <a href="<?= SITE_URL ?>/login.php" class="btn-nav">Ingia</a>
      <a href="<?= SITE_URL ?>/register.php" class="btn-nav btn-primary">Jiunge</a>
    <?php endif; ?>
  </div>
</nav>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>">
  <?= sanitize($flash['message']) ?>
  <button class="alert-close" onclick="this.parentElement.remove()">×</button>
</div>
<?php endif; ?>

<main class="main-content">
