<?php
include 'load.php';
include 'ia-assessment-functions.php';

$optionID = isset($_POST['optionID']) ? addslashes($_POST['optionID']) : 0;
$title = isset($_POST['title']) ? addslashes($_POST['title']) : 0;
$pairTitle = isset($_POST['pairTitle']) ? addslashes($_POST['pairTitle']) : 0;
$correctOrder = isset($_POST['correctOrder']) ? $_POST['correctOrder'] : 0;
$correct = isset($_POST['correct']) ? addslashes($_POST['correct']) : 0;

$updateFields = [];

if ($title) $updateFields[] = "title = '" . $title . "'";
if ($pairTitle) $updateFields[] = "pairTitle = '" . $pairTitle . "'";
if ($correctOrder != 0) $updateFields[] = "correctOrdering = '" . $correctOrder . "'";
if ($correct != 0) $updateFields[] = "correct = '" . $correct . "'";

$updateQuery = "";

foreach ($updateFields as $key => $field) 
{
    if ($key != 0) $updateQuery .= ", ";

    $updateQuery .= $field;
}

$updated = $scdb->query("UPDATE ia_question_options SET " . $updateQuery . " WHERE ID = '" . $optionID . "';");

echo true;