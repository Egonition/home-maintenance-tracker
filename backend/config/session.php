<?php

$config = require __DIR__ . '/app.php';

$isProduction = $config['environment'] === 'production';

$isHttps = !empty($_SERVER['HTTPS'])
    && $_SERVER['HTTPS'] !== 'off';

// Require HTTPS in production.
if ($isProduction && !$isHttps) {
    http_response_code(403);
    header('Content-Type: application/json');

    echo json_encode([
        'error' => 'A secure HTTPS connection is required.'
    ]);

    exit;
}

// Secure session configuration.
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.use_trans_sid', '0');

session_name('HMT_SESSION');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isProduction || $isHttps,
    'httponly' => true,
    'samesite' => 'Lax'
]);

header('Cache-Control: no-store');

session_start();

// Session expiration limits.
$idleTimeout = 1800;
$absoluteTimeout = 86400;
$currentTime = time();

if (isset($_SESSION['user_id'])) {
    $lastActivity = $_SESSION['last_activity'] ?? 0;
    $createdAt = $_SESSION['created_at'] ?? 0;

    $idleExpired =
        ($currentTime - $lastActivity) >= $idleTimeout;

    $absoluteExpired =
        ($currentTime - $createdAt) >= $absoluteTimeout;

    if ($idleExpired || $absoluteExpired) {
        $_SESSION = [];

        session_regenerate_id(true);
    } else {
        $_SESSION['last_activity'] = $currentTime;
    }
}