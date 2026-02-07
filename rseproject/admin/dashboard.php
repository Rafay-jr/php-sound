<?php
// Since this is in /admin subdirectory, we need to adjust include paths
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config.php';
require_once '../includes/functions.php'; // We might need to adjust functions.php to handle paths correctly or use absolute paths

if (!is_admin()) {
    set_flash_message("Access denied. Admin only.", "error");
    redirect('../login.php');
}

// Get Stats
$stats = [];
$stats['users'] = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$stats['music'] = $pdo->query("SELECT COUNT(*) FROM media_items WHERE type='music'")->fetchColumn();
$stats['video'] = $pdo->query("SELECT COUNT(*) FROM media_items WHERE type='video'")->fetchColumn();
$stats['reviews'] = $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SOUND Group</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: var(--card-bg); padding: 20px; border-right: 1px solid rgba(255,255,255,0.1); }
        .sidebar-menu { list-style: none; margin-top: 40px; }
        .sidebar-menu li { margin-bottom: 10px; }
        .sidebar-menu a { display: block; padding: 10px 15px; border-radius: 8px; color: var(--text-muted); font-weight: 500; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: rgba(255,255,255,0.05); color: var(--secondary-color); }
        .main-content { flex: 1; padding: 40px; }
        .stat-card { background: var(--card-bg); padding: 20px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05); text-align: center; }
        .stat-value { font-size: 2.5rem; font-weight: 700; color: white; margin: 10px 0; }
        .stat-label { color: var(--text-muted); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
    </style>
</head>
<body>

<div class="admin-layout">
    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <h1 class="section-title">Admin Dashboard</h1>
        
        <div class="card-grid" style="grid-template-columns: repeat(4, 1fr); gap: 20px;">
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['music']; ?></div>
                <div class="stat-label">Music Tracks</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['video']; ?></div>
                <div class="stat-label">Videos</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['users']; ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['reviews']; ?></div>
                <div class="stat-label">Total Reviews</div>
            </div>
        </div>

        <div style="margin-top: 40px;">
            <h2>Recent Activity</h2>
            <p class="text-muted">No recent activity logs implemented.</p>
        </div>
    </main>
</div>

</body>
</html>
