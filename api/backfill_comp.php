<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM on_ilr_aims ORDER BY ID ASC");
foreach($leads as $lead){
	$aimID = $scdb->get_var("SELECT ID FROM our_aims WHERE aimRef = '".$lead->LearnAimRef."'");
	echo $aimID.' - '.$lead->learnerID;
	$deets = $scdb->get_results("SELECT * FROM cohort_aims_results WHERE aimID = '".$aimID."' AND learnerID = '".$lead->learnerID."'", ARRAY_A)[0];
	if($deets){
		echo ' - Record Found<br>';
		$updated = $scdb->query("UPDATE on_ilr_aims SET completionStatus = '".$deets['compStatus']."', outcome = '".$deets['outcome']."' WHERE ID = '".$lead->ID."'");
	} else {
		echo ' - NO Record Found<br>';
	}
}
?>