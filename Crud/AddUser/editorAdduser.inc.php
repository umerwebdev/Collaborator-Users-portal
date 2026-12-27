<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/configSessions.inc.php';
require_once dirname(__DIR__, 2) . '/includes/dbh.inc.php';

require_role($pdo, ['editor', 'admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('Crud/AddUser/adduser.inc.php');
}

require_valid_csrf();

$username = trim((string) ($_POST['username'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$role = trim((string) ($_POST['role'] ?? ''));

try {
    require_once dirname(__DIR__, 2) . '/includes/validation.inc.php';
    require_once __DIR__ . '/editorAdduser_model.inc.php';
    require_once __DIR__ . '/editorAdduser_contr.inc.php';

    $errors = [];
    if (editor_adduser_input_fields_empty($username, $email, $password)) {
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
        // Editors may only assign 'editor' or 'user' roles, never 'admin'
        if (!is_valid_role($role, allowed_roles_for_actor('editor'))) {
            $errors['role_valid'] = 'You are only permitted to assign Editor or User roles.';
        }
        if ($errors === [] && is_username_taken($pdo, $username)) {
            $errors['username_taken'] = 'This username is already taken.';
        }
        if ($errors === [] && is_email_taken($pdo, $email)) {
            $errors['email_taken'] = 'This email is already taken.';
        }
    }

    if ($errors !== []) {
        $_SESSION['adduser_errors'] = $errors;
        redirect_to('Crud/AddUser/adduser.inc.php');
    }

    editor_add_user($pdo, $username, $email, $password, $role);
    $_SESSION['adduser_success'] = 'User added successfully.';
    redirect_to('Crud/AddUser/adduser.inc.php');
} catch (PDOException $e) {
    error_log('Editor add user query failed: ' . $e->getMessage());
    $_SESSION['adduser_errors'] = ['Unable to add user right now. Please try again later.'];
    redirect_to('Crud/AddUser/adduser.inc.php');
}
