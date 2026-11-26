<?php

// Load the private connection settings.
$config = require __DIR__ . '/app.php';

$database = $config['database'];

// Open a MySQL connection using PDO so API files can run database queries.
try {
    $pdo = new PDO(
        // Use UTF-8 to support a wide range of characters in saved records.
        sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $database['host'],
            $database['port'],
            $database['name']
        ),
        $database['username'],
        $database['password'],
        [
            // Throw an exception when a database operation fails.
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            // Return rows using column names as array keys.
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Use native database prepared statements rather than PDO emulation.
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    // Log the technical error privately and return a general message to the user.
    error_log($e->getMessage());

    http_response_code(500);
    header('Content-Type: application/json');

    echo json_encode([
        'error' => 'Database connection failed.'
    ]);

    exit;
}