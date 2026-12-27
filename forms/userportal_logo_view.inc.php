<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function display_site_logo(PDO $pdo, int $profileId): void
{
    $stmt = $pdo->prepare('SELECT site_logo FROM site_users WHERE id = :id LIMIT 1');
    $stmt->bindValue(':id', $profileId, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $storedPath = is_array($row) && isset($row['site_logo']) ? (string) $row['site_logo'] : null;
    $safeUrl = safe_upload_url($storedPath);

    if ($safeUrl !== null) {
        echo '<img src="' . e($safeUrl) . '" alt="Website logo" class="profile-img-dynamic">';
    } else {
        echo '<span class="profile-photo-placeholder" aria-label="No website logo uploaded">No Logo</span>';
    }
}

function display_logo_upload_feedback(): void
{
    if (!empty($_SESSION['logo_upload_errors']) && is_array($_SESSION['logo_upload_errors'])) {
        foreach ($_SESSION['logo_upload_errors'] as $error) {
            echo '<p class="signup-errors" role="alert">' . e((string) $error) . '</p>';
        }
        unset($_SESSION['logo_upload_errors']);
    }

    if (!empty($_SESSION['logo_upload_success']) && is_string($_SESSION['logo_upload_success'])) {
        echo '<p class="signup-succesfull" role="status">' . e($_SESSION['logo_upload_success']) . '</p>';
        unset($_SESSION['logo_upload_success']);
    }
}
