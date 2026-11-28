<?php

// Delete a maintenance history record and clean up unused completed tasks.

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

// Validate the maintenance history ID.
$historyId = filter_var(
    $data['history_id'] ?? null,
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 1,
            'max_range' => 2147483647
        ]
    ]
);

if ($historyId === false) {
    taskError(400, 'Invalid maintenance history ID.');
    exit;
}

try {
    $pdo->beginTransaction();

    // Find and lock the associated task belonging to the current user.
    $stmt = $pdo->prepare(
        'SELECT t.task_id
         FROM maintenance_tasks t
         WHERE t.user_id = ?
         AND t.task_id = (
             SELECT h.task_id
             FROM maintenance_history h
             WHERE h.history_id = ?
         )
         FOR UPDATE'
    );

    $stmt->execute([$userId, $historyId]);

    $task = $stmt->fetch();

    if (!$task) {
        $pdo->rollBack();

        taskError(404, 'Maintenance history record not found.');
        exit;
    }

    $taskId = $task['task_id'];

    // Delete the selected history record.
    $stmt = $pdo->prepare(
        'DELETE FROM maintenance_history
         WHERE history_id = ?
         AND task_id = ?'
    );

    $stmt->execute([$historyId, $taskId]);

    if ($stmt->rowCount() === 0) {
        $pdo->rollBack();

        taskError(404, 'Maintenance history record not found.');
        exit;
    }

    // Remove completed non-recurring tasks without remaining history.
    $stmt = $pdo->prepare(
        "DELETE FROM maintenance_tasks
         WHERE task_id = ?
         AND user_id = ?
         AND status = 'completed'
         AND is_recurring = 0
         AND is_archived = 0
         AND NOT EXISTS (
             SELECT 1
             FROM maintenance_history
             WHERE maintenance_history.task_id = maintenance_tasks.task_id
         )"
    );

    $stmt->execute([$taskId, $userId]);

    $taskDeleted = $stmt->rowCount() > 0;

    $pdo->commit();

    echo json_encode([
        'message' => 'Maintenance history record deleted successfully.',
        'history_id' => $historyId,
        'task_deleted' => $taskDeleted
    ]);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to delete maintenance history record.'
    ]);
}