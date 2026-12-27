<?php
declare(strict_types=1);

require_once __DIR__ . '/configSessions.inc.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('index.php');
}

require_valid_csrf();

$username = trim((string) ($_POST['username'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

try {
    require_once __DIR__ . '/dbh.inc.php';
    require_once __DIR__ . '/validation.inc.php';
    require_once __DIR__ . '/signup_model.inc.php';
    require_once __DIR__ . '/signup_contr.inc.php';

    $errors = [];

    if (signup_input_fields_empty($username, $email, $password)) {
        $errors['input_fields_empty'] = 'Please fill out all of the fields.';
    } else {
        if (!is_valid_username($username)) {
            $errors['username_valid'] = 'Username must be 3–20 characters and contain only letters, numbers, underscores, or periods.';
        }
        if (!is_valid_email($email)) {
            $errors['email_valid'] = 'Please enter a valid email address.';
        }
        if (!is_valid_password($password)) {
            $errors['password_valid'] = 'Password must be between 8 and 72 characters long.';
        }
        if ($errors === [] && is_username_taken($pdo, $username)) {
            $errors['username_taken'] = 'This username is already taken.';
        }
        if ($errors === [] && is_email_taken($pdo, $email)) {
            $errors['email_taken'] = 'This email is already registered.';
        }
    }

    if ($errors !== []) {
        $_SESSION['signup_errors'] = $errors;
        redirect_to('index.php');
    }

    user_signup($pdo, $username, $email, $password);
    $_SESSION['signup_success'] = 'Account created successfully. Please sign in.';
    redirect_to('index.php');
} catch (PDOException $e) {
    error_log('Sign-up query failed: ' . $e->getMessage());
    $_SESSION['signup_errors'] = ['Unable to complete registration right now. Please try again later.'];
    redirect_to('index.php');
}
