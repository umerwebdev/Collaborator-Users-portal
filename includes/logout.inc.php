<?php
declare(strict_types=1);

require_once __DIR__ . '/configSessions.inc.php';
send_security_headers(true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_to('dashboard.php');
}

require_valid_csrf();
destroy_current_session();
redirect_to('index.php');
