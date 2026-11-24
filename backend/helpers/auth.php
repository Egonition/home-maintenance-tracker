<?php

require_once __DIR__ . '/../config/session.php';

function requireAuth(): int
{
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);

        echo json_encode([
            'error' => 'Authentication required.'
        ]);

        exit;
    }

    return (int) $_SESSION['user_id'];
}