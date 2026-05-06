<?php
require_once __DIR__ . '/auth.php';
requireLogin();

$csrf  = generateCsrfToken();
$flash = ['type' => '', 'msg' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $flash = ['type' => 'error', 'msg' => 'Invalid request. Please try again.'];
    } else {
        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password']     ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($current !== ADMIN_PASS_VAL) {
            $flash = ['type' => 'error', 'msg' => 'Current password is incorrect.'];
        } elseif (strlen($new) < 8) {
            $flash = ['type' => 'error', 'msg' => 'New password must be at least 8 characters.'];
        } elseif ($new !== $confirm) {
            $flash = ['type' => 'error', 'msg' => 'New password and confirmation do not match.'];
        } elseif ($new === $current) {
            $flash = ['type' => 'error', 'msg' => 'New password must be different from the current one.'];
        } else {
            if (updateEnv('ADMIN_PASS', $new)) {
                // Re-load so the new password is active immediately
                $_ENV['ADMIN_PASS'] = $new;
                putenv("ADMIN_PASS=$new");
                $flash = ['type' => 'success', 'msg' => 'Password updated successfully.'];
            } else {
                $flash = ['type' => 'error', 'msg' => 'Could not write to .env file. Check file permissions.'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password | ZDG Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<!-- ========== TOP BAR ========== -->
<header class="admin-topbar">
    <div class="admin-container">
        <a href="../index.php" class="admin-brand" target="_blank">
            <img src="../assets/images/ZDG.png" alt="ZDG" class="admin-logo-img">
            <span>Portal Admin</span>
        </a>
        <div class="topbar-right">
            <a href="links.php"    class="topbar-nav-link">Portal Links</a>
            <a href="password.php" class="topbar-nav-link active">Change Password</a>
            <span class="topbar-user">👤 <?= htmlspecialchars($_SESSION['zdg_admin_user'] ?? 'Admin') ?></span>
            <a href="logout.php" class="btn-admin btn-outline-admin btn-sm-admin">Logout</a>
        </div>
    </div>
</header>

<main class="admin-main">
    <div class="admin-container">

        <?php if ($flash['msg']): ?>
        <div class="alert alert-<?= $flash['type'] ?>">
            <?= htmlspecialchars($flash['msg']) ?>
            <button class="alert-close" onclick="this.parentElement.remove()">✕</button>
        </div>
        <?php endif; ?>

        <div class="admin-card password-card">
            <h2 class="admin-card-title">🔒 Change Admin Password</h2>

            <form method="POST" action="password.php" id="pwForm" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">

                <div class="pw-field-group">
                    <div class="form-group-admin">
                        <label for="current_password">Current Password</label>
                        <div class="pw-input-wrap">
                            <input type="password" id="current_password" name="current_password"
                                   placeholder="Enter current password" required>
                            <button type="button" class="pw-toggle" data-target="current_password" title="Show / hide">👁</button>
                        </div>
                    </div>

                    <div class="form-group-admin">
                        <label for="new_password">New Password <span class="label-hint">(min 8 characters)</span></label>
                        <div class="pw-input-wrap">
                            <input type="password" id="new_password" name="new_password"
                                   placeholder="Enter new password" minlength="8" required
                                   oninput="updateStrength(this.value)">
                            <button type="button" class="pw-toggle" data-target="new_password" title="Show / hide">👁</button>
                        </div>
                        <div class="strength-bar-wrap" id="strengthWrap">
                            <div class="strength-bar" id="strengthBar"></div>
                        </div>
                        <div class="strength-label" id="strengthLabel"></div>
                    </div>

                    <div class="form-group-admin">
                        <label for="confirm_password">Confirm New Password</label>
                        <div class="pw-input-wrap">
                            <input type="password" id="confirm_password" name="confirm_password"
                                   placeholder="Re-enter new password" required
                                   oninput="checkMatch()">
                            <button type="button" class="pw-toggle" data-target="confirm_password" title="Show / hide">👁</button>
                        </div>
                        <div class="match-label" id="matchLabel"></div>
                    </div>

                    <div class="pw-actions">
                        <button type="submit" class="btn-admin btn-primary-admin pw-submit">Update Password</button>
                        <a href="links.php" class="cancel-edit">✕ Cancel</a>
                    </div>
                </div>
            </form>
        </div>

    </div>
</main>

<script>
// Show / hide password toggle
document.querySelectorAll('.pw-toggle').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        input.type  = input.type === 'password' ? 'text' : 'password';
        btn.textContent = input.type === 'password' ? '👁' : '🙈';
    });
});

// Strength meter
function updateStrength(val) {
    const bar   = document.getElementById('strengthBar');
    const label = document.getElementById('strengthLabel');
    let score = 0;
    if (val.length >= 8)                        score++;
    if (val.length >= 12)                       score++;
    if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
    if (/[0-9]/.test(val))                      score++;
    if (/[^A-Za-z0-9]/.test(val))               score++;

    const levels = [
        { pct: '20%',  color: '#DC2626', text: 'Very weak'  },
        { pct: '40%',  color: '#D97706', text: 'Weak'       },
        { pct: '60%',  color: '#F59E0B', text: 'Fair'       },
        { pct: '80%',  color: '#059669', text: 'Strong'     },
        { pct: '100%', color: '#059669', text: 'Very strong'},
    ];
    const lvl = levels[Math.max(0, score - 1)] || levels[0];
    bar.style.width       = val.length ? lvl.pct : '0';
    bar.style.background  = lvl.color;
    label.textContent     = val.length ? lvl.text : '';
    label.style.color     = lvl.color;
    checkMatch();
}

// Match check
function checkMatch() {
    const nw = document.getElementById('new_password').value;
    const cf = document.getElementById('confirm_password').value;
    const el = document.getElementById('matchLabel');
    if (!cf) { el.textContent = ''; return; }
    el.textContent = nw === cf ? '✓ Passwords match' : '✗ Passwords do not match';
    el.style.color = nw === cf ? '#059669' : '#DC2626';
}

// Auto-dismiss alert
document.querySelectorAll('.alert').forEach(el => setTimeout(() => el.remove(), 6000));
</script>
</body>
</html>
