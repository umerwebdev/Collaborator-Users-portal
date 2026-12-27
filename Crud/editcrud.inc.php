<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/configSessions.inc.php';
send_security_headers(true);
require_once dirname(__DIR__) . '/includes/dbh.inc.php';
require_once dirname(__DIR__) . '/includes/validation.inc.php';

$actor = require_role($pdo, ['admin', 'editor']);
$currentRole = $actor['role'];

$targetUserId = validate_positive_int($_GET['id'] ?? null);
if ($targetUserId === null) {
    $_SESSION['flash_errors'] = ['Invalid user identifier.'];
    redirect_to('dashboard.php');
}

try {
    $stmt = $pdo->prepare('SELECT id, username, role FROM site_users WHERE id = :id LIMIT 1');
    $stmt->bindValue(':id', $targetUserId, PDO::PARAM_INT);
    $stmt->execute();
    $targetUser = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Failed to load user for edit: ' . $e->getMessage());
    $_SESSION['flash_errors'] = ['Unable to load user details right now.'];
    redirect_to('dashboard.php');
}

if (!is_array($targetUser)) {
    $_SESSION['flash_errors'] = ['The requested user does not exist.'];
    redirect_to('dashboard.php');
}

if (!can_manage_target_role($currentRole, (string) $targetUser['role'])) {
    $_SESSION['editor_remove'] = ['admin_edit' => 'Editors are not permitted to edit administrator accounts.'];
    redirect_to('dashboard.php');
}

$assignableRoles = allowed_roles_for_actor($currentRole);
$editErrors = $_SESSION['edit_user_errors'] ?? [];
unset($_SESSION['edit_user_errors']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User | Collaborator Users Portal</title>
    <link rel="stylesheet" href="<?= e(app_url('style.css')) ?>">
</head>
<body>
    <?php include_once dirname(__DIR__) . '/templates/header.php'; ?>
    <main>
        <section class="add-user">
            <div class="container">
                <div class="update-form-wrapper add-user-wrapper">
                    <h1>Edit User</h1>
                    <form action="<?= e(app_url('Crud/editcrudOperations_model.inc.php')) ?>" method="post" class="add-user-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= e((string) $targetUser['id']) ?>">

                        <div class="form-group">
                            <label for="edit-username">Username</label>
                            <input
                                type="text"
                                id="edit-username"
                                name="username"
                                placeholder="Username"
                                required
                                minlength="3"
                                maxlength="20"
                                pattern="[A-Za-z0-9_.]+"
                                value="<?= e((string) $targetUser['username']) ?>"
                            >
                        </div>

                        <div class="form-group">
                            <label for="edit-role">Role</label>
                            <select id="edit-role" name="role" required>
                                <?php foreach ($assignableRoles as $roleOption): ?>
                                    <option value="<?= e($roleOption) ?>" <?= $targetUser['role'] === $roleOption ? 'selected' : '' ?>>
                                        <?= e(ucfirst($roleOption)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-actions">
                            <button type="submit">Save Changes</button>
                            <a href="<?= e(app_url('dashboard.php')) ?>" class="btn-secondary">Cancel</a>
                        </div>
                    </form>

                    <?php if (is_array($editErrors)): ?>
                        <?php foreach ($editErrors as $error): ?>
                            <p class="signup-errors" role="alert"><?= e((string) $error) ?></p>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
    <?php include_once dirname(__DIR__) . '/templates/footer.php'; ?>
</body>
</html>
