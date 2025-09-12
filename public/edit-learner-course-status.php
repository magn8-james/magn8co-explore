<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
include 'send-email.php';

$courseID = isset($_POST['courseID']) ? $_POST['courseID'] : 0;
$statusID = isset($_POST['statusID']) ? $_POST['statusID'] : 0;

$emailCheck = $scdb->get_row("SELECT * FROM emails WHERE statusID = '" . $statusID . "' AND statusType = 1;");
if ($emailCheck)
{
    $lid = $scdb->get_var("SELECT learnerID FROM learner_courses WHERE ID = '" . $courseID . "';");
    sendEmail($lid, null, $emailCheck->ID);
}

$updated = $scdb->query("UPDATE learner_courses SET lcStatus = '" . $statusID . "' WHERE ID = '" . $courseID . "';");

echo true;