<?php

function taskError(int $status, string $message): void
{
    http_response_code($status);

    echo json_encode([
        'error' => $message
    ]);

    exit;
}

function readTaskRequest(): array
{
    $contentType = strtolower(trim(
        explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]
    ));

    if ($contentType !== 'application/json') {
        taskError(
            415,
            'Content type must be application/json.'
        );
    }

    $data = json_decode(
        file_get_contents('php://input'),
        true
    );

    if (!is_array($data)) {
        taskError(400, 'Invalid request data.');
    }

    return $data;
}

function validateTaskId(array $data): int
{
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