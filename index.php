<?php
require_once 'includes/config.php';
$pageTitle = 'Gallery';

$db = getDB();

// Filters
$cat_id = intval($_GET['cat'] ?? 0);
$search = trim($_GET['q'] ?? '');
$page   = max(1, intval($_GET['page'] ?? 1));
$limit  = 12;
$offset = ($page - 1) * $limit;

// Build query
$where = ["p.status = 'public'"];
$params = [];

if ($cat_id) {
    $where[] = "p.category_id = ?";
    $params[] = $cat_id;
}
if ($search) {
    $where[] = "(p.title LIKE ? OR p.tags LIKE ? OR u.username LIKE ?)";
    $s = "%$search%";
    array_push($params, $s, $s, $s);
}

$whereSQL = implode(' AND ', $where);

$totalStmt = $db->prepare("SELECT COUNT(*) FROM photos p JOIN users u ON p.user_id=u.id WHERE $whereSQL");
$totalStmt->execute($params);
$total = $totalStmt->fetchColumn();
$pages = ceil($total / $limit);

$stmt = $db->prepare("
    SELECT p.*, u.username, u.avatar, c.name AS category
    FROM photos p
    JOIN users u ON p.user_id = u.id
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE $whereSQL
    ORDER BY p.created_at DESC
    LIMIT $limit OFFSET $offset
");
$stmt->execute($params);
$photos = $stmt->fetchAll();

// Categories for filter
$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();

include 'includes/header.php';
?>

<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem">
  <div>
    <h1>Gallery ya Picha</h1>
    <p><?= $total ?> picha zimepatikana</p>
  </div>
  <?php if (isLoggedIn()): ?>
    <a href="user/upload.php" class="btn btn-primary">+ Pakia Picha</a>
  <?php endif; ?>
</div>

<!-- Search -->
<form method="GET" class="search-bar">
  <input type="text" name="q" placeholder="Tafuta picha, mtumiaji, au tag..." value="<?= sanitize($search) ?>">
  <?php if ($cat_id): ?><input type="hidden" name="cat" value="<?= $cat_id ?>"><?php endif; ?>
  <button type="submit" class="btn btn-outline">Tafuta</button>
  <?php if ($search || $cat_id): ?>
    <a href="index.php" class="btn btn-outline">Futa</a>
  <?php endif; ?>
</form>

<!-- Category filter -->
<div class="gallery-filters">
  <a href="index.php<?= $search ? '?q='.urlencode($search) : '' ?>" class="filter-btn <?= !$cat_id ? 'active' : '' ?>">Zote</a>
  <?php foreach ($categories as $cat): ?>
    <a href="?cat=<?= $cat['id'] ?><?= $search ? '&q='.urlencode($search) : '' ?>" class="filter-btn <?= $cat_id == $cat['id'] ? 'active' : '' ?>">
      <?= sanitize($cat['name']) ?>
    </a>
  <?php endforeach; ?>
</div>

<!-- Photos grid -->
<?php if (empty($photos)): ?>
  <div class="empty-state">
    <div class="icon">📷</div>
    <p>Hakuna picha zilizopatikana<?= $search ? " kwa '$search'" : '' ?>.</p>
    <?php if (isLoggedIn()): ?>
      <a href="user/upload.php" class="btn btn-primary" style="margin-top:1rem">Pakia ya kwanza!</a>
    <?php endif; ?>
  </div>
<?php else: ?>
  <div class="photo-grid">
    <?php foreach ($photos as $photo): ?>
      <div class="photo-card" onclick="location.href='photo.php?id=<?= $photo['id'] ?>'">
        <div class="photo-card-img-wrap">
          <img src="<?= UPLOAD_URL . sanitize($photo['filename']) ?>" alt="<?= sanitize($photo['title']) ?>" class="photo-card-img" loading="lazy">
          <?php if ($photo['category']): ?>
            <span class="photo-badge"><?= sanitize($photo['category']) ?></span>
          <?php endif; ?>
        </div>
        <div class="photo-card-body">
          <div class="photo-card-title"><?= sanitize($photo['title']) ?></div>
          <div class="photo-card-meta">
            <div class="photo-card-user">
              <img src="<?= UPLOAD_URL . sanitize($photo['avatar']) ?>" alt="">
              <span>@<?= sanitize($photo['username']) ?></span>
            </div>
            <div class="photo-stats">
              <span class="photo-stat">👁 <?= $photo['views'] ?></span>
              <span class="photo-stat">♥ <?= $photo['likes'] ?></span>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Pagination -->
  <?php if ($pages > 1): ?>
    <div class="pagination">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a href="?page=<?= $i ?><?= $cat_id ? '&cat='.$cat_id : '' ?><?= $search ? '&q='.urlencode($search) : '' ?>"
           class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
