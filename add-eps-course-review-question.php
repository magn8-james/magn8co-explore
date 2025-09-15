<?php
include 'load.php';

$courseID = isset($_POST['courseID']) ? $_POST['courseID'] : 0;
$review = isset($_POST['review']) ? $_POST['review'] : 0;

$inserted = $scdb->insert("course_review_questions",
[
    "courseID" => $courseID,
    "review" => $review,
    "inputType" => "Free Text",
    "title" => ""
]);

echo $scdb->getInsert_Id();