<?php

header('Content-Type: application/json');
header('Cache-Control: no-store');

require_once __DIR__ . '/../../helpers/request.php';

requireMethod('POST');
rejectCrossSiteRequest();

require_once __DIR__ . '/../../helpers/auth.php';

$userId = requireAuth();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/task_helpers.php';
require_once __DIR__ . '/../../helpers/recurrence.php';

$data = readTaskRequest();
$taskId = validateTaskId($data);

// Validate completion date
$completedDate = $data['completed_date'] ?? '';

if (
    !is_string($completedDate) ||
    !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $completedDate)
) {
    taskError(400, 'Please enter a valid completion date.');
}

[$year, $month, $day] = array_map(
    'intval',
    explode('-', $completedDate)
);

if (
    $year < 1000 ||
    !checkdate($month, $day, $year)
) {
    taskError(400, 'Please enter a valid completion date.');
}

// Use the application's Central Time calendar policy.
$latestDate = (new DateTimeImmutable('today', new DateTimeZone('America/Chicago')))->format('Y-m-d');
if ($completedDate > $latestDate) {
    taskError(400, 'Completion date cannot be in the future.');
}

// Validate maintenance cost
$cost = $data['cost'] ?? 0;

if (
    (!is_string($cost) &&
     !is_int($cost) &&
     !is_float($cost)) ||
    !preg_match('/^\d{1,8}(\.\d{1,2})?$/D', (string) $cost)
) {
    taskError(400, 'Please enter a valid maintenance cost.');
}

$cost = number_format((float) $cost, 2, '.', '');

// Validate completion notes
$notes = $data['notes'] ?? '';

if (!is_string($notes)) {
    taskError(400, 'Invalid completion notes.');
}

$notes = trim($notes);

if (strlen($notes) > 65535) {
    taskError(400, 'Completion notes are too long.');
}

try {
    // Begin database transaction
    $pdo->beginTransaction();

    // Retrieve and lock the task
    $stmt = $pdo->prepare(
        'SELECT *
         FROM maintenance_tasks
         WHERE task_id = ?
         AND user_id = ?
         FOR UPDATE'
    );

    $stmt->execute([
        $taskId,
        $userId
    ]);

    $task = $stmt->fetch();

    if (!$task) {
        $pdo->rollBack();

        taskError(404, 'Maintenance task not found.');
    }

    if ($task['is_archived']) {
        $pdo->rollBack();

        taskError(
            409,
            'Archived tasks cannot be completed.'
        );
    }

    if ($task['status'] !== 'pending') {
        $pdo->rollBack();

        taskError(
            409,
            'Maintenance task is already completed.'
        );
    }

    // Reject a repeated or earlier completion
    // for a recurring task
    if ($task['is_recurring']) {
        $stmt = $pdo->prepare(
            'SELECT MAX(completed_date)
             FROM maintenance_history
             WHERE task_id = ?'
        );

        $stmt->execute([$taskId]);

        $lastCompletedDate = $stmt->fetchColumn();

        if (
            $lastCompletedDate &&
            $completedDate <= $lastCompletedDate
        ) {
            $pdo->rollBack();

            taskError(
                409,
                'Completion date must be after the previous completion.'
            );
        }
    }

    // Record maintenance history
    $stmt = $pdo->prepare(
        'INSERT INTO maintenance_history (
            task_id,
            completed_date,
            cost,
            notes
        ) VALUES (?, ?, ?, ?)'
    );

    $stmt->execute([
        $taskId,
        $completedDate,
        $cost,
        $notes
    ]);

    $historyId = (int) $pdo->lastInsertId();

    $nextDueDate = null;
    $status = 'completed';

    if ($task['is_recurring']) {
        // Calculate the next scheduled due date
        $nextDueDate = calculateNextDueDate(
            $task['due_date'],
            $completedDate,
            (int) $task['recurrence_interval'],
            $task['recurrence_unit']
        );

        // Keep recurring tasks pending
        $stmt = $pdo->prepare(
            'UPDATE maintenance_tasks
             SET due_date = ?,
                 status = ?
             WHERE task_id = ?
             AND user_id = ?'
        );

        $stmt->execute([
            $nextDueDate,
            'pending',
            $taskId,
            $userId
        ]);

        $status = 'pending';

    } else {
        // Mark non-recurring tasks as completed
        $stmt = $pdo->prepare(
            'UPDATE maintenance_tasks
             SET status = ?
             WHERE task_id = ?
             AND user_id = ?'
        );

        $stmt->execute([
            'completed',
            $taskId,
            $userId
        ]);
    }

    // Save all database changes
    $pdo->commit();

    echo json_encode([
        'message' => 'Maintenance task completed successfully.',
        'task_id' => $taskId,
        'history_id' => $historyId,
        'status' => $status,
        'next_due_date' => $nextDueDate
    ]);

} catch (InvalidArgumentException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    taskError(400, $e->getMessage());

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    taskError(
        500,
        'Unable to complete maintenance task.'
    );
}