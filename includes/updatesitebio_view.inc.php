<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function sitebio_errors(): void
{
    if (!empty($_SESSION['site_bio_errors']) && is_array($_SESSION['site_bio_errors'])) {
        foreach ($_SESSION['site_bio_errors'] as $error) {
            echo '<p class="signup-errors" role="alert">' . e((string) $error) . '</p>';
        }
        unset($_SESSION['site_bio_errors']);
    }
}

function bio_added_successfully(): void
{
    if (!empty($_SESSION['site_bio_success']) && is_string($_SESSION['site_bio_success'])) {
        echo '<p class="signup-succesfull" role="status">' . e($_SESSION['site_bio_success']) . '</p>';
        unset($_SESSION['site_bio_success']);
    }
}
