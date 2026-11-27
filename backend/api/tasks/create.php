<?php

// Create a maintenance task for the logged-in user.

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

$data = readJsonRequest();

try {
    // Check the submitted task details before saving.
    $task = validateTaskData($data, $pdo);

    // Save the task under the session user ID, not an ID supplied by the frontend.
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

    // New tasks start as pending and are not archived.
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

    // Return the ID of the newly created task.
    http_response_code(201);

    echo json_encode([
        'message' => 'Maintenance task created successfully.',
        'task_id' => (int) $pdo->lastInsertId()
    ]);

} catch (PDOException $e) {
    // Log technical details on the server instead of exposing them to the frontend.
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to create maintenance task.'
    ]);
}