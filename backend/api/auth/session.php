<?php

// Check whether the current session still belongs to an existing user.

// Return JSON to the frontend and prevent caching of the response.
header('Content-Type: application/json');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'error' => 'Method not allowed.'
    ]);
    exit;
}

// Locate the shared backend files for this installation.
require_once __DIR__ . '/../bootstrap.php';
require_once HMT_BACKEND_ROOT . '/config/session.php';

// Check whether a user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'authenticated' => false,
        'user' => null
    ]);
    exit;
}

require_once HMT_BACKEND_ROOT . '/config/database.php';

try {
    // Look up the current account using the ID stored in the session.
    $stmt = $pdo->prepare(
        'SELECT user_id, first_name, last_name, email
         FROM users
         WHERE user_id = ?'
    );

    $stmt->execute([$_SESSION['user_id']]);

    $user = $stmt->fetch();

    // End the session if the account no longer exists.
    if (!$user) {
        $_SESSION = [];
        session_destroy();

        http_response_code(401);
        echo json_encode([
            'authenticated' => false,
            'user' => null
        ]);
        exit;
    }

    // Return the user ID as a number for the frontend.
    $user['user_id'] = (int) $user['user_id'];

    echo json_encode([
        'authenticated' => true,
        'user' => $user
    ]);

} catch (PDOException $e) {
    // Log technical details on the server instead of exposing them to the frontend.
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        'error' => 'Unable to verify session.'
    ]);
}