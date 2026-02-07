<?php
// includes/functions.php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database configuration
// We use __DIR__ to ensure the path is correct regardless of where this file is included from
require_once __DIR__ . '/../config.php';

/**
 * Sanitize input data
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to a specific page
 */
function redirect($url) {
    header("Location: " . $url);
    exit;
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if user is admin
 */
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Set a flash message
 */
function set_flash_message($message, $type = 'success') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
}

/**
 * Get and clear flash message
 */
function get_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'];
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        
        $class = ($type === 'error') ? 'alert-error' : 'alert-success';
        return "<div class='alert $class'>$message</div>";
    }
    return '';
}

/**
 * Get image path or default placeholder
 */
function get_image($path) {
    if (!empty($path)) {
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }
        if (file_exists(__DIR__ . '/../' . $path)) {
            return $path;
        }
    }
    return 'https://via.placeholder.com/300x200?text=No+Image'; // Placeholder
}

/**
 * Validates and sanitizes media item metadata before rendering
 * 
 * @param array &$item The media item array from database
 */
function validate_media_metadata(&$item) {
    // 1. Sanitize Title
    $item['title'] = !empty($item['title']) ? sanitize($item['title']) : 'Untitled Track';
    
    // 2. Sanitize Artist Name
    $item['artist_name'] = !empty($item['artist_name']) ? sanitize($item['artist_name']) : 'Unknown Artist';
    
    // 3. Sanitize Year
    $item['year'] = !empty($item['year']) ? sanitize($item['year']) : 'N/A';
    
    // 4. Validate and get definitive image path
    $item['image_path'] = get_image($item['image_path']);
    
    // 5. Ensure ID is present
    if (!isset($item['media_id'])) {
        $item['media_id'] = 0;
    }
}

/**
 * Renders a media card (audio/video)
 * 
 * @param array $item The media item data
 */
function render_media_card($item) {
    global $pdo;
    validate_media_metadata($item);
    
    $isNew = (isset($item['uploaded_at']) && strtotime($item['uploaded_at']) > strtotime('-7 days')) || ($item['year'] == date('Y'));
    
    // Check if liked (only if logged in)
    $isLiked = false;
    if (is_logged_in() && $item['media_id'] > 0) {
        $stmt = $pdo->prepare("SELECT 1 FROM likes WHERE user_id = ? AND media_id = ?");
        $stmt->execute([$_SESSION['user_id'], $item['media_id']]);
        $isLiked = (bool)$stmt->fetchColumn();
    }
    $heartColor = $isLiked ? '#ff0055' : 'white';
    $heartIcon = $isLiked ? 'fa-solid' : 'fa-regular';

    echo '<div class="card" id="card-' . $item['media_id'] . '">';
    if ($isNew) {
        $badgeText = ($item['year'] == date('Y')) ? '2025' : 'NEW';
        echo '<span class="card-badge" style="z-index: 10;">' . $badgeText . '</span>';
    }
    echo '<div class="card-img-wrapper">';
    echo '<img src="' . $item['image_path'] . '" class="card-img" alt="' . $item['title'] . '">';
    echo '<div class="card-actions-overlay">';
    echo '<a href="details.php?id=' . $item['media_id'] . '" class="action-icon" title="Play"><i class="fa-solid fa-play"></i></a>';
    if (is_logged_in()) {
        echo '<button onclick="openQuickAdd(' . $item['media_id'] . ')" class="action-icon" title="Quick Add"><i class="fa-solid fa-plus"></i></button>';
    }
    echo '</div>';
    echo '</div>';
    echo '<div class="card-info">';
    echo '<div class="card-title-row">';
    echo '<h3 class="card-title">' . $item['title'] . '</h3>';
    echo '</div>';
    echo '<span class="card-artist">' . $item['artist_name'] . '</span>';
    
    echo '<div style="display: flex; justify-content: space-between; align-items: center; margin-top: 4px;">';
    echo '<span class="card-year">' . $item['year'] . '</span>';
    
    // Action Buttons
    if (is_logged_in()) {
        echo '<div style="display: flex; gap: 10px;">';
        // Like Button
        echo '<button onclick="toggleLike(' . $item['media_id'] . ', event)" class="like-btn-' . $item['media_id'] . '" style="background: none; border: none; padding: 0; cursor: pointer; color: ' . $heartColor . '; font-size: 0.9rem; transition: transform 0.2s;" title="Like">';
        echo '<i class="' . $heartIcon . ' fa-heart"></i>';
        echo '</button>';
        // Playlist Button
        echo '<button onclick="openQuickAdd(' . $item['media_id'] . ', event)" style="background: none; border: none; padding: 0; cursor: pointer; color: #b3b3b3; font-size: 0.9rem; transition: color 0.2s;" onmouseover="this.style.color=\'white\'" onmouseout="this.style.color=\'#b3b3b3\'" title="Add to Playlist">';
        echo '<i class="fa-solid fa-plus"></i>';
        echo '</button>';
        echo '</div>';
    }
    echo '</div>'; // End flex row
    echo '</div>'; // End card-info
    echo '</div>'; // End card
}
?>

