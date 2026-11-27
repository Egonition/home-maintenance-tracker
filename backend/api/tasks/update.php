<?php

// Update an existing task owned by the logged-in user.

// Return JSON to the frontend and prevent caching of the response.
header('Content-Type: application/json');
header('Cache-Control: no-store');

// Locate the shared backend files for this installation.
require_once __DIR__ . '/../bootstrap.php';
require_once HMT_BACKEND_ROOT . '/helpers/request.php';

requireMethod('POST');
rejectCrossSiteRequest();

require_once HMT_BACKEND_ROOT . '/helpers/auth.php';

// Use the logged-in user ID from the session. POST requests also require a security token.
$userId = requireAuth();

require_once HMT_BACKEND_ROOT . '/config/database.php';
require_once HMT_BACKEND_ROOT . '/helpers/task_validation.php';
require_once HMT_BACKEND_ROOT . '/helpers/task_helpers.php';

$data = readTaskRequest();
$taskId = validateTaskId($data);

try {
    // Verify task ownership
    $existingTask = findOwnedTask(
        $pdo,
        $taskId,
        $userId
    );

    // Require archived tasks to be restored before editing.
    if ($existingTask['is_archived']) {
        taskError(
            409,
            'Archived tasks must be restored before editing.'
        );
    }

    // Validate updated task information
    $task = validateTaskData($data, $pdo);

    // Update editable fields only, and prevent changes if the task has been archived.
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
    // A zero row count can also mean the submitted values were unchanged. Check the current archive status.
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
    // Log technical details on the server instead of exposing them to the frontend.
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to update maintenance task.'
    ]);
}