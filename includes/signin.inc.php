<?php
declare(strict_types=1);

require_once __DIR__ . '/configSessions.inc.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('index.php');
}

require_valid_csrf();

$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if (is_login_rate_limited()) {
    $_SESSION['login_errors'] = ['Too many failed sign-in attempts. Please wait a few minutes and try again.'];
    redirect_to('index.php');
}

try {
    require_once __DIR__ . '/dbh.inc.php';
    require_once __DIR__ . '/signin_model.inc.php';
    require_once __DIR__ . '/signin_contr.inc.php';

    $errors = [];

    if (signin_input_fields_empty($username, $password)) {
        $errors['input_fields_empty'] = 'Please fill out both username and password.';
    } else {
        $user = get_user($pdo, $username);

        // Constant-ish time check to avoid leaking whether a username exists
        $dummyHash = '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
        $passwordHash = is_array($user) && isset($user['password']) ? (string) $user['password'] : $dummyHash;
        $passwordMatches = password_verify($password, $passwordHash);

        if (!is_array($user) || !$passwordMatches) {
            record_failed_login_attempt();
            $errors['invalid_credentials'] = 'Invalid username or password.';
        }
    }

    if ($errors !== []) {
        $_SESSION['login_errors'] = $errors;
        redirect_to('index.php');
    }

    clear_login_attempts();
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['last_regeneration'] = time();
    $_SESSION['last_activity'] = time();
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    redirect_to('dashboard.php');
} catch (PDOException $e) {
    error_log('Sign-in query failed: ' . $e->getMessage());
    $_SESSION['login_errors'] = ['Unable to sign in right now. Please try again later.'];
    redirect_to('index.php');
}
