<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function display_bioUsername(?string $profileName = null, ?PDO $pdo = null, ?int $profileId = null): void
{
    if ($profileName === null && $pdo instanceof PDO && $profileId !== null) {
        $stmt = $pdo->prepare('SELECT profile_name FROM site_users WHERE id = :id LIMIT 1');
        $stmt->bindValue(':id', $profileId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $profileName = is_array($result) ? ($result['profile_name'] ?? '') : '';
    }

    echo '<p>' . e((string) ($profileName ?? '')) . '</p>';
}
