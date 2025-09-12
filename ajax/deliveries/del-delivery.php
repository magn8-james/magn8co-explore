<?php
include '../../load.php';

header('Content-Type: application/json');

$did = isset($_POST['did']) ? (int)$_POST['did'] : 0;
$cohortList = $scdb->get_var("SELECT cohortList FROM deliveries WHERE ID = '" . $did . "';");

if ($cohortList && $cohortList != '') {
    log_activity("Attempt Failed to Delete Delivery", ['DeliveryID' => $did], "deliveries");
    $response = [
        "icon" => "error",
        "text" => "Cannot delete delivery - please delete all associated cohorts first."
    ];
} else {
    $deleted = $scdb->query("UPDATE deliveries SET active = 0 WHERE ID = '" . $did . "';");
    log_activity("Delivery Deleted", ['DeliveryID' => $did], "deliveries");
    $response = [
        "icon" => "success",
        "text" => "Delivery has been deleted."
    ];
}

echo json_encode($response);
