<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../config.php';
require_once '../includes/functions.php';

if (!is_admin()) { redirect('../login.php'); }

$settings_file = '../settings.json';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'site_title' => sanitize($_POST['site_title']),
        'about_text' => sanitize($_POST['about_text']),
        'contact_email' => sanitize($_POST['contact_email'])
    ];
    file_put_contents($settings_file, json_encode($data));
    $message = "Settings saved.";
}

$settings = file_exists($settings_file) ? json_decode(file_get_contents($settings_file), true) : [
    'site_title' => 'SOUND Group',
    'about_text' => 'We provide the best entertainment.',
    'contact_email' => 'info@soundgroup.com'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Site Settings - SOUND Group</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body style="background-color: var(--bg-color); color: white;">

<div style="display: flex;">
    <aside style="width: 250px; padding: 20px; background: var(--card-bg); height: 100vh;">
        <h3>Admin Panel</h3>
        <ul style="list-style: none; margin-top: 20px;">
             <li style="margin-bottom: 10px;"><a href="dashboard.php" style="color: grey;">Dashboard</a></li>
             <li style="margin-bottom: 10px;"><a href="manage_media.php" style="color: grey;">Manage Media</a></li>
             <li style="margin-bottom: 10px;"><a href="manage_categories.php" style="color: grey;">Categories & Artists</a></li>
             <li style="margin-bottom: 10px;"><a href="manage_users.php" style="color: grey;">Users</a></li>
             <li style="margin-bottom: 10px;"><a href="settings.php" style="color: white; font-weight: bold;">Settings</a></li>
             <li><a href="../index.php" style="color: grey;">Back to Site</a></li>
        </ul>
    </aside>
    
    <main style="flex: 1; padding: 40px;">
        <h1>Site Settings</h1>
        
        <?php if ($message) echo "<div class='alert alert-success'>$message</div>"; ?>

        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="form-group">
                        <label>Site Title</label>
                        <input type="text" name="site_title" value="<?php echo htmlspecialchars($settings['site_title']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Contact Email</label>
                        <input type="email" name="contact_email" value="<?php echo htmlspecialchars($settings['contact_email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>About Us Text</label>
                        <textarea name="about_text" rows="5" required><?php echo htmlspecialchars($settings['about_text']); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </form>
            </div>
        </div>
    </main>
</div>
</body>
</html>
