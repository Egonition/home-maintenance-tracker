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

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once __DIR__ . '/csrf.php';
        requireCsrf();
    }

    return (int) $_SESSION['user_id'];
}