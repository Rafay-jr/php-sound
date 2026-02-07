<?php require_once 'includes/header.php'; 

if (!is_logged_in()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch Liked Songs
$stmt = $pdo->prepare("SELECT m.*, a.name as artist_name 
                       FROM likes l
                       JOIN media_items m ON l.media_id = m.media_id
                       LEFT JOIN artists a ON m.artist_id = a.artist_id
                       WHERE l.user_id = ?
                       ORDER BY l.created_at DESC");
$stmt->execute([$user_id]);
$songs = $stmt->fetchAll();
?>

<!-- Liked Songs Header - Spotify Style Blue Gradient -->
<div style="display: flex; gap: 40px; align-items: flex-end; margin-bottom: 40px; background: linear-gradient(to bottom, #5038a0, transparent); padding: 60px 40px 40px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.05);">
    <div style="width: 232px; height: 232px; background: linear-gradient(135deg, #450af5, #c4efd9); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 6rem; color: white; box-shadow: 0 10px 40px rgba(0,0,0,0.5);">
        <i class="fa-solid fa-heart"></i>
    </div>
    <div style="flex: 1;">
        <span style="text-transform: uppercase; font-size: 0.8rem; font-weight: bold; color: white; letter-spacing: 1px;">Playlist</span>
        <h1 style="font-size: 6rem; margin: 10px 0; font-weight: 800; letter-spacing: -2px;">Liked Songs</h1>
        <div style="display: flex; align-items: center; gap: 8px; font-weight: 600;">
            <span style="color: white;"><?php echo $_SESSION['full_name']; ?></span>
            <span style="color: rgba(255,255,255,0.7);">• <?php echo count($songs); ?> songs</span>
        </div>
    </div>
</div>

<div class="container">
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="border-bottom: 1px solid rgba(255,255,255,0.1); color: var(--text-muted); font-size: 0.85rem; text-align: left;">
                <th style="padding: 10px; width: 50px;">#</th>
                <th style="padding: 10px;">Title</th>
                <th style="padding: 10px;">Artist</th>
                <th style="padding: 10px; text-align: right;"><i class="fa-regular fa-clock"></i></th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($songs) > 0): ?>
                <?php $i = 1; foreach ($songs as $s): 
                    validate_media_metadata($s);
                ?>
                    <tr class="playlist-row">
                        <td style="padding: 12px 10px; color: var(--text-muted);"><?php echo $i++; ?></td>
                        <td style="padding: 12px 10px;">
                            <a href="details.php?id=<?php echo $s['media_id']; ?>" style="font-weight: 600; color: white;">
                                <?php echo $s['title']; ?>
                            </a>
                        </td>
                        <td style="padding: 12px 10px; color: var(--text-muted);"><?php echo $s['artist_name']; ?></td>
                        <td style="padding: 12px 10px; text-align: right;">
                             <button onclick="toggleLike(<?php echo $s['media_id']; ?>)" class="like-btn-<?php echo $s['media_id']; ?>" style="background:none; border:none; color:#ff0055; cursor:pointer; font-size: 1.1rem;">
                                <i class="fa-solid fa-heart"></i>
                             </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 100px; color: var(--text-muted);">
                        <i class="fa-solid fa-heart" style="font-size: 3rem; margin-bottom: 20px; display: block; opacity: 0.3;"></i>
                        <h3>Songs you like will appear here</h3>
                        <p>Save songs by tapping the heart icon.</p>
                        <a href="browse.php" class="btn btn-primary" style="margin-top: 20px;">Find Songs</a>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<style>
.playlist-row {
    transition: background 0.3s ease;
    border-radius: 8px;
}
.playlist-row:hover {
    background: rgba(255,255,255,0.07);
}
</style>

<script>
function toggleLike(mediaId) {
    const formData = new FormData();
    formData.append("media_id", mediaId);
    
    fetch("ajax_like.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "success") {
            // Simply reload to update count and list
            location.reload();
        }
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>
