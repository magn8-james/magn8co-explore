<?php
include '../../load.php';

header('Content-Type: application/json');

$isUpdate   = isset($_POST['isUpdate'])   ? addslashes($_POST['isUpdate'])   : 'false'; // json_encode makes this a string
$did        = isset($_POST['did'])        ? addslashes($_POST['did'])        : 0;
$cohortID   = isset($_POST['cohortID'])   ? addslashes($_POST['cohortID'])   : 0;
$cohortList = isset($_POST['cohortList']) ? addslashes($_POST['cohortList']) : '';

if ($isUpdate == 'true' && $did != 0 && $cohortID != 0) {
    if (!empty($cohortList)) {
        $existingCohorts = explode(',', $cohortList);

        $removedCohortList = array_filter($existingCohorts, function ($cohort) use ($cohortID) {
            return $cohort != $cohortID;
        });

        $newCohortList = implode(',', array_values($removedCohortList));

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

        $response = [
            "success"    => true,
            "title"      => "Cohort removed from delivery!",
            "cohortList" => $newCohortList
        ];
    } else {
        $response = [
            "success" => false,
            "title"   => "Cohort list is empty"
        ];
    }
} else if ($isUpdate == 'false' && $cohortID != 0) {
    if (!empty($cohortList)) {
        $existingCohorts = explode(',', $cohortList);

        $removedCohortList = array_filter($existingCohorts, function ($cohort) use ($cohortID) {
            return $cohort != $cohortID;
        });

        $newCohortList = array_values($removedCohortList);

        $response = [
            "success"    => true,
            "title"      => "Cohort removed from delivery!",
            "cohortList" => $newCohortList
        ];
    } else {
        $response = [
            "success" => false,
            "title"   => "Cohort list is empty"
        ];
    }
} else if ($isUpdate == 'true' && $did == 0 && $cohortID != 0) {
    $response = [
        "success" => false,
        "title"   => "Invalid Delivery ID"
    ];
} else if ($isUpdate == 'true' && $did == 0 && $cohortID == 0) {
    $response = [
        "success" => false,
        "title"   => "Invalid Delivery ID & Cohort ID"
    ];
} else if ($cohortID == 0) {
    $response = [
        "success" => false,
        "title"   => "Invalid Cohort ID"
    ];
} else {
    $response = [
        "success" => false,
        "title"   => "Error encountered determining process action"
    ];
}

echo json_encode($response);
