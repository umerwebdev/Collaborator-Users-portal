<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function show_errors(): void
{
    if (!empty($_SESSION['signup_errors']) && is_array($_SESSION['signup_errors'])) {
        foreach ($_SESSION['signup_errors'] as $error) {
            echo '<p class="signup-errors" role="alert">' . e((string) $error) . '</p>';
        }
        unset($_SESSION['signup_errors']);
    }
}
