<?php
require_once '../includes/config.php';
requireLogin();
$db = getDB();

$id = intval($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM photos WHERE id=? AND (user_id=? OR ?=1)");
$stmt->execute([$id, $_SESSION['user_id'], isAdmin() ? 1 : 0]);
$photo = $stmt->fetch();

if ($photo) {
    // Delete file
    $file = UPLOAD_DIR . $photo['filename'];
    if (file_exists($file)) unlink($file);
    $db->prepare("DELETE FROM photos WHERE id=?")->execute([$id]);
    flashMessage('success', 'Picha imefutwa.');
} else {
    flashMessage('error', 'Picha haikupatikana.');
}

redirect(isAdmin() ? SITE_URL . '/admin/photos.php' : SITE_URL . '/user/my-photos.php');
