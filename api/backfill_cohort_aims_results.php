<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE LearnAimRef != 'Z0059747' AND LearnAimRef != 'Z0059749' ORDER BY ID ASC");
foreach($leads as $lead){
	if($lead->outcome == 3){
		$dateWithdrawn = $lead->LearnActEndDate;
	} else {
		$dateWithdrawn = '0000-00-00';
	}
	$deets = $scdb->get_results("SELECT * FROM learner_courses WHERE learnerID = '".$lead->learnerID."'", ARRAY_A)[0];
	$aimID = $scdb->get_var("SELECT ID FROM our_aims WHERE aimRef = '".$lead->LearnAimRef."'");
	$resCheck = $scdb->get_var("SELECT COUNT(*) FROM cohort_aims_results WHERE learnerID = '".$lead->learnerID."' AND aimID = '".$aimID."'");
	if(!$resCheck){
		$inserted = $scdb->insert('cohort_aims_results',[
			'cohortID' => $deets['cohortID'],
			'aimID' => $aimID,
			'learnerID' => $lead->learnerID,
			'compStatus' => $lead->completionStatus,
			'outcome' => $lead->outcome,
			'dateAcheived' => $lead->LearnActEndDate,
			'AchDate' => $lead->AchDate,
			'withdrawalReason' => $lead->withdrawalReason,
			'dateWithdrawn' => $dateWithdrawn,
			'startDate' => strtotime($lead->startDate),
			'endDate' => strtotime($lead->endDate)
		]);
	} else {
		$updated = $scdb->query("UPDATE cohort_aims_results SET compStatus = '".$lead->completionStatus."', outcome = '".$lead->outcome."', dateAcheived = '".$lead->LearnActEndDate."', AchDate = '".$lead->AchDate."', withdrawalReason = '".$lead->withdrawalReason."', dateWithdrawn = '".$dateWithdrawn."', startDate = '".strtotime($lead->startDate)."', endDate = '".strtotime($lead->endDate)."' WHERE learnerID = '".$lead->learnerID."' AND aimID = '".$aimID."'");
	}
	

}

$leads = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE LearnAimRef = 'Z0059747' OR LearnAimRef = 'Z0059749' ORDER BY ID ASC");
foreach($leads as $lead){
	if($lead->outcome == 3){
		$dateWithdrawn = $lead->LearnActEndDate;
	} else {
		$dateWithdrawn = '0000-00-00';
	}
	$deets = $scdb->get_results("SELECT * FROM learner_courses WHERE learnerID = '".$lead->learnerID."'", ARRAY_A)[0];
	$aimID = $scdb->get_var("SELECT ID FROM our_aims WHERE aimRef = '".$lead->LearnAimRef."'");
	$resCheck = $scdb->get_var("SELECT COUNT(*) FROM cohort_aims_milestone_results WHERE learnerID = '".$lead->learnerID."' AND aimID = '".$aimID."'");
	if(!$resCheck){
		$inserted = $scdb->insert('cohort_aims_milestone_results',[
			'cohortID' => $deets['cohortID'],
			'courseID' => $deets['courseID'],
			'aimID' => $aimID,
			'learnerID' => $lead->learnerID,
			'compStatus' => $lead->completionStatus,
			'outcome' => $lead->outcome,
			'dateAcheived' => $lead->LearnActEndDate,
			'AchDate' => $lead->AchDate,
			'withdrawalReason' => $lead->withdrawalReason,
			'dateWithdrawn' => $dateWithdrawn,
			'startDate' => strtotime($lead->startDate),
			'endDate' => strtotime($lead->endDate)
		]);
	} else {
		$updated = $scdb->query("UPDATE cohort_aims_milestone_results SET compStatus = '".$lead->completionStatus."', outcome = '".$lead->outcome."', dateAcheived = '".$lead->LearnActEndDate."', AchDate = '".$lead->AchDate."', withdrawalReason = '".$lead->withdrawalReason."', dateWithdrawn = '".$dateWithdrawn."', startDate = '".strtotime($lead->startDate)."', endDate = '".strtotime($lead->endDate)."' WHERE learnerID = '".$lead->learnerID."' AND aimID = '".$aimID."'");
	}
	

}
?>