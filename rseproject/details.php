<?php require_once 'includes/header.php'; ?>

<?php
if (!isset($_GET['id'])) {
    redirect('index.php');
}

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT m.*, a.name as artist_name, g.name as genre_name FROM media_items m 
                        LEFT JOIN artists a ON m.artist_id = a.artist_id 
                        LEFT JOIN genres g ON m.genre_id = g.genre_id
                        WHERE m.media_id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    echo '<div class="container"><div class="alert alert-error">Media not found!</div></div>';
    require_once 'includes/footer.php';
    exit;
}

validate_media_metadata($item);
$genreTitle = !empty($item['genre_name']) ? sanitize($item['genre_name']) : 'Pop';

$isAudio = ($item['type'] === 'music');
$youtubeUrl = $item['video_path'] ?: $item['file_path'];

function get_youtube_id($url) {
    if (strpos($url, 'v=') !== false) {
        $parts = explode('v=', $url);
        return explode('&', $parts[1])[0];
    }
    if (strpos($url, 'youtu.be/') !== false) {
         $parts = explode('youtu.be/', $url);
         return explode('?', $parts[1])[0];
    }
    return null;
}

$videoId = get_youtube_id($youtubeUrl);
$isYoutube = !empty($videoId);

// Get Prev/Next IDs
$stmtPrev = $pdo->prepare("SELECT media_id FROM media_items WHERE media_id < ? AND type='music' ORDER BY media_id DESC LIMIT 1");
$stmtPrev->execute([$id]);
$prevId = $stmtPrev->fetchColumn();

$stmtNext = $pdo->prepare("SELECT media_id FROM media_items WHERE media_id > ? AND type='music' ORDER BY media_id ASC LIMIT 1");
$stmtNext->execute([$id]);
$nextId = $stmtNext->fetchColumn();
?>

