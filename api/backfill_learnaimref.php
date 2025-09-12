<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE completionStatus = '3' AND LearnActEndDate <= '2022-01-01' ORDER BY ID ASC");
foreach($leads as $lead){
	$aimID = $scdb->get_var("SELECT ID FROM our_aims WHERE aimRef = '".$lead->LearnAimRef."'");
	$check = $scdb->get_results("SELECT * FROM cohort_aims_results WHERE learnerID = '".$lead->learnerID."' AND aimID = '".$aimID."'", ARRAY_A)[0];
    $updated = $scdb->query("UPDATE on_ilr_aims SET LearnActEndDate = '".$check['dateWithdrawn']."' WHERE ID = '".$lead->ID."'");
}
?>