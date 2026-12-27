<?php
declare(strict_types=1);

require_once __DIR__ . '/configSessions.inc.php';
require_once __DIR__ . '/dbh.inc.php';

$actor = require_role($pdo, ['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('templates/managesite/managesite.inc.php');
}

require_valid_csrf();

$siteTitle = trim((string) ($_POST['sitetitle'] ?? ''));

try {
    require_once __DIR__ . '/validation.inc.php';
    require_once __DIR__ . '/updatetitle_model.inc.php';
    require_once __DIR__ . '/updatetitle_contr.inc.php';

    $errors = [];
    if (site_title_empty($siteTitle)) {
        $errors['empty_site_title'] = 'Please enter a site title.';
    } elseif (text_length($siteTitle) > 150) {
        $errors['site_title_length'] = 'Site title must be 150 characters or fewer.';
    }

    if ($errors !== []) {
        $_SESSION['site_title_errors'] = $errors;
        redirect_to('templates/managesite/managesite.inc.php');
    }

    update_title($siteTitle, $pdo, $actor['id']);
    $_SESSION['site_title_success'] = 'Site title updated successfully.';
    redirect_to('templates/managesite/managesite.inc.php');
} catch (PDOException $e) {
    error_log('Site title update failed: ' . $e->getMessage());
    $_SESSION['site_title_errors'] = ['Unable to update the site title right now. Please try again later.'];
    redirect_to('templates/managesite/managesite.inc.php');
}