<div class="container" style="max-width: 900px;">
    <div style="display: flex; flex-wrap: wrap; gap: 30px; align-items: center; background: rgba(255,255,255,0.03); padding: 30px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.05); position: relative;">
        
        <?php if ($isYoutube): ?>
        <div style="position: absolute; top: 25px; right: 25px; z-index: 10;">
            <button id="modeToggle" class="mode-toggle-btn" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); color: white; padding: 10px 18px; border-radius: 30px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 600; font-size: 0.85rem; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                <i class="fa-solid fa-music" id="modeIcon" style="font-size: 0.9rem; color: var(--primary-color);"></i>
                <span id="modeText">Audio</span>
            </button>
        </div>
        <?php endif; ?>
        
        <!-- Compact Art (Disc) -->
        <div style="flex: 0 0 250px;">
            <div class="disc-container">
                <div class="music-disc" id="musicDisc">
                    <div class="disc-center">
                        <img src="<?php echo $item['image_path']; ?>" alt="<?php echo $item['title']; ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Compact Player & Info -->
        <div style="flex: 1; min-width: 300px;">
            <div style="margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <h1 style="font-size: 1.8rem; margin-bottom: 5px;"><?php echo $item['title']; ?></h1>
                        <p style="color: var(--secondary-color); font-size: 1.1rem; margin-bottom: 10px;">
                            <?php echo $item['artist_name']; ?>
                        </p>
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: flex-end;">
                    <div style="font-size: 0.85rem; color: var(--text-muted); display: flex; gap: 10px;">
                        <span><?php echo $item['year']; ?></span>
                        <span>•</span>
                        <span><?php echo $genreTitle; ?></span>
                    </div>
                    <div style="display: flex; gap: 20px; align-items: center;">
                         <?php
                            $isLiked = false;
                            $heartColor = 'white';
                            $heartIcon = 'fa-regular';
                            if (is_logged_in()) {
                                $stmtLike = $pdo->prepare("SELECT 1 FROM likes WHERE user_id = ? AND media_id = ?");
                                $stmtLike->execute([$_SESSION['user_id'], $id]);
                                $isLiked = $stmtLike->fetchColumn();
                                $heartColor = $isLiked ? '#ff0055' : 'white';
                                $heartIcon = $isLiked ? 'fa-solid' : 'fa-regular';
                            }
                        ?>
                        <?php if (is_logged_in()): ?>
                            <button onclick="toggleLike(<?php echo $id; ?>, event)" class="like-btn-<?php echo $id; ?>" style="background: none; border: none; cursor: pointer; color: <?php echo $heartColor; ?>; font-size: 1.4rem; transition: transform 0.2s;" title="Like">
                                <i class="<?php echo $heartIcon; ?> fa-heart"></i>
                            </button>
                             <button onclick="openQuickAdd(<?php echo $id; ?>, event)" style="background: none; border: none; cursor: pointer; color: #b3b3b3; font-size: 1.4rem; transition: color 0.2s;" title="Add to Playlist">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>



            <!-- Main Player Interaction Area -->
            <div class="player-interaction-area" style="min-height: 200px; padding: 20px; background: rgba(255,255,255,0.02); border-radius: 15px; position: relative;">
                

                <!-- Visualizer (for Audio) -->
                <div id="visualizer" class="visualizer" style="height: 50px; margin-bottom: 30px; display: <?php echo ($isAudio ? 'flex' : 'none'); ?>;">
                    <?php for($i=0; $i<30; $i++): ?><div class="visualizer-bar"></div><?php endfor; ?>
                </div>

                <!-- YouTube Video Container -->
                <?php if ($isYoutube): ?>
                <div id="videoContainer" style="display: <?php echo ($isAudio ? 'none' : 'block'); ?>; margin-bottom: 20px; border-radius: 12px; overflow: hidden; aspect-ratio: 16/9; background: #000;">
                    <iframe id="videoPlayer" width="100%" height="100%" src="https://www.youtube.com/embed/<?php echo $videoId; ?>?enablejsapi=1&origin=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST']); ?>" frameborder="0" allowfullscreen></iframe>
                </div>
                <?php endif; ?>

                <!-- Standard Audio Controls -->
                <div class="audio-controls" style="display: <?php echo ($isAudio ? 'flex' : 'none'); ?>; justify-content: center; align-items: center; gap: 20px;">
                    <button onclick="<?php echo $prevId ? "window.location.href='details.php?id=$prevId'" : "alert('No previous track')"; ?>" class="control-btn-secondary" style="opacity: <?php echo $prevId ? '1' : '0.4'; ?>;" title="Previous">
                        <i class="fa-solid fa-backward-step"></i>
                    </button>
                    
                    <button onclick="seekRelative(-10)" class="control-btn-secondary" title="Rewind 10s">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                    
                    <button id="playBtn" class="control-btn play-btn" style="width: 65px; height: 65px; font-size: 1.6rem; background: var(--primary-color); color: white; border: none; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 20px rgba(255, 0, 85, 0.4);">
                        <i class="fa-solid fa-play"></i>
                    </button>
                    
                    <button onclick="seekRelative(10)" class="control-btn-secondary" title="Forward 10s">
                        <i class="fa-solid fa-rotate-right"></i>
                    </button>
                    
                    <button onclick="<?php echo $nextId ? "window.location.href='details.php?id=$nextId'" : "alert('No next track')"; ?>" class="control-btn-secondary" style="opacity: <?php echo $nextId ? '1' : '0.4'; ?>;" title="Next">
                        <i class="fa-solid fa-forward-step"></i>
                    </button>
                </div>

                <style>
                    .control-btn-secondary {
                        background: rgba(255,255,255,0.05);
                        border: none;
                        color: #ccc;
                        width: 45px;
                        height: 45px;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        cursor: pointer;
                        font-size: 1.1rem;
                        transition: all 0.2s ease;
                    }
                    .control-btn-secondary:hover {
                        background: rgba(255,255,255,0.12);
                        color: white;
                        transform: translateY(-2px);
                    }
                    .play-btn:hover {
                        transform: scale(1.08);
                        box-shadow: 0 6px 25px rgba(255, 0, 85, 0.6);
                    }
                    .mode-toggle-btn:hover {
                        background: rgba(255,255,255,0.15) !important;
                        transform: translateY(-1px);
                    }
                </style>

                <!-- Local Audio Tag -->
                <?php if (!$isYoutube): ?>
                <audio id="audioElement" style="display:none;" preload="auto">
                    <source src="<?php echo htmlspecialchars($item['audio_path'] ?: $item['file_path']); ?>" type="audio/mpeg">
                </audio>
                <?php endif; ?>

                <!-- Hidden YouTube Player for Audio (1x1 to avoid browser throttling) -->
                <?php if ($isYoutube): ?>
                <div id="yt-player-hidden" style="position: absolute; width: 1px; height: 1px; left: 0; top: 0; opacity: 0.01; pointer-events: none;"></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Description & Lyrics Area -->
    <div style="margin-top: 30px; font-size: 0.95rem; color: var(--text-muted); line-height: 1.6; background: rgba(255,255,255,0.02); padding: 25px; border-radius: 15px;">
        <p><?php echo nl2br(htmlspecialchars($item['description'] ?: "Enjoy this latest release by " . ($item['artist_name'] ?? 'Premium Artist') . ".")); ?></p>
    </div>

