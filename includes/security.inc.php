<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

require_once __DIR__ . '/env.inc.php';

if (!function_exists('send_security_headers')) {
    function send_security_headers(bool $noStore = false): void
    {
        if (headers_sent()) {
            return;
        }

        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        header(
            "Content-Security-Policy: default-src 'self'; img-src 'self'; style-src 'self'; "
            . "script-src 'self'; object-src 'none'; form-action 'self'; frame-ancestors 'none'; base-uri 'self'"
        );

        if ($noStore) {
            header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
            header('Pragma: no-cache');
        }
    }
}

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('redirect_to')) {
    function redirect_to(string $relativePath): void
    {
        $sanitized = str_replace(["\r", "\n", "\0", '\\'], '', $relativePath);
        header('Location: ' . app_url($sanitized));
        exit;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('verify_csrf_token')) {
    function verify_csrf_token(?string $token): bool
    {
        if (!is_string($token) || $token === '' || empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }
}

if (!function_exists('require_valid_csrf')) {
    function require_valid_csrf(): void
    {
        $submittedToken = $_POST['csrf_token'] ?? null;
        if (!is_string($submittedToken) || !verify_csrf_token($submittedToken)) {
            http_response_code(403);
            header('Content-Type: text/plain; charset=UTF-8');
            exit('Invalid or expired security token. Please refresh the page and try again.');
        }
    }
}

if (!function_exists('destroy_current_session')) {
    function destroy_current_session(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'] ?? '/',
                'domain' => $params['domain'] ?? '',
                'secure' => (bool) ($params['secure'] ?? false),
                'httponly' => (bool) ($params['httponly'] ?? true),
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}

if (!function_exists('require_auth')) {
    function require_auth(): int
    {
        if (!isset($_SESSION['user_id'])) {
            redirect_to('index.php');
        }

        $userId = filter_var($_SESSION['user_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($userId === false) {
            destroy_current_session();
            redirect_to('index.php');
        }

        return (int) $userId;
    }
}

if (!function_exists('require_auth_json')) {
    function require_auth_json(): int
    {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['error' => 'Authentication required.']);
            exit;
        }

        $userId = filter_var($_SESSION['user_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($userId === false) {
            destroy_current_session();
            http_response_code(401);
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['error' => 'Invalid session.']);
            exit;
        }

        return (int) $userId;
    }
}

if (!function_exists('get_user_role')) {
    function get_user_role(PDO $pdo, int $userId): ?string
    {
        $stmt = $pdo->prepare('SELECT role FROM site_users WHERE id = :id LIMIT 1');
        $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!is_array($row) || !isset($row['role'])) {
            return null;
        }

        return (string) $row['role'];
    }
}

if (!function_exists('require_role')) {
    /**
     * @param string[] $allowedRoles
     * @return array{id: int, role: string}
     */
    function require_role(PDO $pdo, array $allowedRoles, string $fallbackPath = 'dashboard.php'): array
    {
        $userId = require_auth();
        $role = get_user_role($pdo, $userId);

        if ($role === null) {
            destroy_current_session();
            redirect_to('index.php');
        }

        if (!in_array($role, $allowedRoles, true)) {
            if ($fallbackPath === '') {
                http_response_code(403);
                header('Content-Type: text/plain; charset=UTF-8');
                exit('Forbidden: insufficient permissions.');
            }

            $_SESSION['flash_errors'] = ['Access denied. You do not have permission to perform that action.'];
            redirect_to($fallbackPath);
        }

        return ['id' => $userId, 'role' => $role];
    }
}

if (!function_exists('allowed_roles_for_actor')) {
    /**
     * @return string[]
     */
    function allowed_roles_for_actor(string $actorRole): array
    {
        if ($actorRole === 'admin') {
            return ['admin', 'editor', 'user'];
        }

        if ($actorRole === 'editor') {
            return ['editor', 'user'];
        }

        return [];
    }
}

if (!function_exists('can_manage_target_role')) {
    function can_manage_target_role(string $actorRole, string $targetRole): bool
    {
        if ($actorRole === 'admin') {
            return true;
        }

        if ($actorRole === 'editor') {
            return $targetRole !== 'admin';
        }

        return false;
    }
}

if (!function_exists('safe_upload_url')) {
    function safe_upload_url(?string $storedPath): ?string
    {
        if ($storedPath === null || trim($storedPath) === '') {
            return null;
        }

        $filename = basename(str_replace('\\', '/', trim($storedPath)));
        if (!preg_match('/^[a-zA-Z0-9._-]+\.(jpg|jpeg|png)$/i', $filename)) {
            return null;
        }

        $uploadDir = realpath(dirname(__DIR__) . '/Uploads');
        if ($uploadDir === false) {
            return null;
        }

        $candidate = realpath($uploadDir . DIRECTORY_SEPARATOR . $filename);
        if ($candidate === false || !str_starts_with($candidate, $uploadDir . DIRECTORY_SEPARATOR) || !is_file($candidate)) {
            return null;
        }

        return app_url('Uploads/' . $filename);
    }
}

if (!function_exists('is_login_rate_limited')) {
    function is_login_rate_limited(int $maxAttempts = 5, int $windowSeconds = 900): bool
    {
        $attempts = $_SESSION['login_attempts'] ?? [];
        if (!is_array($attempts)) {
            return false;
        }

        $cutoff = time() - $windowSeconds;
        $recent = array_values(array_filter($attempts, static fn ($ts): bool => is_int($ts) && $ts >= $cutoff));
        $_SESSION['login_attempts'] = $recent;

        return count($recent) >= $maxAttempts;
    }
}

if (!function_exists('record_failed_login_attempt')) {
    function record_failed_login_attempt(): void
    {
        if (!isset($_SESSION['login_attempts']) || !is_array($_SESSION['login_attempts'])) {
            $_SESSION['login_attempts'] = [];
        }

        $_SESSION['login_attempts'][] = time();
    }
}

if (!function_exists('clear_login_attempts')) {
    function clear_login_attempts(): void
    {
        unset($_SESSION['login_attempts']);
    }
}

if (!function_exists('render_flash_messages')) {
    function render_flash_messages(): void
    {
        if (!empty($_SESSION['flash_errors']) && is_array($_SESSION['flash_errors'])) {
            foreach ($_SESSION['flash_errors'] as $message) {
                echo '<p class="signup-errors" role="alert">' . e((string) $message) . '</p>';
            }
            unset($_SESSION['flash_errors']);
        }

        if (!empty($_SESSION['flash_success']) && is_string($_SESSION['flash_success'])) {
            echo '<p class="signup-succesfull" role="status">' . e($_SESSION['flash_success']) . '</p>';
            unset($_SESSION['flash_success']);
        }
    }
}
