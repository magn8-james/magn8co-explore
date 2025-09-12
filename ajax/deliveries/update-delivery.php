<?php
include '../../load.php';

header('Content-Type: application/json');

$isUpdate     = isset($_POST['isUpdate'])     ? addslashes($_POST['isUpdate'])     : 'false'; // json_encode sets this to a string
$did          = isset($_POST['did'])          ? addslashes($_POST['did'])          : 0;
$deliveryName = isset($_POST['deliveryName']) ? addslashes($_POST['deliveryName']) : '';
$cohortList   = isset($_POST['cohortList'])   ? addslashes($_POST['cohortList'])   : '';

if ($isUpdate == 'true' && $did != 0) {
    $delivery = $scdb->get_row("SELECT * FROM deliveries WHERE ID = '" . $did . "';");
    $updated = $scdb->query("UPDATE deliveries SET deliveryName = '" . $deliveryName . "', cohortList = '" . $cohortList . "' WHERE ID = '" . $did . "';");
    log_activity("Delivery Updated", $did, 'deliveries', ['deliveryNameFrom' => $delivery->deliveryName, 'deliveryNameTo' => $deliveryName, 'cohortListFrom' => $delivery->cohortList, 'cohortListTo' => $cohortList]);

    $response = [
        "success" => true,
        "title"   => "Delivery information has been updated!",
        "did"     => $did
    ];
} else if ($isUpdate == 'false') {
    $inserted = $scdb->insert(
        'deliveries',
        [
            'deliveryName' => $deliveryName,
            'cohortList'   => $cohortList
        ]
    );
    $did = $scdb->getInsert_Id();
    log_activity("Delivery Created", $did, 'deliveries', ['deliveryName' => $deliveryName, 'cohortList' => $cohortList]);

    if ($did != 0) {
        $cohortIDs = explode(',', $cohortList);
        foreach ($cohortIDs as $cohortID) {
            $updated = $scdb->query("UPDATE course_cohorts SET deliveryID = '" . $did . "' WHERE ID = '" . $cohortID . "';");
            log_activity("Cohort Added to Delivery", $cohortID, 'course_cohorts', ["DeliveryID" => $did]);
        }

        $response = [
            "success" => true,
            "title"   => "Delivery has been created!",
            "did"     => $did
        ];
    } else {
        $response = [
            "success" => false,
            "title"   => "Error encountered inserting delivery record"
        ];
    }
} else if ($isUpdate == 'true' && $did == 0) {
    $response = [
        "success" => false,
        "title"   => "Invalid Delivery ID"
    ];
} else {
    $response = [
        "success" => false,
        "title"   => "Error encountered determining process action"
    ];
}

echo json_encode($response);
