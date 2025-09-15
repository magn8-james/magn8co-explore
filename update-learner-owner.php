<?php
include 'load.php';

$currentOwner = $scdb->get_var("SELECT CONCAT(au.firstName, ' ', au.lastName) AS `Name` FROM admin_users AS au LEFT JOIN leads AS l ON au.userID = l.resourceID WHERE l.ID = '" . $_POST['learnerID'] . "';");
$newOwner = $scdb->get_var("SELECT CONCAT(au.firstName, ' ', au.lastName) AS `Name` FROM admin_users AS au WHERE au.userID = '" . $_POST['userID'] . "';");

$updated = $scdb->query("UPDATE leads SET resourceID = '" . $_POST['userID'] . "' WHERE ID = '" . $_POST['learnerID'] . "';");

$inserted = $scdb->insert('learner_history',
[
    'leadID' => $_POST['learnerID'],
    'action' => "Learner owner manually changed from " . $currentOwner . " to " . $newOwner . "",
    'userID' => $auid
]);

echo true;