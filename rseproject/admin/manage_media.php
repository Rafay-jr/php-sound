<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../config.php';
require_once '../includes/functions.php';

if (!is_admin()) { redirect('../login.php'); }

$error = '';
$success = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = sanitize($_GET['delete']);
    // Get file path to delete file
    $stmt = $pdo->prepare("SELECT file_path, image_path FROM media_items WHERE media_id = ?");
    $stmt->execute([$id]);
    $file = $stmt->fetch();
    if ($file) {
        if (file_exists('../' . $file['file_path'])) unlink('../' . $file['file_path']);
        if (!empty($file['image_path']) && file_exists('../' . $file['image_path'])) unlink('../' . $file['image_path']);
        
        $pdo->prepare("DELETE FROM media_items WHERE media_id = ?")->execute([$id]);
        $success = "Media deleted successfully.";
    }
}

// Handle Add Media
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $type = sanitize($_POST['type']);
    $description = sanitize($_POST['description']);
    $artist = sanitize($_POST['artist']);
    $album = sanitize($_POST['album']);
    $genre = sanitize($_POST['genre']);
    $language = sanitize($_POST['language']);
    $year = sanitize($_POST['year']);
    
    // File Upload Handling
    if (!empty($_FILES['media_file']['name'])) {
        $target_dir = "../uploads/";
        $fileName = time() . '_' . basename($_FILES["media_file"]["name"]);
        $target_file = $target_dir . $fileName;
        $db_file_path = "uploads/" . $fileName;
        
        if (move_uploaded_file($_FILES["media_file"]["tmp_name"], $target_file)) {
            // Handle Image Upload
            $db_image_path = null;
            if (!empty($_FILES['image_file']['name'])) {
                 $imgName = time() . '_img_' . basename($_FILES["image_file"]["name"]);
                 if (move_uploaded_file($_FILES["image_file"]["tmp_name"], "../uploads/" . $imgName)) {
                     $db_image_path = "uploads/" . $imgName;
                 }
            }

            // Insert into DB
            $sql = "INSERT INTO media_items (type, title, description, artist_id, album_id, genre_id, language_id, year, file_path, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([$type, $title, $description, $artist ?: null, $album ?: null, $genre ?: null, $language ?: null, $year, $db_file_path, $db_image_path])) {
                $success = "Media added successfully.";
            } else {
                $error = "Database Error: Could not add media.";
            }
        } else {
            $error = "Error uploading media file.";
        }
    } else {
        $error = "Media file is required.";
    }
}

// Fetch Options
$artists = $pdo->query("SELECT * FROM artists ORDER BY name")->fetchAll();
$albums = $pdo->query("SELECT * FROM albums ORDER BY title")->fetchAll();
$genres = $pdo->query("SELECT * FROM genres ORDER BY name")->fetchAll();
$languages = $pdo->query("SELECT * FROM languages ORDER BY name")->fetchAll();
$media_items = $pdo->query("SELECT m.*, a.name as artist_name FROM media_items m LEFT JOIN artists a ON m.artist_id = a.artist_id ORDER BY m.uploaded_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Media - SOUND Group</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body style="background-color: var(--bg-color); color: white;">

<div style="display: flex;">
    <?php include 'sidebar.php'; ?>
    
    <main style="flex: 1; padding: 40px; overflow-y: auto; height: 100vh;">
        <h1>Manage Media</h1>
        
        <?php if ($error) echo "<div class='alert alert-error'>$error</div>"; ?>
        <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
        
        <div class="card" style="margin-bottom: 40px;">
            <div class="card-body">
                <h3>Add New Media</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>Title *</label>
                            <input type="text" name="title" required>
                        </div>
                        <div class="form-group">
                            <label>Type *</label>
                            <select name="type" required>
                                <option value="music">Music</option>
                                <option value="video">Video</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Artist</label>
                            <select name="artist">
                                <option value="">Select Artist</option>
                                <?php foreach($artists as $a) echo "<option value='{$a['artist_id']}'>{$a['name']}</option>"; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Album</label>
                            <select name="album">
                                <option value="">Select Album</option>
                                <?php foreach($albums as $a) echo "<option value='{$a['album_id']}'>{$a['title']}</option>"; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Genre</label>
                            <select name="genre">
                                <option value="">Select Genre</option>
                                <?php foreach($genres as $g) echo "<option value='{$g['genre_id']}'>{$g['name']}</option>"; ?>
                            </select>
                        </div>
                         <div class="form-group">
                            <label>Language</label>
                            <select name="language">
                                <option value="">Select Language</option>
                                <?php foreach($languages as $l) echo "<option value='{$l['language_id']}'>{$l['name']}</option>"; ?>
                            </select>
                        </div>
                         <div class="form-group">
                            <label>Year *</label>
                            <input type="number" name="year" required value="<?php echo date('Y'); ?>">
                        </div>
                         <div class="form-group">
                            <label>Description</label>
                            <textarea name="description"></textarea>
                        </div>
                         <div class="form-group">
                            <label>Media File *</label>
                            <input type="file" name="media_file" required>
                        </div>
                         <div class="form-group">
                            <label>Cover Image</label>
                            <input type="file" name="image_file" accept="image/*">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="margin-top: 20px;">Add Upload</button>
                </form>
            </div>
        </div>
        
        <h3>Existing Media</h3>
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px; color: #ccc;">
            <thead>
                <tr style="border-bottom: 1px solid #333; text-align: left;">
                    <th style="padding: 10px;">Title</th>
                    <th style="padding: 10px;">Type</th>
                    <th style="padding: 10px;">Artist</th>
                    <th style="padding: 10px;">Year</th>
                    <th style="padding: 10px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($media_items as $item): ?>
                <tr style="border-bottom: 1px solid #222;">
                    <td style="padding: 10px;"><?php echo htmlspecialchars($item['title']); ?></td>
                    <td style="padding: 10px; text-transform: capitalize;"><?php echo htmlspecialchars($item['type']); ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($item['artist_name'] ?? '-'); ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($item['year']); ?></td>
                    <td style="padding: 10px;">
                        <a href="?delete=<?php echo $item['media_id']; ?>" class="btn-secondary" style="padding: 5px 10px; font-size: 0.8rem; border-color: #ff0055; color: #ff0055;" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</div>
</body>
</html>
