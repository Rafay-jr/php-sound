<?php require_once 'includes/header.php'; ?>

<?php
if (!is_logged_in()) {
    redirect('login.php');
}

// Fetch all media items (or just a selection)
$stmt = $pdo->query("SELECT m.*, a.name as artist_name FROM media_items m 
                     LEFT JOIN artists a ON m.artist_id = a.artist_id 
                     ORDER BY m.media_id DESC");
$songs = $stmt->fetchAll();
?>

    <div class="browse-header" style="margin-bottom: 40px; margin-top: 20px;">
        <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 10px; letter-spacing: -1px;">Downloads</h1>
        <p style="color: var(--text-muted); font-size: 1.1rem;">Download your favorite tracks for offline listening.</p>
    </div>

    <?php if (count($songs) > 0): ?>
        <div class="card-grid">
            <?php foreach($songs as $item): 
                // Ensure metadata is valid
                if (!function_exists('validate_media_metadata')) {
                    // Fallback if not available, though it should be in functions.php
                    require_once 'includes/functions.php';
                }
                validate_media_metadata($item);
            ?>
                <div class="card">
                    <div class="card-img-wrapper">
                        <img src="<?php echo $item['image_path']; ?>" class="card-img" alt="<?php echo $item['title']; ?>">
                        <div class="card-actions-overlay">
                            <a href="details.php?id=<?php echo $item['media_id']; ?>" class="action-icon" title="Play">
                                <i class="fa-solid fa-play"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-info">
                        <div class="card-title-row">
                            <h3 class="card-title"><?php echo $item['title']; ?></h3>
                        </div>
                        <span class="card-artist"><?php echo $item['artist_name']; ?></span>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 12px;">
                             <span class="card-year"><?php echo $item['year']; ?></span>
                             <a href="download_handler.php?file=<?php echo $item['media_id']; ?>" class="btn btn-secondary" style="padding: 6px 16px; font-size: 0.8rem; border-radius: 50px; display: flex; align-items: center; gap: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
                                <i class="fa-solid fa-download"></i> Download
                             </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 80px 20px; background: rgba(255,255,255,0.02); border-radius: 16px; border: 1px dashed rgba(255,255,255,0.1);">
            <i class="fa-solid fa-music" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 20px; opacity: 0.5;"></i>
            <h3 style="margin-bottom: 10px;">No tracks available</h3>
            <p class="text-muted">Check back later for new music to download.</p>
        </div>
    <?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
