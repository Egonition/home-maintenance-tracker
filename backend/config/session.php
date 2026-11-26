<?php

// Load the environment setting to decide which session rules apply.
$config = require __DIR__ . '/app.php';

$isProduction = $config['environment'] === 'production';

// Check whether the server reports a secure HTTPS connection.
$isHttps = !empty($_SERVER['HTTPS'])
    && $_SERVER['HTTPS'] !== 'off';

// Refuse insecure requests in production to protect session cookies.
if ($isProduction && !$isHttps) {
    http_response_code(403);
    header('Content-Type: application/json');

    echo json_encode([
        'error' => 'A secure HTTPS connection is required.'
    ]);

    exit;
}

// Reject unknown session IDs and only accept session IDs through cookies.
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.use_trans_sid', '0');

// Give this application its own session cookie name.
session_name('HMT_SESSION');

// Configure how the browser stores and sends the session cookie.
session_set_cookie_params([
    // Keep the cookie for the browser session rather than setting a fixed expiry.
    'lifetime' => 0,
    // Make the cookie available throughout the application host.
    'path' => '/',
    // Only send the cookie over HTTPS when secure mode is enabled.
    'secure' => $isProduction || $isHttps,
    // Prevent JavaScript from reading the session cookie directly.
    'httponly' => true,
    // Limit cookie use on cross-site requests.
    'samesite' => 'Lax'
]);

// Prevent browsers and intermediaries from caching session responses.
header('Cache-Control: no-store');

// Open the existing session or create a new one.
session_start();

// End inactive sessions after 30 minutes and all login sessions after 24 hours.
$idleTimeout = 1800;
$absoluteTimeout = 86400;
$currentTime = time();

// Only check login expiration for authenticated users.
if (isset($_SESSION['user_id'])) {
    $lastActivity = $_SESSION['last_activity'] ?? 0;
    $createdAt = $_SESSION['created_at'] ?? 0;

    // Compare the current time with the last activity and original login time.
    $idleExpired =
        ($currentTime - $lastActivity) >= $idleTimeout;

    $absoluteExpired =
        ($currentTime - $createdAt) >= $absoluteTimeout;

    if ($idleExpired || $absoluteExpired) {
        // Clear the login data and replace the old session ID.
        $_SESSION = [];

        session_regenerate_id(true);
    } else {
        // Keep track of activity while the session is still valid.
        $_SESSION['last_activity'] = $currentTime;
    }
}