<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function display_delete_crud_error(): void
{
    if (!empty($_SESSION['editor_remove_admin']) && is_array($_SESSION['editor_remove_admin'])) {
        foreach ($_SESSION['editor_remove_admin'] as $error) {
            echo '<p class="signup-errors" role="alert">' . e((string) $error) . '</p>';
        }
        unset($_SESSION['editor_remove_admin']);
    }
}
