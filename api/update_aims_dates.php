<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM cohort_aims_results");
foreach($leads as $lead){
	$aimRef = $scdb->get_var("SELECT aimRef FROM our_aims WHERE ID = '".$lead->aimID."'");
	$oia = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE learnerID = '".$lead->learnerID."' AND LearnAimRef = '".$aimRef."'", ARRAY_A)[0];
	if($oia){
		$carStartDate = date('Y-m-d',$lead->startDate);
		$carEndDate = date('Y-m-d',$lead->endDate);
		
		if($carStartDate != $oia['startDate']){
			$updated = $scdb->query("UPDATE on_ilr_aims SET startDate = '".$carStartDate."' WHERE ID = '".$oia['ID']."'");
		}
		if($carEndDate != $oia['endDate']){
			$updated = $scdb->query("UPDATE on_ilr_aims SET endDate = '".$carEndDate."' WHERE ID = '".$oia['ID']."'");
		}
	}
}
?>