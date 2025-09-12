<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load-learner.php'; 

$questionID = isset($_POST['questionID']) ? $_POST['questionID'] : 0;
$learnerID = isset($_POST['learnerID']) ? $_POST['learnerID'] : 0;
$text = isset($_POST['text']) ? $_POST['text'] : "";

$inserted = $scdb->insert("learner_eps_knowledge_answers",
[
    "questionID" => $questionID,
    "learnerID" => $learnerID,
    "typedAnswer" => $text
]);

echo true;