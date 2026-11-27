<?php

// Hide a task from the active list without deleting its history.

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
require_once HMT_BACKEND_ROOT . '/helpers/task_helpers.php';

$data = readTaskRequest();
$taskId = validateTaskId($data);

try {
    // Change only the archive flag for an owned task that is not already archived.
    $stmt = $pdo->prepare(
        'UPDATE maintenance_tasks
         SET is_archived = 1
         WHERE task_id = ?
         AND user_id = ?
         AND is_archived = 0'
    );

    $stmt->execute([
        $taskId,
        $userId
    ]);

    // Check ownership before reporting that the task is already archived.
    if ($stmt->rowCount() === 0) {
        findOwnedTask($pdo, $taskId, $userId);

        taskError(
            409,
            'Maintenance task is already archived.'
        );
    }

    echo json_encode([
        'message' => 'Maintenance task archived successfully.',
        'task_id' => $taskId
    ]);

} catch (PDOException $e) {
    // Log technical details on the server instead of exposing them to the frontend.
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to archive maintenance task.'
    ]);
}