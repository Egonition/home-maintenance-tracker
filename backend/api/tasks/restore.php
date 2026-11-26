<?php

// Restore an archived task without changing its completion status.

// Return JSON to the frontend and prevent caching of the response.
header('Content-Type: application/json');
header('Cache-Control: no-store');

require_once __DIR__ . '/../../helpers/request.php';

requireMethod('POST');
rejectCrossSiteRequest();

require_once __DIR__ . '/../../helpers/auth.php';

// Use the logged-in user ID from the session. POST requests also require a security token.
$userId = requireAuth();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/task_helpers.php';

$data = readTaskRequest();
$taskId = validateTaskId($data);

try {
    // Clear the archive flag only for an archived task owned by this user.
    $stmt = $pdo->prepare(
        'UPDATE maintenance_tasks
         SET is_archived = 0
         WHERE task_id = ?
         AND user_id = ?
         AND is_archived = 1'
    );

    $stmt->execute([
        $taskId,
        $userId
    ]);

    // Check ownership before reporting that the task is not archived.
    if ($stmt->rowCount() === 0) {
        findOwnedTask($pdo, $taskId, $userId);

        taskError(
            409,
            'Maintenance task is not archived.'
        );
    }

    echo json_encode([
        'message' => 'Maintenance task restored successfully.',
        'task_id' => $taskId
    ]);

} catch (PDOException $e) {
    // Log technical details on the server instead of exposing them to the frontend.
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to restore maintenance task.'
    ]);
}