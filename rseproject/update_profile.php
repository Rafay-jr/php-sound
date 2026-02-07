<?php
require_once 'config.php';

if (!is_logged_in()) {
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $fullName = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    
    try {
        // Check if email is already taken by another user
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
        $stmt->execute([$email, $userId]);
        
        if ($stmt->fetch()) {
            $_SESSION['error'] = "Email is already taken by another user.";
            redirect('profile.php');
        }
        
        // Update user information
        $stmt = $pdo->prepare("UPDATE users 
                              SET full_name = ?, email = ?, phone = ?, address = ? 
                              WHERE user_id = ?");
        $stmt->execute([$fullName, $email, $phone, $address, $userId]);
        
        $_SESSION['success'] = "Profile updated successfully!";
        redirect('profile.php');
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Error updating profile: " . $e->getMessage();
        redirect('profile.php');
    }
} else {
    redirect('profile.php');
}
?>