</div>

<script src="https://www.youtube.com/iframe_api"></script>
<script>
    // --- GLOBAL VARIABLES & STATE ---
    const isYoutube = <?php echo $isYoutube ? 'true' : 'false'; ?>;
    const disc = document.getElementById('musicDisc');
    const playBtn = document.getElementById('playBtn');
    const visualizer = document.getElementById('visualizer');
    const audioEl = document.getElementById('audioElement');
    const modeToggle = document.getElementById('modeToggle');
    
    let player; // Hidden YT
    let videoModePlayer; // Visible YT
    let isPlaying = false;
    let isVideoMode = <?php echo ($isAudio ? 'false' : 'true'); ?>;

    // 1. YouTube Initialization
    let playerReady = false;
    let pendingPlay = false;

    function initPlayers() {
        if (!isYoutube || player) return;
        
        player = new YT.Player('yt-player-hidden', {
            height: '1', width: '1', videoId: '<?php echo $videoId; ?>',
            playerVars: { 
                'autoplay': 0, 'controls': 0, 'rel': 0, 'enablejsapi': 1,
                'origin': window.location.origin, 'widget_referrer': window.location.origin
            },
            events: { 
                'onStateChange': (e) => onYTStateChange(e, 'audio'),
                'onReady': () => {
                    playerReady = true;
                    console.log("Hidden player ready");
                    if (pendingPlay) {
                        pendingPlay = false;
                        player.playVideo();
                    }
                }
            }
        });
        
        videoModePlayer = new YT.Player('videoPlayer', {
            events: { 'onStateChange': (e) => onYTStateChange(e, 'video') }
        });
    }

    window.onYouTubeIframeAPIReady = function() {
        console.log("YouTube API Ready callback fired");
        initPlayers();
    };

    // Fallback in case API script loads before this block
    if (window.YT && window.YT.Player) {
        console.log("YouTube YT.Player already available, initializing directly");
        initPlayers();
    }

    function onYTStateChange(event, type) {
        if (event.data == YT.PlayerState.PLAYING) {
            disc.classList.add('rotating');
            if (type === 'audio') {
                visualizer.classList.add('playing');
                playBtn.innerHTML = '<i class="fa-solid fa-pause"></i>';
                isPlaying = true;
            }
        } else if (event.data == YT.PlayerState.PAUSED || event.data == YT.PlayerState.ENDED) {
            if ((isVideoMode && type === 'video') || (!isVideoMode && type === 'audio')) {
                disc.classList.remove('rotating');
            }
            if (type === 'audio') {
                visualizer.classList.remove('playing');
                playBtn.innerHTML = '<i class="fa-solid fa-play"></i>';
                isPlaying = false;
            }
        } else if (event.data == YT.PlayerState.BUFFERING) {
            if (type === 'audio' && playBtn) playBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
        }
    }

    // 2. Control Logic
    if (playBtn) {
        playBtn.addEventListener('click', () => {
            console.log("Play button clicked. isYoutube:", isYoutube, "isVideoMode:", isVideoMode);
            
            if (isYoutube) {
                if (player && playerReady) {
                    const s = player.getPlayerState();
                    if (s !== 1 && s !== 3) {
                        playBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
                        player.playVideo();
                    } else player.pauseVideo();
                } else {
                    playBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
                    pendingPlay = true;
                    if (!window.YT) {
                        // Script hasn't even started loading
                    } else if (window.YT && !player) {
                        initPlayers();
                    }
                }
            } else if (audioEl) {
                if (audioEl.paused) {
                    console.log("Playing local audio...");
                    playBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
                    audioEl.play().then(() => {
                        playBtn.innerHTML = '<i class="fa-solid fa-pause"></i>';
                        disc.classList.add('rotating');
                        visualizer.classList.add('playing');
                        isPlaying = true;
                    }).catch(err => {
                        console.error("Local playback failed:", err);
                        alert("Playback blocked or file not found. Please interact with the page first.");
                        playBtn.innerHTML = '<i class="fa-solid fa-play"></i>';
                    });
                } else {
                    audioEl.pause();
                    playBtn.innerHTML = '<i class="fa-solid fa-play"></i>';
                    disc.classList.remove('rotating');
                    visualizer.classList.remove('playing');
                    isPlaying = false;
                }
            }
        });
    }

    // 3. Mode Toggle
    if (modeToggle) {
        modeToggle.addEventListener('click', () => {
            isVideoMode = !isVideoMode;
            const vCont = document.getElementById('videoContainer');
            const aCtrl = document.querySelector('.audio-controls');
            const mIcon = document.getElementById('modeIcon');
            const mText = document.getElementById('modeText');

            if (isVideoMode) {
                if (vCont) vCont.style.display = 'block';
                visualizer.style.display = 'none';
                aCtrl.style.display = 'none';
                mIcon.className = 'fa-solid fa-video';
                mIcon.style.color = 'var(--secondary-color)';
                mText.textContent = 'Video';
                if (player) player.pauseVideo();
            } else {
                if (vCont) vCont.style.display = 'none';
                visualizer.style.display = 'flex';
                aCtrl.style.display = 'flex';
                mIcon.className = 'fa-solid fa-music';
                mIcon.style.color = 'var(--primary-color)';
                mText.textContent = 'Audio';
                if (videoModePlayer) videoModePlayer.pauseVideo();
            }
        });
    }

    // 4. Visualizers
    function startVisualizer() {
        if (!isYoutube && audioEl) {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const src = ctx.createMediaElementSource(audioEl);
                const ana = ctx.createAnalyser();
                ana.fftSize = 64;
                src.connect(ana); ana.connect(ctx.destination);
                const data = new Uint8Array(ana.frequencyBinCount);
                const bars = document.querySelectorAll('.visualizer-bar');
                function frame() {
                    if (!audioEl.paused) {
                        ana.getByteFrequencyData(data);
                        bars.forEach((b, i) => b.style.height = ((data[i%data.length]/255)*100) + '%');
                    }
                    requestAnimationFrame(frame);
                }
                frame();
                document.addEventListener('click', () => ctx.resume(), {once:true});
            } catch(e) { simulate(); }
        } else simulate();
    }
    function simulate() {
        if (isPlaying && !isVideoMode) {
            const bars = document.querySelectorAll('.visualizer-bar');
            bars.forEach(b => { let h = Math.random()*80+20; b.style.height = h+'%'; b.style.opacity = h/100; });
        }
        setTimeout(simulate, 100);
    }
    startVisualizer();

    // 5. Utilities
    window.seekRelative = (sec) => {
        if (isYoutube && player && player.getCurrentTime) player.seekTo(player.getCurrentTime()+sec, true);
        else if (audioEl) audioEl.currentTime += sec;
    };
    // --- Utilities ---
    function toggleElement(id) {
        const el = document.getElementById(id);
        if(el) el.style.display = el.style.display === 'none' ? 'block' : 'none';
    }
    

</script>

<?php require_once 'includes/footer.php'; ?>
