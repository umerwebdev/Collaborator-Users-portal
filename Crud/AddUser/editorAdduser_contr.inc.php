<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

require_once dirname(__DIR__, 2) . '/includes/validation.inc.php';

function editor_adduser_input_fields_empty(string $username, string $email, string $password): bool
{
    return $username === '' || $email === '' || $password === '';
}
