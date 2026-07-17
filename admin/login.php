<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

if (session_id() == '') session_start();
if (isset($_SESSION['admin_id'])) { redirect('index.php'); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($conn, isset($_POST['username']) ? $_POST['username'] : '');
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    $result = $conn->query("SELECT * FROM admin_users WHERE username = '$username' LIMIT 1");
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        if (customPasswordVerify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_user'] = $admin['username'];
            redirect('index.php');
        } else {
            $error = 'Invalid password.';
        }
    } else {
        $error = 'Invalid username.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - TabLink Solutions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <style>
        body { background: #1a1c23; min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', sans-serif; }
        .login-box { background: #fff; border-radius: 12px; padding: 40px; width: 100%; max-width: 420px; box-shadow: 0 10px 40px rgba(0,0,0,0.3); }
        .login-box h3 { color: #1a1c23; }
        .btn-admin { background: #f7931e; border: none; color: #fff; font-weight: 600; }
        .btn-admin:hover { background: #e0850f; color: #fff; }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="text-center mb-4">
            <i class="fas fa-print fa-3x" style="color:#f7931e;"></i>
            <h3 class="mt-3 fw-bold">Admin Panel</h3>
            <p class="text-muted">TabLink Solutions</p>
        </div>
        <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control form-control-lg" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control form-control-lg" required>
            </div>
            <button type="submit" class="btn btn-admin btn-lg w-100">Sign In</button>
        </form>
        <div class="text-center mt-3">
            <a href="../index.php" class="text-muted small"><i class="fa fa-arrow-left me-1"></i> Back to Website</a>
        </div>
    </div>
</body>
</html>
