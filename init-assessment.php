<?php
include 'load.php';

global $scdb;

$leadID = $_GET['id'];
$target = $_GET['target'];

if ($leadID)
{
    $_SESSION['onboardingID'] = $leadID;
    $_SESSION['cid'] = $leadID;
}
else
{
    $_SESSION['onboardingID'] = "New";
    $_SESSION['cid'] = null;
    $target = "contact-details";
}
header("Location: assessment-" . $target . ".php");

// if($accountID) {
//     $assessment = $scdb->get_row("SELECT * FROM assessments WHERE accountID = $accountID", ARRAY_A);

//     if ($assessment) {
//         $_SESSION['assessment'] = $assessment;
//         $_SESSION['assessmentID'] = $assessment['ID'];
//         $_SESSION['assessment_status'] = $assessment['status'];

//         redirect($assessmentPages[$assessment['status']]);
//     } else {

//         $_lead_id = $_GET['lead'];

//         $lead = $scdb->get_row("SELECT * FROM leads WHERE ID = $_lead_id", ARRAY_A);

//         $scdb->insert('assessments', [
//             'leadID' => $_lead_id,
//             'accountID' => $accountID,
//             'centreID' => $lead['location'],
//             'assessmentDate' => date('Y-m-d H:i:s'),
//             'status' => 0
//         ]);

//         $_SESSION['assessment'] = $scdb->get_row("SELECT * FROM assessments WHERE accountID = $accountID", ARRAY_A);
//         $_SESSION['assessmentID'] = $_SESSION['assessment']['ID'];
//         $_SESSION['assessment_status'] = 0;

//         redirect('assessment-contact-details.php');
//     }
// } elseif ($assessmentID) {
//     $assessment = $scdb->get_row("SELECT * FROM assessments WHERE ID = $assessmentID", ARRAY_A);

//     if($assessment && ($page = $_GET['page'])) {
//         $_SESSION['assessment'] = $assessment;
//         $_SESSION['assessmentID'] = $assessmentID;
//         $_SESSION['assessment_status'] = $assessment['status'];
//         $_SESSION['is_admin'] = true;

//         redirect("assessment-$page.php");
//     }
// } else {
//     unset($_SESSION['assessment']);
//     unset($_SESSION['assessmentID']);
//     unset($_SESSION['assessment_status']);
//     unset($_SESSION['is_admin']);
//     redirect('assessment-contact-details.php?addlead=1');
// }