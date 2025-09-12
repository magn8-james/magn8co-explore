<?php
include '../load_api.php';
error_reporting(E_ALL);
ini_set("display_errors", 1);

$deliveryIDs = $scdb->get_col("SELECT ID FROM deliveries ORDER BY ID ASC;");
$i = 1;

foreach ($deliveryIDs as $deliveryID) {
    $updated = $scdb->query("UPDATE deliveries SET deliveryName = 'Delivery " . $i . "' WHERE ID = '" . $deliveryID . "';");

    $i++;
}
