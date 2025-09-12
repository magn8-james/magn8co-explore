<?php
include '../load_api.php';
error_reporting(E_ALL);
ini_set("display_errors", 1);

$cohortGroups = $scdb->get_col("SELECT DISTINCT cohortGroup FROM cohort_aims;");
$deliveryCount = 0;
$assignedCohortIDs = [];

foreach ($cohortGroups as $cohortGroup) {
    $cohortList = '';
    $deliveryCount += 1;

    $cohortAimsRecords = $scdb->get_results("SELECT DISTINCT cohortID FROM cohort_aims WHERE cohortGroup = '" . $cohortGroup . "';");

    $aimRecordsCount = count($cohortAimsRecords);
    if ($aimRecordsCount > 1) {
        foreach ($cohortAimsRecords as $cohortAimRecord) {
            $cohortID = $cohortAimRecord->cohortID;
            $cohortNumber = $scdb->get_var("SELECT cohortNumber FROM course_cohorts WHERE ID = '" . $cohortID . "';");

            if (!in_array($cohortID, $assignedCohortIDs)) {
                if (!empty($cohortList)) {
                    $cohortList .= ',' . $cohortID;
                } else {
                    $cohortList = $cohortID;
                }

                $assignedCohortIDs[] = $cohortID;
            }
        }

        $newDelivery = $scdb->insert(
            'deliveries',
            [
                'deliveryName' => "Delivery " . $deliveryCount,
                'cohortList' => $cohortList
            ]
        );

        $deliveryID = $scdb->getInsert_Id();

        $cohortArray = explode(',', $cohortList);

        foreach ($cohortArray as $cohortID) {
            $updated = $scdb->query("UPDATE course_cohorts SET deliveryID = '" . $deliveryID . "' WHERE ID = '" . $cohortID . "';");
        }
    } else {
        $cohortID = $cohortAimsRecords[0]->cohortID;
        $cohortNumber = $scdb->get_var("SELECT cohortNumber FROM course_cohorts WHERE ID = '" . $cohortID . "';");

        if (!in_array($cohortID, $assignedCohortIDs)) {
            $smallestAvailableDID = $scdb->get_var("
				SELECT COALESCE(
					(
						SELECT MIN(cc.deliveryID + 1)
						FROM course_cohorts AS cc
						LEFT JOIN course_cohorts AS cc2 ON cc.deliveryID + 1 = cc2.deliveryID
						WHERE cc2.deliveryID IS NULL AND cc.deliveryID < 10000
					)
					, 1
				) AS `smallestAvailable`;
			;");

            $updated = $scdb->query("UPDATE course_cohorts SET deliveryID = '" . $smallestAvailableDID . "' WHERE ID = '" . $cohortID . "';");

            $assignedCohortIDs[] = $cohortID;
        }
    }
}
