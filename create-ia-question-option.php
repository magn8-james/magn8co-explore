<?php
include 'load.php';
include 'ia-assessment-functions.php';

$questionID = isset($_POST['questionID']) ? addslashes($_POST['questionID']) : 0;

$ordering = $scdb->get_var("SELECT COUNT(*) FROM ia_question_options WHERE questionID = '" . $question->ID . "';");

$inserted = $scdb->insert("ia_question_options",
[
    "questionID" => $questionID,
    "ordering" => $ordering,
    "createdAt" => time(),
    "createdBy" => $auid
]);

$question = $scdb->get_row("SELECT * FROM ia_questions WHERE ID = '" . $questionID . "';");
$questionHTML = getQuestion($question);

$response = (object)
[
    "question" => $questionHTML
];

echo json_encode($response);