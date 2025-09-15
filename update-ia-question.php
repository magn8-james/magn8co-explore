<?php
include 'load.php';
include 'ia-assessment-functions.php';

$questionID = isset($_POST['questionID']) ? addslashes($_POST['questionID']) : 0;
$typeID = isset($_POST['typeID']) ? addslashes($_POST['typeID']) : 0;
$categoryID = isset($_POST['categoryID']) ? addslashes($_POST['categoryID']) : 0;
$required = isset($_POST['required']) ? $_POST['required'] : "None";
$title = isset($_POST['title']) ? addslashes($_POST['title']) : "Empty";
$points = isset($_POST['points']) ? addslashes($_POST['points']) : 0;
$optionOrder = isset($_POST['optionOrder']) ? addslashes($_POST['optionOrder']) : 0;
$optionCount = isset($_POST['optionOrder']) ? addslashes($_POST['optionOrder']) : 0;
$scoring = isset($_POST['scoring']) ? addslashes($_POST['scoring']) : 0;
$image = isset($_FILES['image']) ? $_FILES['image'] : "Empty";

if ($required !== "None") $required = $required == "true" ? 1 : 0;

$updateFields = [];

if ($typeID != 0) $updateFields[] = "typeID = '" . $typeID . "'";
if ($categoryID != 0) $updateFields[] = "categoryID = '" . $categoryID . "'";
if ($required !== "None") $updateFields[] = "required = '" . $required . "'";
if ($title !== "Empty") $updateFields[] = "title = '" . $title . "'";
if ($points !== 0) $updateFields[] = "points = '" . $points . "'";
if ($optionOrder !== 0) $updateFields[] = "optionOrder = '" . $optionOrder . "'";
if ($optionCount !== 0) $updateFields[] = "optionCount = '" . $optionCount . "'";
if ($scoring !== 0) $updateFields[] = "scoring = '" . $scoring . "'";

if ($image !== "Empty")
{
    $fileName = uploadFile($image, "/ia_banners/");
    $updateFields[] = "image = '" . $fileName . "'";
}

$updateQuery = "";

foreach ($updateFields as $key => $field) 
{
    if ($key != 0) $updateQuery .= ", ";

    $updateQuery .= $field;
}

$updated = $scdb->query("UPDATE ia_questions SET " . $updateQuery . " WHERE ID = '" . $questionID . "';");

$question = $scdb->get_row("SELECT * FROM ia_questions WHERE ID = '" . $questionID . "';");
$questionHTML = getQuestion($question);

$response = (object)
[
    "question" => $questionHTML
];

echo json_encode($response);