<?php
include 'load.php';

//$currentOptions = $scdb->get_results(
//    "SELECT 
//        l.status, 
//        l.learnerLocation,
//        ci.name AS courseInterest,
//        CONCAT(au.firstName, ' ', au.lastName) AS `Name`,
//        CONCAT(au2.firstName, ' ', au2.lastName) AS `Careers Coach`,
//        e.companyName AS employer,
//        pe.ID AS export
//    FROM leads AS l
//    LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID
//    LEFT JOIN admin_users AS au ON l.careersCoach = au.userID
//    LEFT JOIN admin_users AS au2 ON l.resourceID = au2.userID
//    LEFT JOIN employers AS e ON l.employerID = e.ID
//    LEFT JOIN pics_export AS pe ON l.ID = pe.leadID
//    WHERE l.ID = '" . $_POST['learnerID'] . "';"
//);
$now = date('Y-m-d H:i:s');

// status
$currentStatus = $scdb->get_var("SELECT s.status FROM status AS s LEFT JOIN leads AS l ON s.ID = l.status WHERE l.ID = '" . $_POST['learnerID'] . "';");
$newStatus = $scdb->get_var("SELECT status FROM status WHERE id = '" . $_POST['status'] . "';");
$updated = $scdb->query("UPDATE leads SET status = '" . $_POST['status'] . "', statusUpdate = '" . $now . "' WHERE ID = '" . $_POST['learnerID'] . "';");
if ($currentStatus != $newStatus) {
    $inserted = $scdb->insert(
        'learner_history',
        [
            'leadID' => $_POST['learnerID'],
            'action' => "Learner status manually changed from " . $currentStatus . " to " . $newStatus . "",
            'userID' => $auid
        ]
    );
    $emCheck = $scdb->get_results("SELECT * FROM emails WHERE statusID = '" . $_POST['status'] . "' AND emType = 2;", ARRAY_A)[0];
    if ($emCheck) {
        include('inc/status-send-email.php');
    }
}

// learner location
$currentLocation = $scdb->get_var("SELECT learnerLocation FROM leads WHERE leads.ID = '" . $_POST['learnerID'] . "';");
$newLocation = $_POST['learnerLocation'];
$updated = $scdb->query("UPDATE leads SET learnerLocation = '" . $newLocation . "' WHERE ID = '" . $_POST['learnerID'] . "';");
if ($currentLocation != $newLocation) {
    $inserted = $scdb->insert(
        'learner_history',
        [
            'leadID' => $_POST['learnerID'],
            'action' => "Learner location manually changed from " . $currentLocation . " to " . $newLocation . "",
            'userID' => $auid
        ]
    );
}

// course interest
$currentInterest = $scdb->get_var("SELECT ci.name FROM course_interests AS ci LEFT JOIN leads AS l ON ci.ID = l.courseChosen WHERE l.ID = '" . $_POST['learnerID'] . "';");
$newInterest = $scdb->get_var("SELECT name FROM course_interests WHERE ID = '" . $_POST['courseInterest'] . "';");
$updated = $scdb->query("UPDATE leads SET courseChosen = '" . $_POST['courseInterest'] . "' WHERE ID = '" . $_POST['learnerID'] . "';");
if ($currentInterest != $newInterest) {
    $inserted = $scdb->insert(
        'learner_history',
        [
            'leadID' => $_POST['learnerID'],
            'action' => "Learner's course interst manually changed from " . $currentInterest . " to " . $newInterest . "",
            'userID' => $auid
        ]
    );
}

// learner owner
$currentOwner = $scdb->get_var("SELECT CONCAT(au.firstName, ' ', au.lastName) AS `Name` FROM admin_users AS au LEFT JOIN leads AS l ON au.userID = l.resourceID WHERE l.ID = '" . $_POST['learnerID'] . "';");
$newOwner = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS `Name` FROM admin_users WHERE userID = '" . $_POST['owner'] . "';");
$updated = $scdb->query("UPDATE leads SET resourceID = '" . $_POST['owner'] . "' WHERE ID = '" . $_POST['learnerID'] . "';");
if ($currentOwner != $newOwner) {
    $inserted = $scdb->insert(
        'learner_history',
        [
            'leadID' => $_POST['learnerID'],
            'action' => "Learner owner manually changed from " . $currentOwner . " to " . $newOwner . "",
            'userID' => $auid
        ]
    );
}

// learner careers coach
$currentCareersCoach = $scdb->get_var("SELECT CONCAT(au.firstName, ' ', au.lastName) AS `Name` FROM admin_users AS au LEFT JOIN leads AS l ON au.userID = l.careersCoach WHERE l.ID = '" . $_POST['learnerID'] . "';");
$newCareersCoach = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS `Name` FROM admin_users WHERE userID = '" . $_POST['careersCoach'] . "';");
$updated = $scdb->query("UPDATE leads SET careersCoach = '" . $_POST['careersCoach'] . "' WHERE ID = '" . $_POST['learnerID'] . "';");
if ($currentCareersCoach != $newCareersCoach) {
    $inserted = $scdb->insert(
        'learner_history',
        [
            'leadID' => $_POST['learnerID'],
            'action' => "Learner's careers coach manually changed from " . $currentCareersCoach . " to " . $newCareersCoach . "",
            'userID' => $auid
        ]
    );
}

// employer
$currentEmployer = $scdb->get_var("SELECT e.companyName FROM employers AS e LEFT JOIN leads AS l ON e.ID = l.employerID WHERE l.ID = '" . $_POST['learnerID'] . "';");
$newEmployer = $scdb->get_var("SELECT companyName FROM employers WHERE ID = '" . $_POST['employer'] . "';");
$updated = $scdb->query("UPDATE leads SET employerID = '" . $_POST['employer'] . "' WHERE ID = '" . $_POST['learnerID'] . "';");
if ($currentEmployer != $newEmployer) {
    $inserted = $scdb->insert(
        'learner_history',
        [
            'leadID' => $_POST['learnerID'],
            'action' => "Learner's employer manually changed from " . $currentEmployer . " to " . $newEmployer . "",
            'userID' => $auid
        ]
    );
}

// export
$exists = $scdb->get_var("SELECT ID FROM pics_export WHERE leadID = '" . $_POST['learnerID'] . "';");
$currentDne = $scdb->get_var("SELECT doNotExportTag FROM pics_export WHERE leadID = '" . $_POST['learnerID'] . "';");
if ($exists) {
    $updated = $scdb->query("
        UPDATE pics_export
        SET
            doNotExportTag = '" . addslashes($_POST['dne']) . "'
        WHERE leadID = '" . $_POST['learnerID'] . "';");
} else {
    $inserted = $scdb->insert(
        'pics_export',
        [
            'leadID' => $_POST['learnerID'],
            'doNotExportTag' => addslashes($_POST['dne'])
        ]
    );
}
if ($currentDne != $_POST['dne']) {
    $inserted = $scdb->insert(
        'learner_history',
        [
            'leadID' => $_POST['learnerID'],
            'action' => "Do Not Export changed to " . addslashes($_POST['dne']) . "",
            'userID' => $auid
        ]
    );
}
