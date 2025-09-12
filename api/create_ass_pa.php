<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM migration_main_data WHERE lastName != '' GROUP BY legacyID ORDER BY ID ASC");
foreach($leads as $lead){
	//GET leadID
	$lid = $scdb->get_results("SELECT * FROM leads WHERE legacyID = '".$lead->legacyID."'", ARRAY_A)[0];
	
	// GET assID
	/*$assID = $scdb->get_results("SELECT * FROM assessments WHERE leadID = '".$lid['ID']."'", ARRAY_A)[0];
	$aid = $assID['ID'];*/

	$contCheck = $scdb->get_var("SELECT * FROM onboarding_prior_attainments WHERE leadID = '".$lid['ID']."'");
	if($contCheck >= 1){
		$updated = $scdb->query("UPDATE onboarding_prior_attainments SET maxLevel = '".$lead->priorLevel."' WHERE leadID = '".$lid['ID']."'");
	} else {
		$inserted = $scdb->insert('onboarding_prior_attainments',['leadID' => $lid['ID'], 'maxLevel' => $lead->priorLevel]);
	}

}
?>