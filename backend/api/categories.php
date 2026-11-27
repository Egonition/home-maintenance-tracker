<?php

// Return the shared maintenance categories for the task form.

// Return JSON to the frontend and prevent caching of the response.
header('Content-Type: application/json');

header('Cache-Control: no-store');
// Locate the shared backend files for this installation.
require_once __DIR__ . '/bootstrap.php';
require_once HMT_BACKEND_ROOT . '/helpers/request.php';
requireMethod('GET');
require_once HMT_BACKEND_ROOT . '/helpers/auth.php';
// Only logged-in users can retrieve categories.
requireAuth();
require_once HMT_BACKEND_ROOT . '/config/database.php';

try {
    // Sort categories alphabetically for the dropdown.
    $stmt = $pdo->query(
        'SELECT category_id, category_name
         FROM categories
         ORDER BY category_name'
    );

    $categories = $stmt->fetchAll();

    echo json_encode($categories);
} catch (PDOException $e) {
    // Log technical details on the server instead of exposing them to the frontend.
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        'error' => 'Unable to load categories.'
    ]);
}