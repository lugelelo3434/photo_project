<?php
require_once 'includes/config.php';
$db = getDB();

$id = intval($_GET['id'] ?? 0);
$stmt = $db->prepare("
    SELECT p.*, u.username, u.avatar, u.full_name, c.name AS category
    FROM photos p
    JOIN users u ON p.user_id = u.id
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.id = ? AND (p.status = 'public' OR p.user_id = ?)
");
$stmt->execute([$id, $_SESSION['user_id'] ?? 0]);
$photo = $stmt->fetch();

if (!$photo) {
    flashMessage('error', 'Picha haikupatikana.');
    redirect(SITE_URL . '/index.php');
}

// Increment views
$db->prepare("UPDATE photos SET views = views + 1 WHERE id = ?")->execute([$id]);

// Handle comment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    requireLogin();
    $comment = trim($_POST['comment']);
    if ($comment) {
        $db->prepare("INSERT INTO comments (photo_id, user_id, comment) VALUES (?,?,?)")
           ->execute([$id, $_SESSION['user_id'], $comment]);
        redirect("photo.php?id=$id");
    }
}

// Check like status
$liked = false;
if (isLoggedIn()) {
    $ls = $db->prepare("SELECT id FROM photo_likes WHERE photo_id=? AND user_id=?");
    $ls->execute([$id, $_SESSION['user_id']]);
    $liked = (bool)$ls->fetch();
}

// Comments
$comments = $db->prepare("
    SELECT cm.*, u.username, u.avatar FROM comments cm
    JOIN users u ON cm.user_id = u.id
    WHERE cm.photo_id = ? ORDER BY cm.created_at ASC
");
$comments->execute([$id]);
$comments = $comments->fetchAll();

$pageTitle = $photo['title'];
include 'includes/header.php';
?>

<div style="margin-bottom:1rem">
  <a href="index.php" style="color:var(--text2);font-size:0.85rem">← Rudi Gallery</a>
</div>

<div class="photo-detail">
  <!-- Main image -->
  <div>
    <img src="<?= UPLOAD_URL . sanitize($photo['filename']) ?>" alt="<?= sanitize($photo['title']) ?>" style="width:100%;border-radius:12px">

    <!-- Comments -->
    <div class="comments-section">
      <h4>Maoni (<?= count($comments) ?>)</h4>

      <?php if (empty($comments)): ?>
        <p style="color:var(--text2);font-size:0.875rem">Hakuna maoni bado. Kuwa wa kwanza!</p>
      <?php else: ?>
        <?php foreach ($comments as $cm): ?>
          <div class="comment-item">
            <img src="<?= UPLOAD_URL . sanitize($cm['avatar']) ?>" alt="">
            <div class="comment-body">
              <strong>@<?= sanitize($cm['username']) ?></strong>
              <p><?= sanitize($cm['comment']) ?></p>
              <div class="comment-time"><?= formatDate($cm['created_at']) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

      <?php if (isLoggedIn()): ?>
        <form method="POST" class="comment-form">
          <input type="text" name="comment" placeholder="Andika maoni yako..." required>
          <button type="submit" class="btn btn-primary btn-sm">Tuma</button>
        </form>
      <?php else: ?>
        <p style="color:var(--text2);font-size:0.85rem;margin-top:1rem">
          <a href="login.php">Ingia</a> kutoa maoni.
        </p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Sidebar -->
  <div class="photo-sidebar">
    <h3><?= sanitize($photo['title']) ?></h3>

    <div class="photo-author">
      <img src="<?= UPLOAD_URL . sanitize($photo['avatar']) ?>" alt="">
      <div>
        <strong>@<?= sanitize($photo['username']) ?></strong>
        <span><?= sanitize($photo['full_name']) ?></span>
      </div>
    </div>

    <?php if ($photo['description']): ?>
      <p style="color:var(--text2);font-size:0.875rem;margin-bottom:1rem"><?= nl2br(sanitize($photo['description'])) ?></p>
    <?php endif; ?>

    <!-- Like button -->
    <button class="btn like-btn btn-outline btn-full <?= $liked ? 'liked' : '' ?>"
            data-id="<?= $id ?>"
            data-url="<?= SITE_URL ?>/user/like.php"
            style="margin-bottom:1rem;<?= $liked ? 'border-color:var(--accent);color:var(--accent)' : '' ?>">
      <?= $liked ? '♥' : '♡' ?> <span class="like-count"><?= $photo['likes'] ?></span> Likes
    </button>

    <div class="photo-meta-row"><span class="label">Kategoria</span><span><?= $photo['category'] ? sanitize($photo['category']) : '—' ?></span></div>
    <div class="photo-meta-row"><span class="label">Mitazamo</span><span><?= $photo['views'] ?></span></div>
    <div class="photo-meta-row"><span class="label">Hali</span><span class="badge badge-<?= $photo['status'] ?>"><?= $photo['status'] ?></span></div>
    <div class="photo-meta-row"><span class="label">Tarehe</span><span><?= formatDate($photo['created_at']) ?></span></div>

    <?php if ($photo['tags']): ?>
      <div class="photo-meta-row" style="flex-direction:column;gap:6px;align-items:flex-start">
        <span class="label">Tags</span>
        <div style="display:flex;gap:5px;flex-wrap:wrap">
          <?php foreach (explode(',', $photo['tags']) as $tag): ?>
            <span style="background:var(--bg3);border:1px solid var(--border);padding:2px 10px;border-radius:99px;font-size:0.75rem;color:var(--text2)"><?= sanitize(trim($tag)) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if (isLoggedIn() && ($_SESSION['user_id'] == $photo['user_id'] || isAdmin())): ?>
      <div style="display:flex;gap:8px;margin-top:1rem">
        <a href="user/edit-photo.php?id=<?= $id ?>" class="btn btn-outline btn-sm" style="flex:1">Hariri</a>
        <a href="user/delete-photo.php?id=<?= $id ?>" class="btn btn-danger btn-sm" style="flex:1"
           data-confirm="Una uhakika kutaka kufuta picha hii?">Futa</a>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
