<?php

// Return completed maintenance records belonging to the logged-in user.

// Return JSON to the frontend and prevent caching of the response.
header('Content-Type: application/json');
header('Cache-Control: no-store');

// Locate the shared backend files for this installation.
require_once __DIR__ . '/../bootstrap.php';
require_once HMT_BACKEND_ROOT . '/helpers/request.php';

requireMethod('GET');

require_once HMT_BACKEND_ROOT . '/helpers/auth.php';

// Use the logged-in user ID from the session. POST requests also require a security token.
$userId = requireAuth();

require_once HMT_BACKEND_ROOT . '/config/database.php';

try {
    // Join history with current task and category details, including archived tasks. Return newest completions first.
    $stmt = $pdo->prepare(
        'SELECT
            h.history_id,
            h.task_id,
            t.task_name,
            t.category_id,
            c.category_name,
            h.completed_date,
            h.cost,
            h.notes
         FROM maintenance_history h
         INNER JOIN maintenance_tasks t
            ON h.task_id = t.task_id
         INNER JOIN categories c
            ON t.category_id = c.category_id
         WHERE t.user_id = ?
         ORDER BY
            h.completed_date DESC,
            h.history_id DESC'
    );

    $stmt->execute([$userId]);

    $history = $stmt->fetchAll();

    // Convert IDs and costs to numbers before sending JSON.
    foreach ($history as &$record) {
        $record['history_id'] = (int) $record['history_id'];
        $record['task_id'] = (int) $record['task_id'];
        $record['category_id'] = (int) $record['category_id'];
        $record['cost'] = (float) $record['cost'];
    }

    // Remove the loop reference so it cannot accidentally change the last record.
    unset($record);

    echo json_encode($history);

} catch (PDOException $e) {
    // Log technical details on the server instead of exposing them to the frontend.
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to retrieve maintenance history.'
    ]);
}