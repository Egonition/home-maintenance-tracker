<?php

// Return all maintenance tasks owned by the logged-in user.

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
    // Include category names and sort tasks by due date. Include archived and completed tasks for the frontend to filter.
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

    // Convert database values to the number and boolean types expected by the frontend.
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

    // Remove the loop reference to avoid accidentally changing the last task.
    unset($task);

    echo json_encode($tasks);

} catch (PDOException $e) {
    // Log technical details on the server instead of exposing them to the frontend.
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to retrieve maintenance tasks.'
    ]);
}
