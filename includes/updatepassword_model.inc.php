<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function verify_current_password(PDO $pdo, int $profileId, string $currentPassword): bool
{
    $stmt = $pdo->prepare('SELECT password FROM site_users WHERE id = :id LIMIT 1');
    $stmt->bindValue(':id', $profileId, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!is_array($result) || empty($result['password'])) {
        return false;
    }

    return password_verify($currentPassword, (string) $result['password']);
}
