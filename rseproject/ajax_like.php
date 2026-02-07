<?php
require_once 'includes/functions.php';

header("Content-Type: application/json");

if (!is_logged_in() || !isset($_POST['media_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in or missing ID']);
    exit;
}

$user_id = $_SESSION['user_id'];
$media_id = (int)$_POST['media_id'];

try {
    // Check if already liked
    $stmt = $pdo->prepare("SELECT like_id FROM likes WHERE user_id = ? AND media_id = ?");
    $stmt->execute([$user_id, $media_id]);
    $like = $stmt->fetch();

    if ($like) {
        // Unlike
        $stmt = $pdo->prepare("DELETE FROM likes WHERE like_id = ?");
        $stmt->execute([$like['like_id']]);
        echo json_encode(['status' => 'success', 'action' => 'unliked']);
    } else {
        // Like
        $stmt = $pdo->prepare("INSERT INTO likes (user_id, media_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $media_id]);
        echo json_encode(['status' => 'success', 'action' => 'liked']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
