<?php
include 'load.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['taskID'])) {
    $taskID = $_POST['taskID'];

    $updated = $scdb->query("UPDATE user_tasks SET status = '1' WHERE ID = '" . $taskID . "';");

    if ($updated)
    {
        echo json_encode(['success' => true]);
    }
    else
    {
        echo json_encode(['error' => 'Failed to mark task as complete']);
    }
}