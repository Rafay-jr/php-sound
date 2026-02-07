<?php require_once 'includes/header.php'; ?>

<section class="section">
    <h1 class="section-title">Our Artists</h1>
    <p class="text-muted" style="margin-bottom: 40px;">Explore music and videos from your favorite creators.</p>

    <?php
    // Fetch artists who have non-phonk/funk media
    $stmt = $pdo->query("SELECT a.*, COUNT(m.media_id) as total_media 
                         FROM artists a 
                         JOIN media_items m ON a.artist_id = m.artist_id 
                         JOIN genres g ON m.genre_id = g.genre_id 
                         WHERE g.name NOT LIKE '%Phonk%' AND g.name NOT LIKE '%Funk%'
                         GROUP BY a.artist_id 
                         ORDER BY a.name ASC");
    $artists = $stmt->fetchAll();
    ?>

    <div class="card-grid">
        <?php foreach ($artists as $artist): ?>
            <div class="card" style="text-align: center;">
                <div style="width: 100%; aspect-ratio: 1/1; margin-bottom: 20px; position: relative; border-radius: 50%; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.3);">
                    <?php if (!empty($artist['image_path'])): ?>
                        <img src="<?php echo get_image($artist['image_path']); ?>" alt="<?php echo htmlspecialchars($artist['name']); ?>" class="artist-portrait" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <div style="width: 100%; height: 100%; background: linear-gradient(45deg, var(--primary-color), var(--secondary-color)); display: flex; align-items: center; justify-content: center; font-size: 2.5rem; color: white; font-weight: bold;">
                            <?php echo substr($artist['name'], 0, 1); ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-title"><?php echo htmlspecialchars($artist['name']); ?></div>
                <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 15px;"><?php echo $artist['total_media']; ?> Media Items</p>
                <a href="browse.php?search=<?php echo urlencode($artist['name']); ?>" class="btn btn-secondary" style="font-size: 0.75rem; padding: 5px 15px;">View Collection</a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
