<?php
/**
 * Admin authentication helper.
 * Include at the top of every protected admin page.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

$adminUser = env('ADMIN_USER', 'admin');
$adminPass = env('ADMIN_PASS', 'zdgadmin2024');

define('ADMIN_USER_VAL', $adminUser);
define('ADMIN_PASS_VAL', $adminPass);

function requireLogin(): void
{
    if (empty($_SESSION['zdg_admin_logged_in'])) {
        header('Location: index.php');
        exit;
    }
}

function generateCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Update a single key in the .env file.
 * If the key exists it is replaced; if not, it is appended.
 * Returns true on success, false if the file could not be written.
 */
function updateEnv(string $key, string $value): bool
{
    $path = __DIR__ . '/../.env';

    if (!file_exists($path)) {
        return false;
    }

    $content = file_get_contents($path);
    $pattern = '/^' . preg_quote($key, '/') . '=.*$/m';
    $line    = $key . '=' . $value;

    if (preg_match($pattern, $content)) {
        $content = preg_replace($pattern, $line, $content);
    } else {
        $content = rtrim($content) . "\n" . $line . "\n";
    }

    return file_put_contents($path, $content) !== false;
}
