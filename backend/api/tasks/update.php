<?php

header('Content-Type: application/json');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'error' => 'Method not allowed.'
    ]);

    exit;
}

require_once __DIR__ . '/../../helpers/auth.php';

$userId = requireAuth();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/task_validation.php';
require_once __DIR__ . '/../../helpers/task_helpers.php';

$data = readTaskRequest();
$taskId = validateTaskId($data);

try {
    // Verify task ownership
    $existingTask = findOwnedTask(
        $pdo,
        $taskId,
        $userId
    );

    if ($existingTask['is_archived']) {
        taskError(
            409,
            'Archived tasks must be restored before editing.'
        );
    }

    // Validate updated task information
    $task = validateTaskData($data, $pdo);

    $stmt = $pdo->prepare(
        'UPDATE maintenance_tasks
         SET
            category_id = ?,
            task_name = ?,
            description = ?,
            due_date = ?,
            is_recurring = ?,
            recurrence_interval = ?,
            recurrence_unit = ?
         WHERE task_id = ?
         AND user_id = ?
         AND is_archived = 0'
    );

    $stmt->execute([
        $task['category_id'],
        $task['task_name'],
        $task['description'],
        $task['due_date'],
        $task['is_recurring'],
        $task['recurrence_interval'],
        $task['recurrence_unit'],
        $taskId,
        $userId
    ]);

    // Check for an archive occurring during the update
    if ($stmt->rowCount() === 0) {
        $currentTask = findOwnedTask(
            $pdo,
            $taskId,
            $userId
        );

        if ($currentTask['is_archived']) {
            taskError(409, 'Task is archived.');
        }
    }

    echo json_encode([
        'message' => 'Maintenance task updated successfully.',
        'task_id' => $taskId
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to update maintenance task.'
    ]);
}