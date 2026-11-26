<?php

// Keep internal error details out of API responses and write them to the server log.
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Look for a private configuration path supplied by the hosting environment.
$configPath = getenv('HMT_CONFIG_PATH');

// Use the local configuration file when no custom path is set.
if ($configPath === false || $configPath === '') {
    $configPath = __DIR__ . '/app.local.php';
}

// Stop with a general error if the configuration file cannot be read.
if (!is_readable($configPath)) {
    error_log('Application configuration is missing.');

    http_response_code(500);
    header('Content-Type: application/json');

    echo json_encode([
        'error' => 'Application configuration unavailable.'
    ]);

    exit;
}

// Load the settings returned by the private PHP file.
$config = require $configPath;

// Check that the environment and database settings have the expected structure.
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

// Make the settings available to other backend files.
return $config;