<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM migration_destination ORDER BY ID ASC");
foreach($leads as $lead){
	$leadID = $lead->ID;
	$prevID = $leadID - 1;
	if($lead->legacyID == 0){
		$lastID = $scdb->get_results("SELECT * FROM migration_destination WHERE ID = '".$prevID."'", ARRAY_A)[0];
		$updated = $scdb->query("UPDATE migration_destination SET legacyID = '".$lastID['legacyID']."' WHERE ID = '".$lead->ID."'");
	}

}
?>