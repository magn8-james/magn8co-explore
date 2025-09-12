<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM magn8fulldataexport2510 ORDER BY ID ASC");
foreach($leads as $lead){
	$updated = $scdb->query("UPDATE magn8fulldataexport2510 SET AimOrigStart = '".date('Y-m-d',strtotime($lead->AimOrigStart))."', AimPlannedEnd = '".date('Y-m-d',strtotime($lead->AimPlannedEnd))."', AimEnd = '".date('Y-m-d',strtotime($lead->AimEnd))."', AimAch = '".date('Y-m-d',strtotime($lead->AimAch))."', DOB = '".date('Y-m-d',strtotime($lead->DOB))."', LearnerEntered = '".date('Y-m-d H:i:s',strtotime($lead->LearnerEntered))."' WHERE ID = '".$lead->ID."'");
}
?>