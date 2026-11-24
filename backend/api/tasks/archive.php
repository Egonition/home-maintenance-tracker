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
require_once __DIR__ . '/../../helpers/task_helpers.php';

$data = readTaskRequest();
$taskId = validateTaskId($data);

try {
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
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to archive maintenance task.'
    ]);
}