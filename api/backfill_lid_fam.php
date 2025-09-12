<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM on_ilr_learningDeliveryFAM WHERE learnerID = '0'");
foreach($leads as $lead){
	$learnerID = $scdb->get_var("SELECT learnerID FROM on_ilr WHERE ID = '".$lead->onIlrID."'");
    $updated = $scdb->query("UPDATE on_ilr_learningDeliveryFAM SET learnerID = '".$learnerID."' WHERE ID = '".$lead->ID."'");
}
?>