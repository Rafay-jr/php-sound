<?php 
require_once 'includes/header.php'; 

// Redirect if not logged in
if (!is_logged_in()) {
    redirect('login.php');
}

$userId = $_SESSION['user_id'];

// Get user information
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

// Get user statistics
$stmt = $pdo->prepare("SELECT COUNT(*) FROM playlists WHERE user_id = ?");
$stmt->execute([$userId]);
$playlistCount = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(DISTINCT pi.media_id) 
                       FROM playlist_items pi 
                       JOIN playlists p ON pi.playlist_id = p.playlist_id 
                       WHERE p.user_id = ?");
$stmt->execute([$userId]);
$totalSongs = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE user_id = ?");
$stmt->execute([$userId]);
$likedSongs = $stmt->fetchColumn();

// Get recently liked songs
$stmt = $pdo->prepare("SELECT m.*, a.name as artist_name 
                       FROM likes l
                       JOIN media_items m ON l.media_id = m.media_id
                       LEFT JOIN artists a ON m.artist_id = a.artist_id
                       WHERE l.user_id = ?
                       ORDER BY l.created_at DESC
                       LIMIT 6");
$stmt->execute([$userId]);
$recentLikes = $stmt->fetchAll();

// Get user's playlists
$stmt = $pdo->prepare("SELECT p.*, COUNT(pi.media_id) as song_count
                       FROM playlists p
                       LEFT JOIN playlist_items pi ON p.playlist_id = pi.playlist_id
                       WHERE p.user_id = ?
                       GROUP BY p.playlist_id
                       ORDER BY p.created_at DESC
                       LIMIT 6");
$stmt->execute([$userId]);
$userPlaylists = $stmt->fetchAll();

// Get user initials for avatar
$initials = strtoupper(substr($user['username'], 0, 2));
?>

<div class="container" style="max-width: 1200px; padding-top: 40px;">
    
    <!-- Profile Header -->
    <div style="background: linear-gradient(135deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0.02) 100%); border-radius: 20px; padding: 40px; margin-bottom: 40px; border: 1px solid rgba(255,255,255,0.08); position: relative; overflow: hidden;">
        
        <!-- Background Pattern -->
        <div style="position: absolute; top: 0; right: 0; width: 300px; height: 300px; background: radial-gradient(circle, var(--primary-color) 0%, transparent 70%); opacity: 0.1; pointer-events: none;"></div>
        
        <div style="display: flex; align-items: center; gap: 30px; position: relative; z-index: 1; flex-wrap: wrap;">
            
            <!-- Avatar -->
            <div style="width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); display: flex; align-items: center; justify-content: center; font-size: 3rem; font-weight: 800; color: white; box-shadow: 0 10px 30px rgba(0,0,0,0.4); flex-shrink: 0;">
                <?php echo $initials; ?>
            </div>
            
            <!-- User Info -->
            <div style="flex: 1; min-width: 250px;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                    <h1 style="font-size: 2.5rem; font-weight: 800; margin: 0;"><?php echo htmlspecialchars($user['username']); ?></h1>
                    <?php if ($user['role'] === 'admin'): ?>
                        <span style="background: linear-gradient(135deg, #FFD700, #FFA500); color: #000; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase;">Admin</span>
                    <?php endif; ?>
                </div>
                <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 15px;"><?php echo htmlspecialchars($user['email']); ?></p>
                
                <!-- Stats -->
                <div style="display: flex; gap: 30px; flex-wrap: wrap;">
                    <div>
                        <div style="font-size: 1.8rem; font-weight: 700; color: var(--secondary-color);"><?php echo $playlistCount; ?></div>
                        <div style="font-size: 0.85rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Playlists</div>
                    </div>
                    <div>
                        <div style="font-size: 1.8rem; font-weight: 700; color: var(--secondary-color);"><?php echo $totalSongs; ?></div>
                        <div style="font-size: 0.85rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Songs</div>
                    </div>
                    <div>
                        <div style="font-size: 1.8rem; font-weight: 700; color: var(--secondary-color);"><?php echo $likedSongs; ?></div>
                        <div style="font-size: 0.85rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Liked</div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div style="display: flex; gap: 10px; flex-direction: column;">
                <a href="liked_songs.php" class="btn btn-primary" style="white-space: nowrap; padding: 12px 24px; border-radius: 25px; font-weight: 600;">
                    <i class="fa-solid fa-heart"></i> Liked Songs
                </a>
                
                <div class="profile-settings-container" style="width: fit-content;">
                    <button onclick="openSettingsDrawer()" id="settingsBtn" class="btn btn-secondary" style="white-space: nowrap; padding: 12px 24px; border-radius: 25px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-gear"></i> Profile Settings
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Recently Liked -->
    <?php if (count($recentLikes) > 0): ?>
    <section style="margin-bottom: 50px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h2 style="font-size: 1.8rem; font-weight: 700; margin: 0;">Recently Liked</h2>
            <a href="liked_songs.php" style="color: var(--secondary-color); font-weight: 600; font-size: 0.9rem; transition: all 0.3s ease;">View All →</a>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 20px;">
            <?php foreach ($recentLikes as $song): ?>
                <a href="details.php?id=<?php echo $song['media_id']; ?>" style="text-decoration: none; color: inherit;">
                    <div style="background: rgba(255,255,255,0.03); border-radius: 12px; padding: 15px; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.05); cursor: pointer;" 
                         onmouseover="this.style.background='rgba(255,255,255,0.08)'; this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.3)';" 
                         onmouseout="this.style.background='rgba(255,255,255,0.03)'; this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                        <img src="<?php echo $song['image_path']; ?>" style="width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 8px; margin-bottom: 12px;">
                        <h4 style="font-size: 0.95rem; margin-bottom: 5px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars($song['title']); ?></h4>
                        <p style="font-size: 0.8rem; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars($song['artist_name']); ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- My Playlists -->
    <section style="margin-bottom: 50px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h2 style="font-size: 1.8rem; font-weight: 700; margin: 0;">My Playlists</h2>
            <a href="playlists.php" style="color: var(--secondary-color); font-weight: 600; font-size: 0.9rem; transition: all 0.3s ease;">View All →</a>
        </div>
        
        <?php if (count($userPlaylists) > 0): ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
            <?php foreach ($userPlaylists as $playlist): ?>
                <a href="playlist_details.php?id=<?php echo $playlist['playlist_id']; ?>" style="text-decoration: none; color: inherit;">
                    <div style="background: rgba(255,255,255,0.03); border-radius: 12px; padding: 20px; transition: all 0.3s ease; border: 1px solid rgba(255,255,255,0.05); cursor: pointer;" 
                         onmouseover="this.style.background='rgba(255,255,255,0.08)'; this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.3)';" 
                         onmouseout="this.style.background='rgba(255,255,255,0.03)'; this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                        <div style="width: 60px; height: 60px; border-radius: 12px; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); display: flex; align-items: center; justify-content: center; margin-bottom: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
                            <i class="fa-solid fa-music" style="font-size: 1.5rem; color: white;"></i>
                        </div>
                        <h4 style="font-size: 1.1rem; margin-bottom: 8px; font-weight: 600;"><?php echo htmlspecialchars($playlist['title']); ?></h4>
                        <p style="font-size: 0.85rem; color: var(--text-muted);"><?php echo $playlist['song_count']; ?> songs</p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div style="text-align: center; padding: 60px 20px; background: rgba(255,255,255,0.02); border-radius: 15px; border: 1px solid rgba(255,255,255,0.05);">
            <i class="fa-solid fa-list-music" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 20px;"></i>
            <h3 style="margin-bottom: 10px;">No playlists yet</h3>
            <p style="color: var(--text-muted); margin-bottom: 20px;">Create your first playlist to organize your favorite songs</p>
            <a href="playlists.php" class="btn btn-primary" style="padding: 12px 30px; border-radius: 25px;">Create Playlist</a>
        </div>
        <?php endif; ?>
    </section>

    <!-- Account Details -->
    <section style="margin-bottom: 50px;">
        <h2 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 25px;">Account Details</h2>
        <div style="background: rgba(255,255,255,0.03); border-radius: 12px; padding: 30px; border: 1px solid rgba(255,255,255,0.05);">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px;">
                <div>
                    <label style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Full Name</label>
                    <p style="font-size: 1.1rem; font-weight: 500;"><?php echo htmlspecialchars($user['full_name']); ?></p>
                </div>
                <div>
                    <label style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Email</label>
                    <p style="font-size: 1.1rem; font-weight: 500;"><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
                <div>
                    <label style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Phone</label>
                    <p style="font-size: 1.1rem; font-weight: 500;"><?php echo htmlspecialchars($user['phone']); ?></p>
                </div>
                <div>
                    <label style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Member Since</label>
                    <p style="font-size: 1.1rem; font-weight: 500;"><?php echo date('F Y', strtotime($user['created_at'])); ?></p>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Edit Profile Modal -->
<div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(5px);">
    <div style="background: #1a1a1a; border-radius: 20px; padding: 40px; max-width: 500px; width: 90%; border: 1px solid rgba(255,255,255,0.1); position: relative;">
        <button onclick="document.getElementById('editModal').style.display='none'" style="position: absolute; top: 20px; right: 20px; background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer; padding: 5px 10px; transition: all 0.3s ease;" onmouseover="this.style.color='var(--secondary-color)'" onmouseout="this.style.color='white'">×</button>
        
        <h2 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 30px;">Edit Profile</h2>
        
        <form method="POST" action="update_profile.php">
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Full Name</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required style="width: 100%; padding: 12px 15px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: white; font-size: 1rem;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required style="width: 100%; padding: 12px 15px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: white; font-size: 1rem;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Phone</label>
                <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required style="width: 100%; padding: 12px 15px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: white; font-size: 1rem;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Address</label>
                <textarea name="address" rows="3" required style="width: 100%; padding: 12px 15px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: white; font-size: 1rem; resize: vertical;"><?php echo htmlspecialchars($user['address']); ?></textarea>
            </div>
            
            <div style="display: flex; gap: 10px; margin-top: 30px;">
                <button type="submit" class="btn btn-primary" style="flex: 1; padding: 12px; border-radius: 10px; font-weight: 600;">Save Changes</button>
                <button type="button" onclick="document.getElementById('editModal').style.display='none'" class="btn btn-secondary" style="flex: 1; padding: 12px; border-radius: 10px; font-weight: 600;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Change Password Modal -->
<div id="passwordModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(5px);">
    <div style="background: #1a1a1a; border-radius: 20px; padding: 40px; max-width: 500px; width: 90%; border: 1px solid rgba(255,255,255,0.1); position: relative;">
        <button onclick="document.getElementById('passwordModal').style.display='none'" style="position: absolute; top: 20px; right: 20px; background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer; padding: 5px 10px; transition: all 0.3s ease;" onmouseover="this.style.color='var(--secondary-color)'" onmouseout="this.style.color='white'">×</button>
        
        <h2 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 30px;">Change Password</h2>
        
        <form method="POST" action="update_password.php">
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Current Password</label>
                <input type="password" name="current_password" required style="width: 100%; padding: 12px 15px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: white; font-size: 1rem;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">New Password</label>
                <input type="password" name="new_password" required minlength="6" style="width: 100%; padding: 12px 15px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: white; font-size: 1rem;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem;">Confirm New Password</label>
                <input type="password" name="confirm_password" required minlength="6" style="width: 100%; padding: 12px 15px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: white; font-size: 1rem;">
            </div>
            
            <div style="display: flex; gap: 10px; margin-top: 30px;">
                <button type="submit" class="btn btn-primary" style="flex: 1; padding: 12px; border-radius: 10px; font-weight: 600;">Update Password</button>
                <button type="button" onclick="document.getElementById('passwordModal').style.display='none'" class="btn btn-secondary" style="flex: 1; padding: 12px; border-radius: 10px; font-weight: 600;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Side Settings Drawer -->
<div id="settingsDrawerOverlay" class="settings-drawer-overlay" onclick="closeSettingsDrawer()"></div>
<div id="settingsDrawer" class="settings-drawer">
    <div class="drawer-header">
        <h2><i class="fa-solid fa-gear"></i> Settings</h2>
        <button class="drawer-close" onclick="closeSettingsDrawer()"><i class="fa-solid fa-xmark"></i></button>
    </div>
    
    <div class="drawer-content">
        <div class="settings-group">
            <div class="settings-group-title">Account Settings</div>
            
            <div class="settings-item" onclick="openEditModal()">
                <i class="fa-solid fa-user-pen"></i>
                <div class="settings-item-text">
                    <h4>Edit Profile</h4>
                    <p>Update your personal information</p>
                </div>
            </div>
            
            <div class="settings-item" onclick="openPasswordModal()">
                <i class="fa-solid fa-shield-halved"></i>
                <div class="settings-item-text">
                    <h4>Security</h4>
                    <p>Change your password and secure account</p>
                </div>
            </div>
        </div>
        
        <div class="settings-group">
            <div class="settings-group-title">Preferences</div>
            
            <div class="settings-item">
                <i class="fa-solid fa-bell"></i>
                <div class="settings-item-text">
                    <h4>Notifications</h4>
                    <p>Manage your notification settings</p>
                </div>
            </div>
            
            <div class="settings-item">
                <i class="fa-solid fa-palette"></i>
                <div class="settings-item-text">
                    <h4>Appearance</h4>
                    <p>Switch between dark and light themes</p>
                </div>
            </div>
        </div>
        
        <div class="settings-group">
            <div class="settings-group-title">Other</div>
            <a href="logout.php" class="settings-item" style="text-decoration: none; color: inherit;">
                <i class="fa-solid fa-right-from-bracket" style="color: #ff4444;"></i>
                <div class="settings-item-text">
                    <h4 style="color: #ff4444;">Logout</h4>
                    <p>Sign out of your account</p>
                </div>
            </a>
        </div>
    </div>
</div>

<script>
    const settingsDrawer = document.getElementById('settingsDrawer');
    const settingsDrawerOverlay = document.getElementById('settingsDrawerOverlay');
    const editModal = document.getElementById('editModal');
    const passwordModal = document.getElementById('passwordModal');

    function openSettingsDrawer() {
        settingsDrawer.classList.add('active');
        settingsDrawerOverlay.classList.add('active');
        document.body.style.overflow = 'hidden'; // Prevent scrolling
    }

    function closeSettingsDrawer() {
        settingsDrawer.classList.remove('active');
        settingsDrawerOverlay.classList.remove('active');
        document.body.style.overflow = 'auto'; // Restore scrolling
    }

    function openEditModal() {
        closeSettingsDrawer();
        setTimeout(() => {
            editModal.style.display = 'flex';
        }, 300);
    }

    function openPasswordModal() {
        closeSettingsDrawer();
        setTimeout(() => {
            passwordModal.style.display = 'flex';
        }, 300);
    }

    // Modal closing logic
    window.onclick = function(event) {
        if (event.target == editModal) {
            editModal.style.display = "none";
        }
        if (event.target == passwordModal) {
            passwordModal.style.display = "none";
        }
    }
</script>

<?php require_once 'includes/footer.php'; ?>
