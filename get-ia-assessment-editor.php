<?php
include 'load.php';
include 'ia-assessment-functions.php';

$courseID = isset($_POST['courseID']) ? addslashes($_POST['courseID']) : 0;

$course = $scdb->get_row("SELECT * FROM ia_courses WHERE ID = '" . $courseID . "';");

$questionsHTML = "";
$questions = $scdb->get_results("SELECT * FROM ia_questions WHERE courseID = '" . $courseID . "' AND active = 1 ORDER BY ordering ASC;");

foreach ($questions as $key => $question)
{
    $questionsHTML .= getQuestion($question);
    $questionsHTML .= getQuestionDivider();
}

if (!is_array($questions)) $questionsHTML .= getQuestionDivider();

$response = (object)
[
    "title" => $course->title,
    "questions" => $questionsHTML
];

echo json_encode($response);