<?php
require_once 'includes/functions.php';

if (!is_logged_in() || !isset($_POST['playlist_id']) || !isset($_POST['media_id'])) {
    redirect('index.php');
}

$playlist_id = (int)$_POST['playlist_id'];
$media_id = (int)$_POST['media_id'];
$user_id = $_SESSION['user_id'];

// Verify ownership
$stmt = $pdo->prepare("SELECT * FROM playlists WHERE playlist_id = ? AND user_id = ?");
$stmt->execute([$playlist_id, $user_id]);
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) || (isset($_POST['ajax']) && $_POST['ajax'] == 1) || !empty($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false || true; // Force AJAX friendly check for this specific flow

if ($stmt->fetch()) {
    try {
        $stmt = $pdo->prepare("INSERT INTO playlist_items (playlist_id, media_id) VALUES (?, ?)");
        $stmt->execute([$playlist_id, $media_id]);
        if (!$isAjax) set_flash_message("Added to playlist!", 'success');
        $success = true;
    } catch (PDOException $e) {
        if (!$isAjax) set_flash_message("This song is already in your playlist.", 'error');
        $success = false;
    }
} else {
    if (!$isAjax) set_flash_message("Invalid playlist selection.", 'error');
    $success = false;
}

if ($isAjax) {
    header('Content-Type: application/json');
    echo json_encode(['status' => $success ? 'success' : 'error']);
} else {
    redirect("details.php?id=$media_id");
}
?>
