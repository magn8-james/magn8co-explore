<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM on_ilr ORDER BY ID ASC");
foreach($leads as $lead){

	$updated = $scdb->query("UPDATE leads SET status = '21' WHERE ID = '".$lead->learnerID."'");


}
?>