<?php

require_once __DIR__ . '/request.php';

function taskError(int $status, string $message): void
{
    requestError($status, $message);
}

function readTaskRequest(): array
{
    return readJsonRequest();
}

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

    if (!$task) {
        taskError(404, 'Maintenance task not found.');
    }

    return $task;
}