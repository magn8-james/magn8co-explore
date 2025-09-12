<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE contractRef != '' ORDER BY ID ASC");
foreach($leads as $lead){
	$leadID = $scdb->get_var("SELECT learnerID FROM on_ilr WHERE ID = '".$lead->onIlrID."'");
	$courseID = $scdb->get_var("SELECT ID FROM courses WHERE funderConRef = '".$lead->contractRef."'");
	$check = $scdb->get_var("SELECT COUNT(*) FROM backfill_learner_courses WHERE leadID = '".$leadID."' AND courseID = '0'");
	if($check){
		$updated = $scdb->query("UPDATE backfill_learner_courses SET courseID = '".$courseID."' WHERE leadID = '".$leadID."'");
	}
}
?>