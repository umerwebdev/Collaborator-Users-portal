<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function update_field_empty(string $currentPassword, string $updatePassword): bool
{
    return $currentPassword === '' || $updatePassword === '';
}

function check_current_password(PDO $pdo, int $profileId, string $currentPassword): bool
{
    return !verify_current_password($pdo, $profileId, $currentPassword);
}
