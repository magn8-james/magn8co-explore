<?php
require_once '../../load.php';

header('Content-Type: application/json');

// Get parameters
$groupID = isset($_GET['groupID']) ? intval($_GET['groupID']) : 0;
$email = isset($_GET['email']) ? $_GET['email'] : '';

if ($groupID === 0 || empty($email)) {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid parameters'
    ]);
    exit;
}

try {
    // Get all events for this email address in chronological order
    $query = "
    SELECT 
        t1.*,
        EXISTS (
            SELECT 1 FROM sendgrid_event_tracking t2 
            WHERE t2.emailAddress = t1.emailAddress 
            AND t2.eventType = 'open'
            AND t2.eventTimestamp <= t1.eventTimestamp
        ) as had_prior_open
    FROM sendgrid_event_tracking t1
    WHERE t1.groupID = $groupID
    AND t1.emailAddress = '" . $scdb->escape($email) . "'
    ORDER BY t1.eventTimestamp ASC
";

    $events = $scdb->get_results($query);

    if (!$events) {
        $events = [];
    }

    // Format the events data
    $formattedEvents = [];
    foreach ($events as $event) {
        $formattedEvents[] = [
            'eventType' => ucfirst($event->eventType),
            'eventTimestamp' => $event->eventTimestamp,
            'eventStatus' => $event->eventStatus,
            'userAgent' => $event->userAgent,
            'ipAddress' => $event->ipAddress,
            'clickURL' => $event->clickURL,
            'rawData' => json_decode($event->rawEventData, true)
        ];
    }

    echo json_encode([
        'success' => true,
        'data' => $formattedEvents
    ]);
} catch (Exception $e) {
    error_log("Error in fetch-email-timeline.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'error' => 'Database error occurred'
    ]);
}
