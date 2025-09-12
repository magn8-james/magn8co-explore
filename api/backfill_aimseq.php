<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM migration_main_data ORDER BY ID ASC");
foreach($leads as $lead){
	$leadID = $lead->ID;
	$prevID = $leadID - 1;
	if($lead->aimSeq == 0){
		$lastID = $scdb->get_results("SELECT * FROM migration_main_data WHERE ID = '".$prevID."'", ARRAY_A)[0];
		$updated = $scdb->query("UPDATE migration_main_data SET aimSeq = '".$lastID['aimSeq']."' WHERE ID = '".$lead->ID."'");
	}

}
?>