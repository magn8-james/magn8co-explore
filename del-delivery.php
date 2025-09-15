<?php
include 'load.php';
$id = isset($_GET['did']) ? (int)$_GET['did'] : 0;

$cohortList = $scdb->get_var("SELECT cohortList FROM deliveries WHERE ID = '" . $id . "';");


if ($cohortList && $cohortList != '') {
    $_SESSION['warning'] = "Cannot delete delivery - please delete all associated cohorts first.";
    header('Location: deliveries.php');
} else {
    $deleted = $scdb->query("UPDATE deliveries SET active = 0 WHERE ID = '" . $id . "';");
    log_activity("Delivery Deleted", ['DeliveryID' => $id], "deliveries", $auid);
    header('Location: deliveries.php');
}
