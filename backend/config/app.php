<?php

ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Load private application configuration.
$configPath = getenv('HMT_CONFIG_PATH');

if ($configPath === false || $configPath === '') {
    $configPath = __DIR__ . '/app.local.php';
}

if (!is_readable($configPath)) {
    error_log('Application configuration is missing.');

    http_response_code(500);
    header('Content-Type: application/json');

    echo json_encode([
        'error' => 'Application configuration unavailable.'
    ]);

    exit;
}

$config = require $configPath;

if (
    !is_array($config) ||
    !in_array(
        $config['environment'] ?? null,
        ['development', 'production'],
        true
    ) ||
    !isset($config['database']) ||
    !is_array($config['database'])
) {
    error_log('Invalid application configuration.');

    http_response_code(500);
    header('Content-Type: application/json');

    echo json_encode([
        'error' => 'Application configuration unavailable.'
    ]);

    exit;
}

return $config;