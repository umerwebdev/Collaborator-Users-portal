<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function editor_adduser_inputs_error(): void
{
    if (!empty($_SESSION['adduser_errors']) && is_array($_SESSION['adduser_errors'])) {
        foreach ($_SESSION['adduser_errors'] as $error) {
            echo '<p class="signup-errors" role="alert">' . e((string) $error) . '</p>';
        }
        unset($_SESSION['adduser_errors']);
    }

    if (!empty($_SESSION['adduser_success']) && is_string($_SESSION['adduser_success'])) {
        echo '<p class="signup-succesfull" role="status">' . e($_SESSION['adduser_success']) . '</p>';
        unset($_SESSION['adduser_success']);
    }
}
