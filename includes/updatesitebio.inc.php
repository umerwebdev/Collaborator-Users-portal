<?php
declare(strict_types=1);

require_once __DIR__ . '/configSessions.inc.php';
require_once __DIR__ . '/dbh.inc.php';

$actor = require_role($pdo, ['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('templates/managesite/managesite.inc.php');
}

require_valid_csrf();

$siteBio = trim((string) ($_POST['site_bio'] ?? ''));

try {
    require_once __DIR__ . '/validation.inc.php';
    require_once __DIR__ . '/updatesitebio_model.inc.php';
    require_once __DIR__ . '/updatesitebio_contr.inc.php';

    $errors = [];
    if (site_bio_empty($siteBio)) {
        $errors['empty_site_bio'] = 'Please enter a website description.';
    } elseif (text_length($siteBio) > 300) {
        $errors['site_bio_length'] = 'Website description must be 300 characters or fewer.';
    }

    if ($errors !== []) {
        $_SESSION['site_bio_errors'] = $errors;
        redirect_to('templates/managesite/managesite.inc.php');
    }

    update_bio($siteBio, $pdo, $actor['id']);
    $_SESSION['site_bio_success'] = 'Website description updated successfully.';
    redirect_to('templates/managesite/managesite.inc.php');
} catch (PDOException $e) {
    error_log('Site bio update failed: ' . $e->getMessage());
    $_SESSION['site_bio_errors'] = ['Unable to update the website description right now. Please try again later.'];
    redirect_to('templates/managesite/managesite.inc.php');
}
