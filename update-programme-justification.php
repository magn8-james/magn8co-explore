<?php

include 'load.php';

header('Content-Type: application/json');

//check if leadID is set in the POST request
if (!isset($_POST['leadID'])) {
    echo json_encode(['status' => 'error', 'message' => 'Lead ID is missing']);
    exit;
}

$cus = $_POST['leadID'];

//fetch the existing row for the given leadID
$row = $scdb->get_row("SELECT * FROM learner_programme_justification WHERE leadID = $cus");

$summary = isset($_POST['summary']) ? $_POST['summary'] : 'NULL';
$support = isset($_POST['support']) ? $_POST['support'] : 'NULL';

if ($row) {
    //update the existing row
    $updated = $scdb->query("UPDATE learner_programme_justification SET summary = '$summary', support = '$support' WHERE leadID = $cus");
    if ($updated === false) {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update programme justification.']);
        exit;
    } else {
        $scdb->insert('learner_history', [
            'leadID' => $cus,
            'action' => "Updated Programme Justification",
            'userID' => $auid
        ]);
    }
} else {
    //insert a new row
    $inserted = $scdb->insert('learner_programme_justification', [
        'leadID' => $cus,
        'summary' => $summary,
        'support' => $support
    ]);
    if ($inserted === false) {
        echo json_encode(['status' => 'error', 'message' => 'Failed to insert programme justification.']);
        exit;
    } else {
        $scdb->insert('learner_history', [
            'leadID' => $cus,
            'action' => "Inserted Programme Justification",
            'userID' => $auid
        ]);
    }
}

//return a success response
echo json_encode(['status' => 'success']);
