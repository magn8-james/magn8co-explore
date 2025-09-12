<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM ulnCheck");
foreach($leads as $lead){
	$deleted = $scdb->query("DELETE FROM on_ilr_aims WHERE learnerID = '".$lead->learnerID."' AND LearnAimRef = 'Z0060385'");
}
?>