<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT leadID, learnStartDate, learnEndDate FROM migration_main_data WHERE learnStartDate != '0000-00-00' AND learnEndDate != '0000-00-00';");
foreach($leads as $lead){

	//UPDATE ONBOARDING ADDRESS
	$updated = $scdb->query("UPDATE learner_courses SET start_date = '" . $lead->learnStartDate . "', end_date = '" . $lead->learnEndDate . "' WHERE learnerID = '" . $lead->leadID . "';");
}



echo "DONE";
?>