<?php
declare(strict_types=1);

require_once __DIR__ . '/configSessions.inc.php';
$profileId = require_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('profilepage.php');
}

require_valid_csrf();

$profileBio = trim((string) ($_POST['bio'] ?? ''));

try {
    require_once __DIR__ . '/dbh.inc.php';
    require_once __DIR__ . '/validation.inc.php';
    require_once __DIR__ . '/submitprofile_contr.inc.php';

    $errors = [];
    if (check_bio_empty($profileBio)) {
        $errors['bio_empty'] = 'Please enter a bio before submitting.';
    } elseif (text_length($profileBio) > 235) {
        $errors['bio_length'] = 'Bio must be 235 characters or fewer.';
    }

    if ($errors !== []) {
        $_SESSION['bio_errors'] = $errors;
        redirect_to('profilepage.php');
    }

    $stmt = $pdo->prepare('UPDATE site_users SET bio = :bio WHERE id = :id');
    $stmt->bindValue(':bio', $profileBio, PDO::PARAM_STR);
    $stmt->bindValue(':id', $profileId, PDO::PARAM_INT);
    $stmt->execute();

    $_SESSION['bio_success'] = 'Bio updated successfully.';
    redirect_to('profilepage.php');
} catch (PDOException $e) {
    error_log('Bio update failed: ' . $e->getMessage());
    $_SESSION['bio_errors'] = ['Unable to update bio right now. Please try again later.'];
    redirect_to('profilepage.php');
}
