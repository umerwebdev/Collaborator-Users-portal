<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

require_once __DIR__ . '/validation.inc.php';

function signup_input_fields_empty(string $username, string $email, string $password): bool
{
    return $username === '' || $email === '' || $password === '';
}
