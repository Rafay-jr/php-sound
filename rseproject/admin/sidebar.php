<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside style="width: 250px; padding: 20px; background: var(--card-bg); height: 100vh; position: sticky; top: 0;">
    <a href="../index.php" class="logo" style="font-size: 1.5rem; display: block; margin-bottom: 40px;">SOUND GROUP</a>
    <ul style="list-style: none; padding: 0;">
        <li style="margin-bottom: 10px;">
            <a href="dashboard.php" style="color: <?php echo $current_page == 'dashboard.php' ? 'var(--secondary-color)' : 'grey'; ?>; font-weight: <?php echo $current_page == 'dashboard.php' ? 'bold' : 'normal'; ?>;">Dashboard</a>
        </li>
        <li style="margin-bottom: 10px;">
            <a href="manage_media.php" style="color: <?php echo $current_page == 'manage_media.php' ? 'var(--secondary-color)' : 'grey'; ?>; font-weight: <?php echo $current_page == 'manage_media.php' ? 'bold' : 'normal'; ?>;">Manage Media</a>
        </li>
        <li style="margin-bottom: 10px;">
            <a href="manage_artists.php" style="color: <?php echo $current_page == 'manage_artists.php' ? 'var(--secondary-color)' : 'grey'; ?>; font-weight: <?php echo $current_page == 'manage_artists.php' ? 'bold' : 'normal'; ?>;">Manage Artists</a>
        </li>
        <li style="margin-bottom: 10px;">
            <a href="manage_genres.php" style="color: <?php echo $current_page == 'manage_genres.php' ? 'var(--secondary-color)' : 'grey'; ?>; font-weight: <?php echo $current_page == 'manage_genres.php' ? 'bold' : 'normal'; ?>;">Manage Genres</a>
        </li>
        <li style="margin-bottom: 10px;">
            <a href="manage_users.php" style="color: <?php echo $current_page == 'manage_users.php' ? 'var(--secondary-color)' : 'grey'; ?>; font-weight: <?php echo $current_page == 'manage_users.php' ? 'bold' : 'normal'; ?>;">Manage Users</a>
        </li>
        <li style="margin-top: 40px;">
            <a href="../logout.php" style="color: grey;">Logout</a>
        </li>
    </ul>
</aside>
