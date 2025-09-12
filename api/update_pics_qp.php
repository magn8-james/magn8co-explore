<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT leadID, QualPlanName FROM magn8fulldataexport2510");
foreach($leads as $lead){
	
	// FIND COURSE NAME THAT IS LIKE THE QualPlan
	$course = $scdb->get_row("SELECT * FROM courses WHERE courseName LIKE '%" . $lead->QualPlanName . "%';");
	$courseID = isset($course->ID) && $course->ID != "" ? $course->ID : '';

	//CHECK FOR A RECORD
	$check = $scdb->get_var("SELECT COUNT(*) FROM onboarding_qualification_plan WHERE leadID = '".$lead->leadID."'");
	if($check || $check >= 1){
		
		//UPDATE ONBOARDING QUALIFICATION PLAN
		$udpated = $scdb->query("UPDATE onboarding_qualification_plan SET courseID = '".$courseID."' WHERE leadID = '".$lead->leadID."'");
		
	} else {
		
		//UPDATE ONBOARDING QUALIFICATION PLAN
		$inserted = $scdb->insert('onboarding_qualification_plan',[
			'leadID' => $lead->leadID,
			'courseID' => $courseID
		]);
	}
}
?>