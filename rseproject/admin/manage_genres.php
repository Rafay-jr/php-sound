<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../config.php';
require_once '../includes/functions.php';

if (!is_admin()) { redirect('../login.php'); }

$message = '';

// Handle Additions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_genre'])) {
        $name = sanitize($_POST['genre_name']);
        if (!empty($name)) {
            $pdo->prepare("INSERT INTO genres (name) VALUES (?)")->execute([$name]);
            $message = "Genre added.";
        }
    }
    if (isset($_POST['add_album'])) {
        $title = sanitize($_POST['album_title']);
        $artist_id = (int)$_POST['album_artist'];
        $year = (int)$_POST['album_year'];
        if (!empty($title)) {
            $pdo->prepare("INSERT INTO albums (title, artist_id, year) VALUES (?, ?, ?)")->execute([$title, $artist_id, $year]);
            $message = "Album added.";
        }
    }
}

// Handle Deletions
if (isset($_GET['delete_genre'])) {
    $pdo->prepare("DELETE FROM genres WHERE genre_id = ?")->execute([$_GET['delete_genre']]);
    $message = "Genre deleted.";
}
if (isset($_GET['delete_album'])) {
    $pdo->prepare("DELETE FROM albums WHERE album_id = ?")->execute([$_GET['delete_album']]);
    $message = "Album deleted.";
}

$genres = $pdo->query("SELECT g.*, (SELECT COUNT(*) FROM media_items WHERE genre_id = g.genre_id) as item_count FROM genres g ORDER BY name ASC")->fetchAll();
$artists = $pdo->query("SELECT * FROM artists ORDER BY name")->fetchAll();
$albums = $pdo->query("SELECT al.*, ar.name as artist_name FROM albums al LEFT JOIN artists ar ON al.artist_id = ar.artist_id ORDER BY al.title")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Genres - SOUND Group</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body style="background-color: var(--bg-color); color: white;">

<div style="display: flex;">
    <?php include 'sidebar.php'; ?>
    
    <main style="flex: 1; padding: 40px; overflow-y: auto; height: 100vh;">
        <h1>Manage Genres & Albums</h1>
        
        <?php if ($message) echo "<div class='alert alert-success'>$message</div>"; ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
            <!-- Genres Section -->
            <div>
                <h3>Genres</h3>
                <div class="card" style="margin-bottom: 20px;">
                    <div class="card-body">
                        <form method="POST" style="display: flex; gap: 10px;">
                            <input type="text" name="genre_name" placeholder="Genre Name" required>
                            <button type="submit" name="add_genre" class="btn btn-primary">Add</button>
                        </form>
                    </div>
                </div>
                <div style="display: grid; gap: 10px;">
                    <?php foreach($genres as $g): ?>
                        <div class="card" style="padding: 10px 15px; display: flex; justify-content: space-between; align-items: center;">
                            <span><?php echo htmlspecialchars($g['name']); ?> <small style="color: grey;">(<?php echo $g['item_count']; ?>)</small></span>
                            <a href="?delete_genre=<?php echo $g['genre_id']; ?>" onclick="return confirm('Are you sure?')" style="color: #ff0055;">&times;</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Albums Section -->
            <div>
                <h3>Albums</h3>
                <div class="card" style="margin-bottom: 20px;">
                    <div class="card-body">
                        <form method="POST" style="display: flex; flex-direction: column; gap: 10px;">
                            <input type="text" name="album_title" placeholder="Album Title" required>
                            <div style="display: flex; gap: 10px;">
                                <select name="album_artist" required>
                                     <option value="">Select Artist</option>
                                     <?php foreach($artists as $a) echo "<option value='{$a['artist_id']}'>{$a['name']}</option>"; ?>
                                </select>
                                <input type="number" name="album_year" placeholder="Year" required style="width: 100px;">
                            </div>
                            <button type="submit" name="add_album" class="btn btn-primary">Add Album</button>
                        </form>
                    </div>
                </div>
                <div style="display: grid; gap: 10px;">
                    <?php foreach($albums as $al): ?>
                        <div class="card" style="padding: 10px 15px; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="font-weight: bold;"><?php echo htmlspecialchars($al['title']); ?></div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars($al['artist_name'] ?? 'Unknown'); ?> (<?php echo $al['year']; ?>)</div>
                            </div>
                            <a href="?delete_album=<?php echo $al['album_id']; ?>" onclick="return confirm('Are you sure?')" style="color: #ff0055;">&times;</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
