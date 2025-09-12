<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM on_ilr ORDER BY ID ASC");
foreach($leads as $lead){


	$lastID = $scdb->get_results("SELECT * FROM migration_main_data WHERE leadID = '".$lead->learnerID."' AND uln != ''", ARRAY_A)[0];
	$updated = $scdb->query("UPDATE onboarding_contact_details SET ulNumber = '".$lastID['uln']."' WHERE leadID = '".$lead->learnerID."'");
	$updated = $scdb->query("UPDATE on_ilr SET uln = '".$lastID['uln']."' WHERE ID = '".$lead->ID."'");


}
?>