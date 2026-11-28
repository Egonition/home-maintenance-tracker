<?php

// Clear maintenance history and clean up unused completed tasks.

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

// Require explicit confirmation before clearing history.
if (($data['confirm'] ?? false) !== true) {
    taskError(400, 'Confirmation is required to clear maintenance history.');
    exit;
}

try {
    $pdo->beginTransaction();

    // Lock the user's tasks while clearing history.
    $stmt = $pdo->prepare(
        'SELECT task_id
         FROM maintenance_tasks
         WHERE user_id = ?
         ORDER BY task_id
         FOR UPDATE'
    );

    $stmt->execute([$userId]);
    $stmt->fetchAll();

    // Delete all maintenance history belonging to the current user.
    $stmt = $pdo->prepare(
        'DELETE h
         FROM maintenance_history h
         INNER JOIN maintenance_tasks t
             ON h.task_id = t.task_id
         WHERE t.user_id = ?'
    );

    $stmt->execute([$userId]);

    $deletedHistoryCount = $stmt->rowCount();

    // Remove completed non-recurring tasks without remaining history.
    $stmt = $pdo->prepare(
        "DELETE FROM maintenance_tasks
         WHERE user_id = ?
         AND status = 'completed'
         AND is_recurring = 0
         AND is_archived = 0
         AND NOT EXISTS (
             SELECT 1
             FROM maintenance_history
             WHERE maintenance_history.task_id = maintenance_tasks.task_id
         )"
    );

    $stmt->execute([$userId]);

    $deletedTaskCount = $stmt->rowCount();

    $pdo->commit();

    echo json_encode([
        'message' => 'Maintenance history cleared successfully.',
        'deleted_count' => $deletedHistoryCount,
        'deleted_task_count' => $deletedTaskCount
    ]);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to clear maintenance history.'
    ]);
}