<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function submitProfileUsername_errors(): void
{
    if (!empty($_SESSION['bio_username_errors']) && is_array($_SESSION['bio_username_errors'])) {
        foreach ($_SESSION['bio_username_errors'] as $error) {
            echo '<p class="signup-errors" role="alert">' . e((string) $error) . '</p>';
        }
        unset($_SESSION['bio_username_errors']);
    }

    if (!empty($_SESSION['bio_username_success']) && is_string($_SESSION['bio_username_success'])) {
        echo '<p class="signup-succesfull" role="status">' . e($_SESSION['bio_username_success']) . '</p>';
        unset($_SESSION['bio_username_success']);
    }
}
