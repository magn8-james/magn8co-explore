<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM update_picsID WHERE completed = '0'");
foreach($leads as $lead){
	$lids = $scdb->get_results("SELECT * FROM onboarding_contact_details WHERE ulNumber = '".$lead->uln."'");
	if($lids){
		foreach($lids as $lid){
			$updated = $scdb->query("UPDATE leads SET picsID = '".$lead->picsID."' WHERE ID = '".$lid->leadID."'");
			$updated = $scdb->query("UPDATE update_picsID SET completed = '1' WHERE ID = '".$lead->ID."'");
		}
	} else {
		$updated = $scdb->query("UPDATE update_picsID SET completed = '2' WHERE ID = '".$lead->ID."'");
	}
}
?>