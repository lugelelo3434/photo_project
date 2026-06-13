<?php
$pageTitle = 'Dashboard';
include 'includes/admin-header.php';
$db = getDB();

$stats = [
    'users'   => $db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn(),
    'photos'  => $db->query("SELECT COUNT(*) FROM photos")->fetchColumn(),
    'views'   => $db->query("SELECT SUM(views) FROM photos")->fetchColumn(),
    'likes'   => $db->query("SELECT SUM(likes) FROM photos")->fetchColumn(),
    'comments'=> $db->query("SELECT COUNT(*) FROM comments")->fetchColumn(),
    'pending' => $db->query("SELECT COUNT(*) FROM photos WHERE status='pending'")->fetchColumn(),
];

// Recent photos
$recentPhotos = $db->query("
    SELECT p.*, u.username FROM photos p
    JOIN users u ON p.user_id=u.id
    ORDER BY p.created_at DESC LIMIT 5
")->fetchAll();

// Top photos by views
$topPhotos = $db->query("
    SELECT p.title, p.views, p.likes, u.username FROM photos p
    JOIN users u ON p.user_id=u.id
    ORDER BY p.views DESC LIMIT 5
")->fetchAll();

// Recent users
$recentUsers = $db->query("
    SELECT * FROM users ORDER BY created_at DESC LIMIT 5
")->fetchAll();
?>

<div class="page-header">
  <h1>Dashboard</h1>
  <p>Muhtasari wa mfumo wote</p>
</div>

<!-- Stats -->
<div class="admin-stats">
  <div class="stat-card"><div class="stat-value"><?= $stats['users'] ?></div><div class="stat-label">Watumiaji</div></div>
  <div class="stat-card"><div class="stat-value"><?= $stats['photos'] ?></div><div class="stat-label">Picha Zote</div></div>
  <div class="stat-card"><div class="stat-value"><?= number_format($stats['views']) ?></div><div class="stat-label">Mitazamo</div></div>
  <div class="stat-card"><div class="stat-value"><?= $stats['likes'] ?></div><div class="stat-label">Likes</div></div>
  <div class="stat-card"><div class="stat-value"><?= $stats['comments'] ?></div><div class="stat-label">Maoni</div></div>
  <div class="stat-card"><div class="stat-value" style="color:var(--warning)"><?= $stats['pending'] ?></div><div class="stat-label">Zinasubiri</div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-top:1.5rem">
  <!-- Recent photos -->
  <div class="table-wrap">
    <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--border);font-family:var(--font-h)">Picha za Hivi Karibuni</div>
    <table class="data-table">
      <thead><tr><th>Picha</th><th>Kichwa</th><th>Mtumiaji</th><th>Hali</th></tr></thead>
      <tbody>
        <?php foreach ($recentPhotos as $p): ?>
          <tr>
            <td><img src="<?= UPLOAD_URL . sanitize($p['filename']) ?>" alt=""></td>
            <td><a href="<?= SITE_URL ?>/photo.php?id=<?= $p['id'] ?>"><?= sanitize(substr($p['title'],0,25)) ?>…</a></td>
            <td>@<?= sanitize($p['username']) ?></td>
            <td><span class="badge badge-<?= $p['status'] ?>"><?= $p['status'] ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Top photos -->
  <div class="table-wrap">
    <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--border);font-family:var(--font-h)">Picha Zinazopendwa Zaidi</div>
    <table class="data-table">
      <thead><tr><th>Kichwa</th><th>👁</th><th>♥</th><th>Na</th></tr></thead>
      <tbody>
        <?php foreach ($topPhotos as $p): ?>
          <tr>
            <td><?= sanitize(substr($p['title'],0,22)) ?></td>
            <td><?= $p['views'] ?></td>
            <td><?= $p['likes'] ?></td>
            <td>@<?= sanitize($p['username']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Recent users -->
<div class="table-wrap" style="margin-top:1.5rem">
  <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--border);font-family:var(--font-h)">Watumiaji Wapya</div>
  <table class="data-table">
    <thead><tr><th>Picha</th><th>Jina</th><th>Email</th><th>Role</th><th>Hali</th><th>Tarehe</th></tr></thead>
    <tbody>
      <?php foreach ($recentUsers as $u): ?>
        <tr>
          <td><img src="<?= UPLOAD_URL . sanitize($u['avatar']) ?>" alt="" style="border-radius:50%"></td>
          <td><?= sanitize($u['full_name'] ?: $u['username']) ?></td>
          <td style="color:var(--text2)"><?= sanitize($u['email']) ?></td>
          <td><span class="badge badge-<?= $u['role'] ?>"><?= $u['role'] ?></span></td>
          <td><span class="badge badge-<?= $u['status'] ?>"><?= $u['status'] ?></span></td>
          <td style="color:var(--text2);font-size:0.8rem"><?= formatDate($u['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/admin-footer.php'; ?>
