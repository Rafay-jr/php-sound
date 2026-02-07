</div> <!-- End Container -->

<?php if (is_logged_in()): 
    // Fetch playlists for the global quick-add modal
    $stmtPlaylists = $pdo->prepare("SELECT playlist_id, title FROM playlists WHERE user_id = ?");
    $stmtPlaylists->execute([$_SESSION['user_id']]);
    $globalPlaylists = $stmtPlaylists->fetchAll();
?>
    <!-- Global Quick Add Modal -->
    <div id="quickAddModal" class="modal-overlay">
        <div class="modal-content">
            <span class="modal-close" onclick="closeQuickAdd()">&times;</span>
            <h3 style="margin-bottom: 20px;">Add to Playlist</h3>
            <div id="playlistList">
                <?php if (count($globalPlaylists) > 0): ?>
                    <?php foreach ($globalPlaylists as $gp): ?>
                        <div class="playlist-item-row" onclick="addToPlaylist(<?php echo $gp['playlist_id']; ?>)">
                            <div class="playlist-icon-small"><i class="fa-solid fa-music"></i></div>
                            <span><?php echo htmlspecialchars($gp['title']); ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">No playlists found. <a href="playlists.php" style="color: var(--secondary-color);">Create one here</a>.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
    let currentMediaId = null;

    function openQuickAdd(mediaId, event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        currentMediaId = mediaId;
        document.getElementById('quickAddModal').style.display = 'flex';
    }

    function closeQuickAdd() {
        document.getElementById('quickAddModal').style.display = 'none';
        currentMediaId = null;
    }

    function addToPlaylist(playlistId) {
        if (!currentMediaId) return;

        const formData = new FormData();
        formData.append('media_id', currentMediaId);
        formData.append('playlist_id', playlistId);
        formData.append('ajax', 1);

        fetch('add_to_playlist.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                alert("Added to playlist!");
                closeQuickAdd();
            } else {
                alert(data.message || "Failed to add to playlist.");
            }
        })
        .catch(err => alert("Error adding to playlist"));
    }

    function toggleLike(mediaId, event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        const formData = new FormData();
        formData.append("media_id", mediaId);
        
        fetch("ajax_like.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                // Update all instances of this like button on the page
                const btns = document.querySelectorAll(".like-btn-" + mediaId);
                btns.forEach(btn => {
                    const icon = btn.querySelector("i");
                    if (data.action === "liked") {
                        icon.className = "fa-solid fa-heart";
                        btn.style.color = "#ff0055";
                    } else {
                        icon.className = "fa-regular fa-heart";
                        btn.style.color = "white";
                    }
                });
            }
        });
    }

    // Close on overlay click

    // Close on overlay click
    window.onclick = function(event) {
        const modal = document.getElementById('quickAddModal');
        if (event.target == modal) {
            closeQuickAdd();
        }
    }
    </script>
<?php endif; ?>

<footer class="pro-footer">
    <div class="footer-grid">
        <div class="footer-col">
            <h2 class="logo" style="margin-bottom: 20px; display: block;">SOUND GROUP</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 25px;">
                Your ultimate destination for premium music and video entertainment. 
                Experience the rhythm like never before with our curated collection 
                of global hits and local treasures.
            </p>
            <div class="social-links">
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>
        
        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="browse.php">Browse Library</a></li>
                <li><a href="artists.php">All Artists</a></li>
                <li><a href="browse.php?type=music">Latest Music</a></li>
                <li><a href="browse.php?type=video">Latest Videos</a></li>
            </ul>
        </div>
        
        <div class="footer-col">
            <h4>Support</h4>
            <ul>
                <li><a href="#">Help Center</a></li>
                <li><a href="#">Premium Plan</a></li>
                <li><a href="#">Contact Us</a></li>
                <li><a href="#">Feedback</a></li>
            </ul>
        </div>
        
        <div class="footer-col">
            <h4>Legal</h4>
            <ul>
                <li><a href="#">Terms of Use</a></li>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Cookie Policy</a></li>
                <li><a href="#">Copyright Infringement</a></li>
            </ul>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p style="color: var(--text-muted); font-size: 0.85rem;">
            &copy; <?php echo date('Y'); ?> SOUND Group. All Rights Reserved.
        </p>
        <div style="display: flex; gap: 30px;">
            <a href="#" style="color: var(--text-muted); font-size: 0.8rem;">Security</a>
            <a href="#" style="color: var(--text-muted); font-size: 0.8rem;">Sitemap</a>
        </div>
    </div>
<script>
// --- Global Interaction Animations ---

document.addEventListener('DOMContentLoaded', () => {
    // 1. Ripple Effect for Buttons
    const rippleButtons = document.querySelectorAll('.btn, .card, .settings-item, .pill-tab');
    
    rippleButtons.forEach(btn => {
        btn.classList.add('ripple');
        btn.addEventListener('click', function(e) {
            const x = e.clientX - e.target.getBoundingClientRect().left;
            const y = e.clientY - e.target.getBoundingClientRect().top;
            
            const ripple = document.createElement('span');
            ripple.className = 'ripple-effect';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });



    // 3. Reveal on Scroll for Sections
    const sections = document.querySelectorAll('section, .section, .container > div');
    const observerOptions = { threshold: 0.1 };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                entry.target.style.transition = 'all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1)';
            }
        });
    }, observerOptions);

    sections.forEach(section => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(20px)';
        observer.observe(section);
    });
});
</script>

</footer>

</body>
</html>
