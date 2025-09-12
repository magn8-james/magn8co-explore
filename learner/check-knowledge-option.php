<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include('load-learner.php');

$optionID = isset($_POST['optionID']) ? $_POST['optionID'] : 0;
$learnerID = isset($_POST['learnerID']) ? $_POST['learnerID'] : 0;

$option = $scdb->get_row("SELECT * FROM eps_knowledge_options WHERE ID = '" . $optionID . "';");
$question = $scdb->get_row("SELECT * FROM eps_knowledge_questions WHERE ID = '" . $option->questionID . "';");

$existing = $scdb->get_var("SELECT COUNT(*) FROM learner_eps_knowledge_answers WHERE learnerID = '" . $learnerID . "' AND questionID = '" . $question->ID . "';");

if ($existing == 0)
{
    $inserted = $scdb->insert("learner_eps_knowledge_answers",
    [
        "learnerID" => $learnerID,
        "questionID" => $question->ID,
        "optionID" => $optionID
    ]);
}

$totalQuestions = $scdb->get_var("SELECT COUNT(*) FROM eps_knowledge_questions WHERE checkID = '" . $question->checkID . "' AND active = '1';");
$answeredQuestions = $scdb->get_var("SELECT COUNT(*) FROM eps_knowledge_questions q LEFT JOIN learner_eps_knowledge_answers a ON a.questionID = q.ID WHERE q.checkID = '" . $question->checkID . "' AND q.active = '1' AND a.learnerID = '" . $learnerID . "' AND a.ID IS NOT NULL;");

$correct = $option->correct == 1;
$final = $totalQuestions == $answeredQuestions;

$data = (object)
[
    "correct" => $correct,
    "final" => $final
];

echo json_encode($data);