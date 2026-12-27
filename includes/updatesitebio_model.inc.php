<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function update_bio(string $siteBio, PDO $pdo, int $profileId): void
{
    // Note: Global site description is stored in site_discription across site_users rows in the legacy schema.
    unset($profileId);
    $stmt = $pdo->prepare('UPDATE site_users SET site_discription = :site_discription');
    $stmt->bindValue(':site_discription', $siteBio, PDO::PARAM_STR);
    $stmt->execute();
}

function display_site_bio(PDO $pdo, ?int $profileId = null): void
{
    unset($profileId);
    $stmt = $pdo->prepare('SELECT site_discription FROM site_users WHERE site_discription IS NOT NULL AND site_discription != "" LIMIT 1');
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $siteBio = is_array($result) && isset($result['site_discription']) ? (string) $result['site_discription'] : '';

    if ($siteBio !== '') {
        echo '<p>' . e($siteBio) . '</p>';
    }
}
