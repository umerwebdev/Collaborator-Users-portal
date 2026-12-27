<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

function site_title_empty(string $siteTitle): bool
{
    return trim($siteTitle) === '';
}
