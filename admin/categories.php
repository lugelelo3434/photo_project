<?php
$pageTitle = 'Kategoria';
include 'includes/admin-header.php';
$db = getDB();

$error = '';

// Add category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    if ($name) {
        $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $name));
        try {
            $db->prepare("INSERT INTO categories (name, slug, description) VALUES (?,?,?)")
               ->execute([$name, $slug, $desc]);
            flashMessage('success', "Kategoria '$name' imeongezwa.");
            redirect(SITE_URL . '/admin/categories.php');
        } catch (PDOException $e) {
            $error = 'Kategoria hiyo tayari ipo!';
        }
    }
}

// Delete
if (($_GET['action'] ?? '') === 'delete') {
    $cid = intval($_GET['id']);
    $db->prepare("DELETE FROM categories WHERE id=?")->execute([$cid]);
    flashMessage('success', 'Kategoria imefutwa.');
    redirect(SITE_URL . '/admin/categories.php');
}

$categories = $db->query("
    SELECT c.*, COUNT(p.id) AS photo_count
    FROM categories c
    LEFT JOIN photos p ON p.category_id=c.id
    GROUP BY c.id ORDER BY c.name
")->fetchAll();
?>

<div class="page-header">
  <h1>Kategoria</h1>
</div>

<div style="display:grid;grid-template-columns:320px 1fr;gap:2rem;align-items:start">
  <!-- Add form -->
  <div style="background:var(--bg2);border:1px solid var(--border);border-radius:12px;padding:1.5rem">
    <h3 style="font-family:var(--font-h);margin-bottom:1rem">Ongeza Kategoria</h3>
    <?php if ($error): ?>
      <div class="alert alert-error" style="margin-bottom:1rem"><?= sanitize($error) ?><button class="alert-close" onclick="this.parentElement.remove()">×</button></div>
    <?php endif; ?>
    <form method="POST">
      <div class="form-group">
        <label>Jina *</label>
        <input type="text" name="name" placeholder="Mfano: Landscapes" required>
      </div>
      <div class="form-group">
        <label>Maelezo</label>
        <textarea name="description" rows="2" placeholder="Maelezo mafupi…"></textarea>
      </div>
      <button type="submit" name="add" class="btn btn-primary btn-full">Ongeza</button>
    </form>
  </div>

  <!-- List -->
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>#</th><th>Jina</th><th>Slug</th><th>Maelezo</th><th>Picha</th><th>Vitendo</th></tr></thead>
      <tbody>
        <?php foreach ($categories as $c): ?>
          <tr>
            <td><?= $c['id'] ?></td>
            <td><strong><?= sanitize($c['name']) ?></strong></td>
            <td style="color:var(--text2);font-size:0.82rem"><?= sanitize($c['slug']) ?></td>
            <td style="color:var(--text2);font-size:0.85rem"><?= sanitize(substr($c['description'],0,40)) ?></td>
            <td><?= $c['photo_count'] ?></td>
            <td>
              <a href="<?= SITE_URL ?>/index.php?cat=<?= $c['id'] ?>" class="btn btn-outline btn-sm" target="_blank">Angalia</a>
              <a href="?action=delete&id=<?= $c['id'] ?>" class="btn btn-danger btn-sm"
                 data-confirm="Futa '<?= sanitize($c['name']) ?>'? Picha zitabaki bila kategoria.">Futa</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'includes/admin-footer.php'; ?>
