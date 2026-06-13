<?php
$pageTitle = 'Watumiaji';
include 'includes/admin-header.php';
$db = getDB();

// Handle suspend/activate/role change
if ($_GET['action'] ?? '') {
    $uid = intval($_GET['id']);
    if ($_GET['action'] === 'suspend') {
        $db->prepare("UPDATE users SET status='suspended' WHERE id=? AND role='user'")->execute([$uid]);
        flashMessage('success', 'Mtumiaji amezuiwa.');
    } elseif ($_GET['action'] === 'activate') {
        $db->prepare("UPDATE users SET status='active' WHERE id=?")->execute([$uid]);
        flashMessage('success', 'Mtumiaji ameruhusiwa tena.');
    } elseif ($_GET['action'] === 'make-admin') {
        $db->prepare("UPDATE users SET role='admin' WHERE id=?")->execute([$uid]);
        flashMessage('success', 'Mtumiaji amefanywa Admin.');
    } elseif ($_GET['action'] === 'make-user') {
        $db->prepare("UPDATE users SET role='user' WHERE id=? AND id != ?")->execute([$uid, $_SESSION['user_id']]);
        flashMessage('success', 'Role imebadilishwa.');
    } elseif ($_GET['action'] === 'delete') {
        $db->prepare("DELETE FROM users WHERE id=? AND id != ?")->execute([$uid, $_SESSION['user_id']]);
        flashMessage('success', 'Mtumiaji amefutwa.');
    }
    redirect(SITE_URL . '/admin/users.php');
}

$search = trim($_GET['q'] ?? '');
$page   = max(1, intval($_GET['page'] ?? 1));
$limit  = 15; $offset = ($page-1)*$limit;

$where = ['1=1']; $params = [];
if ($search) {
    $where[] = "(username LIKE ? OR email LIKE ? OR full_name LIKE ?)";
    $s = "%$search%";
    array_push($params, $s, $s, $s);
}
$whereSQL = implode(' AND ', $where);

$total = $db->prepare("SELECT COUNT(*) FROM users WHERE $whereSQL");
$total->execute($params); $total = $total->fetchColumn(); $pages = ceil($total/$limit);

$stmt = $db->prepare("
    SELECT u.*, (SELECT COUNT(*) FROM photos WHERE user_id=u.id) AS photo_count
    FROM users u WHERE $whereSQL ORDER BY u.created_at DESC LIMIT $limit OFFSET $offset
");
$stmt->execute($params);
$users = $stmt->fetchAll();
?>

<div class="page-header">
  <h1>Watumiaji (<?= $total ?>)</h1>
</div>

<form method="GET" class="search-bar">
  <input type="text" name="q" placeholder="Tafuta jina, email..." value="<?= sanitize($search) ?>">
  <button type="submit" class="btn btn-outline">Tafuta</button>
  <a href="users.php" class="btn btn-outline">Futa</a>
</form>

<div class="table-wrap">
  <table class="data-table">
    <thead>
      <tr><th>Avatar</th><th>Jina</th><th>Email</th><th>Picha</th><th>Role</th><th>Hali</th><th>Tarehe</th><th>Vitendo</th></tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><img src="<?= UPLOAD_URL . sanitize($u['avatar']) ?>" style="border-radius:50%;width:38px;height:38px;object-fit:cover"></td>
          <td>
            <strong><?= sanitize($u['full_name'] ?: $u['username']) ?></strong><br>
            <span style="color:var(--text2);font-size:0.78rem">@<?= sanitize($u['username']) ?></span>
          </td>
          <td style="color:var(--text2)"><?= sanitize($u['email']) ?></td>
          <td><?= $u['photo_count'] ?></td>
          <td><span class="badge badge-<?= $u['role'] ?>"><?= $u['role'] ?></span></td>
          <td><span class="badge badge-<?= $u['status'] ?>"><?= $u['status'] ?></span></td>
          <td style="font-size:0.78rem;color:var(--text2)"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
          <td>
            <div style="display:flex;gap:4px;flex-wrap:wrap">
              <?php if ($u['id'] != $_SESSION['user_id']): ?>
                <?php if ($u['status'] === 'active'): ?>
                  <a href="?action=suspend&id=<?= $u['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Mzuie mtumiaji huyu?">Zuia</a>
                <?php else: ?>
                  <a href="?action=activate&id=<?= $u['id'] ?>" class="btn btn-outline btn-sm">Ruhusu</a>
                <?php endif; ?>
                <?php if ($u['role'] === 'user'): ?>
                  <a href="?action=make-admin&id=<?= $u['id'] ?>" class="btn btn-outline btn-sm" data-confirm="Mfanye Admin?">+Admin</a>
                <?php else: ?>
                  <a href="?action=make-user&id=<?= $u['id'] ?>" class="btn btn-outline btn-sm">−Admin</a>
                <?php endif; ?>
                <a href="?action=delete&id=<?= $u['id'] ?>" class="btn btn-danger btn-sm" data-confirm="Futa mtumiaji huu kabisa?">Futa</a>
              <?php else: ?>
                <span style="color:var(--text2);font-size:0.8rem">Wewe</span>
              <?php endif; ?>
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
      <a href="?page=<?=$i?>&q=<?=urlencode($search)?>" class="page-btn <?=$i===$page?'active':''?>"><?=$i?></a>
    <?php endfor; ?>
  </div>
<?php endif; ?>

<?php include 'includes/admin-footer.php'; ?>
