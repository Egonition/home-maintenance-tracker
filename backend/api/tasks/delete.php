<?php

// Permanently delete a maintenance task and its associated history.

// Return JSON to the frontend and prevent caching of the response.
header('Content-Type: application/json');
header('Cache-Control: no-store');

// Locate the shared backend files for this installation.
require_once __DIR__ . '/../bootstrap.php';
require_once HMT_BACKEND_ROOT . '/helpers/request.php';

requireMethod('POST');
rejectCrossSiteRequest();

require_once HMT_BACKEND_ROOT . '/helpers/auth.php';

// Use the logged-in user ID from the session.
$userId = requireAuth();

require_once HMT_BACKEND_ROOT . '/config/database.php';
require_once HMT_BACKEND_ROOT . '/helpers/task_helpers.php';

$data = readTaskRequest();
$taskId = validateTaskId($data);

try {
    // Keep both deletions inside a single transaction.
    $pdo->beginTransaction();

    // Verify ownership and lock the task before deleting its history.
    $stmt = $pdo->prepare(
        'SELECT task_id
         FROM maintenance_tasks
         WHERE task_id = ?
         AND user_id = ?
         FOR UPDATE'
    );

    $stmt->execute([
        $taskId,
        $userId
    ]);

    if (!$stmt->fetch()) {
        $pdo->rollBack();

        taskError(
            404,
            'Maintenance task not found.'
        );

        exit;
    }

    // Delete all maintenance history associated with the task.
    $stmt = $pdo->prepare(
        'DELETE FROM maintenance_history
         WHERE task_id = ?'
    );

    $stmt->execute([$taskId]);

    // Permanently delete the owned maintenance task.
    $stmt = $pdo->prepare(
        'DELETE FROM maintenance_tasks
         WHERE task_id = ?
         AND user_id = ?'
    );

    $stmt->execute([
        $taskId,
        $userId
    ]);

    // Save both deletions together.
    $pdo->commit();

    echo json_encode([
        'message' => 'Maintenance task deleted successfully.',
        'task_id' => $taskId
    ]);

} catch (PDOException $e) {
    // Undo any changes if the deletion fails.
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Log technical details instead of exposing them to the frontend.
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to delete maintenance task.'
    ]);
}