<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE LearnAimRef = 'ZPROG001' AND completionStatus = '2' AND LearnActEndDate = '0000-00-00'");
foreach($leads as $lead){
	$aimID = $scdb->get_var("SELECT ID FROM our_aims WHERE aimRef = '".$lead->LearnAimRef."'");
	echo $aimID.' - '.$lead->learnerID;
	$deets = $scdb->get_results("SELECT * FROM cohort_aims_results WHERE aimID = '".$aimID."' AND learnerID = '".$lead->learnerID."'", ARRAY_A)[0];
	if($deets){
		
		$updated = $scdb->query("UPDATE on_ilr_aims SET LearnActEndDate = '".$deets['dateAcheived']."' WHERE ID = '".$lead->ID."'");
	} 
}
?>