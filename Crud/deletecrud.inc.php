<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/configSessions.inc.php';
require_once dirname(__DIR__) . '/includes/dbh.inc.php';
require_once dirname(__DIR__) . '/includes/validation.inc.php';
require_once dirname(__DIR__) . '/includes/upload.inc.php';

$actor = require_role($pdo, ['admin', 'editor']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['flash_errors'] = ['Invalid request method for deleting a user.'];
    redirect_to('dashboard.php');
}

require_valid_csrf();

$targetUserId = validate_positive_int($_POST['id'] ?? null);
if ($targetUserId === null) {
    $_SESSION['flash_errors'] = ['Invalid user identifier.'];
    redirect_to('dashboard.php');
}

if ($targetUserId === $actor['id']) {
    $_SESSION['editor_remove_admin'] = ['self_delete' => 'You cannot delete your own account from the dashboard.'];
    redirect_to('dashboard.php');
}

try {
    $stmt = $pdo->prepare('SELECT id, role, profile_photo FROM site_users WHERE id = :id LIMIT 1');
    $stmt->bindValue(':id', $targetUserId, PDO::PARAM_INT);
    $stmt->execute();
    $targetUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!is_array($targetUser)) {
        $_SESSION['flash_errors'] = ['The requested user does not exist.'];
        redirect_to('dashboard.php');
    }

    if (!can_manage_target_role($actor['role'], (string) $targetUser['role'])) {
        $_SESSION['editor_remove_admin'] = ['admin_remove' => 'Editors are not permitted to delete administrator accounts.'];
        redirect_to('dashboard.php');
    }

    $deleteStmt = $pdo->prepare('DELETE FROM site_users WHERE id = :id');
    $deleteStmt->bindValue(':id', $targetUserId, PDO::PARAM_INT);
    $deleteStmt->execute();

    $storedPhoto = isset($targetUser['profile_photo']) ? (string) $targetUser['profile_photo'] : null;
    remove_previous_upload($storedPhoto, dirname(__DIR__) . '/Uploads');

    $_SESSION['flash_success'] = 'User deleted successfully.';
    redirect_to('dashboard.php');
} catch (PDOException $e) {
    error_log('User deletion failed: ' . $e->getMessage());
    $_SESSION['flash_errors'] = ['Unable to delete user right now. Please try again later.'];
    redirect_to('dashboard.php');
}
