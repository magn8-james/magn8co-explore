<?php
include '../../load.php';


//params
$draw = intval($_POST['draw']);
$start = intval($_POST['start']);
$length = intval($_POST['length']);
$orderColumnIndex = $_POST['order'][0]['column'];
$orderDir = $_POST['order'][0]['dir'];
$searchValue = $_POST['searchValue'];

$conditions = $_POST['conditions'];

// Map the order column index to the actual column name
$columns = [
    0 => 'CONCAT(l.firstName, " ", l.lastName)',
    1 => 'GROUP_CONCAT(DISTINCT CONCAT(ld.ID, ":", ft.type))'
];

$orderColumn = $columns[$orderColumnIndex];

//build the base query
$baseQuery = "
    SELECT 
        CONCAT(l.firstName, ' ', l.lastName) AS `fullName`,
        GROUP_CONCAT(DISTINCT CONCAT(ld.ID, ':', ft.type)) AS `docFileTypes`
    FROM leads AS l
    LEFT JOIN learner_docs AS ld ON l.ID = ld.leadID
    LEFT JOIN file_types AS ft ON ld.fileType = ft.ID
    LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID
    LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID
    WHERE l.active = 1 AND ld.signatureStage = 2 AND ld.active = 1
";

//apply search filter
if (!empty($searchValue)) {
    $searchValueEscaped = $scdb->escape($searchValue);
    $baseQuery .= " AND (
        l.firstName LIKE '%$searchValueEscaped%' OR 
        l.lastName LIKE '%$searchValueEscaped%' OR 
        CONCAT(l.firstName, ' ', l.lastName) LIKE '%$searchValueEscaped%' OR
        ft.type LIKE '%$searchValueEscaped%'
    )";
}

// add conditions
$baseQuery .= $conditions;

//add GROUP BY clause
$baseQuery .= " GROUP BY l.ID";

//count total records before filtering
$totalRecords = $scdb->get_var("
    SELECT
        COUNT(DISTINCT l.ID) 
    FROM leads AS l
    LEFT JOIN learner_docs AS ld ON l.ID = ld.leadID
    LEFT JOIN file_types AS ft ON ld.fileType = ft.ID
    LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID
    LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID
    WHERE l.active = 1 AND ld.signatureStage = 2 AND ld.active = 1 " . $conditions . ";
");

//apply ordering and limit
$baseQuery .= " ORDER BY $orderColumn $orderDir LIMIT $start, $length";

//fetch data
$dataResult = $scdb->get_results($baseQuery);

//prepare data for DataTables
$data = [];
foreach ($dataResult as $row) {
    $data[] = [
        'Learner Name' => stripslashes($row->fullName),
        'Doc Type' => $row->docFileTypes
    ];
}

//prepare ajax response
$response = [
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalRecords,
    "data" => $data
];

//return thhe JSON response
header('Content-Type: application/json');
echo json_encode($response);
