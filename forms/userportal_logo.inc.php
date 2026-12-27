<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/configSessions.inc.php';
require_once dirname(__DIR__) . '/includes/dbh.inc.php';

$actor = require_role($pdo, ['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('templates/managesite/managesite.inc.php');
}

require_valid_csrf();

if (!isset($_FILES['profileImage']) || !is_array($_FILES['profileImage'])) {
    $_SESSION['logo_upload_errors'] = ['Please select a logo image to upload.'];
    redirect_to('templates/managesite/managesite.inc.php');
}

require_once dirname(__DIR__) . '/includes/upload.inc.php';

$uploadDir = dirname(__DIR__) . '/Uploads';
$uploadResult = handle_image_upload($_FILES['profileImage'], $uploadDir);

if (!$uploadResult['ok']) {
    $_SESSION['logo_upload_errors'] = [$uploadResult['error'] ?? 'Logo upload failed.'];
    redirect_to('templates/managesite/managesite.inc.php');
}

$newRelativePath = (string) $uploadResult['relative_path'];

try {
    $fetchStmt = $pdo->prepare('SELECT site_logo FROM site_users WHERE id = :id LIMIT 1');
    $fetchStmt->bindValue(':id', $actor['id'], PDO::PARAM_INT);
    $fetchStmt->execute();
    $existing = $fetchStmt->fetch(PDO::FETCH_ASSOC);
    $previousPath = is_array($existing) ? ($existing['site_logo'] ?? null) : null;

    $updateStmt = $pdo->prepare('UPDATE site_users SET site_logo = :site_logo WHERE id = :id');
    $updateStmt->bindValue(':site_logo', $newRelativePath, PDO::PARAM_STR);
    $updateStmt->bindValue(':id', $actor['id'], PDO::PARAM_INT);
    $updateStmt->execute();

    remove_previous_upload(is_string($previousPath) ? $previousPath : null, $uploadDir);
    $_SESSION['logo_upload_success'] = 'Website logo updated successfully.';
} catch (PDOException $e) {
    remove_previous_upload($newRelativePath, $uploadDir);
    error_log('Website logo update failed: ' . $e->getMessage());
    $_SESSION['logo_upload_errors'] = ['Unable to update the website logo right now. Please try again later.'];
}

redirect_to('templates/managesite/managesite.inc.php');
