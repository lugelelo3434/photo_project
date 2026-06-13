<?php
require_once '../includes/config.php';
requireLogin();
$db = getDB();

$page   = max(1, intval($_GET['page'] ?? 1));
$limit  = 12;
$offset = ($page - 1) * $limit;

$total = $db->prepare("SELECT COUNT(*) FROM photos WHERE user_id=?");
$total->execute([$_SESSION['user_id']]);
$total = $total->fetchColumn();
$pages = ceil($total / $limit);

$stmt = $db->prepare("
    SELECT p.*, c.name AS category
    FROM photos p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.user_id = ?
    ORDER BY p.created_at DESC
    LIMIT $limit OFFSET $offset
");
$stmt->execute([$_SESSION['user_id']]);
$photos = $stmt->fetchAll();

// Stats
$stats = $db->prepare("SELECT COUNT(*) as total, SUM(views) as views, SUM(likes) as likes FROM photos WHERE user_id=?");
$stats->execute([$_SESSION['user_id']]);
$stats = $stats->fetch();

$pageTitle = 'Picha Zangu';
include '../includes/header.php';
?>

<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem">
  <div>
    <h1>Picha Zangu</h1>
    <p>Simamia na tembelea picha zako zote</p>
  </div>
  <a href="upload.php" class="btn btn-primary">+ Pakia Picha</a>
</div>

<!-- Quick stats -->
<div class="admin-stats" style="margin-bottom:2rem">
  <div class="stat-card"><div class="stat-value"><?= $stats['total'] ?></div><div class="stat-label">Picha Zote</div></div>
  <div class="stat-card"><div class="stat-value"><?= $stats['views'] ?? 0 ?></div><div class="stat-label">Mitazamo</div></div>
  <div class="stat-card"><div class="stat-value"><?= $stats['likes'] ?? 0 ?></div><div class="stat-label">Likes</div></div>
</div>

<?php if (empty($photos)): ?>
  <div class="empty-state">
    <div class="icon">📷</div>
    <p>Bado hujapakia picha yoyote.</p>
    <a href="upload.php" class="btn btn-primary" style="margin-top:1rem">Pakia Kwanza</a>
  </div>
<?php else: ?>
  <div class="photo-grid">
    <?php foreach ($photos as $photo): ?>
      <div class="photo-card">
        <div class="photo-card-img-wrap" onclick="location.href='<?= SITE_URL ?>/photo.php?id=<?= $photo['id'] ?>'">
          <img src="<?= UPLOAD_URL . sanitize($photo['filename']) ?>" class="photo-card-img" alt="" loading="lazy">
          <span class="photo-badge badge-<?= $photo['status'] ?>"><?= $photo['status'] ?></span>
        </div>
        <div class="photo-card-body">
          <div class="photo-card-title"><?= sanitize($photo['title']) ?></div>
          <div class="photo-card-meta">
            <div style="display:flex;gap:8px">
              <span class="photo-stat">👁 <?= $photo['views'] ?></span>
              <span class="photo-stat">♥ <?= $photo['likes'] ?></span>
            </div>
            <div style="display:flex;gap:6px;margin-top:8px">
              <a href="edit-photo.php?id=<?= $photo['id'] ?>" class="btn btn-outline btn-sm">Hariri</a>
              <a href="delete-photo.php?id=<?= $photo['id'] ?>" class="btn btn-danger btn-sm"
                 data-confirm="Futa picha '<?= sanitize($photo['title']) ?>'?">Futa</a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if ($pages > 1): ?>
    <div class="pagination">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a href="?page=<?= $i ?>" class="page-btn <?= $i===$page?'active':'' ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
