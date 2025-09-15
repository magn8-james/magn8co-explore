<?php
include 'load.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['taskID'])) {
    $taskID = $_POST['taskID'];

    $task = $scdb->get_row("
        SELECT
            IF((ut.time IS NOT NULL) AND (ut.time != 0), DATE_FORMAT(ut.time, '%d/%m/%Y \at\ %H:%i'), 'Not Set') AS `actionBy`
            , IF((ut.title IS NOT NULL) AND (ut.title != ''), ut.title, 'Not Set') AS `title`
            , IF((ut.notes IS NOT NULL) AND (ut.notes != ''), ut.notes, 'Not Set') AS `notes`
            , IF((ut.learnerID IS NOT NULL) AND (ut.learnerID != 0), CONCAT(l.firstName, ' ', l.lastName), 'No Learner Attached') AS `learner`
        FROM user_tasks AS ut
        LEFT JOIN leads AS l ON ut.learnerID = l.ID
        WHERE ut.ID = '" . $taskID . "';");

    if ($task)
    {
        echo json_encode($task);
    }
    else
    {
        echo json_encode(['error' => 'Task not found']);
    }
}