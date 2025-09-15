<?php

include 'load.php';

// Set the content type to JSON
header('Content-Type: application/json');

if (!isset($_POST['leadID'])) {
    echo json_encode(['status' => 'error', 'message' => 'Lead ID is missing']);
    exit;
}

$cus = $_POST['leadID'];

if (!$cus) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Lead ID']);
    exit;
}

// Delete existing prior learning entries for this leadID
$scdb->query("DELETE FROM learner_prior_learning WHERE leadID = $cus");

$errors = [];

foreach ($_POST['prior_learning'] as $learning) {
    $inserted = $scdb->insert('learner_prior_learning', array_merge($learning, [
        'leadID' => $cus,
    ]));

    if ($inserted === false) {
        $errors[] = "Failed to insert prior learning entry.";
    }
}

if (empty($errors)) {
    $scdb->insert('learner_history', [
        'leadID' => $cus,
        'action' => "Updated Prior Learning",
        'userID' => $auid 
    ]);
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => $errors]);
}
