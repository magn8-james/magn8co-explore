<?php
include 'load.php';

$courseID = isset($_POST['courseID']) ? addslashes($_POST['courseID']) : 0;
$title = isset($_POST['title']) ? addslashes($_POST['title']) : "";

if ($title != "") $updated = $scdb->query("UPDATE ia_courses SET title = '" . $title . "' WHERE ID = '" . $courseID . "';");

echo json_encode(true);