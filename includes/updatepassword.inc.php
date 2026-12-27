<?php
declare(strict_types=1);

require_once __DIR__ . '/configSessions.inc.php';
$profileId = require_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('profilepage.php');
}

require_valid_csrf();

$currentPassword = (string) ($_POST['currentpassword'] ?? '');
$newPassword = (string) ($_POST['updatePassword'] ?? '');

try {
    require_once __DIR__ . '/dbh.inc.php';
    require_once __DIR__ . '/validation.inc.php';
    require_once __DIR__ . '/updatepassword_model.inc.php';
    require_once __DIR__ . '/updatepassword_contr.inc.php';

    $errors = [];

    if (update_field_empty($currentPassword, $newPassword)) {
        $errors['update_password_empty'] = 'Please fill in both your current and new password.';
    } else {
        if (!is_valid_password($newPassword)) {
            $errors['new_password_length'] = 'New password must be between 8 and 72 characters long.';
        }
        if (check_current_password($pdo, $profileId, $currentPassword)) {
            $errors['incorrect_password'] = 'Current password is incorrect.';
        }
    }

    if ($errors !== []) {
        $_SESSION['password_change_errors'] = $errors;
        redirect_to('profilepage.php');
    }

    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE site_users SET password = :password WHERE id = :id');
    $stmt->bindValue(':password', $hashedPassword, PDO::PARAM_STR);
    $stmt->bindValue(':id', $profileId, PDO::PARAM_INT);
    $stmt->execute();

    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
    $_SESSION['password_change_success'] = 'Password updated successfully.';
    redirect_to('profilepage.php');
} catch (PDOException $e) {
    error_log('Password update failed: ' . $e->getMessage());
    $_SESSION['password_change_errors'] = ['Unable to update password right now. Please try again later.'];
    redirect_to('profilepage.php');
}
