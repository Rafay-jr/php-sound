<?php require_once 'includes/header.php'; ?>

<?php
if (is_logged_in()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $address = sanitize($_POST['address']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($full_name) || empty($address) || empty($phone) || empty($email) || empty($username) || empty($password)) {
        $error = "All fields are mandatory.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if username or email exists
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->rowCount() > 0) {
            $error = "Username or Email already exists.";
        } else {
            // Register User
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, full_name, address, phone, email, role) VALUES (?, ?, ?, ?, ?, ?, 'user')");
            if ($stmt->execute([$username, $hashed_password, $full_name, $address, $phone, $email])) {
                set_flash_message("Registration successful. Please login.");
                redirect('login.php');
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<div class="auth-split-container">
    <!-- Form Side -->
    <div class="auth-form-side">
        <a href="index.php" class="auth-logo-link">
            <i class="fa-solid fa-house"></i>
            <span>SOUND GROUP</span>
        </a>

        <div class="auth-header" style="margin-bottom: 30px;">
            <h1 style="font-size: 2.5rem;">Create account</h1>
            <p>Already have an account? <a href="login.php">Log in</a></p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error" style="margin-bottom: 25px; border-radius: 4px;"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="auth-input-group">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" required value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
                </div>
                <div class="auth-input-group">
                    <label>Username *</label>
                    <input type="text" name="username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>
            </div>

            <div class="auth-input-group">
                <label>Email ID *</label>
                <input type="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="auth-input-group">
                    <label>Phone Number *</label>
                    <input type="text" name="phone" required value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>
                <div class="auth-input-group">
                    <label>Password *</label>
                    <input type="password" name="password" required>
                </div>
            </div>

            <div class="auth-input-group">
                <label>Confirm Password *</label>
                <input type="password" name="confirm_password" required>
            </div>

            <div class="auth-input-group">
                <label>Address *</label>
                <textarea name="address" required style="width: 100%; background: #111; border: 1px solid #222; border-radius: 4px; padding: 16px; color: white; font-size: 1rem; transition: all 0.3s ease; height: 100px; outline: none;"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
            </div>

            <button type="submit" class="btn-auth-submit">Register</button>
        </form>

        <div class="auth-legal-text">
            <p>By registering, you acknowledge that you have read and you agree to our <a href="#">General Terms and Conditions</a> and have read and acknowledge the <a href="#">Privacy policy</a>.</p>
        </div>
    </div>

    <!-- Image Side -->
    <div class="auth-image-side" style="background-image: url('download1.jfif');"></div>
</div>

<?php require_once 'includes/footer.php'; ?>
