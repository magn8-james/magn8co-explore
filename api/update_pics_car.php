<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$leads = $scdb->get_results("
	SELECT 
		blc.*,
		ca.aimID,
		mmd.compStatus,
		mmd.outcome,
		mmd.LearnActEndDate,
		mmd.withDraw
	FROM backfill_learner_courses AS blc
	LEFT JOIN migration_main_data AS mmd ON blc.leadID = mmd.leadID
	LEFT JOIN course_aims AS ca ON blc.courseID2 = ca.courseID
    GROUP BY ca.aimID, blc.leadID  
");
foreach($leads as $lead){

	if ($lead->cohortID2 > 0)
	{
		//UPDATE ONBOARDING ADDRESS
		$inserted = $scdb->insert('cohort_aims_results',[
			'cohortID' => $lead->cohortID2,
			'aimID' => $lead->aimID,
			'learnerID' => $lead->leadID,
			'compStatus' => $lead->compStatus,
			'outcome' => $lead->outcome,
			'learnActEndDate' => $lead->LearnActEndDate,
			'withdrawalReason' => $lead->withDraw,
			'startDate' => '1609459200',
			'endDate' => '1704067200'
		]);
	}
}



echo "DONE";
?>