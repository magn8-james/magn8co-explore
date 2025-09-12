<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM backfill_learner_courses WHERE courseID = '0' ORDER BY ID ASC");
foreach($leads as $lead){
	
	$onIlrID = $scdb->get_var("SELECT ID FROM on_ilr WHERE learnerID = '".$lead->leadID."'");
	
	$aim1 = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE onIlrID = '".$onIlrID."' ORDER BY ID ASC", ARRAY_A)[0];
	if($aim1){
		$aimID = $scdb->get_var("SELECT ID FROM our_aims WHERE aimRef = '".$aim1['LearnAimRef']."'");
		$courseID = $scdb->get_var("SELECT courseID FROM course_aims WHERE aimID = '".$aimID."'");
		$check = $scdb->get_var("SELECT COUNT(*) FROM backfill_learner_courses WHERE leadID = '".$lead->leadID."' AND courseID = '0'");
		if($check){
            $updated = $scdb->query("UPDATE backfill_learner_courses SET courseID = '".$courseID."' WHERE leadID = '".$lead->leadID."'");
        }
	}
	
	$aim2 = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE onIlrID = '".$onIlrID."' ORDER BY ID ASC", ARRAY_A)[1];
	if($aim2){
		$aimID = $scdb->get_var("SELECT ID FROM our_aims WHERE aimRef = '".$aim2['LearnAimRef']."'");
		$courseID = $scdb->get_var("SELECT courseID FROM course_aims WHERE aimID = '".$aimID."'");
		$check = $scdb->get_var("SELECT COUNT(*) FROM backfill_learner_courses WHERE leadID = '".$lead->leadID."' AND courseID2 = '0'");
		if($check){
            $updated = $scdb->query("UPDATE backfill_learner_courses SET courseID2 = '".$courseID."' WHERE leadID = '".$lead->leadID."'");
        }
	}

}
?>