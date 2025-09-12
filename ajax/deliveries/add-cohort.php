<?php
include '../../load.php';

header('Content-Type: application/json');

$isUpdate    = isset($_POST['isUpdate'])    ? addslashes($_POST['isUpdate'])    : 'false'; // json_encode made this a string
$did         = isset($_POST['did'])         ? addslashes($_POST['did'])         : 0;
$newCohortID = isset($_POST['newCohortID']) ? addslashes($_POST['newCohortID']) : 0;
$cohortList  = isset($_POST['cohortList'])  ? addslashes($_POST['cohortList'])  : '';

$alreadyAttached = false;

if ($isUpdate == 'true' && $did != 0 && $newCohortID != 0) {
    $checkDelivery = $scdb->get_var("SELECT deliveryID FROM course_cohorts WHERE ID = '" . $newCohortID . "';");
    if ($checkDelivery < 10000) // Non-grouped deliveryIDs cannot be higher than 10000 as grouped deliveryIDs start at 10001
    {
        $newCohortNumber = $scdb->get_var("SELECT cohortNumber FROM course_cohorts WHERE ID = '" . $newCohortID . "';");

        $attachedCohorts = explode(',', $cohortList);
        foreach ($attachedCohorts as $attachedCohort) {
            if ($attachedCohort == $newCohortID) {
                $alreadyAttached = true;
            }
        }

        if (!$alreadyAttached) {
            $cohortList = $scdb->get_var("SELECT cohortList FROM deliveries WHERE ID = '" . $did . "';");

            if (!empty($cohortList)) {
                $newCohortList = $cohortList . ',' . $newCohortID;
            } else {
                $newCohortList = $newCohortID;
            }

            $updated = $scdb->query("UPDATE deliveries SET cohortList = '" . $newCohortList . "' WHERE ID = '" . $did . "';");
            $updated = $scdb->query("UPDATE course_cohorts SET deliveryID = '" . $did . "' WHERE ID = '" . $newCohortID . "';");
            log_activity("Cohort Added to Delivery", $did, 'deliveries', ["CohortListFrom" => $cohortList, "CohortListTo" => $newCohortList]);
            log_activity("Cohort Added to Delivery", $newCohortID, 'course_cohorts', ["DeliveryID" => $did]);

            $response = [
                "success"      => true,
                "title"        => "Cohort " . $newCohortNumber . " added to this delivery!",
                "cohortID"     => $newCohortID,
                "cohortNumber" => $newCohortNumber,
                "cohortList"   => $newCohortList
            ];
        } else {
            $response = [
                "success" => false,
                "title" => "Cohort " . $newCohortNumber . " is already attached to this delivery!",
                "alreadyAssigned" => true
            ];
        }
    } else {
        $response = [
            "success"         => false,
            "title"           => "Cohort " . $newCohortNumber . " is already assigned to another delivery",
            "alreadyAssigned" => true
        ];
    }
} else if ($isUpdate == 'false' && $newCohortID != 0) {
    $newCohortNumber = $scdb->get_var("SELECT cohortNumber FROM course_cohorts WHERE ID = '" . $newCohortID . "';");

    $checkDelivery = $scdb->get_var("SELECT deliveryID FROM course_cohorts WHERE ID = '" . $newCohortID . "';");
    if ($checkDelivery < 10000) // Non-grouped deliveryIDs cannot be higher than 10000 as grouped deliveryIDs start at 10001
    {
        $attachedCohorts = explode(',', $cohortList);
        foreach ($attachedCohorts as $attachedCohort) {
            if ($attachedCohort == $newCohortID) {
                $alreadyAttached = true;
            }
        }

        if (!$alreadyAttached) {
            if (!empty($cohortList)) {
                $newCohortList = $cohortList . ',' . $newCohortID;
            } else {
                $newCohortList = $newCohortID;
            }

            $response = [
                "success"      => true,
                "title"        => "Cohort " . $newCohortNumber . " added to this delivery!",
                "cohortID"     => $newCohortID,
                "cohortNumber" => $newCohortNumber,
                "cohortList"   => $newCohortList
            ];
        } else {
            $response = [
                "success" => false,
                "title" => "Cohort " . $newCohortNumber . " is already attached to this delivery!",
                "alreadyAssigned" => true
            ];
        }
    } else {
        $response = [
            "success"         => false,
            "title"           => "Cohort is already assigned to another delivery",
            "alreadyAssigned" => true
        ];
    }
} else if ($isUpdate == 'true' && $did == 0 && $newCohortID != 0) {
    $response = [
        "success" => false,
        "title"   => "Invalid Delivery ID"
    ];
} else if ($isUpdate == 'true' && $did == 0 && $newCohortID == 0) {
    $response = [
        "success" => false,
        "title"   => "Invalid Delivery ID & New Cohort ID"
    ];
} else if ($newCohortID == 0) {
    $response = [
        "success" => false,
        "title"   => "Invalid New Cohort ID"
    ];
} else {
    $response = [
        "success" => false,
        "title"   => "Error encountered determining process action"
    ];
}

echo json_encode($response);
