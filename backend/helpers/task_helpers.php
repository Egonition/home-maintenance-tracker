<?php

// Provide shared request, ID validation and ownership checks for maintenance tasks.

require_once __DIR__ . '/request.php';

// Use the shared API error format for task-related failures.
function taskError(int $status, string $message): void
{
    requestError($status, $message);
}

// Read task information using the shared JSON request helper.
function readTaskRequest(): array
{
    return readJsonRequest();
}

// Require a whole-number task ID within the supported database range.
function validateTaskId(array $data): int
{
    if (!is_int($data['task_id'] ?? null)) {
        taskError(400, 'Invalid task ID.');
    }

    $taskId = filter_var(
        $data['task_id'] ?? null,
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 1,
                'max_range' => 2147483647
            ]
        ]
    );

    if ($taskId === false) {
        taskError(400, 'Invalid task ID.');
    }

    return $taskId;
}

// Find a task only if it belongs to the logged-in user.
function findOwnedTask(
    PDO $pdo,
    int $taskId,
    int $userId
): array {
    $stmt = $pdo->prepare(
        'SELECT *
         FROM maintenance_tasks
         WHERE task_id = ?
         AND user_id = ?'
    );

    $stmt->execute([$taskId, $userId]);

    $task = $stmt->fetch();

    // Return the same not-found error for missing tasks and tasks owned by someone else.
    if (!$task) {
        taskError(404, 'Maintenance task not found.');
    }

    return $task;
}