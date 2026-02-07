<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../config.php';
require_once '../includes/functions.php';

if (!is_admin()) { redirect('../login.php'); }

$message = '';
$error = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id == $_SESSION['user_id']) {
        $error = "You cannot delete yourself.";
    } else {
        $pdo->prepare("DELETE FROM users WHERE user_id = ?")->execute([$id]);
        $message = "User deleted.";
    }
}

// Handle Add User
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $role = sanitize($_POST['role']);
    $address = sanitize($_POST['address']);
    $phone = sanitize($_POST['phone']);

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    
    // Check exists
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->rowCount() > 0) {
        $error = "Username/Email already exists.";
    } else {
        $stmtIns = $pdo->prepare("INSERT INTO users (username, password_hash, full_name, email, role, address, phone) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmtIns->execute([$username, $hashed, $full_name, $email, $role, $address, $phone])) {
            $message = "User created successfully.";
        } else {
            $error = "Failed to create user.";
        }
    }
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - SOUND Group</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body style="background-color: var(--bg-color); color: white;">

<div style="display: flex;">
    <?php include 'sidebar.php'; ?>
    
    <main style="flex: 1; padding: 40px; overflow-y: auto; height: 100vh;">
        <h1>Manage Users</h1>
        
        <?php if ($message) echo "<div class='alert alert-success'>$message</div>"; ?>
        <?php if ($error) echo "<div class='alert alert-error'>$error</div>"; ?>

        <div class="card" style="margin-bottom: 40px;">
            <div class="card-body">
                <h3>Creates New User</h3>
                <form method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" required>
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>Address</label>
                        <textarea name="address" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="grid-column: 1 / -1;">Create User</button>
                </form>
            </div>
        </div>

        <h3>User List</h3>
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px; color: #ccc;">
            <thead>
                <tr style="border-bottom: 1px solid #333; text-align: left;">
                    <th style="padding: 10px;">ID</th>
                    <th style="padding: 10px;">Name</th>
                    <th style="padding: 10px;">Username</th>
                    <th style="padding: 10px;">Role</th>
                    <th style="padding: 10px;">Created</th>
                    <th style="padding: 10px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $u): ?>
                <tr style="border-bottom: 1px solid #222;">
                    <td style="padding: 10px;"><?php echo $u['user_id']; ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($u['full_name']); ?></td>
                    <td style="padding: 10px;"><?php echo htmlspecialchars($u['username']); ?></td>
                    <td style="padding: 10px;">
                        <?php if ($u['role'] === 'admin') echo '<span style="color: #00e5ff;">Admin</span>'; else echo 'User'; ?>
                    </td>
                    <td style="padding: 10px; font-size: 0.8rem;"><?php echo $u['created_at']; ?></td>
                    <td style="padding: 10px;">
                        <?php if($u['user_id'] != $_SESSION['user_id']): ?>
                            <a href="?delete=<?php echo $u['user_id']; ?>" onclick="return confirm('Are you sure?')" style="color: #ff0055;">Delete</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</div>
</body>
</html>
