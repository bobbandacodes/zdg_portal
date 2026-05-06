<?php
require_once __DIR__ . '/auth.php';

// Already logged in — go straight to the panel
if (!empty($_SESSION['zdg_admin_logged_in'])) {
    header('Location: links.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');

    if ($user === ADMIN_USER_VAL && $pass === ADMIN_PASS_VAL) {
        $_SESSION['zdg_admin_logged_in'] = true;
        $_SESSION['zdg_admin_user']      = $user;
        header('Location: links.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | ZDG Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-body">

    <div class="login-card">
        <div class="login-logo">
            <img src="../assets/images/ZDG.png" alt="Zambezi Diamond Group" class="login-logo-img">
        </div>
        <h1>Admin Login</h1>
        <p class="login-sub">Portal Links Management</p>

        <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php" autocomplete="off">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="admin" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-admin btn-primary-admin">Sign In &rarr;</button>
        </form>

        <a href="../index.php" class="back-to-portal">&larr; Back to Portal</a>
    </div>

</body>
</html>
