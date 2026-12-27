<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/configSessions.inc.php';
send_security_headers(true);
require_auth_json();

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
    exit;
}

$targetValue = trim((string) ($_GET['targetValue'] ?? ''));

if ($targetValue === '' || strlen($targetValue) > 50) {
    echo json_encode(['results' => []]);
    exit;
}

require_once dirname(__DIR__) . '/includes/dbh.inc.php';

try {
    $escaped = strtr($targetValue, [
        '\\' => '\\\\',
        '%' => '\\%',
        '_' => '\\_',
    ]);

    $query = "SELECT username, email, role FROM site_users WHERE role LIKE :role_pattern ESCAPE '\\\\' ORDER BY username ASC LIMIT 50";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(':role_pattern', '%' . $escaped . '%', PDO::PARAM_STR);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['results' => $results], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    error_log('Role search query failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Search is temporarily unavailable.']);
}
