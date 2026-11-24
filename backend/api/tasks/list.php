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
            t.task_id,
            t.category_id,
            c.category_name,
            t.task_name,
            t.description,
            t.due_date,
            t.status,
            t.is_recurring,
            t.recurrence_interval,
            t.recurrence_unit,
            t.is_archived,
            t.created_at
         FROM maintenance_tasks t
         INNER JOIN categories c
            ON t.category_id = c.category_id
         WHERE t.user_id = ?
         ORDER BY t.due_date ASC, t.task_id ASC'
    );

    $stmt->execute([$userId]);

    $tasks = $stmt->fetchAll();

    foreach ($tasks as &$task) {
        $task['task_id'] = (int) $task['task_id'];
        $task['category_id'] = (int) $task['category_id'];
        $task['is_recurring'] = (bool) $task['is_recurring'];
        $task['is_archived'] = (bool) $task['is_archived'];

        $task['recurrence_interval'] =
            $task['recurrence_interval'] !== null
                ? (int) $task['recurrence_interval']
                : null;
    }

    unset($task);

    echo json_encode($tasks);

} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to retrieve maintenance tasks.'
    ]);
}
