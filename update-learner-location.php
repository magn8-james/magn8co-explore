<?php
include 'load.php';

$currentLocation = $scdb->get_var("SELECT learnerLocation FROM leads WHERE l.ID = '" . $_POST['learnerID'] . "';");
$newLocation = $_POST['location'];

$updated = $scdb->query("UPDATE leads SET learnerLocation = '" . $_POST['location'] . "' WHERE ID = '" . $_POST['learnerID'] . "';");

$inserted = $scdb->insert('learner_history',
[
    'leadID' => $_POST['learnerID'],
    'action' => "Learner location manually changed from " . $currentLocation . " to " . $newLocation . "",
    'userID' => $auid
]);

echo true;