<?php

header('Content-Type: application/json');
header('Cache-Control: no-store');

require_once __DIR__ . '/../../helpers/request.php';

requireMethod('POST');
rejectCrossSiteRequest();

require_once __DIR__ . '/../../helpers/auth.php';

$userId = requireAuth();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/task_validation.php';

$data = readJsonRequest();

try {
    $task = validateTaskData($data, $pdo);

    $stmt = $pdo->prepare(
        'INSERT INTO maintenance_tasks (
            user_id,
            category_id,
            task_name,
            description,
            due_date,
            status,
            is_recurring,
            recurrence_interval,
            recurrence_unit,
            is_archived
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );

    $stmt->execute([
        $userId,
        $task['category_id'],
        $task['task_name'],
        $task['description'],
        $task['due_date'],
        'pending',
        $task['is_recurring'],
        $task['recurrence_interval'],
        $task['recurrence_unit'],
        0
    ]);

    http_response_code(201);

    echo json_encode([
        'message' => 'Maintenance task created successfully.',
        'task_id' => (int) $pdo->lastInsertId()
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to create maintenance task.'
    ]);
}