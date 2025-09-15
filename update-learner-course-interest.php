<?php
include 'load.php';

$currentInterest = $scdb->get_var("SELECT ci.name FROM course_interests AS ci LEFT JOIN leads AS l ON ci.ID = l.courseChosen WHERE l.ID = '" . $_POST['learnerID'] . "';");
$newInterest = $scdb->get_var("SELECT name FROM course_interests WHERE ID = '" . $_POST['interestID'] . "';");

$updated = $scdb->query("UPDATE leads SET courseChosen = '" . $_POST['interestID'] . "' WHERE ID = '" . $_POST['learnerID'] . "';");

$inserted = $scdb->insert('learner_history',
[
    'leadID' => $_POST['learnerID'],
    'action' => "Learner's course interst manually changed from " . $currentInterst . " to " . $newInterest . "",
    'userID' => $auid
]);

echo true;