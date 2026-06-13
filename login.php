<?php
require_once 'includes/auth.php';
if (isLoggedIn()) redirect(SITE_URL . '/index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $result = loginUser($email, $password);
    if ($result['success']) {
        flashMessage('success', 'Karibu tena, ' . $_SESSION['full_name'] . '!');
        redirect($result['role'] === 'admin' ? SITE_URL . '/admin/dashboard.php' : SITE_URL . '/index.php');
    } else {
        $error = $result['message'];
    }
}
$pageTitle = 'Ingia';
include 'includes/header.php';
?>

<div class="form-wrap" style="margin-top:3rem">
  <h2>Karibu</h2>
  <p class="form-sub">Ingia kwenye akaunti yako ya <?= SITE_NAME ?></p>

  <?php if ($error): ?>
    <div class="alert alert-error" style="margin-bottom:1rem">
      <?= sanitize($error) ?>
      <button class="alert-close" onclick="this.parentElement.remove()">×</button>
    </div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" placeholder="wewe@mfano.com" required value="<?= sanitize($_POST['email'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label>Nywila</label>
      <input type="password" name="password" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn btn-primary btn-full">Ingia</button>
  </form>

  <p style="text-align:center; margin-top:1.5rem; color:var(--text2); font-size:0.875rem">
    Huna akaunti? <a href="<?= SITE_URL ?>/register.php">Jiunge bure</a>
  </p>
</div>

<?php include 'includes/footer.php'; ?>
