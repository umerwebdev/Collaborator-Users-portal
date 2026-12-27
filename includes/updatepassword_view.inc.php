<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function display_password_errors(): void
{
    if (!empty($_SESSION['password_change_errors']) && is_array($_SESSION['password_change_errors'])) {
        foreach ($_SESSION['password_change_errors'] as $error) {
            echo '<p class="signup-errors" role="alert">' . e((string) $error) . '</p>';
        }
        unset($_SESSION['password_change_errors']);
    }

    if (!empty($_SESSION['password_change_success']) && is_string($_SESSION['password_change_success'])) {
        echo '<p class="signup-succesfull" role="status">' . e($_SESSION['password_change_success']) . '</p>';
        unset($_SESSION['password_change_success']);
    }
}
