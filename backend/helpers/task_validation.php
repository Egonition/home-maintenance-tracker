<?php

function validationError(string $message): void
{
    http_response_code(400);

    echo json_encode([
        'error' => $message
    ]);

    exit;
}

function validateTaskData($data, PDO $pdo): array
{
    if (!is_array($data)) {
        validationError('Invalid request data.');
    }

    // Validate task name
    if (!isset($data['task_name']) ||
        !is_string($data['task_name'])) {
        validationError('Task name is required.');
    }

    $taskName = trim($data['task_name']);

    if ($taskName === '') {
        validationError('Task name is required.');
    }

    if (mb_strlen($taskName) > 150) {
        validationError(
            'Task name cannot exceed 150 characters.'
        );
    }

    // Validate category
    if (!is_int($data['category_id'] ?? null)) {
        validationError('Please select a valid category.');
    }

    $categoryId = filter_var(
        $data['category_id'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 2147483647]]
    );

    if ($categoryId === false) {
        validationError('Please select a valid category.');
    }

    $stmt = $pdo->prepare(
        'SELECT category_id
         FROM categories
         WHERE category_id = ?'
    );

    $stmt->execute([$categoryId]);

    if (!$stmt->fetch()) {
        validationError('Selected category does not exist.');
    }

    // Validate due date
    $dueDate = $data['due_date'] ?? '';

    if (!is_string($dueDate) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $dueDate)) {
        validationError('Please enter a valid due date.');
    }

    [$year, $month, $day] = array_map(
        'intval',
        explode('-', $dueDate)
    );

    if ($year < 1000 || !checkdate($month, $day, $year)) {
        validationError('Please enter a valid due date.');
    }

    // Validate description
    $description = $data['description'] ?? '';

    if (!is_string($description)) {
        validationError('Invalid description.');
    }

    $description = trim($description);

    if (strlen($description) > 65535) {
        validationError('Description is too long.');
    }

    // Validate recurring task settings
    $isRecurring = $data['is_recurring'] ?? false;

    if (!is_bool($isRecurring)) {
        validationError('Invalid recurring task setting.');
    }

    $recurrenceInterval = null;
    $recurrenceUnit = null;

    if ($isRecurring) {
        if (!is_int($data['recurrence_interval'] ?? null)) {
            validationError('Invalid recurrence interval.');
        }

        $recurrenceInterval = filter_var(
            $data['recurrence_interval'] ?? null,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 10000
                ]
            ]
        );

        if ($recurrenceInterval === false) {
            validationError('Invalid recurrence interval.');
        }

        $recurrenceUnit = $data['recurrence_unit'] ?? '';

        $allowedUnits = [
            'days',
            'weeks',
            'months',
            'years'
        ];

        if (!in_array(
            $recurrenceUnit,
            $allowedUnits,
            true
        )) {
            validationError('Invalid recurrence unit.');
        }
    }

    return [
        'task_name' => $taskName,
        'category_id' => $categoryId,
        'description' => $description,
        'due_date' => $dueDate,
        'is_recurring' => $isRecurring ? 1 : 0,
        'recurrence_interval' => $recurrenceInterval,
        'recurrence_unit' => $recurrenceUnit
    ];
}