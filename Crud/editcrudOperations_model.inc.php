<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/configSessions.inc.php';
require_once dirname(__DIR__) . '/includes/dbh.inc.php';
require_once dirname(__DIR__) . '/includes/validation.inc.php';

$actor = require_role($pdo, ['admin', 'editor']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('dashboard.php');
}

require_valid_csrf();

$targetUserId = validate_positive_int($_POST['id'] ?? null);
if ($targetUserId === null) {
    $_SESSION['flash_errors'] = ['Invalid user identifier.'];
    redirect_to('dashboard.php');
}

$updatedUsername = trim((string) ($_POST['username'] ?? ''));
$updatedRole = trim((string) ($_POST['role'] ?? ''));

try {
    $targetStmt = $pdo->prepare('SELECT id, role FROM site_users WHERE id = :id LIMIT 1');
    $targetStmt->bindValue(':id', $targetUserId, PDO::PARAM_INT);
    $targetStmt->execute();
    $targetUser = $targetStmt->fetch(PDO::FETCH_ASSOC);

    if (!is_array($targetUser)) {
        $_SESSION['flash_errors'] = ['The requested user does not exist.'];
        redirect_to('dashboard.php');
    }

    if (!can_manage_target_role($actor['role'], (string) $targetUser['role'])) {
        $_SESSION['editor_remove'] = ['admin_edit' => 'Editors are not permitted to edit administrator accounts.'];
        redirect_to('dashboard.php');
    }

    $errors = [];
    if ($updatedUsername === '' || $updatedRole === '') {
        $errors['fields_empty'] = 'Please fill out all of the fields.';
    } else {
        if (!is_valid_username($updatedUsername)) {
            $errors['username_valid'] = 'Username must be 3–20 characters and contain only letters, numbers, underscores, or periods.';
        }
        if (!is_valid_role($updatedRole, allowed_roles_for_actor($actor['role']))) {
            $errors['role_valid'] = 'You are not permitted to assign that role.';
        }
        if ($targetUserId === $actor['id'] && $updatedRole !== $actor['role']) {
            $errors['self_role'] = 'You cannot change your own role.';
        }
        if ($errors === [] && is_username_taken($pdo, $updatedUsername, $targetUserId)) {
            $errors['username_taken'] = 'This username is already taken by another user.';
        }
    }

    if ($errors !== []) {
        $_SESSION['edit_user_errors'] = $errors;
        redirect_to('Crud/editcrud.inc.php?id=' . urlencode((string) $targetUserId));
    }

    $updateStmt = $pdo->prepare('UPDATE site_users SET username = :username, role = :role WHERE id = :id');
    $updateStmt->bindValue(':username', $updatedUsername, PDO::PARAM_STR);
    $updateStmt->bindValue(':role', $updatedRole, PDO::PARAM_STR);
    $updateStmt->bindValue(':id', $targetUserId, PDO::PARAM_INT);
    $updateStmt->execute();

    $_SESSION['flash_success'] = 'User updated successfully.';
    redirect_to('dashboard.php');
} catch (PDOException $e) {
    error_log('User update failed: ' . $e->getMessage());
    $_SESSION['edit_user_errors'] = ['Unable to update user right now. Please try again later.'];
    redirect_to('Crud/editcrud.inc.php?id=' . urlencode((string) $targetUserId));
}
