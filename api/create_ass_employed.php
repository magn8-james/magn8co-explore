<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM migration_main_data WHERE empStat = '10' GROUP BY legacyID ORDER BY ID ASC");
foreach($leads as $lead){
	//GET leadID
	$lid = $scdb->get_results("SELECT * FROM leads WHERE legacyID = '".$lead->legacyID."'", ARRAY_A)[0];
	
	$getEII = $scdb->get_results("SELECT * FROM migration_main_data WHERE legacyID = '".$lead->legacyID."' AND esmType = 'EII'", ARRAY_A)[0];
	$eii = $getEII['esmCode'];
	$getLOE = $scdb->get_results("SELECT * FROM migration_main_data WHERE legacyID = '".$lead->legacyID."' AND esmType = 'LOE'", ARRAY_A)[0];
	$loe = $getLOE['esmCode'];
	if(!$eii){ $eii = 0; }
	// GET assID
	/*$assID = $scdb->get_results("SELECT * FROM assessments WHERE leadID = '".$lid['ID']."'", ARRAY_A)[0];
	$aid = $assID['ID'];*/

	$contCheck = $scdb->get_var("SELECT * FROM onboarding_employed WHERE leadID = '".$lid['ID']."'");
	if($contCheck >= 1){
		$updated = $scdb->query("UPDATE onboarding_employed SET employmentLength = '".$loe."', hoursWorked = '".$eii."' WHERE leadID = '".$lid['ID']."'");
	} else {
		$inserted = $scdb->insert('onboarding_employed',['leadID' => $lid['ID'], 'employmentLength' => $loe, 'hoursWorked' => $eii]);
	}
}
?>