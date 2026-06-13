<?php
$pageTitle = 'Maoni';
include 'includes/admin-header.php';
$db = getDB();

if (($_GET['action'] ?? '') === 'delete') {
    $cid = intval($_GET['id']);
    $db->prepare("DELETE FROM comments WHERE id=?")->execute([$cid]);
    flashMessage('success', 'Maoni yamefutwa.');
    redirect(SITE_URL . '/admin/comments.php');
}

$page = max(1, intval($_GET['page'] ?? 1));
$limit = 20; $offset = ($page-1)*$limit;

$total = $db->query("SELECT COUNT(*) FROM comments")->fetchColumn();
$pages = ceil($total / $limit);

$comments = $db->prepare("
    SELECT cm.*, u.username, p.title AS photo_title, p.id AS photo_id
    FROM comments cm
    JOIN users u ON cm.user_id=u.id
    JOIN photos p ON cm.photo_id=p.id
    ORDER BY cm.created_at DESC
    LIMIT $limit OFFSET $offset
");
$comments->execute();
$comments = $comments->fetchAll();
?>

<div class="page-header">
  <h1>Maoni (<?= $total ?>)</h1>
</div>

<div class="table-wrap">
  <table class="data-table">
    <thead><tr><th>Mtumiaji</th><th>Maoni</th><th>Picha</th><th>Tarehe</th><th>Vitendo</th></tr></thead>
    <tbody>
      <?php foreach ($comments as $cm): ?>
        <tr>
          <td>@<?= sanitize($cm['username']) ?></td>
          <td style="max-width:300px"><?= sanitize($cm['comment']) ?></td>
          <td><a href="<?= SITE_URL ?>/photo.php?id=<?= $cm['photo_id'] ?>"><?= sanitize(substr($cm['photo_title'],0,30)) ?></a></td>
          <td style="font-size:0.8rem;color:var(--text2)"><?= formatDate($cm['created_at']) ?></td>
          <td>
            <a href="?action=delete&id=<?= $cm['id'] ?>" class="btn btn-danger btn-sm"
               data-confirm="Futa maoni haya?">Futa</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php if ($pages > 1): ?>
  <div class="pagination">
    <?php for ($i=1;$i<=$pages;$i++): ?>
      <a href="?page=<?=$i?>" class="page-btn <?=$i===$page?'active':''?>"><?=$i?></a>
    <?php endfor; ?>
  </div>
<?php endif; ?>

<?php include 'includes/admin-footer.php'; ?>
