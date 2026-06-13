<?php
require_once '../includes/config.php';
requireLogin();
$db = getDB();

$id = intval($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM photos WHERE id=? AND (user_id=? OR ?=1)");
$stmt->execute([$id, $_SESSION['user_id'], isAdmin() ? 1 : 0]);
$photo = $stmt->fetch();

if (!$photo) {
    flashMessage('error', 'Picha haikupatikana.');
    redirect(SITE_URL . '/user/my-photos.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $tags        = trim($_POST['tags'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0) ?: null;
    $status      = in_array($_POST['status'] ?? '', ['public','private','pending']) ? $_POST['status'] : 'public';

    if (empty($title)) {
        $error = 'Kichwa kinahitajika!';
    } else {
        $db->prepare("UPDATE photos SET title=?, description=?, tags=?, category_id=?, status=? WHERE id=?")
           ->execute([$title, $description, $tags, $category_id, $status, $id]);
        flashMessage('success', 'Picha imesasishwa!');
        redirect(SITE_URL . '/photo.php?id=' . $id);
    }
}

$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$pageTitle = 'Hariri Picha';
include '../includes/header.php';
?>

<div class="page-header">
  <h1>Hariri Picha</h1>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:2rem;align-items:start">
  <div>
    <?php if ($error): ?>
      <div class="alert alert-error" style="margin-bottom:1rem"><?= sanitize($error) ?><button class="alert-close" onclick="this.parentElement.remove()">×</button></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Kichwa *</label>
        <input type="text" name="title" required value="<?= sanitize($photo['title']) ?>">
      </div>
      <div class="form-group">
        <label>Maelezo</label>
        <textarea name="description" rows="3"><?= sanitize($photo['description']) ?></textarea>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
        <div class="form-group">
          <label>Kategoria</label>
          <select name="category_id">
            <option value="">— Chagua —</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= $photo['category_id']==$cat['id']?'selected':'' ?>><?= sanitize($cat['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Hali</label>
          <select name="status">
            <option value="public"   <?= $photo['status']==='public'?'selected':'' ?>>Public</option>
            <option value="private"  <?= $photo['status']==='private'?'selected':'' ?>>Private</option>
            <?php if (isAdmin()): ?>
            <option value="pending"  <?= $photo['status']==='pending'?'selected':'' ?>>Pending</option>
            <?php endif; ?>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label>Tags</label>
        <input type="text" name="tags" value="<?= sanitize($photo['tags']) ?>">
      </div>
      <div style="display:flex;gap:10px">
        <button type="submit" class="btn btn-primary">Hifadhi</button>
        <a href="<?= SITE_URL ?>/photo.php?id=<?= $id ?>" class="btn btn-outline">Ghairi</a>
      </div>
    </form>
  </div>

  <div>
    <img src="<?= UPLOAD_URL . sanitize($photo['filename']) ?>" style="border-radius:12px;width:100%">
  </div>
</div>

<?php include '../includes/footer.php'; ?>
