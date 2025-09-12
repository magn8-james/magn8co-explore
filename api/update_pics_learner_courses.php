<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("SELECT * FROM backfill_learner_courses");
foreach($leads as $lead){

	//UPDATE ONBOARDING ADDRESS
	$inserted = $scdb->insert('learner_courses',[
		'learnerID' => $lead->leadID,
		'courseID' => $lead->courseID,
		'cohortID' => $lead->cohortID,
		'actual' => 1
	]);
	
	if ($lead->courseID2 != 0)
	{
		$inserted = $scdb->insert('learner_courses',[
			'learnerID' => $lead->leadID,
			'courseID' => $lead->courseID2,
			'cohortID' => $lead->cohortID2,
			'actual' => 1
		]);
	}
}



echo "DONE";
?>