<?php
include 'load.php';

$submissionID = isset($_POST['submissionID']) ? addslashes($_POST['submissionID']) : 0;
$feedbackText = isset($_POST['feedbackText']) ? addslashes($_POST['feedbackText']) : "";
$mark = isset($_POST['mark']) ? addslashes($_POST['mark']) : "";

$updated = $scdb->query("UPDATE learner_eps_submissions SET feedback = '" . $feedbackText . "', status = '" . $mark . "' WHERE ID = '" . $submissionID . "';");

if (isset($_FILES['feedbackFile']) && $_FILES['feedbackFile']['error'] === UPLOAD_ERR_OK) 
{
    $filename = basename($_FILES['feedbackFile']['name']);
    if (move_uploaded_file($_FILES['feedbackFile']['tmp_name'], "uploaded_docs/" . $filename))
    {
        $updated = $scdb->query("UPDATE learner_eps_submissions SET feedbackFilepath = 'uploaded_docs/" . $filename . "' WHERE ID = '" . $submissionID . "';");
        echo $submissionID;
    }
}