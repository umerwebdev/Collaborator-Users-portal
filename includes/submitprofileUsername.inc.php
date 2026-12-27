<?php
declare(strict_types=1);

require_once __DIR__ . '/configSessions.inc.php';
$profileId = require_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('profilepage.php');
}

require_valid_csrf();

$bioUsername = trim((string) ($_POST['bioUsername'] ?? ''));

try {
    require_once __DIR__ . '/dbh.inc.php';
    require_once __DIR__ . '/validation.inc.php';
    require_once __DIR__ . '/submitprofileUsername_contr.inc.php';

    $errors = [];
    if (check_bioUsername_empty($bioUsername)) {
        $errors['bio_username_empty'] = 'Please enter a display name.';
    } elseif (text_length($bioUsername) < 2 || text_length($bioUsername) > 50) {
        $errors['bio_username_length'] = 'Display name must be between 2 and 50 characters.';
    }

    if ($errors !== []) {
        $_SESSION['bio_username_errors'] = $errors;
        redirect_to('profilepage.php');
    }

    $stmt = $pdo->prepare('UPDATE site_users SET profile_name = :biousername WHERE id = :id');
    $stmt->bindValue(':biousername', $bioUsername, PDO::PARAM_STR);
    $stmt->bindValue(':id', $profileId, PDO::PARAM_INT);
    $stmt->execute();

    $_SESSION['bio_username_success'] = 'Profile display name updated successfully.';
    redirect_to('profilepage.php');
} catch (PDOException $e) {
    error_log('Profile display name update failed: ' . $e->getMessage());
    $_SESSION['bio_username_errors'] = ['Unable to update display name right now. Please try again later.'];
    redirect_to('profilepage.php');
}
