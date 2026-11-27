<?php

// End the current session and remove its browser cookie.

// Return JSON to the frontend and prevent caching of the response.
header('Content-Type: application/json');
header('Cache-Control: no-store');

// Locate the shared backend files for this installation.
require_once __DIR__ . '/../bootstrap.php';
require_once HMT_BACKEND_ROOT . '/helpers/request.php';

requireMethod('POST');
rejectCrossSiteRequest();

require_once HMT_BACKEND_ROOT . '/helpers/csrf.php';
// Require a valid security token before ending the session.
requireCsrf();


// Clear session data
$_SESSION = [];

// Remove the session cookie
if (ini_get('session.use_cookies')) {
    // Use the original cookie settings so the browser removes the correct cookie.
    $params = session_get_cookie_params();

    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $params['path'],
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite']
    ]);
}

// Destroy the server-side session
session_destroy();

echo json_encode([
    'message' => 'Logged out successfully.'
]);