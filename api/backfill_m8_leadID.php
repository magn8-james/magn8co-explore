<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM magn8fulldataexport2510 ORDER BY ID ASC");
foreach($leads as $lead){
	$leadID = $scdb->get_var("SELECT leadID FROM onboarding_contact_details WHERE ulNumber = '".$lead->LRSUniqueLearnNum."'");
	if($leadID != 0){
		$updated = $scdb->query("UPDATE magn8fulldataexport2510 SET leadID = '".$leadID."' WHERE ID = '".$lead->ID."'");
	}

}
?>