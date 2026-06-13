<?php
require_once '../includes/config.php';
requireLogin();
$db = getDB();
$user = getCurrentUser();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $bio       = trim($_POST['bio'] ?? '');
    $new_pass  = $_POST['new_password'] ?? '';

    // Handle avatar upload
    $avatar = $user['avatar'];
    if (!empty($_FILES['avatar']['name'])) {
        $file = $_FILES['avatar'];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','webp'])) {
            $newname = 'avatar_' . $_SESSION['user_id'] . '.' . $ext;
            move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $newname);
            $avatar = $newname;
            $_SESSION['avatar'] = $newname;
        } else {
            $error = 'Picha ya avatar lazima iwe jpg/png/webp';
        }
    }

    if (!$error) {
        if ($new_pass) {
            if (strlen($new_pass) < 6) {
                $error = 'Nywila mpya iwe na herufi 6+';
            } else {
                $hash = password_hash($new_pass, PASSWORD_BCRYPT);
                $db->prepare("UPDATE users SET full_name=?, bio=?, avatar=?, password=? WHERE id=?")
                   ->execute([$full_name, $bio, $avatar, $hash, $_SESSION['user_id']]);
            }
        } else {
            $db->prepare("UPDATE users SET full_name=?, bio=?, avatar=? WHERE id=?")
               ->execute([$full_name, $bio, $avatar, $_SESSION['user_id']]);
        }

        if (!$error) {
            $_SESSION['full_name'] = $full_name;
            flashMessage('success', 'Profile imesasishwa!');
            redirect(SITE_URL . '/user/profile.php');
        }
    }
    $user['full_name'] = $full_name;
    $user['bio'] = $bio;
}

$photos = $db->prepare("SELECT COUNT(*) FROM photos WHERE user_id=?");
$photos->execute([$_SESSION['user_id']]);
$photoCount = $photos->fetchColumn();

$pageTitle = 'Profile Yangu';
include '../includes/header.php';
?>

<div class="page-header">
  <h1>Profile Yangu</h1>
</div>

<div class="profile-grid">
  <!-- Sidebar -->
  <div class="profile-card">
    <img src="<?= UPLOAD_URL . sanitize($user['avatar']) ?>" class="profile-avatar" alt="">
    <div class="profile-name"><?= sanitize($user['full_name'] ?: $user['username']) ?></div>
    <div class="profile-username">@<?= sanitize($user['username']) ?></div>
    <p class="profile-bio"><?= sanitize($user['bio'] ?: 'Maelezo hayapo') ?></p>
    <div style="margin-top:1.25rem;padding-top:1rem;border-top:1px solid var(--border)">
      <div class="stat-card" style="text-align:center">
        <div class="stat-value"><?= $photoCount ?></div>
        <div class="stat-label">Picha</div>
      </div>
    </div>
    <div style="margin-top:0.75rem">
      <span class="badge badge-<?= $user['role'] ?>"><?= $user['role'] ?></span>
    </div>
  </div>

  <!-- Form -->
  <div style="background:var(--bg2);border:1px solid var(--border);border-radius:12px;padding:2rem">
    <?php if ($error): ?>
      <div class="alert alert-error" style="margin-bottom:1rem"><?= sanitize($error) ?><button class="alert-close" onclick="this.parentElement.remove()">×</button></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label>Picha ya Wasifu</label>
        <input type="file" name="avatar" accept="image/*">
      </div>
      <div class="form-group">
        <label>Jina Kamili</label>
        <input type="text" name="full_name" value="<?= sanitize($user['full_name']) ?>">
      </div>
      <div class="form-group">
        <label>Maelezo (Bio)</label>
        <textarea name="bio" rows="3" placeholder="Jiambie…"><?= sanitize($user['bio']) ?></textarea>
      </div>
      <hr style="border-color:var(--border);margin:1.5rem 0">
      <h4 style="font-family:var(--font-h);font-weight:400;margin-bottom:1rem">Badilisha Nywila</h4>
      <div class="form-group">
        <label>Nywila Mpya (acha wazi isibadilike)</label>
        <input type="password" name="new_password" placeholder="Herufi 6+">
      </div>
      <button type="submit" class="btn btn-primary">Hifadhi Mabadiliko</button>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
