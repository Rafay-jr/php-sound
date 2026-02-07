<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../config.php';
require_once '../includes/functions.php';

if (!is_admin()) { redirect('../login.php'); }

$message = '';

// Handle Additions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_artist'])) {
        $name = sanitize($_POST['artist_name']);
        $image = sanitize($_POST['artist_image']);
        if (!empty($name)) {
            $pdo->prepare("INSERT INTO artists (name, image_path) VALUES (?, ?)")->execute([$name, $image]);
            $message = "Artist added.";
        }
    }
}

// Handle Deletions
if (isset($_GET['delete_artist'])) {
    $pdo->prepare("DELETE FROM artists WHERE artist_id = ?")->execute([$_GET['delete_artist']]);
    $message = "Artist deleted.";
}

$artists = $pdo->query("SELECT a.*, (SELECT COUNT(*) FROM media_items WHERE artist_id = a.artist_id) as item_count FROM artists a ORDER BY name ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Artists - SOUND Group</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body style="background-color: var(--bg-color); color: white;">

<div style="display: flex;">
    <?php include 'sidebar.php'; ?>
    
    <main style="flex: 1; padding: 40px; overflow-y: auto; height: 100vh;">
        <h1>Manage Artists</h1>
        
        <?php if ($message) echo "<div class='alert alert-success'>$message</div>"; ?>

        <div class="card" style="max-width: 600px;">
            <div class="card-body">
                <h3>Add New Artist</h3>
                <form method="POST" style="margin-bottom: 20px; display: flex; flex-direction: column; gap: 15px;">
                    <input type="text" name="artist_name" placeholder="Artist Name" required>
                    <input type="text" name="artist_image" placeholder="Artist Image URL (Optional)">
                    <button type="submit" name="add_artist" class="btn btn-primary" style="width: fit-content;">Add Artist</button>
                </form>
            </div>
        </div>

        <h3 style="margin-top: 40px;">Existing Artists</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
            <?php foreach($artists as $a): ?>
                <div class="card" style="padding: 15px; display: flex; align-items: center; gap: 15px;">
                    <div style="width: 50px; height: 50px; border-radius: 50%; overflow: hidden; background: #333; flex-shrink: 0;">
                        <?php if ($a['image_path']): ?>
                            <img src="<?php echo htmlspecialchars($a['image_path']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; font-weight: bold; color: #555;">
                                <?php echo substr($a['name'], 0, 1); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div style="flex: 1;">
                        <div style="font-weight: bold;"><?php echo htmlspecialchars($a['name']); ?></div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo $a['item_count']; ?> Media Items</div>
                    </div>
                    <a href="?delete_artist=<?php echo $a['artist_id']; ?>" onclick="return confirm('Are you sure?')" style="color: #ff0055; font-weight: bold; font-size: 1.2rem;">&times;</a>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</div>
</body>
</html>
