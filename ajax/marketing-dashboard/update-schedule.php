<?php

include_once '../../load.php';

header('Content-Type: application/json');

try {
    if (!isset($_POST['group_id']) || !isset($_POST['schedule_time'])) {
        throw new Exception('Missing required parameters');
    }

    $groupId = intval($_POST['group_id']);
    $scheduleTime = intval($_POST['schedule_time']);

    // Validate the time is in the future
    if ($scheduleTime <= time()) {
        throw new Exception('Schedule time must be in the future');
    }

    // Set up arguments and conditions for simpleUpdate
    $args = array(
        'scheduleTime' => $scheduleTime
    );

    $conditions = array(
        'emailGroupID' => $groupId
    );

    // Perform the update using simpleUpdate
    $response = simpleUpdate('marketing_emails_queue', $args, $conditions);

    if (!$response) {
        throw new Exception('Failed to update schedule time');
    }

    echo json_encode([
        'success' => true,
        'message' => 'Schedule updated successfully',
        'newScheduleTime' => $scheduleTime,
        'details' => $response
    ]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
