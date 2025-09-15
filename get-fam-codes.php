<?php
include 'load.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['famType'])) {
    $famType = $_POST['famType'];
    //query the appropriate table based on the FAM type
    $tableName = "ilr_LearnDelFAMType_" . $famType;
    //get results as array to ensure proper JSON encoding
    $results = $scdb->get_results("SELECT code, be_display FROM {$tableName} ORDER BY code ASC", ARRAY_A);
    if ($results === null) {
        $results = [];
    }

    //return JSON response with proper headers
    header('Content-Type: application/json');
    header('Cache-Control: no-cache, must-revalidate');
    echo json_encode($results);
    exit;
} else {
    //return empty array if no FAM type provided
    header('Content-Type: application/json');
    echo json_encode([]);
    exit;
}
