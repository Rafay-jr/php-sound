<?php require_once 'includes/header.php'; 

if (!isset($_GET['id'])) {
    redirect('playlists.php');
}

$playlist_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'] ?? 0;

// Fetch Playlist Info
$stmt = $pdo->prepare("SELECT * FROM playlists WHERE playlist_id = ? AND user_id = ?");
$stmt->execute([$playlist_id, $user_id]);
$playlist = $stmt->fetch();

if (!$playlist) {
    echo '<div class="alert alert-error">Playlist not found or access denied.</div>';
    require_once 'includes/footer.php';
    exit;
}

// Remove Item from Playlist
if (isset($_GET['remove'])) {
    $item_id = (int)$_GET['remove'];
    $stmt = $pdo->prepare("DELETE FROM playlist_items WHERE item_id = ? AND playlist_id = ?");
    $stmt->execute([$item_id, $playlist_id]);
    set_flash_message("Song removed from playlist.");
    redirect("playlist_details.php?id=$playlist_id");
}

// Fetch Songs in Playlist
$stmt = $pdo->prepare("SELECT pi.item_id, m.*, a.name as artist_name 
                       FROM playlist_items pi
                       JOIN media_items m ON pi.media_id = m.media_id
                       LEFT JOIN artists a ON m.artist_id = a.artist_id
                       WHERE pi.playlist_id = ?
                       ORDER BY pi.added_at DESC");
$stmt->execute([$playlist_id]);
$songs = $stmt->fetchAll();
?>

<div style="display: flex; gap: 40px; align-items: flex-end; margin-bottom: 40px; background: linear-gradient(to bottom, #333, transparent); padding: 40px; border-radius: 20px;">
    <div style="width: 192px; height: 192px; background: linear-gradient(45deg, #282828, #121212); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 5rem; color: #555; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
        <i class="fa-solid fa-music"></i>
    </div>
    <div style="flex: 1;">
        <span style="text-transform: uppercase; font-size: 0.75rem; font-weight: bold; color: var(--text-muted); letter-spacing: 1px;">Playlist</span>
        <h1 style="font-size: 4rem; margin: 5px 0;"><?php echo htmlspecialchars($playlist['title']); ?></h1>
        <p style="color: var(--text-muted);"><?php echo htmlspecialchars($playlist['description']); ?></p>
        <div style="margin-top: 10px; font-weight: bold;">
            <?php echo $_SESSION['full_name']; ?> • <?php echo count($songs); ?> songs
        </div>
    </div>
</div>

<div class="container">
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="border-bottom: 1px solid rgba(255,255,255,0.1); color: var(--text-muted); font-size: 0.85rem; text-align: left;">
                <th style="padding: 10px;">#</th>
                <th style="padding: 10px;">Title</th>
                <th style="padding: 10px;">Artist</th>
                <th style="padding: 10px; text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($songs) > 0): ?>
                <?php $i = 1; foreach ($songs as $s): 
                    validate_media_metadata($s);
                ?>
                    <tr class="playlist-row" style="transition: background 0.2s ease; border-radius: 8px;">
                        <td style="padding: 15px 10px; color: var(--text-muted);"><?php echo $i++; ?></td>
                        <td style="padding: 15px 10px;">
                            <a href="details.php?id=<?php echo $s['media_id']; ?>" style="font-weight: bold; color: white;">
                                <?php echo $s['title']; ?>
                            </a>
                        </td>
                        <td style="padding: 15px 10px; color: var(--text-muted);"><?php echo $s['artist_name']; ?></td>
                        <td style="padding: 15px 10px; text-align: right;">
                            <a href="?id=<?php echo $playlist_id; ?>&remove=<?php echo $s['item_id']; ?>" style="color: #888; transition: color 0.2s;" onmouseover="this.style.color='red'" onmouseout="this.style.color='#888'">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        This playlist is empty. <a href="browse.php" style="color: white; text-decoration: underline;">Browse songs</a> to add them!
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<style>
.playlist-row:hover {
    background: rgba(255,255,255,0.05);
}
</style>

<?php require_once 'includes/footer.php'; ?>
