<?php
include 'load.php';

$questionID = isset($_POST['ID']) ? $_POST['ID'] : 0;

$inserted = $scdb->insert("eps_course_review_options",
[
    "questionID" => $questionID,
    "name" => ""
]);

echo $scdb->getInsert_Id();