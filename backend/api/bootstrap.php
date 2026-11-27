<?php

// Locate the backend files without exposing private configuration to the web.
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// The production layout keeps backend files beside public_html.
$productionRoot = dirname(__DIR__, 3) . '/hmt_private';

// Use the private directory in production and the backend directory locally.
// Never fall back to local files when the API is inside public_html.
$isHosted = basename(dirname(__DIR__, 2)) === 'public_html';
$backendRoot = $isHosted ? $productionRoot : dirname(__DIR__);

if (!is_readable($backendRoot . '/config/app.php') ||
    !is_readable($backendRoot . '/helpers/request.php')) {
    error_log('Home Maintenance Tracker backend files are unavailable.');
    http_response_code(500);
    header('Content-Type: application/json');
    header('Cache-Control: no-store');
    echo json_encode(['error' => 'Application configuration unavailable.']);
    exit;
}

// Send production PHP errors to the private log directory.
if ($isHosted) {
    ini_set('error_log', $backendRoot . '/logs/php-error.log');
}

// Share the resolved directory with every API endpoint.
define('HMT_BACKEND_ROOT', $backendRoot);
