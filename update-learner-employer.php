<?php
include 'load.php';

$currentEmployer = $scdb->get_var("SELECT e.companyName FROM employers AS e LEFT JOIN leads AS l ON e.ID = l.employerID WHERE l.ID = '" . $_POST['learnerID'] . "';");
$newEmployer = $scdb->get_var("SELECT companyName FROM employers WHERE ID = '" . $_POST['employerID'] . "';");

$updated = $scdb->query("UPDATE leads SET employerID = '" . $_POST['employerID'] . "' WHERE ID = '" . $_POST['learnerID'] . "';");

$inserted = $scdb->insert('learner_history',
[
    'leadID' => $_POST['learnerID'],
    'action' => "Learner's employer manually changed from " . $currentEmployer . " to " . $newEmployer . "",
    'userID' => $auid
]);

echo true;