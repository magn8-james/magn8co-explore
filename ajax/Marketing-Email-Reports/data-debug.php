<?php
// Place this in the same directory as fetch-event-details.php
require_once '../../load.php';
header('Content-Type: application/json');

// Test database connectivity
$testResults = [];

try {
    // Test 1: Check if database connection works at all
    $testQuery = "SELECT 1 as test";
    $result = $scdb->get_var($testQuery);
    $testResults['basicConnection'] = ($result === '1');

    // Test 2: Check if sendgrid_event_tracking table exists
    $tableCheck = $scdb->get_var("SHOW TABLES LIKE 'sendgrid_event_tracking'");
    $testResults['tableExists'] = !empty($tableCheck);

    if ($testResults['tableExists']) {
        // Test 3: Check table structure
        $columns = $scdb->get_results("SHOW COLUMNS FROM sendgrid_event_tracking");
        $testResults['columns'] = [];

        foreach ($columns as $column) {
            $testResults['columns'][] = [
                'name' => $column->Field,
                'type' => $column->Type
            ];
        }

        // Test 4: Check if table has any records
        $recordCount = $scdb->get_var("SELECT COUNT(*) FROM sendgrid_event_tracking");
        $testResults['totalRecords'] = intval($recordCount);

        // Test 5: Get sample groupIDs that exist in the table
        $groupIDs = $scdb->get_col("SELECT DISTINCT groupID FROM sendgrid_event_tracking LIMIT 5");
        $testResults['sampleGroupIDs'] = $groupIDs;

        // Test 6: Check date format in the table
        $dates = $scdb->get_col("SELECT DISTINCT eventTimestamp FROM sendgrid_event_tracking LIMIT 5");
        $testResults['sampleDates'] = $dates;

        // Test 7: Check for recent data (last 90 days)
        $ninetyDaysAgo = date('Y-m-d H:i:s', strtotime("-90 days"));
        $recentCount = $scdb->get_var("SELECT COUNT(*) FROM sendgrid_event_tracking WHERE eventTimestamp >= '$ninetyDaysAgo'");
        $testResults['recentRecords'] = intval($recentCount);
    }

    echo json_encode([
        'success' => true,
        'results' => $testResults
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'results' => $testResults
    ]);
}
