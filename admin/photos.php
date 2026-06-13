<?php
$pageTitle = 'Simamia Picha';
include 'includes/admin-header.php';
$db = getDB();

// Handle status change
if ($_GET['action'] ?? '' === 'status') {
    $pid    = intval($_GET['id']);
    $status = in_array($_GET['val'], ['public','private','pending']) ? $_GET['val'] : 'public';
    $db->prepare("UPDATE photos SET status=? WHERE id=?")->execute([$status, $pid]);
    flashMessage('success', 'Hali ya picha imebadilishwa.');
    redirect(SITE_URL . '/admin/photos.php');
}

$search = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$page   = max(1, intval($_GET['page'] ?? 1));
$limit  = 15; $offset = ($page-1)*$limit;

$where = ['1=1']; $params = [];
if ($search) { $where[] = "(p.title LIKE ? OR u.username LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($status) { $where[] = "p.status=?"; $params[] = $status; }
$whereSQL = implode(' AND ', $where);

$total = $db->prepare("SELECT COUNT(*) FROM photos p JOIN users u ON p.user_id=u.id WHERE $whereSQL");
$total->execute($params); $total = $total->fetchColumn(); $pages = ceil($total/$limit);

$stmt = $db->prepare("SELECT p.*, u.username, c.name AS cat FROM photos p JOIN users u ON p.user_id=u.id LEFT JOIN categories c ON p.category_id=c.id WHERE $whereSQL ORDER BY p.created_at DESC LIMIT $limit OFFSET $offset");
$stmt->execute($params);
$photos = $stmt->fetchAll();
?>

<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem">
  <div><h1>Picha (<?= $total ?>)</h1></div>
</div>

<form method="GET" class="search-bar">
  <input type="text" name="q" placeholder="Tafuta picha au mtumiaji..." value="<?= sanitize($search) ?>">
  <select name="status" style="background:var(--bg2);border:1px solid var(--border);border-radius:6px;color:var(--text);padding:9px 14px;font-family:var(--font-b);outline:none">
    <option value="">Hali Zote</option>
    <option value="public" <?= $status==='public'?'selected':'' ?>>Public</option>
    <option value="private" <?= $status==='private'?'selected':'' ?>>Private</option>
    <option value="pending" <?= $status==='pending'?'selected':'' ?>>Pending</option>
  </select>
  <button type="submit" class="btn btn-outline">Chuja</button>
  <a href="photos.php" class="btn btn-outline">Futa</a>
</form>

<div class="table-wrap">
  <table class="data-table">
    <thead>
      <tr><th>Picha</th><th>Kichwa</th><th>Mtumiaji</th><th>Kat.</th><th>Mitazamo</th><th>♥</th><th>Hali</th><th>Tarehe</th><th>Vitendo</th></tr>
    </thead>
    <tbody>
      <?php foreach ($photos as $p): ?>
        <tr>
          <td><a href="<?= SITE_URL ?>/photo.php?id=<?= $p['id'] ?>" target="_blank">
            <img src="<?= UPLOAD_URL . sanitize($p['filename']) ?>" alt="" style="width:50px;height:38px;object-fit:cover;border-radius:4px">
          </a></td>
          <td><?= sanitize(substr($p['title'],0,30)) ?></td>
          <td>@<?= sanitize($p['username']) ?></td>
          <td><?= sanitize($p['cat'] ?? '—') ?></td>
          <td><?= $p['views'] ?></td>
          <td><?= $p['likes'] ?></td>
          <td><span class="badge badge-<?= $p['status'] ?>"><?= $p['status'] ?></span></td>
          <td style="font-size:0.78rem;color:var(--text2)"><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
          <td>
            <div style="display:flex;gap:4px;flex-wrap:wrap">
              <a href="?action=status&id=<?= $p['id'] ?>&val=public"  class="btn btn-outline btn-sm" title="Public">✅</a>
              <a href="?action=status&id=<?= $p['id'] ?>&val=pending" class="btn btn-outline btn-sm" title="Pending">⏳</a>
              <a href="<?= SITE_URL ?>/user/edit-photo.php?id=<?= $p['id'] ?>" class="btn btn-outline btn-sm">✏️</a>
              <a href="<?= SITE_URL ?>/user/delete-photo.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm"
                 data-confirm="Futa picha hii?">🗑️</a>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php if ($pages > 1): ?>
  <div class="pagination">
    <?php for ($i=1;$i<=$pages;$i++): ?>
      <a href="?page=<?=$i?>&q=<?=urlencode($search)?>&status=<?=$status?>" class="page-btn <?=$i===$page?'active':''?>"><?=$i?></a>
    <?php endfor; ?>
  </div>
<?php endif; ?>

<?php include 'includes/admin-footer.php'; ?>
