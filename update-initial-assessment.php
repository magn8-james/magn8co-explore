<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$cus = getCustomer();
$cid = $cus['ID'];

// array of subjects
$subjects = ['english', 'maths', 'ict'];

$errors = [];

foreach ($subjects as $subject) {
    // check if the entry exists for the specific subject
    $exists = $scdb->get_row("SELECT * FROM learner_initial_assessments WHERE leadID = '" . $cid . "' AND subject = '" . $subject . "'");

    $result = isset($_POST['initial_assessment'][$subject]['result']) ? $_POST['initial_assessment'][$subject]['result'] : null;
    $date = isset($_POST['initial_assessment'][$subject]['date']) ? $_POST['initial_assessment'][$subject]['date'] : null;
    $comment = isset($_POST['initial_assessment'][$subject]['comment']) ? $_POST['initial_assessment'][$subject]['comment'] : null;

    if ($exists) {
        // if the entry exists, update it
        $updated = $scdb->query("UPDATE learner_initial_assessments SET result = '" . $result . "', date = '" . $date . "', comment = '" . $comment . "' WHERE leadID = " . $cid . " AND subject = '" . $subject . "';");
        if ($updated === false) {
            $errors[] = "Failed to update {$subject}.";
        } else {
            $scdb->insert('learner_history', [
                'leadID' => $cid,
                'action' => "Updated Initial Assessment for {$subject}",
                'userID' => $auid
            ]);
        }
    } else {
        // if the entry does not exist, insert it
        $inserted = $scdb->insert(
            'learner_initial_assessments',
            [
                'leadID' => $cid,
                'subject' => $subject,
                'result' => $result,
                'date' => $date,
                'comment' => $comment
            ]
        );
        if ($inserted === false) {
            $errors[] = "Failed to insert {$subject}.";
        } else {
            $scdb->insert('learner_history', [
                'leadID' => $cid,
                'action' => "Inserted Initial Assessment for {$subject}",
                'userID' => $auid
            ]);
        }
    }
}

if (empty($errors)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => $errors]);
}
