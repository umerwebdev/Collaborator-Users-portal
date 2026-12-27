<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

require_once __DIR__ . '/env.inc.php';
require_once __DIR__ . '/security.inc.php';

send_security_headers();

$configuredLifetime = (int) (env('SESSION_LIFETIME', '1800') ?? '1800');
$sessionLifetime = max(300, $configuredLifetime);

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.gc_maxlifetime', (string) $sessionLifetime);

    $secureEnv = env('APP_SESSION_SECURE');
    if ($secureEnv !== null && $secureEnv !== '') {
        $isSecure = strtolower($secureEnv) === 'true';
    } else {
        $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || ((int) ($_SERVER['SERVER_PORT'] ?? 0) === 443);
    }

    $cookiePath = app_base_path() !== '' ? app_base_path() . '/' : '/';
    $cookieDomain = (string) (env('APP_SESSION_DOMAIN', '') ?? '');

    session_set_cookie_params([
        'lifetime' => $sessionLifetime,
        'path' => $cookiePath,
        'domain' => $cookieDomain,
        'secure' => $isSecure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

// Enforce server-side session inactivity timeout
if (isset($_SESSION['last_activity']) && (time() - (int) $_SESSION['last_activity']) > $sessionLifetime) {
    $_SESSION = [];
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}
$_SESSION['last_activity'] = time();

// Periodically rotate session identifier to reduce fixation/hijacking window
$regenerationInterval = 1800;
if (!isset($_SESSION['last_regeneration'])) {
    $_SESSION['last_regeneration'] = time();
} elseif ((time() - (int) $_SESSION['last_regeneration']) >= $regenerationInterval) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}

// Ensure CSRF token exists for the active session
csrf_token();
