<?php
include "load.php";
//get the leadid/flgid from the post and the activity type
$activityType = isset($_POST['activityType']) ? $_POST['activityType'] : "";
$leadID = isset($_POST['leadID']) ? $_POST['leadID'] : 0;

//handle the case of not assigned as this is not empty in data base
if ($activityType == "Not Assigned") {
    $activityType = "";
}
//fetch notes from the database based on leadID and activityType
$notes = $scdb->get_results("SELECT * FROM flg_activity_dump WHERE leadid = '" . $leadID . "' AND type = '" . $activityType . "'");

//check the database response 
if ($notes === null) {
    //error_log("No notes found for leadID: $leadID and activityType: $activityType");
    echo json_encode(['error' => 'No notes found']);
} else {
    //error_log("Notes found: " . print_r($notes, true));

    //send notes back in json format 
    echo json_encode($notes);
}
