<?php

// Check that a user is logged in before allowing access to protected features.

require_once __DIR__ . '/../config/session.php';

// Return the logged-in user ID or stop the request if no login exists.
function requireAuth(): int
{
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);

        echo json_encode([
            'error' => 'Authentication required.'
        ]);

        exit;
    }

    // Require a security token for POST requests that can change data.
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once __DIR__ . '/csrf.php';
        requireCsrf();
    }

    return (int) $_SESSION['user_id'];
}