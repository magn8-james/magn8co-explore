<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM migration_main_data GROUP BY leadID");
foreach($leads as $lead){

		$updated = $scdb->query("UPDATE leads SET picsID = '".$lead->legacyID."' WHERE ID = '".$lead->leadID."'");

}
?>