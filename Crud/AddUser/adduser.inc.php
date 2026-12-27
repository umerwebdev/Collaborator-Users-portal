<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/configSessions.inc.php';
send_security_headers(true);
require_once dirname(__DIR__, 2) . '/includes/dbh.inc.php';
require_once __DIR__ . '/adminAdduser_view.inc.php';
require_once __DIR__ . '/editorAdduser_view.inc.php';

$actor = require_role($pdo, ['admin', 'editor']);
$currentRole = $actor['role'];
$formAction = $currentRole === 'admin'
    ? app_url('Crud/AddUser/adminAdduser.inc.php')
    : app_url('Crud/AddUser/editorAdduser.inc.php');
$assignableRoles = allowed_roles_for_actor($currentRole);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User | Collaborator Users Portal</title>
    <link rel="stylesheet" href="<?= e(app_url('style.css')) ?>">
</head>
<body>
    <?php include_once dirname(__DIR__, 2) . '/templates/header.php'; ?>
    <main>
        <section class="add-user">
            <div class="container">
                <div class="add-user-wrapper">
                    <h1>Add a User</h1>
                    <form action="<?= e($formAction) ?>" class="add-user-form" method="post">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                required
                                minlength="3"
                                maxlength="20"
                                pattern="[A-Za-z0-9_.]+"
                                autocomplete="off"
                            >
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required maxlength="100" autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select name="role" id="role" required>
                                <?php foreach ($assignableRoles as $roleOption): ?>
                                    <option value="<?= e($roleOption) ?>"><?= e(ucfirst($roleOption)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                minlength="8"
                                maxlength="72"
                                autocomplete="new-password"
                            >
                        </div>
                        <button type="submit">Add New User</button>
                    </form>
                    <?php
                    if ($currentRole === 'admin') {
                        adduser_inputs_error();
                    } else {
                        editor_adduser_inputs_error();
                    }
                    ?>
                </div>
            </div>
        </section>
    </main>
    <?php include_once dirname(__DIR__, 2) . '/templates/footer.php'; ?>
</body>
</html>
