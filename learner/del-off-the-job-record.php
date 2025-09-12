<?php
include "load-learner.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recordId = intval($_POST['id']);

    if ($recordId) {
        // Perform the soft delete by setting the 'active' column to 0
        $query = "UPDATE off_the_job_learner_answers SET active = 0 WHERE ID = " . $recordId;
        $updated = $scdb->query($query);

        if ($updated) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'failure', 'message' => 'Database error.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid ID']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
