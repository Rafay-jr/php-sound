<?php require_once 'functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOUND Group - Entertainment</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@500;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main CSS -->
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>


<header>
    <a href="index.php" class="home-icon" title="Home">
        <i class="fa-solid fa-house"></i>
    </a>

    <a href="index.php" class="logo" style="margin-left: 25px;">SOUND GROUP</a>

    <div class="header-search">
        <form action="browse.php" method="GET">
            <input type="text" name="search" placeholder="What do you want to listen to?" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" onfocus="this.value=''">
            <i class="fa-solid fa-magnifying-glass"></i>
        </form>
    </div>
    
    <nav style="margin-left: auto;">
        <ul>
            <li><a href="browse.php">Browse</a></li>
            <li><a href="artists.php">Artists</a></li>
            
            <?php if (is_logged_in()): ?>
                <li><a href="liked_songs.php">Liked Songs</a></li>
                <li><a href="playlists.php">Playlists</a></li>
                <li><a href="downloads.php">Downloads</a></li>
                <li><a href="profile.php">Profile</a></li>
                <?php if (is_admin()): ?>
                    <li><a href="admin/dashboard.php">Admin Panel</a></li>
                <?php endif; ?>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php" class="btn btn-primary" style="padding: 5px 15px; border-radius: 4px;">Sign Up</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<div class="container">
    <?php echo get_flash_message(); ?>

