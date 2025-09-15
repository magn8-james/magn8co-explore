<?php
include 'load.php';
include 'ia-assessment-functions.php';

$assessmentID = isset($_POST['assessmentID']) ? addslashes($_POST['assessmentID']) : 0;
$title = isset($_POST['title']) ? addslashes($_POST['title']) : "";
$description = isset($_POST['description']) ? addslashes($_POST['description']) : "";
$image = isset($_FILES['image']) ? $_FILES['image'] : "";

$updateFields = [];

if ($title !== "") $updateFields[] = "title = '" . $title . "'";
if ($description !== "") $updateFields[] = "description = '" . $description . "'";

$fileName = "";
$code = "";
if ($image !== "")
{
    $fileName = uploadFile($image, "/ia_banners/");
    $code = generateFilePointer($fileName);
    
    $updateFields[] = "bannerPath = '" . $fileName . "'";
}

$updateQuery = "";

foreach ($updateFields as $key => $field) 
{
    if ($key != 0) $updateQuery .= ", ";

    $updateQuery .= $field;
}

$updated = $scdb->query("UPDATE ia_assessments SET " . $updateQuery . " WHERE ID = '" . $assessmentID . "';");

$response = (object)
[
    "source" => "file-viewer.php?id=" . $code
];

echo json_encode($response);