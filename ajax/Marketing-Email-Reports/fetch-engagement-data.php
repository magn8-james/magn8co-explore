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

try {
    // Fetch engagement data by date
    $query = "     
    SELECT          
        DATE(eventTimestamp) as eventDate,         
        SUM(CASE WHEN eventType = 'open' THEN 1 ELSE 0 END) AS openCount,
        COUNT(DISTINCT CASE WHEN eventType = 'open' THEN emailAddress END) AS uniqueOpenCount,
        SUM(CASE WHEN eventType = 'click' THEN 1 ELSE 0 END) AS clickCount,
        COUNT(DISTINCT CASE WHEN eventType = 'click' THEN emailAddress END) AS uniqueClickCount,
        SUM(CASE WHEN eventType = 'bounce' THEN 1 ELSE 0 END) AS bounceCount,         
        SUM(CASE WHEN eventType = 'delivered' THEN 1 ELSE 0 END) AS deliveredCount     
    FROM sendgrid_event_tracking     
    WHERE groupID = $groupID     
    AND eventTimestamp >= DATE_SUB(CURRENT_DATE, INTERVAL $days DAY)     
    GROUP BY DATE(eventTimestamp)     
    ORDER BY eventDate ASC ";
    $dailyStats = $scdb->get_results($query);

    // Initialize arrays for data
    $dates = [];
    $opens = [];
    $clicks = [];
    $bounces = [];
    $delivered = [];

    // Fill in missing dates with zeros
    $currentDate = strtotime("-$days days");
    $endDate = time();

    $statsMap = [];
    foreach ($dailyStats as $stat) {
        $statsMap[$stat->eventDate] = $stat;
    }

    while ($currentDate <= $endDate) {
        $dateStr = date('Y-m-d', $currentDate);
        $dates[] = date('M j', $currentDate);

        if (isset($statsMap[$dateStr])) {
            $stat = $statsMap[$dateStr];
            $opens[] = intval($stat->openCount);
            $clicks[] = intval($stat->clickCount);
            $bounces[] = intval($stat->bounceCount);
            $delivered[] = intval($stat->deliveredCount);
        } else {
            $opens[] = 0;
            $clicks[] = 0;
            $bounces[] = 0;
            $delivered[] = 0;
        }

        $currentDate = strtotime('+1 day', $currentDate);
    }

    // Fetch total counts for the filtered date range
    $summaryQuery = "     
    SELECT          
        COUNT(CASE WHEN eventType = 'open' THEN 1 END) as total_opens,
        COUNT(DISTINCT CASE WHEN eventType = 'open' THEN emailAddress END) as unique_opens,
        COUNT(CASE WHEN eventType = 'click' THEN 1 END) as total_clicks,
        COUNT(DISTINCT CASE WHEN eventType = 'click' THEN emailAddress END) as unique_clicks,
        COUNT(CASE WHEN eventType = 'bounce' THEN 1 END) as bounceCount,
        COUNT(CASE WHEN eventType = 'delivered' THEN 1 END) as total_delivered,
        COUNT(CASE WHEN eventType = 'spam' THEN 1 END) as spamReportCount,
        COUNT(CASE WHEN eventType = 'unsubscribe' THEN 1 END) as unsubscribeCount
    FROM sendgrid_event_tracking     
    WHERE groupID = $groupID     
    AND eventTimestamp >= DATE_SUB(CURRENT_DATE, INTERVAL $days DAY) ";

    $summaryData = $scdb->get_row($summaryQuery);
    echo json_encode([
        'success' => true,
        'data' => [
            'labels' => $dates,
            'opens' => $opens,
            'clicks' => $clicks,
            'bounces' => $bounces,
            'delivered' => $delivered,
            'summary' => [
                'total_opens' => $summaryData->total_opens ?: 0,
                'unique_opens' => $summaryData->unique_opens ?: 0,  // Add this
                'total_clicks' => $summaryData->total_clicks ?: 0,
                'unique_clicks' => $summaryData->unique_clicks ?: 0,  // Add this
                'bounceCount' => $summaryData->bounceCount ?: 0,
                'total_delivered' => $summaryData->total_delivered ?: 0,
                'spamReportCount' => $summaryData->spamReportCount ?: 0,
                'unsubscribeCount' => $summaryData->unsubscribeCount ?: 0
            ]
        ]
    ]);
} catch (Exception $e) {
    error_log("Error in fetch-engagement-data.php: " . $e->getMessage());
    echo json_encode([
        'error' => 'Database error occurred',
        'data' => []
    ]);
}
