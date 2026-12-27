<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/configSessions.inc.php';
send_security_headers(true);
require_once __DIR__ . '/includes/dbh.inc.php';
require_once __DIR__ . '/Crud/editcrudOperations_view.inc.php';
require_once __DIR__ . '/Crud/deletecrud_view.inc.php';
require_once __DIR__ . '/includes/updatetitle_model.inc.php';
require_once __DIR__ . '/includes/updatesitebio_model.inc.php';

$actor = require_role($pdo, ['admin', 'editor', 'user'], 'index.php');
$profileId = $actor['id'];
$currentRole = $actor['role'];
$canManageUsers = in_array($currentRole, ['admin', 'editor'], true);

$users = [];
$tableError = null;

try {
    // Restrict email visibility to administrative/editor roles for data minimization
    $query = $canManageUsers
        ? 'SELECT id, username, email, role, created_at FROM site_users ORDER BY id ASC'
        : 'SELECT id, username, role, created_at FROM site_users ORDER BY id ASC';
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Dashboard user listing failed: ' . $e->getMessage());
    $tableError = 'Unable to load the user directory right now.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Collaborator Users Portal</title>
    <link rel="stylesheet" href="<?= e(app_url('style.css')) ?>">
</head>
<body>
    <?php include __DIR__ . '/templates/header.php'; ?>
    <main>
        <section class="website-bio">
            <div class="container">
                <div class="website-bio-wrapper">
                    <?php
                    display_site_title($pdo, $profileId);
                    display_site_bio($pdo, $profileId);
                    ?>
                </div>
            </div>
        </section>

        <section class="display-crud">
            <div class="container">
                <div class="dashboard-messages">
                    <?php
                    render_flash_messages();
                    display_update_crud_error();
                    display_delete_crud_error();
                    ?>
                </div>

                <div class="crud-wrapper">
                    <?php if ($tableError !== null): ?>
                        <p class="signup-errors" role="alert"><?= e($tableError) ?></p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="simple_crud_table">
                                <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Username</th>
                                        <?php if ($canManageUsers): ?>
                                            <th scope="col">Email</th>
                                        <?php endif; ?>
                                        <th scope="col">Created At</th>
                                        <th scope="col">Role</th>
                                        <?php if ($canManageUsers): ?>
                                            <th scope="col">Actions</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $user): ?>
                                        <?php
                                        $rowId = (int) $user['id'];
                                        $rowRole = (string) $user['role'];
                                        $canManageRow = $canManageUsers && can_manage_target_role($currentRole, $rowRole);
                                        ?>
                                        <tr>
                                            <td><?= e((string) $rowId) ?></td>
                                            <td><?= e((string) $user['username']) ?></td>
                                            <?php if ($canManageUsers): ?>
                                                <td><?= e((string) ($user['email'] ?? '')) ?></td>
                                            <?php endif; ?>
                                            <td><?= e((string) $user['created_at']) ?></td>
                                            <td><?= e($rowRole) ?></td>
                                            <?php if ($canManageUsers): ?>
                                                <td class="crud-actions">
                                                    <?php if ($canManageRow): ?>
                                                        <a href="<?= e(app_url('Crud/editcrud.inc.php?id=' . urlencode((string) $rowId))) ?>" class="action-link">Edit</a>
                                                        <?php if ($rowId !== $profileId): ?>
                                                            <form
                                                                action="<?= e(app_url('Crud/deletecrud.inc.php')) ?>"
                                                                method="post"
                                                                class="inline-action-form"
                                                                data-confirm="Are you sure you want to delete this user?"
                                                            >
                                                                <?= csrf_field() ?>
                                                                <input type="hidden" name="id" value="<?= e((string) $rowId) ?>">
                                                                <button type="submit" class="action-delete-btn">Delete</button>
                                                            </form>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <span class="action-muted">Restricted</span>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
    <?php include __DIR__ . '/templates/footer.php'; ?>
</body>
</html>
