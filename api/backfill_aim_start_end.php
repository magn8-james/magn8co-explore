<?php
include '../load_api.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);

$learners = $scdb->get_results("SELECT * FROM on_ilr_aims WHERE startDate = '0000-00-00'");
foreach($learners as $learner)
{
	$aimID = $scdb->get_var("SELECT ID FROM our_aims WHERE aimRef = '" . $learner->LearnAimRef . "';");
	$cohortIDs = $scdb->get_col("SELECT cohortID FROM learner_courses WHERE learnerID = '" . $learner->learnerID . "';");

	foreach ($cohortIDs as $cohortID)
	{
		$cohortAim = $scdb->get_row("SELECT start_date, end_date FROM cohort_aims WHERE cohortID = '" . $cohortID . "' AND aimID = '" . $aimID . "';");
		if ($cohortAim)
		{
			$startDate = strtotime($cohortAim->start_date);
			$endDate = strtotime($cohortAim->end_date);
			
			$updated = $scdb->query("UPDATE on_ilr_aims SET startDate = '" . $cohortAim->start_date . "', endDate = '" . $cohortAim->end_date . "' WHERE learnerID = '" . $learner->learnerID . "';");

			$carCheck = $scdb->get_var("SELECT ID FROM cohort_aims_results WHERE cohortID = '" . $cohortID . "' AND aimID = '" . $aimID . "' AND learnerID = '" . $learner->learnerID . "';");
			if ($carCheck)
			{
				$updated = $scdb->query("UPDATE cohort_aims_results SET startDate = '" . $startDate . "', endDate = '" . $endDate . "' WHERE cohortID = '" . $cohortID . "' AND aimID = '" . $aimID . "' AND learnerID = '" . $learner->learnerID . "';");
			}
			else
			{
				if ($learner->completionStatus == 3)
				{
					$dateWithdrawn = $learner->LearnActEndDate;
				}
				else
				{
					$dateWithdrawn = '0000-00-00';
				}

				$inserted = $scdb->insert('cohort_aims_results',
				[
					'cohortID' => $cohortID,
					'aimID' => $aimID,
					'learnerID' => $learner->learnerID,
					'compStatus' => $learner->completionStatus,
					'outcome' => $learner->outcome,
					'dateAcheived' => $learner->LearnActEndDate,
					'AchDate' => $learner->AchDate,
					'withdrawalReason' => $learner->withdrawalReason,
					'dateWithdrawn' => $dateWithdrawn,
					'startDate' => $startDate,
					'endDate' => $endDate,
					'ampA' => $learner->apmA,
					'ampB' => $learner->apmB,
					'ampC' => $learner->apmC,
					'ampD' => $learner->apmD
				]);
			}
		}
	}
}
?>