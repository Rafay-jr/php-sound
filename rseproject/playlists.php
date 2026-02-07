<?php require_once 'includes/header.php'; 

if (!is_logged_in()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Create Playlist
if (isset($_POST['create_playlist'])) {
    $title = sanitize($_POST['title']);
    $desc = sanitize($_POST['description']);
    
    $stmt = $pdo->prepare("INSERT INTO playlists (user_id, title, description) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $title, $desc]);
    set_flash_message("Playlist created successfully!", 'success');
    redirect('playlists.php');
}

// Delete Playlist
if (isset($_GET['delete'])) {
    $pid = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM playlists WHERE playlist_id = ? AND user_id = ?");
    $stmt->execute([$pid, $user_id]);
    set_flash_message("Playlist removed.");
    redirect('playlists.php');
}

// Fetch user playlists
$stmt = $pdo->prepare("SELECT p.*, (SELECT COUNT(*) FROM playlist_items WHERE playlist_id = p.playlist_id) as item_count 
                       FROM playlists p WHERE p.user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$playlists = $stmt->fetchAll();
?>

<div class="browse-header" style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
    <h1 class="section-title" style="margin-bottom: 0;">My Playlists</h1>
    <button onclick="document.getElementById('createModal').style.display='flex'" class="btn btn-primary">+ Create New</button>
</div>

<!-- Playlists Grid -->
<div class="card-grid" style="grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));">
    <?php if (count($playlists) > 0): ?>
        <?php foreach ($playlists as $p): ?>
            <div class="card" style="text-align: center;">
                <a href="playlist_details.php?id=<?php echo $p['playlist_id']; ?>">
                    <div style="width: 100%; aspect-ratio: 1/1; background: linear-gradient(45deg, #282828, #121212); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: #555; margin-bottom: 15px; border: 1px solid rgba(255,255,255,0.1);">
                        <i class="fa-solid fa-music"></i>
                    </div>
                </a>
                <div class="card-title"><?php echo htmlspecialchars($p['title']); ?></div>
                <div class="card-subtitle"><?php echo $p['item_count']; ?> songs</div>
                <div style="margin-top: 10px; display: flex; gap: 5px; justify-content: center;">
                    <a href="playlist_details.php?id=<?php echo $p['playlist_id']; ?>" class="btn btn-secondary" style="font-size: 0.7rem; padding: 4px 10px;">Open</a>
                    <a href="?delete=<?php echo $p['playlist_id']; ?>" class="btn btn-secondary" style="font-size: 0.7rem; padding: 4px 10px; border-color: #ff0055; color: #ff0055;" onclick="return confirm('Delete this playlist?')">Delete</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div style="grid-column: 1/-1; text-align: center; padding: 60px; background: var(--card-bg); border-radius: 12px;">
            <h3>No playlists yet.</h3>
            <p class="text-muted">Create your first playlist and start adding songs!</p>
        </div>
    <?php endif; ?>
</div>

<!-- Simple Modal (Hidden by default) -->
<div id="createModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 2000; align-items: center; justify-content: center;">
    <div class="card" style="width: 100%; max-width: 400px; padding: 30px;">
        <h3>Create Playlist</h3>
        <form method="POST">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" required placeholder="My Awesome Hits">
            </div>
            <div class="form-group">
                <label>Description (Optional)</label>
                <textarea name="description" rows="3" placeholder="A collection of my favorites"></textarea>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" name="create_playlist" class="btn btn-primary" style="flex: 1;">Create</button>
                <button type="button" onclick="document.getElementById('createModal').style.display='none'" class="btn btn-secondary" style="flex: 1;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
