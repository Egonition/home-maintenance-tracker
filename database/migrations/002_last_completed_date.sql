-- Store the last completion date independently of maintenance history.

ALTER TABLE maintenance_tasks
ADD COLUMN last_completed_date DATE DEFAULT NULL;

-- Populate the last completion date for existing tasks.
UPDATE maintenance_tasks t
INNER JOIN (
    SELECT task_id, MAX(completed_date) AS last_completed_date
    FROM maintenance_history
    GROUP BY task_id
) h ON t.task_id = h.task_id
SET t.last_completed_date = h.last_completed_date;