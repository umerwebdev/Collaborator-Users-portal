<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

if (!isset($currentRole) && isset($pdo) && $pdo instanceof PDO && isset($_SESSION['user_id'])) {
    $currentRole = get_user_role($pdo, (int) $_SESSION['user_id']) ?? 'user';
}
$headerRole = isset($currentRole) ? (string) $currentRole : 'user';

$navLinks = [
    'Profile Page' => app_url('profilepage.php'),
    'Dashboard' => app_url('dashboard.php'),
];
?>
<header>
    <div class="container">
        <div class="header-wrapper">
            <nav class="header-navigations" aria-label="Primary navigation">
                <ul>
                    <?php foreach ($navLinks as $label => $url): ?>
                        <li>
                            <a href="<?= e($url) ?>" class="header-navigation"><?= e($label) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div class="header-profile-section">
                <form
                    action="<?= e(app_url('templates/search.inc.php')) ?>"
                    class="search-by-role"
                    method="get"
                    autocomplete="off"
                    id="search-form"
                    data-search-url="<?= e(app_url('templates/search.inc.php')) ?>"
                >
                    <label for="search-input" class="sr-only">Search users by role</label>
                    <input type="search" name="targetValue" placeholder="Search By Role" id="search-input">
                </form>
                <div id="search-Results" role="region" aria-live="polite" aria-label="Search results"></div>
            </div>

            <div class="header-buttons">
                <?php if ($headerRole === 'admin' || $headerRole === 'editor'): ?>
                    <div class="Logout-btn">
                        <a href="<?= e(app_url('Crud/AddUser/adduser.inc.php')) ?>">Add User</a>
                    </div>
                <?php endif; ?>

                <?php if ($headerRole === 'admin'): ?>
                    <div class="Logout-btn">
                        <a href="<?= e(app_url('templates/managesite/managesite.inc.php')) ?>">Manage Website</a>
                    </div>
                <?php endif; ?>

                <div class="logout-btn-site">
                    <form action="<?= e(app_url('includes/logout.inc.php')) ?>" method="post" class="logout-form">
                        <?= csrf_field() ?>
                        <button type="submit" class="logout-submit-btn">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
