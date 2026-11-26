<?php

// Protect requests that change data by checking a token stored in the session.
require_once __DIR__ . '/request.php';
require_once __DIR__ . '/../config/session.php';

// Create a random token once per session and reuse it until the session changes.
function csrfToken(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Compare the token sent by the frontend with the token saved on the server.
function requireCsrf(): void
{
    $expected = $_SESSION['csrf_token'] ?? '';
    $provided = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    // Reject missing or incorrect tokens before any changes are made.
    if ($expected === '' || !hash_equals($expected, $provided)) {
        requestError(403, 'Invalid security token. Please try again.');
    }
}
