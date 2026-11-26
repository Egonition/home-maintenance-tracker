<?php

// Calculate the next scheduled date for a repeating maintenance task.

// Move a scheduled date forward by one recurrence interval.
function advanceDueDate(
    DateTimeImmutable $date,
    int $interval,
    string $unit
): DateTimeImmutable {
    if ($interval < 1 || $interval > 10000) {
        throw new InvalidArgumentException(
            'Invalid recurrence interval.'
        );
    }

    // Choose the date calculation based on the selected unit.
    switch ($unit) {
        case 'days':
            return $date->modify("+{$interval} days");

        case 'weeks':
            return $date->modify("+{$interval} weeks");

        case 'months':
        case 'years':
            // Remember the day of the month before moving to the target month or year.
            $originalDay = (int) $date->format('j');

            // Start on the first day to avoid accidentally skipping a short month.
            $firstDay = $date->setDate(
                (int) $date->format('Y'),
                (int) $date->format('n'),
                1
            );

            $nextDate = $firstDay->modify(
                "+{$interval} {$unit}"
            );

            // Use the last valid day if the original day does not exist in the target month.
            $lastDay = (int) $nextDate->format('t');

            return $nextDate->setDate(
                (int) $nextDate->format('Y'),
                (int) $nextDate->format('n'),
                min($originalDay, $lastDay)
            );

        default:
            throw new InvalidArgumentException(
                'Invalid recurrence unit.'
            );
    }
}

// Find the first scheduled date after the completion date.
function calculateNextDueDate(
    string $dueDate,
    string $completedDate,
    int $interval,
    string $unit
): string {
    $date = new DateTimeImmutable($dueDate);
    $completed = new DateTimeImmutable($completedDate);

    $iterations = 0;

    // Advance from the existing schedule, skipping dates that have already passed.
    do {
        $date = advanceDueDate(
            $date,
            $interval,
            $unit
        );

        $iterations++;

        // Stop if the calculation takes too many steps or exceeds the supported year.
        if (
            $iterations > 100000 ||
            (int) $date->format('Y') > 9999
        ) {
            throw new InvalidArgumentException(
                'Next due date is outside the supported range.'
            );
        }

    } while ($date <= $completed);

    return $date->format('Y-m-d');
}