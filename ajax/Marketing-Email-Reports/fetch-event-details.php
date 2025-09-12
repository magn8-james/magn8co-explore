<?php
require_once '../../load.php';



header('Content-Type: application/json');

// Get parameters
$groupID = isset($_GET['groupID']) ? intval($_GET['groupID']) : 0;
$days = isset($_GET['days']) ? intval($_GET['days']) : 30;

if ($groupID === 0) {
    echo json_encode([
        'error' => 'Invalid group ID',
        'data' => []
    ]);
    exit;
}

// Calculate date range
$endDate = date('Y-m-d H:i:s');
$startDate = date('Y-m-d H:i:s', strtotime("-$days days"));

try {
    // Get events from tracking table
    // $query = "
    //     SELECT 
    //         emailAddress,
    //         eventType,
    //         eventTimestamp,
    //         eventStatus,
    //         userAgent,
    //         ipAddress,
    //         clickURL
    //     FROM sendgrid_event_tracking
    //     WHERE groupID = $groupID
    //     AND eventTimestamp BETWEEN '$startDate' AND '$endDate'
    //     ORDER BY eventTimestamp DESC
    // ";


    // REMOVED DATE CONSTRAINTS - Get all events for this group ID
    $query = "
        SELECT 
            emailAddress,
            eventType,
            eventTimestamp,
            eventStatus,
            userAgent,
            ipAddress,
            clickURL
        FROM sendgrid_event_tracking
        WHERE groupID = $groupID
        ORDER BY eventTimestamp DESC
    ";




    $events = $scdb->get_results($query);

    if (!$events) {
        $events = [];
    }




    // Format data for DataTables
    $data = [];
    foreach ($events as $event) {
        $data[] = [
            'emailAddress' => $event->emailAddress,
            'eventType' => ucfirst($event->eventType),
            'eventTimestamp' => $event->eventTimestamp,
            'eventStatus' => $event->eventStatus ?: '-',
            'userAgent' => $event->userAgent ?: 'Unknown',
            'ipAddress' => $event->ipAddress,
            'clickURL' => $event->clickURL
        ];
    }

    // Get top clicked links
    $topLinksQuery = "
SELECT 
    clickURL,
    COUNT(*) as click_count
FROM sendgrid_event_tracking
WHERE groupID = $groupID 
AND eventType = 'click'
AND eventTimestamp BETWEEN '$startDate' AND '$endDate'
AND clickURL IS NOT NULL
GROUP BY clickURL
ORDER BY click_count DESC
LIMIT 3
";

    $topLinks = $scdb->get_results($topLinksQuery);

    // Add top links to the response
    $response = [
        'draw' => isset($_GET['draw']) ? intval($_GET['draw']) : 1,
        'recordsTotal' => count($data),
        'recordsFiltered' => count($data),
        'data' => $data,
        'topLinks' => array_map(function ($link) {
            return [
                'url' => $link->clickURL,
                'clicks' => $link->click_count
            ];
        }, $topLinks ?: [])
    ];

    echo json_encode($response);
} catch (Exception $e) {
    error_log("Error in fetch-event-details.php: " . $e->getMessage());
    echo json_encode([
        'error' => 'Database error occurred',
        'data' => []
    ]);
}
