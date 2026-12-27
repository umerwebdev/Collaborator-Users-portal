<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/configSessions.inc.php';
$profileId = require_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('profilepage.php');
}

require_valid_csrf();

if (!isset($_FILES['profileImage']) || !is_array($_FILES['profileImage'])) {
    $_SESSION['upload_errors'] = ['Please select an image file to upload.'];
    redirect_to('profilepage.php');
}

require_once dirname(__DIR__) . '/includes/dbh.inc.php';
require_once dirname(__DIR__) . '/includes/upload.inc.php';

$uploadDir = dirname(__DIR__) . '/Uploads';
$uploadResult = handle_image_upload($_FILES['profileImage'], $uploadDir);

if (!$uploadResult['ok']) {
    $_SESSION['upload_errors'] = [$uploadResult['error'] ?? 'File upload failed.'];
    redirect_to('profilepage.php');
}

$newRelativePath = (string) $uploadResult['relative_path'];

try {
    $fetchStmt = $pdo->prepare('SELECT profile_photo FROM site_users WHERE id = :id LIMIT 1');
    $fetchStmt->bindValue(':id', $profileId, PDO::PARAM_INT);
    $fetchStmt->execute();
    $existing = $fetchStmt->fetch(PDO::FETCH_ASSOC);
    $previousPath = is_array($existing) ? ($existing['profile_photo'] ?? null) : null;

    $updateStmt = $pdo->prepare('UPDATE site_users SET profile_photo = :profile_photo WHERE id = :id');
    $updateStmt->bindValue(':profile_photo', $newRelativePath, PDO::PARAM_STR);
    $updateStmt->bindValue(':id', $profileId, PDO::PARAM_INT);
    $updateStmt->execute();

    remove_previous_upload(is_string($previousPath) ? $previousPath : null, $uploadDir);
    $_SESSION['upload_success'] = 'Profile photo updated successfully.';
} catch (PDOException $e) {
    remove_previous_upload($newRelativePath, $uploadDir);
    error_log('Profile photo update failed: ' . $e->getMessage());
    $_SESSION['upload_errors'] = ['Unable to update your profile photo right now. Please try again later.'];
}

redirect_to('profilepage.php');
