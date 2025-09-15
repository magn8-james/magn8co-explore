<?php
include 'load.php';

$assessmentID = isset($_POST['assessmentID']) ? addslashes($_POST['assessmentID']) : 0;
$title = isset($_POST['title']) ? addslashes($_POST['title']) : "";

$ordering = $scdb->get_var("SELECT MAX(ordering) FROM ia_courses WHERE assessmentID = '" . $assessmentID . "';");
$ordering = $ordering ? $ordering + 1 : 0;

$inserted = $scdb->insert("ia_courses",
[
    "assessmentID" => $assessmentID,
    "title" => $title,
    "ordering" => $ordering
]);

$newID = $scdb->getInsert_Id();

$response = (object)
[
    "ID" => $newID,
    "title" => $title
];

echo json_encode($response);