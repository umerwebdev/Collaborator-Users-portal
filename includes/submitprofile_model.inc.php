<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function display_bio(?string $bio = null, ?PDO $pdo = null, ?int $profileId = null): void
{
    if ($bio === null && $pdo instanceof PDO && $profileId !== null) {
        $stmt = $pdo->prepare('SELECT bio FROM site_users WHERE id = :id LIMIT 1');
        $stmt->bindValue(':id', $profileId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $bio = is_array($result) ? ($result['bio'] ?? '') : '';
    }

    echo '<p>' . e((string) ($bio ?? '')) . '</p>';
}
