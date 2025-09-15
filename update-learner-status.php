<?php
include 'load.php';

$currentStatus = $scdb->get_var("SELECT s.status FROM status AS s LEFT JOIN leads AS l ON s.ID = l.status WHERE l.ID = '" . $_POST['learnerID'] . "';");
$newStatus = $scdb->get_var("SELECT status FROM status WHERE id = '" . $_POST['statusID'] . "';");
$now = date('Y-m-d H:i:s');

$updated = $scdb->query("UPDATE leads SET status = '" . $_POST['statusID'] . "', statusUpdate = '" . $now . "' WHERE ID = '" . $_POST['learnerID'] . "';");

$inserted = $scdb->insert('learner_history',
[
    'leadID' => $_POST['learnerID'],
    'action' => "Learner status manually changed from " . $currentStatus . " to " . $newStatus . "",
    'userID' => $auid
]);

echo true;