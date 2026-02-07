<?php require_once 'includes/header.php'; ?>

<?php
// Fetch Slider Songs (Diverse mix from different genres)
// Get a mix of recent songs from different genres to show variety
$stmtSlider = $pdo->query("SELECT m.*, a.name as artist_name, g.name as genre_name 
                           FROM media_items m 
                           LEFT JOIN artists a ON m.artist_id = a.artist_id 
                           LEFT JOIN genres g ON m.genre_id = g.genre_id
                           WHERE m.type = 'music' 
                           AND (
                               m.year = '2025' 
                               OR m.title IN ('Arz Kiya Hai', 'Alag Aasmaan', 'Afsoos', 'Pal Pal', 'Tu', 'Departure Lane', 'Espresso', 'Taste')
                           )
                           ORDER BY RAND() 
                           LIMIT 10");
$sliderSongs = $stmtSlider->fetchAll();

// Fetch Latest Audio (Diverse mix from all genres)
// Randomized selection ensures variety across all genres, not just recent Phonk uploads
$stmtMusic = $pdo->query("SELECT m.*, a.name as artist_name, g.name as genre_name 
                          FROM media_items m 
                          LEFT JOIN artists a ON m.artist_id = a.artist_id 
                          LEFT JOIN genres g ON m.genre_id = g.genre_id
                          WHERE m.type = 'music' 
                          ORDER BY RAND() 
                          LIMIT 10");
$latestMusic = $stmtMusic->fetchAll();

// Fetch Popular This Week (randomized for now, can be based on play count later)
$stmtPopular = $pdo->query("SELECT m.*, a.name as artist_name, g.name as genre_name 
                            FROM media_items m 
                            LEFT JOIN artists a ON m.artist_id = a.artist_id 
                            LEFT JOIN genres g ON m.genre_id = g.genre_id
                            WHERE m.type = 'music' 
                            ORDER BY RAND() 
                            LIMIT 10");
$popularMusic = $stmtPopular->fetchAll();



// Use render_media_card helper from functions.php

// Fetch Genres for the Filter UI (matching browse page)
$genres = $pdo->query("SELECT * FROM genres ORDER BY name LIMIT 5")->fetchAll();
?>

<!-- Background Glow Accent -->
<div class="bg-accent"></div>

<!-- Hero Slider Section -->
<div class="hero-slider">
    <div class="slider-track" id="sliderTrack">
        <?php foreach ($sliderSongs as $slide): 
            validate_media_metadata($slide);
        ?>
            <a href="details.php?id=<?php echo $slide['media_id']; ?>" class="slide">
                <img src="<?php echo $slide['image_path']; ?>" class="slide-img">
                <div class="slide-content">
                    <span class="slide-tag">Trending Now</span>
                    <div style="font-size: 0.9rem; color: rgba(255,255,255,0.6); display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-circle-play" style="font-size: 1.5rem; color: white;"></i>
                        <span>Click to Play</span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<div class="browse-header" style="margin-bottom: 50px;">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 30px;">
        <div>
            <h1 style="font-size: 2.8rem; font-weight: 800; letter-spacing: -1.5px; margin-bottom: 10px;">Music For Everyone.</h1>
            <p style="color: var(--text-muted); font-size: 1.1rem;">Explore thousands of premium tracks curated for you.</p>
        </div>

        <form method="GET" action="browse.php" style="display: flex; gap: 12px; align-items: center;">
            <div style="position: relative;">
                <select name="genre" class="genre-select-home" style="appearance: none; background: #000000; color: #ffffff; border: 1px solid rgba(255,255,255,0.2); padding: 12px 45px 12px 25px; border-radius: 12px; font-size: 0.95rem; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0,0,0,0.5);">
                    <option value="" style="background: #000000; color: #ffffff;">All Genres</option>
                    <?php foreach($genres as $g): ?>
                        <option value="<?php echo $g['genre_id']; ?>" style="background: #000000; color: #ffffff;"><?php echo htmlspecialchars($g['name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <i class="fa-solid fa-chevron-down" style="position: absolute; right: 18px; top: 50%; transform: translateY(-50%); font-size: 0.8rem; color: #b3b3b3; pointer-events: none;"></i>
            </div>
            <button type="submit" class="btn explore-btn-home" style="background: #000000; color: #ffffff; border: 1px solid rgba(255,255,255,0.3); border-radius: 12px; font-weight: 700; padding: 12px 35px; box-shadow: 0 4px 15px rgba(0,0,0,0.4); cursor: pointer; transition: all 0.3s ease;">Explore</button>
        </form>
    </div>
</div>

<style>
.genre-select-home:hover {
    border-color: #ffffff !important;
    background: #111111 !important;
}
.explore-btn-home:hover {
    background: #ffffff !important;
    color: #000000 !important;
    border-color: #ffffff !important;
    transform: translateY(-2px);
}
</style>

<section class="section">
    <div class="section-header">
        <h2 class="section-title">Discover Music</h2>
        <a href="browse.php?type=music" class="show-all-link">Show All</a>
    </div>
    <?php if (count($latestMusic) > 0): ?>
        <div class="horizontal-scroll-container">
            <?php foreach ($latestMusic as $music) render_media_card($music); ?>
        </div>
    <?php else: ?>
        <p class="text-muted">No audio added yet.</p>
    <?php endif; ?>
</section>

<section class="section">
    <div class="section-header">
        <h2 class="section-title">Popular This Week</h2>
        <a href="browse.php" class="show-all-link">Show All</a>
    </div>
    <?php if (count($popularMusic) > 0): ?>
        <div class="horizontal-scroll-container">
            <?php foreach ($popularMusic as $music) render_media_card($music); ?>
        </div>
    <?php else: ?>
        <p class="text-muted">No popular tracks yet.</p>
    <?php endif; ?>
</section>




<script>
let currentSlide = 0;
const track = document.getElementById('sliderTrack');
const slides = document.querySelectorAll('.slide');

function nextSlide() {
    if(!track) return;
    currentSlide = (currentSlide + 1) % (slides.length || 1);
    track.style.transform = `translateX(-${currentSlide * 100}%)`;
}

if(slides.length > 0) {
    setInterval(nextSlide, 5000);
}
</script>

<?php require_once 'includes/footer.php'; ?>
