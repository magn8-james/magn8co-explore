<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM migration_main_data WHERE uln != '' ORDER BY ID ASC");
foreach($leads as $lead){
	$leadID = 0;
	$leadIDCheck = $scdb->get_var("SELECT leadID FROM onboarding_contact_details WHERE ulNumber = '".$lead->uln."'");
	if($leadIDCheck >= 1){
		$leadID = $leadIDCheck;
	}
	if($leadID != 0){
		$updated = $scdb->query("UPDATE migration_main_data SET leadID = '".$leadID."' WHERE legacyID = '".$lead->legacyID."'");
	}

}
?>