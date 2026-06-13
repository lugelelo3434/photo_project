<?php
require_once '../includes/config.php';
requireLogin();

$db = getDB();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $tags        = trim($_POST['tags'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0) ?: null;
    $status      = in_array($_POST['status'] ?? '', ['public','private']) ? $_POST['status'] : 'public';

    if (empty($title)) {
        $error = 'Kichwa cha picha kinahitajika!';
    } elseif (empty($_FILES['photo_file']['name'])) {
        $error = 'Tafadhali chagua picha!';
    } else {
        $file     = $_FILES['photo_file'];
        $mimeType = mime_content_type($file['tmp_name']);

        if (!in_array($mimeType, ALLOWED_TYPES)) {
            $error = 'Aina ya faili haikubaliki. Tumia JPEG, PNG, WebP au GIF.';
        } elseif ($file['size'] > MAX_FILE_SIZE) {
            $error = 'Picha ni kubwa sana. Ukubwa wa juu ni 10MB.';
        } else {
            $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = uniqid('photo_') . '.' . strtolower($ext);
            $dest     = UPLOAD_DIR . $filename;

            if (move_uploaded_file($file['tmp_name'], $dest)) {
                $size = $file['size'];
                $stmt = $db->prepare("
                    INSERT INTO photos (user_id, category_id, title, description, filename, file_size, tags, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$_SESSION['user_id'], $category_id, $title, $description, $filename, $size, $tags, $status]);
                flashMessage('success', 'Picha imepakiwa kikamilifu!');
                redirect(SITE_URL . '/user/my-photos.php');
            } else {
                $error = 'Imeshindwa kupakia faili. Jaribu tena.';
            }
        }
    }
}

$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$pageTitle = 'Pakia Picha';
include '../includes/header.php';
?>

<div class="page-header">
  <h1>Pakia Picha</h1>
  <p>Shiriki kazi yako na ulimwengu</p>
</div>

<div style="display:grid;grid-template-columns:1fr 360px;gap:2rem;align-items:start">
  <div>
    <?php if ($error): ?>
      <div class="alert alert-error" style="margin-bottom:1rem">
        <?= sanitize($error) ?>
        <button class="alert-close" onclick="this.parentElement.remove()">×</button>
      </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <!-- Drop zone -->
      <div class="upload-dropzone" id="dropzone">
        <div class="icon">📷</div>
        <p>Buruta picha hapa au <span>bonyeza kuchagua</span></p>
        <p style="font-size:0.8rem;margin-top:4px">JPEG, PNG, WebP, GIF – max 10MB</p>
        <img id="preview-img" alt="preview">
      </div>
      <input type="file" id="photo_file" name="photo_file" accept="image/*" style="display:none" required>

      <div class="form-group">
        <label>Kichwa cha Picha *</label>
        <input type="text" name="title" placeholder="Mfano: Machweo ya Jua Mlimani" required value="<?= sanitize($_POST['title'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label>Maelezo</label>
        <textarea name="description" rows="3" placeholder="Elezea picha yako..."><?= sanitize($_POST['description'] ?? '') ?></textarea>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
        <div class="form-group">
          <label>Kategoria</label>
          <select name="category_id">
            <option value="">— Chagua —</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= ($_POST['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                <?= sanitize($cat['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Hali</label>
          <select name="status">
            <option value="public">Umma (Public)</option>
            <option value="private">Binafsi (Private)</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label>Tags (tenga kwa koma)</label>
        <input type="text" name="tags" placeholder="asili, sunset, kilima" value="<?= sanitize($_POST['tags'] ?? '') ?>">
      </div>

      <div style="display:flex;gap:10px">
        <button type="submit" class="btn btn-primary">Pakia Picha</button>
        <a href="my-photos.php" class="btn btn-outline">Ghairi</a>
      </div>
    </form>
  </div>

  <!-- Tips -->
  <div style="background:var(--bg2);border:1px solid var(--border);border-radius:12px;padding:1.5rem">
    <h3 style="font-family:var(--font-h);margin-bottom:1rem">Vidokezo</h3>
    <ul style="list-style:none;display:flex;flex-direction:column;gap:0.75rem;color:var(--text2);font-size:0.875rem">
      <li>📏 Picha za ubora wa juu zinapendwa zaidi</li>
      <li>🏷️ Tags nzuri husaidia watu kupata picha yako</li>
      <li>📝 Maelezo mazuri yanaboresha ugunduzi</li>
      <li>🔒 Private – wewe tu unaweza kuona</li>
      <li>🌍 Public – kila mtu anaweza kuona</li>
    </ul>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
