<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM migration_main_data WHERE empStat = '11' OR empStat = '12' GROUP BY legacyID ORDER BY ID ASC");
foreach($leads as $lead){
	//GET leadID
	$lid = $scdb->get_results("SELECT * FROM leads WHERE legacyID = '".$lead->legacyID."'", ARRAY_A)[0];
	
	$getLOU = $scdb->get_results("SELECT * FROM migration_main_data WHERE legacyID = '".$lead->legacyID."' AND esmType = 'LOU'", ARRAY_A)[0];
	$lou = $getLOU['esmCode'];
	$getBSI = $scdb->get_results("SELECT * FROM migration_main_data WHERE legacyID = '".$lead->legacyID."' AND esmType = 'BSI'", ARRAY_A)[0];
	$bsi = $getBSI['esmCode'];
	if(!$bsi){ $bsi = 0; }
	// GET assID
	/*$assID = $scdb->get_results("SELECT * FROM assessments WHERE leadID = '".$lid['ID']."'", ARRAY_A)[0];
	$aid = $assID['ID'];*/

	$contCheck = $scdb->get_var("SELECT * FROM onboarding_unemployed WHERE leadID = '".$lid['ID']."'");
	if($contCheck >= 1){
		$updated = $scdb->query("UPDATE onboarding_unemployed SET unemploymentLength = '".$lou."', benefits = '".$bsi."' WHERE leadID = '".$lid['ID']."'");
	} else {
		$inserted = $scdb->insert('onboarding_unemployed',['leadID' => $lid['ID'], 'unemploymentLength' => $lou, 'benefits' => $bsi]);
	}
}
?>