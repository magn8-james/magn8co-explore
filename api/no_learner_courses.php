<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$leads = $scdb->get_results("SELECT * FROM on_ilr ORDER BY ID ASC");
foreach($leads as $lead){
	$check = $scdb->get_var("SELECT COUNT(*) FROM cohort_aims_results WHERE learnerID = '".$lead->learnerID."'");
	if(!$check){
		$inserted = $scdb->insert('backfill_learner_courses',[
			'leadID' => $lead->learnerID
		]);
	}
}
?>