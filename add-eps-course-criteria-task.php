<?php
include 'load.php';

$criteriaID = isset($_POST['criteriaID']) ? $_POST['criteriaID'] : 0;

$inserted = $scdb->insert("eps_course_criteria_tasks",
[
    "criteriaID" => $criteriaID,
    "taskID" => 0
]);

echo $scdb->getInsert_Id();