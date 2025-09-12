<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM migration_main_data WHERE llddCat != '0' ORDER BY ID ASC");
foreach($leads as $lead){
	$llddCheck = $scdb->get_var("SELECT COUNT(*) FROM onboarding_lldd_health WHERE leadID = '".$lead->leadID."'");
	if(!$llddCheck){
		$inserted = $scdb->insert('onboarding_lldd_health',[
			'leadID' => $lead->leadID,
			'lldd' => 1
		]);
	}
	$hpCheck = $scdb->get_var("SELECT COUNT(*) FROM onboarding_health_problems WHERE leadID = '".$lead->leadID."' AND healthProblemID = '".$lead->llddCat."'");
	if(!$hpCheck){
		$inserted = $scdb->insert('onboarding_health_problems',[
			'leadID' => $lead->leadID,
			'healthProblemID' => $lead->llddCat,
			'isPrimary' => $lead->llddPrimary
		]);
	}
}
?>