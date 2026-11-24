<?php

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

    switch ($unit) {
        case 'days':
            return $date->modify("+{$interval} days");

        case 'weeks':
            return $date->modify("+{$interval} weeks");

        case 'months':
        case 'years':
            $originalDay = (int) $date->format('j');

            $firstDay = $date->setDate(
                (int) $date->format('Y'),
                (int) $date->format('n'),
                1
            );

            $nextDate = $firstDay->modify(
                "+{$interval} {$unit}"
            );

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

function calculateNextDueDate(
    string $dueDate,
    string $completedDate,
    int $interval,
    string $unit
): string {
    $date = new DateTimeImmutable($dueDate);
    $completed = new DateTimeImmutable($completedDate);

    $iterations = 0;

    do {
        $date = advanceDueDate(
            $date,
            $interval,
            $unit
        );

        $iterations++;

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