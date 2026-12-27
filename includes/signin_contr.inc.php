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

/**
 * @param array<string, mixed>|false $results
 */
function is_username_wrong(array|false $results): bool
{
    return !is_array($results) || empty($results['username']);
}

function is_password_wrong(string $password, string $hashPassword): bool
{
    return $password === '' || !password_verify($password, $hashPassword);
}
