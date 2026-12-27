<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function signin_input_fields_empty(string $username, string $password): bool
{
    return $username === '' || $password === '';
}
