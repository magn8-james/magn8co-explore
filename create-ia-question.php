<?php
include 'load.php';
include 'ia-assessment-functions.php';

$courseID = isset($_POST['courseID']) ? addslashes($_POST['courseID']) : 0;
$questionID = isset($_POST['questionID']) ? addslashes($_POST['questionID']) : 0;
$position = isset($_POST['position']) ? addslashes($_POST['position']) + 1 : 1;

if ($questionID == 0)
{
    $updated = $scdb->query("UPDATE ia_questions SET ordering = ordering + 1 WHERE courseID = '" . $courseID . "' AND ordering >= '" . $position . "';");

    $inserted = $scdb->insert("ia_questions",
    [
        "courseID" => $courseID,
        "ordering" => $position
    ]);

    $newID = $scdb->getInsert_Id();
    $question = $scdb->get_row("SELECT * FROM ia_questions WHERE ID = '" . $newID . "';");

    $types = $scdb->get_results("SELECT * FROM ia_question_types ORDER BY name ASC;");

    $questionHTML = getQuestion($question);
    $questionHTML .= getQuestionDivider();
}
else
{
    $question = $scdb->get_row("SELECT * FROM ia_questions WHERE ID = '" . $questionID . "';");
    $questionCount = $scdb->get_var("SELECT COUNT(*) FROM ia_questions WHERE courseID = '" . $courseID . "';");

    $inserted = $scdb->insert("ia_questions",
    [
        "courseID" => $courseID,
        "title" => $question->title,
        "typeID" => $question->typeID,
        "required" => $question->required,
        "level" => $question->level,
        "points" => $question->points,
        "scoring" => $question->scoring,
        "optionCount" => $question->optionCount,
        "optionOrder" => $question->optionOrder,
        "ordering" => $questionCount,
        "createdAt" => time(),
        "createdBy" => $auid
    ]);
    
    $newID = $scdb->getInsert_Id();
    $question = $scdb->get_row("SELECT * FROM ia_questions WHERE ID = '" . $newID . "';");

    $options = $scdb->get_results("SELECT * FROM ia_question_options WHERE questionID = '" . $questionID . "' AND active = 1;");

    foreach ($options as $key => $option) 
    {
        $inserted = $scdb->insert("ia_question_options",
        [
            "questionID" => $newID,
            "title" => $option->title,
            "pairTitle" => $option->pairTitle,
            "correct" => $option->correct,
            "correctOrdering" => $option->correctOrdering,
            "ordering" => $option->ordering,
            "createdAt" => time(),
            "createdBy" => $auid
        ]);
    }

    $questionHTML = getQuestion($question);
    $questionHTML .= getQuestionDivider();
}

$response = (object)
[
    "question" => $questionHTML
];

echo json_encode($response);