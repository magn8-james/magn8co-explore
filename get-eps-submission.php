<?php
include 'load_api.php';

$submissionID = isset($_POST['submissionID']) ? addslashes($_POST['submissionID']) : 0;
$location = isset($_POST['location']) ? addslashes($_POST['location']) : "";

$submission = $scdb->get_row("SELECT * FROM learner_eps_submissions WHERE ID = '" . $submissionID . "';");


if ($location !== "Learner")
{
    switch ($submission->status) 
    {
        case 1:
        case 2:
            $mark = "
                <select name='mark' class='form-control' id='submissionMark' required>
                    <option value=''>--- Please Select ---</option>
                    <option value='3'>Complete</option>
                    <option value='4'>Referred Back</option>
                    <option value='5'>Rejected</option>
                </select>
            ";
            break;
        case 3:
            $mark = "<strong>Complete</strong><div class='moduleStatus complete ml-2 d-flex align-items-center justify-content-center' style='height: 30px; width: 30px;'><i class='fas fa-check'></i></div><input type='hidden' id='submissionMark' name='mark' value='3'>";
            break;
        case 4:
            $mark = "<strong>Partially Complete</strong><div class='moduleStatus ml-2 d-flex align-items-center justify-content-center partial' style='height: 30px; width: 30px;'><i class='fas fa-check'></i></div><input type='hidden' id='submissionMark' name='mark' value='4'>";
            break;
        case 5:
            $mark = "<strong>Rejected</strong><div class='moduleStatus rejected ml-2 d-flex align-items-center justify-content-center' style='height: 30px; width: 30px;'><i class='fas fa-times'></i></div><input type='hidden' id='submissionMark' name='mark' value='5'>";
            break;
    }

    if ($submission->fromLearner == 1)
    {
        $learnerID = $scdb->get_var("SELECT learnerID FROM learner_accounts WHERE ID = '" . $submission->uploadedBy . "';");
        $submittedName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS name FROM leads WHERE ID = '" . $learnerID . "';");
    }
    else
    {
        $submittedName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS name FROM admin_users WHERE userID = '" . $submission->uploadedBy . "';");
    }

    $submittedType = $submission->fromLearner == 1 ? "Learner" : "Tutor";

    $feedbackFile = $submission->feedbackFilepath == "" ? "<input type='file' name='feedbackFile' id='feedbackFile' class='dropify'>" : "<a href='" . $submission->feedbackFilepath . "' target='_blank'><i class='fas fa-lg fa-search'></i></a>";

    $response = (object)
    [
        "name" => $submission->name,
        "filepath" => "/learner/" . $submission->filepath,
        "mark" => $mark,
        "submittedName" => $submittedName,
        "submittedType" => $submittedType,
        "submittedAt" => date("jS M Y \a\\t H:i", $submission->uploadedAt),
        "feedback" => $submission->feedback,
        "feedbackDocument" => $feedbackFile
    ];

    echo json_encode($response);
}
else
{
    switch ($submission->status) 
    {
        case 1:
        case 2:
            $mark = "<strong>Submitted</strong><div class='moduleStatus submitted ml-2 d-flex align-items-center justify-content-center' style='height: 30px; width: 30px;'><i class='fas fa-paper-plane'></i></div><input type='hidden' id='submissionMark' name='mark' value='3'>";
            break;
        case 3:
            $mark = "<strong>Complete</strong><div class='moduleStatus complete ml-2 d-flex align-items-center justify-content-center' style='height: 30px; width: 30px;'><i class='fas fa-check'></i></div><input type='hidden' id='submissionMark' name='mark' value='3'>";
            break;
        case 4:
            $mark = "<strong>Partially Complete</strong><div class='moduleStatus ml-2 partial d-flex align-items-center justify-content-center' style='height: 30px; width: 30px;'><i class='fas fa-check'></i></div><input type='hidden' id='submissionMark' name='mark' value='4'>";
            break;
        case 5:
            $mark = "<strong>Rejected</strong><div class='moduleStatus rejected ml-2 d-flex align-items-center justify-content-center' style='height: 30px; width: 30px;'><i class='fas fa-times'></i></div><input type='hidden' id='submissionMark' name='mark' value='5'>";
            break;
    }

    if ($submission->fromLearner == 1)
    {
        $learnerID = $scdb->get_var("SELECT learnerID FROM learner_accounts WHERE ID = '" . $submission->uploadedBy . "';");
        $submittedName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS name FROM leads WHERE ID = '" . $learnerID . "';");
    }
    else
    {
        $submittedName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS name FROM admin_users WHERE userID = '" . $submission->uploadedBy . "';");
    }

    $submittedType = $submission->fromLearner == 1 ? "Learner" : "Tutor";

    $feedback = $submission->feedback != "" ? $submission->feedback : "No Feedback";
    $feedbackFile = $submission->feedbackFilepath == "" ? "No Feedback File" : "<a href='../" . $submission->feedbackFilepath . "' target='_blank'><i class='fas fa-lg fa-search'></i></a>";

    $response = (object)
    [
        "name" => $submission->name,
        "filepath" => "/learner/" . $submission->filepath,
        "mark" => $mark,
        "submittedName" => $submittedName,
        "submittedType" => $submittedType,
        "submittedAt" => date("jS M Y \a\\t H:i", $submission->uploadedAt),
        "feedback" => $submission->feedback,
        "feedbackDocument" => $feedbackFile
    ];

    echo json_encode($response);
}