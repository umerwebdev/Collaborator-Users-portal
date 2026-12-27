<?php
declare(strict_types=1);

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Forbidden');
}

require_once __DIR__ . '/env.inc.php';

$dbHost = trim((string) (env('DB_HOST', '127.0.0.1') ?? '127.0.0.1'));
$dbPort = trim((string) (env('DB_PORT', '3306') ?? '3306'));
$dbName = trim((string) (env('DB_NAME', '') ?? ''));
$dbUser = trim((string) (env('DB_USER', '') ?? ''));
$dbPass = (string) (env('DB_PASS', '') ?? '');
$dbCharset = trim((string) (env('DB_CHARSET', 'utf8mb4') ?? 'utf8mb4'));

$dbHost = $dbHost !== '' ? $dbHost : '127.0.0.1';
$dbPort = ($dbPort !== '' && ctype_digit($dbPort)) ? $dbPort : '3306';
$dbCharset = ($dbCharset !== '' && preg_match('/^[a-zA-Z0-9_]+$/', $dbCharset)) ? $dbCharset : 'utf8mb4';

if ($dbName === '' || $dbUser === '') {
    error_log('Database configuration is incomplete. Check DB_NAME and DB_USER in environment variables.');
    http_response_code(500);
    exit('Database configuration error. Please contact the administrator.');
}

$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=%s',
    $dbHost,
    $dbPort,
    $dbName,
    $dbCharset
);

try {
    $pdo = new PDO($dsn, $dbUser, (string) $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Service temporarily unavailable. Please try again later.');
}
