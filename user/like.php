<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['error' => 'login required']);
    exit;
}

$photo_id = intval($_GET['photo_id'] ?? 0);
$db = getDB();

$existing = $db->prepare("SELECT id FROM photo_likes WHERE photo_id=? AND user_id=?");
$existing->execute([$photo_id, $_SESSION['user_id']]);

if ($existing->fetch()) {
    $db->prepare("DELETE FROM photo_likes WHERE photo_id=? AND user_id=?")->execute([$photo_id, $_SESSION['user_id']]);
    $db->prepare("UPDATE photos SET likes=likes-1 WHERE id=?")->execute([$photo_id]);
    $liked = false;
} else {
    $db->prepare("INSERT INTO photo_likes (photo_id, user_id) VALUES (?,?)")->execute([$photo_id, $_SESSION['user_id']]);
    $db->prepare("UPDATE photos SET likes=likes+1 WHERE id=?")->execute([$photo_id]);
    $liked = true;
}

$count = $db->prepare("SELECT likes FROM photos WHERE id=?");
$count->execute([$photo_id]);
$count = $count->fetchColumn();

echo json_encode(['liked' => $liked, 'count' => $count]);
