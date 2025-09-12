<?php
include 'load.php';

//params
$draw = intval($_POST['draw']);
$start = intval($_POST['start']) ? intval($_POST['start']) : '0';
$length = isset($_POST['length']) ? intval($_POST['length']) : '50';
$orderColumnIndex = isset($_POST['order'][0]['column']) ? $_POST['order'][0]['column'] : '7';
$orderDir = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'DESC';
$searchValue = $_POST['searchValue'];

$where_date = stripslashes($_POST['where_date']);
$and_campaign = stripslashes($_POST['and_campaign']);

// Map the order column index to the actual column name
$columns = [
    0 => 'api.campaignID',
    1 => 'api.campaignName',
    2 => 'cpc.courseName',
    3 => 'cpc.area',
    4 => 'api.clicks',
    5 => 'api.totalCPC',
    6 => 'averageCPC',
    7 => 'api.date'
];

$orderColumn = $columns[$orderColumnIndex];


if ($and_campaign != "")
{
    // Base Query for when campaign is selected
    $baseQuery = "
        SELECT
            api.campaignID,
            api.campaignName,
            cpc.courseName,
            cpc.area,
            api.clicks,
            ROUND(api.totalCPC, 4) AS `totalCPC`,
            IF((api.clicks != 0 OR api.totalCPC != 0), ROUND(api.totalCPC / api.clicks, 4), ROUND(0, 4)) AS `averageCPC`,
            DATE_FORMAT(api.date, '%d/%m/%Y') AS `date`
        FROM api_spend AS api
        LEFT JOIN campaign_courses AS cpc ON api.campaignID = cpc.campaignID
    ";

    // Apply conditions
    $baseQuery .= $where_date . $and_campaign;

    // Apply search filter
    if (!empty($searchValue)) {
        $searchValueEscaped = $scdb->escape($searchValue);
        $baseQuery .= " AND (
            api.campaignID LIKE '%$searchValueEscaped%' OR 
            api.campaignName LIKE '%$searchValueEscaped%' OR 
            cpc.courseName LIKE '%$searchValueEscaped%' OR
            cpc.area LIKE '%$searchValueEscaped%' OR
            api.clicks LIKE '%$searchValueEscaped%' OR 
            api.totalCPC LIKE '%$searchValueEscaped%' OR 
            averageCPC LIKE '%$searchValueEscaped%' OR 
            DATE_FORMAT(api.date, '%d/%m/%Y') LIKE '%$searchValueEscaped%'
        )";
    }

    // Apply grouping
    $baseQuery .= " GROUP BY api.campaignID, api.date";
}
else
{
    // Base Query for when campaign is selected
    $baseQuery = "
        SELECT
            api.campaignID,
            api.campaignName,
            cpc.courseName,
            cpc.area,
            SUM(api.clicks) AS `clicks`,
            ROUND(SUM(api.totalCPC), 4) AS `totalCPC`,
            ROUND(SUM(IF((api.clicks != 0 OR api.totalCPC != 0), api.totalCPC / api.clicks, 0)), 4) AS `averageCPC`,
            'Not Applicable' AS `date`
        FROM api_spend AS api
        LEFT JOIN campaign_courses AS cpc ON api.campaignID = cpc.campaignID
    ";

    // Apply conditions
    $baseQuery .= $where_date . $and_campaign;

    // Apply search filter
    if (!empty($searchValue)) {
        $searchValueEscaped = $scdb->escape($searchValue);
        $baseQuery .= " AND (
            api.campaignID LIKE '%$searchValueEscaped%' OR 
            api.campaignName LIKE '%$searchValueEscaped%' OR 
            cpc.courseName LIKE '%$searchValueEscaped%' OR
            cpc.area LIKE '%$searchValueEscaped%' OR
            api.clicks LIKE '%$searchValueEscaped%' OR 
            api.totalCPC LIKE '%$searchValueEscaped%' OR 
            averageCPC LIKE '%$searchValueEscaped%' OR 
            DATE_FORMAT(api.date, '%d/%m/%Y') LIKE '%$searchValueEscaped%'
        )";
    }

    // Apply grouping
    $baseQuery .= " GROUP BY api.campaignID";
}

//count total records before filtering
$totalRecords = $scdb->get_var("SELECT COUNT(DISTINCT ID) FROM api_spend AS api " . $conditions . ";");

//count total records after filtering
$totalFilteredResult = $scdb->get_row("SELECT COUNT(*) as total FROM ($baseQuery) as temp");
$totalFiltered = $totalFilteredResult->total;

//modify the ORDER BY clause based on the selected column
$baseQuery .= " ORDER BY $orderColumn $orderDir LIMIT $start, $length";

//fetch data
$dataResult = $scdb->get_results($baseQuery);

//prepare data for DataTables
$data = [];
foreach ($dataResult as $row) {
    $data[] = [
        'campaignID' => stripslashes($row->campaignID),
        'campaignName' => stripslashes($row->campaignName),
        'courseName' => stripslashes($row->courseName),
        'area' => stripslashes($row->area),
        'clicks' => stripslashes($row->clicks),
        'totalCost' => stripslashes($row->totalCPC),
        'averageCPC' => stripslashes($row->averageCPC),
        'date' => $row->date
    ];
}

//prepare ajax response
$response = [
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
];

// var_dump($baseQuery, $response);

//return thhe JSON response
header('Content-Type: application/json');
echo json_encode($response);
