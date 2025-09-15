<?php
include 'load.php';

$currentCareersCoach = $scdb->get_var("SELECT CONCAT(au.firstName, ' ', au.lastName) AS `Name` FROM admin_users AS au LEFT JOIN leads AS l ON au.userID = l.careersCoach WHERE l.ID = '" . $_POST['learnerID'] . "';");
$newCareersCoach = $scdb->get_var("SELECT CONCAT(au.firstName, ' ', au.lastName) AS `Name` FROM admin_users WHERE userID = '" . $_POST['userID'] . "';");

$updated = $scdb->query("UPDATE leads SET careersCoach = '" . $_POST['userID'] . "' WHERE ID = '" . $_POST['learnerID'] . "';");

$inserted = $scdb->insert('learner_history',
[
    'leadID' => $_POST['learnerID'],
    'action' => "Learner's careers coach manually changed from " . $currentCareersCoach . " to " . $newCareersCoach . "",
    'userID' => $auid
]);

echo true;