<?php
require_once 'includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

if (!isset($_GET['file'])) {
    die("No file specified.");
}

$id = (int)$_GET['file'];

// Fetch file path
$stmt = $pdo->prepare("SELECT title, file_path, audio_path, artist_id FROM media_items WHERE media_id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    die("File not found.");
}

// Determine the file to download
// Prioritize audio_path (local mp3) -> file_path -> video_path
// But wait, if it's a YouTube URL, we can't download it this way.
$filePath = $item['audio_path'] ?: $item['file_path'];

// Check if it's a local file
if (strpos($filePath, 'http') === 0) {
    // It's a URL (YouTube or external)
    // We cannot easily force download of a YouTube stream without a converter.
    // For now, redirect to the URL or show error.
    // Ideally, we'd have a local MP3 for "Downloads".
    // Let's assume there MIGHT be local files.
    // If it is YouTube, maybe we can't do anything.
    echo "<script>alert('This track is streamed from YouTube and cannot be downloaded directly.'); window.history.back();</script>";
    exit;
}

// Local file handling
$fullPath = __DIR__ . '/' . $filePath;

if (!file_exists($fullPath)) {
    die("File does not exist on server.");
}

// Get file extension
$ext = pathinfo($fullPath, PATHINFO_EXTENSION);
$filename = sanitize($item['title']) . '.' . $ext;

// Set headers
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($fullPath));
readfile($fullPath);
exit;
?>
