<?php require_once 'includes/header.php'; ?>

<?php
if (is_logged_in()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // Login Success
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];

            set_flash_message("Welcome back, " . htmlspecialchars($user['full_name']) . "!");
            
            if ($user['role'] === 'admin') {
                redirect('admin/dashboard.php');
            } else {
                redirect('index.php');
            }
        } else {
            $error = "Invalid username or password.";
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

        <div class="auth-header">
            <h1>Log in</h1>
            <p>Don't have an account? <a href="register.php">Create account</a></p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error" style="margin-bottom: 25px; border-radius: 4px;"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="social-auth-btns">
            <button class="btn-social">
                <i class="fa-brands fa-google" style="color: #4285F4;"></i>
                Continue with Google
            </button>
            <button class="btn-social">
                <i class="fa-brands fa-apple"></i>
                Continue with Apple
            </button>
        </div>

        <div class="divider">OR</div>

        <form method="POST" action="">
            <div class="auth-input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter your username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>

            <div class="auth-input-group">
                <label>Password</label>
                <div style="position: relative;">
                    <input type="password" name="password" id="passwordInput" placeholder="Enter your password" required>
                    <i class="fa-solid fa-eye" id="togglePassword" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); color: #666; cursor: pointer;"></i>
                </div>
            </div>

            <button type="submit" class="btn-auth-submit">Log in</button>
        </form>

        <div class="auth-footer-links">
            <a href="#">Log in with SSO</a>
            <a href="#">Forgot password?</a>
            <a href="#">Partners / MCN</a>
        </div>

        <div class="auth-legal-text">
            <p>By clicking "Continue with Apple/Google" above, you acknowledge that you have read and you agree to our <a href="#">General Terms and Conditions</a> and have read and acknowledge the <a href="#">Privacy policy</a>.</p>
            <p>This site is protected by reCAPTCHA and the Google <a href="#">Privacy Policy</a> and <a href="#">Terms of Service</a> apply.</p>
        </div>
    </div>

    <!-- Image Side -->
    <div class="auth-image-side" style="background-image: url('download1.jfif');"></div>
</div>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#passwordInput');

    togglePassword.addEventListener('click', function (e) {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.classList.toggle('fa-eye-slash');
    });
</script>

<?php require_once 'includes/footer.php'; ?>
