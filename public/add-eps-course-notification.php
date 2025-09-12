<?php
include 'load.php';

$courseID = isset($_POST['courseID']) ? $_POST['courseID'] : 0;

$inserted = $scdb->insert("eps_course_notifications",
[
    "courseID" => $courseID,
    "days" => 7
]);

echo $scdb->getInsert_Id();