<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM migration_main_data WHERE llddCat > '0' GROUP BY legacyID ORDER BY ID ASC");
foreach($leads as $lead){
	//GET leadID
	$lid = $scdb->get_results("SELECT * FROM leads WHERE legacyID = '".$lead->legacyID."'", ARRAY_A)[0];
	
	// GET assID
	/*$assID = $scdb->get_results("SELECT * FROM assessments WHERE leadID = '".$lid['ID']."'", ARRAY_A)[0];
	$aid = $assID['ID'];*/

	$deleted = $scdb->query("DELETE FROM onboarding_health_problems WHERE leadID = '".$lid['ID']."'");
	$lldds = $scdb->get_results("SELECT * FROM migration_main_data WHERE legacyID = '".$lead->legacyID."' AND llddCat > '0'");
	foreach($lldds as $lldd){
		$inserted = $scdb->insert('onboarding_health_problems',['leadID' => $lid['ID'], 'healthProblemID' => $lldd->llddCat, 'isPrimary' => $lldd->llddPrimary]);
	}
}
?>