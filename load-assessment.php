<?php
global $auid;

$assessment = $_SESSION['assessment'];
$lead = $_SESSION['lead'];

if($auid && !($assessment || $lead) && !isset($_GET['addlead'])) {
    // try and find an assessment
    $assessment = $scdb->get_row("SELECT * FROM assessments WHERE accountID = $auid", ARRAY_A);

    if($assessment) {
        $lead = $scdb->get_row("SELECT * FROM leads WHERE ID = $assessment[leadID]", ARRAY_A);
    }

    if($assessment['status'] > $_SESSION['assessment_status']) {
        $_SESSION['assessment_status'] = $assessment['status'];
    }


    $_SESSION['lead'] = $lead;
    $_SESSION['assessment'] = $assessment;

} elseif($_GET['addlead'] == 1 && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $scdb->insert('leads', [
        'firstName' => $_POST['first_name'],
        'lastName' => $_POST['last_name'],
        'tel' => $_POST['home_tel'] ?: $_POST['mobile'] ?: 'NULL',
        'emailAddress' => $_POST['email_address'],
        'dob' => $_POST['dob'] ?: 'NULL',
        'age' => $_POST['dob'] ? DateTime::createFromFormat('Y-m-d', $_POST['dob'])->diff(new DateTime('now'))->y : 0,
        'status' => 22,
		'statusUpdate' => date('Y-m-d')
    ]);

    $leadID = $scdb->getInsert_Id();	
	
	$scdb->insert('learner_history',['leadID' => $leadID, 'action' => "Status manually changed to Attended Assessment Day", 'userID' => $auid]); 
	$scdb->insert('status_history',['leadID' => $leadID, 'status' => 22, 'userID' => $auid]);
	
    $scdb->insert('assessments', [
        'leadID' => $leadID,
        'accountID' => 0,
        'centreID' => 0,
        'assessmentDate' => date('Y-m-d H:i:s'),
        'status' => 0
    ]);
	
	

		
    $assessmentID = $scdb->getInsert_Id();

    $_SESSION['assessment'] = $scdb->get_row("SELECT * FROM assessments WHERE ID = $assessmentID", ARRAY_A);
    $_SESSION['assessmentID'] = $_SESSION['assessment']['ID'];
    $_SESSION['assessment_status'] = 0;
} elseif($_SESSION['assessmentID']) {

    $_SESSION['assessment'] = $scdb->get_row("SELECT * FROM assessments WHERE ID = $_SESSION[assessmentID]", ARRAY_A);
    $_SESSION['assessment_status'] = $_SESSION['assessment']['status'];

}