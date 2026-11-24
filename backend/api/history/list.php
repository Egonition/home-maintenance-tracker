<?php

header('Content-Type: application/json');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);

    echo json_encode([
        'error' => 'Method not allowed.'
    ]);

    exit;
}

require_once __DIR__ . '/../../helpers/auth.php';

$userId = requireAuth();

require_once __DIR__ . '/../../config/database.php';

try {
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

    foreach ($history as &$record) {
        $record['history_id'] = (int) $record['history_id'];
        $record['task_id'] = (int) $record['task_id'];
        $record['category_id'] = (int) $record['category_id'];
        $record['cost'] = (float) $record['cost'];
    }

    unset($record);

    echo json_encode($history);

} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to retrieve maintenance history.'
    ]);
}