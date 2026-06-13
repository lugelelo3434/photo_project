<?php
require_once 'includes/auth.php';
if (isLoggedIn()) redirect(SITE_URL . '/index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = trim($_POST['username'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';
    $full_name = trim($_POST['full_name'] ?? '');

    if ($password !== $password2) {
        $error = 'Nywila hazifanani!';
    } elseif (strlen($password) < 6) {
        $error = 'Nywila iwe na herufi 6 au zaidi!';
    } else {
        $result = registerUser($username, $email, $password, $full_name);
        if ($result['success']) {
            flashMessage('success', $result['message']);
            redirect(SITE_URL . '/login.php');
        } else {
            $error = $result['message'];
        }
    }
}
$pageTitle = 'Jiunge';
include 'includes/header.php';
?>

<div class="form-wrap" style="margin-top:2rem; max-width:520px">
  <h2>Unda Akaunti</h2>
  <p class="form-sub">Jiunge na jumuiya ya wapiga picha wa <?= SITE_NAME ?></p>

  <?php if ($error): ?>
    <div class="alert alert-error" style="margin-bottom:1rem">
      <?= sanitize($error) ?>
      <button class="alert-close" onclick="this.parentElement.remove()">×</button>
    </div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <label>Jina Kamili</label>
      <input type="text" name="full_name" placeholder="Jina Baba Mjomba" value="<?= sanitize($_POST['full_name'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label>Jina la Mtumiaji</label>
      <input type="text" name="username" placeholder="mpigapicha001" required value="<?= sanitize($_POST['username'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" placeholder="wewe@mfano.com" required value="<?= sanitize($_POST['email'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label>Nywila</label>
      <input type="password" name="password" placeholder="Herufi 6+" required>
    </div>
    <div class="form-group">
      <label>Thibitisha Nywila</label>
      <input type="password" name="password2" placeholder="Rudia nywila" required>
    </div>
    <button type="submit" class="btn btn-primary btn-full">Jiunge Sasa</button>
  </form>

  <p style="text-align:center; margin-top:1.5rem; color:var(--text2); font-size:0.875rem">
    Una akaunti tayari? <a href="<?= SITE_URL ?>/login.php">Ingia</a>
  </p>
</div>

<?php include 'includes/footer.php'; ?>
