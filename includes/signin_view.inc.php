<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function login_inputs_error(): void
{
    if (!empty($_SESSION['login_errors']) && is_array($_SESSION['login_errors'])) {
        foreach ($_SESSION['login_errors'] as $error) {
            echo '<p class="signup-errors" role="alert">' . e((string) $error) . '</p>';
        }
        unset($_SESSION['login_errors']);
    }

    if (!empty($_SESSION['signup_success']) && is_string($_SESSION['signup_success'])) {
        echo '<p class="signup-succesfull" role="status">' . e($_SESSION['signup_success']) . '</p>';
        unset($_SESSION['signup_success']);
    }
}
