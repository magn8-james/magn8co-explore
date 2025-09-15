<?php
include 'load.php';

$questionID = isset($_POST['questionID']) ? addslashes($_POST['questionID']) : 0;
$direction = isset($_POST['direction']) ? addslashes($_POST['direction']) : "";

$question = $scdb->get_row("SELECT * FROM ia_questions WHERE ID = '" . $questionID . "';");

if ($direction == "up")
{
    $updated = $scdb->query("UPDATE ia_questions SET ordering = '" . $question->ordering . "' WHERE courseID = '" . $question->courseID . "' AND ordering = '" . ($question->ordering - 1) . "';");
    $updated = $scdb->query("UPDATE ia_questions SET ordering = '" . ($question->ordering - 1) . "' WHERE ID = '" . $questionID . "';");
}
else if ($direction == "down")
{
    $updated = $scdb->query("UPDATE ia_questions SET ordering = '" . $question->ordering . "' WHERE courseID = '" . $question->courseID . "' AND ordering = '" . ($question->ordering + 1) . "';");
    $updated = $scdb->query("UPDATE ia_questions SET ordering = '" . ($question->ordering + 1) . "' WHERE ID = '" . $questionID . "';");
}

echo true;