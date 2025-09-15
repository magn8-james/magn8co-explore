<?php
include 'load.php';

header('Content-Type: application/json');

$response = ['success' => false, 'error' => 'Unknown error'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['interviewID'])) {
    $interviewID = intval($_POST['interviewID']);

    $result = $scdb->query("UPDATE learner_interviews SET active = 0 WHERE ID = $interviewID");

    if ($result) {
        $response['success'] = true;
        unset($response['error']);
    } else {
        $response['error'] = 'Failed to update the record in the database';
    }
} else {
    $response['error'] = 'Invalid request';
}

echo json_encode($response);
exit();
