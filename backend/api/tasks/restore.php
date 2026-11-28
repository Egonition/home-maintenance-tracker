<?php

// Restore an archived task without changing its completion status.

header('Content-Type: application/json');
header('Cache-Control: no-store');

require_once __DIR__ . '/../bootstrap.php';
require_once HMT_BACKEND_ROOT . '/helpers/request.php';

requireMethod('POST');
rejectCrossSiteRequest();

require_once HMT_BACKEND_ROOT . '/helpers/auth.php';

$userId = requireAuth();

require_once HMT_BACKEND_ROOT . '/config/database.php';
require_once HMT_BACKEND_ROOT . '/helpers/task_helpers.php';

$data = readTaskRequest();
$taskId = validateTaskId($data);

try {
    $pdo->beginTransaction();

    // Retrieve and lock the task belonging to the current user.
    $stmt = $pdo->prepare(
        'SELECT *
         FROM maintenance_tasks
         WHERE task_id = ?
         AND user_id = ?
         FOR UPDATE'
    );

    $stmt->execute([$taskId, $userId]);

    $task = $stmt->fetch();

    if (!$task) {
        $pdo->rollBack();

        taskError(404, 'Maintenance task not found.');
    }

    if (!$task['is_archived']) {
        $pdo->rollBack();

        taskError(409, 'Maintenance task is not archived.');
    }

    // Prevent restoring completed tasks without maintenance history.
    if ($task['status'] === 'completed') {
        $stmt = $pdo->prepare(
            'SELECT history_id
             FROM maintenance_history
             WHERE task_id = ?
             LIMIT 1'
        );

        $stmt->execute([$taskId]);

        if (!$stmt->fetch()) {
            $pdo->rollBack();

            taskError(
                409,
                'This completed task cannot be restored because its maintenance history has been deleted. You can permanently delete it instead.'
            );
        }
    }

    // Restore the archived task.
    $stmt = $pdo->prepare(
        'UPDATE maintenance_tasks
         SET is_archived = 0
         WHERE task_id = ?
         AND user_id = ?
         AND is_archived = 1'
    );

    $stmt->execute([$taskId, $userId]);

    $pdo->commit();

    echo json_encode([
        'message' => 'Maintenance task restored successfully.',
        'task_id' => $taskId
    ]);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to restore maintenance task.'
    ]);
}