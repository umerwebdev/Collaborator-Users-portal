<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function sitetitle_errors(): void
{
    if (!empty($_SESSION['site_title_errors']) && is_array($_SESSION['site_title_errors'])) {
        foreach ($_SESSION['site_title_errors'] as $error) {
            echo '<p class="signup-errors" role="alert">' . e((string) $error) . '</p>';
        }
        unset($_SESSION['site_title_errors']);
    }
}

function title_added_successfully(): void
{
    if (!empty($_SESSION['site_title_success']) && is_string($_SESSION['site_title_success'])) {
        echo '<p class="signup-succesfull" role="status">' . e($_SESSION['site_title_success']) . '</p>';
        unset($_SESSION['site_title_success']);
    }
}
