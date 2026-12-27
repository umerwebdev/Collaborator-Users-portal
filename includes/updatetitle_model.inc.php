<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function update_title(string $siteTitle, PDO $pdo, int $profileId): void
{
    // Note: Global site title is stored across site_users rows in the legacy schema.
    // $profileId is retained in signature for backwards compatibility.
    unset($profileId);
    $stmt = $pdo->prepare('UPDATE site_users SET site_title = :site_title');
    $stmt->bindValue(':site_title', $siteTitle, PDO::PARAM_STR);
    $stmt->execute();
}

function display_site_title(PDO $pdo, ?int $profileId = null): void
{
    unset($profileId);
    $stmt = $pdo->prepare("SELECT site_title FROM site_users WHERE site_title IS NOT NULL AND site_title != '' LIMIT 1");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $siteTitle = is_array($result) && isset($result['site_title']) ? (string) $result['site_title'] : 'Collaborator Users Portal';

    echo '<h1>' . e($siteTitle) . '</h1>';
}
