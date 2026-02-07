<?php require_once 'includes/header.php'; ?>

<?php
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$type = isset($_GET['type']) ? sanitize($_GET['type']) : '';
$genre = isset($_GET['genre']) ? sanitize($_GET['genre']) : '';

// Fetch Genres for Filter
$genreElem = $pdo->query("SELECT * FROM genres ORDER BY name");
$genres = $genreElem->fetchAll();
?>

<div style="background: linear-gradient(135deg, rgba(255,0,85,0.05) 0%, rgba(0,229,255,0.05) 100%); border-radius: 20px; padding: 40px; margin-bottom: 40px; border: 1px solid rgba(255,255,255,0.05); position: relative; overflow: hidden;">
    <!-- Background Decor -->
    <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: radial-gradient(circle, var(--primary-color) 0%, transparent 70%); opacity: 0.1; filter: blur(40px);"></div>
    
    <div class="browse-header" style="position: relative; z-index: 1;">
        <h1 style="font-size: 2.8rem; font-weight: 800; margin-bottom: 10px; letter-spacing: -1.5px; background: linear-gradient(to right, #fff, #b3b3b3); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Browse Collection</h1>
        <p style="color: var(--text-muted); margin-bottom: 30px; font-size: 1.1rem;">Discover your next favorite track from our premium selection</p>

        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 20px;">
            <form method="GET" action="" style="display: flex; gap: 15px; align-items: center; background: rgba(0,0,0,0.3); padding: 8px; border-radius: 15px; border: 1px solid rgba(255,255,255,0.05);">
                <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                <input type="hidden" name="type" value="<?php echo htmlspecialchars($type); ?>">
                
                <div style="position: relative;">
                    <select name="genre" class="genre-select-home" style="appearance: none; background: rgba(255,255,255,0.05); color: #ffffff; border: 1px solid rgba(255,255,255,0.1); padding: 12px 50px 12px 25px; border-radius: 10px; font-size: 0.9rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                        <option value="" style="background: #0a0a0a;">All Genres</option>
                        <?php foreach($genres as $g): ?>
                            <option value="<?php echo $g['genre_id']; ?>" style="background: #0a0a0a;" <?php if($genre == $g['genre_id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($g['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <i class="fa-solid fa-chevron-down" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); font-size: 0.7rem; color: #888; pointer-events: none;"></i>
                </div>
                
                <button type="submit" class="btn btn-primary" style="padding: 12px 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(255,0,85,0.2);">Apply Filter</button>
            </form>
        </div>
    </div>
</div>


<?php
// Build Query
$query = "SELECT m.*, a.name as artist_name FROM media_items m 
          LEFT JOIN artists a ON m.artist_id = a.artist_id 
          LEFT JOIN albums alb ON m.album_id = alb.album_id
          WHERE 1=1";
$params = [];

if (!empty($search)) {
    $term = "%$search%";
    $query .= " AND (m.title LIKE ? OR a.name LIKE ? OR alb.title LIKE ? OR m.year LIKE ?)";
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
    $params[] = $term;
}

if (!empty($type)) {
    $query .= " AND m.type = ?";
    $params[] = $type;
}

if (!empty($genre)) {
    $query .= " AND m.genre_id = ?";
    $params[] = $genre;
}

$query .= " ORDER BY RAND()";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$results = $stmt->fetchAll();
?>

<?php if (count($results) > 0): ?>
    <h3 style="margin-bottom: 20px; color: var(--text-muted);"><?php echo count($results); ?> results found</h3>
    <div class="card-grid">
        <?php foreach ($results as $item) render_media_card($item); ?>
    </div>
<?php else: ?>
    <div style="text-align: center; padding: 60px; background: var(--card-bg); border-radius: 15px;">
        <h3>No results found</h3>
        <p class="text-muted">Try adjusting your search criteria.</p>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
