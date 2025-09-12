<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$cid = isset($_GET['id']) ? $_GET['id'] : 0;
$leads = $scdb->get_results("SELECT * FROM cohort_aims_results WHERE cohortID = '".$cid."' GROUP BY learnerID");
foreach($leads as $lead){
	$check = $scdb->get_var("SELECT COUNT(*) FROM cohort_aims_results WHERE learnerID = '".$lead->learnerID."' AND cohortID = '".$cid."' AND aimID = '71'");	
	if(!$check){
		$startDate = $lead->startDate;
		$endDateTemp = date('Y-m-d', $startDate);
		$ed = date('Y-m-d', strtotime($endDateTemp."+6 months"));
		$endDate = strtotime($ed);

		$inserted = $scdb->insert('cohort_aims_results',[
			'cohortID' => $cid,
			'aimID' => 71,
			'learnerID' => $lead->learnerID,
			'compStatus' => 1,
			'startDate' => $startDate,
			'endDate' => $endDate
		]);
	}

}
?>