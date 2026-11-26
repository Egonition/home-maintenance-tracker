<?php

header('Content-Type: application/json');

header('Cache-Control: no-store');
require_once __DIR__ . '/../helpers/request.php';
requireMethod('GET');
require_once __DIR__ . '/../helpers/auth.php';
requireAuth();
require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->query(
        'SELECT category_id, category_name
         FROM categories
         ORDER BY category_name'
    );

    $categories = $stmt->fetchAll();

    echo json_encode($categories);
} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        'error' => 'Unable to load categories.'
    ]);
}