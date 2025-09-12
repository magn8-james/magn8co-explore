<?php
include '../../load.php';


//params
$draw = intval($_POST['draw']);
$start = intval($_POST['start']);
$length = isset($_POST['length']) ? intval($_POST['length']) : 25;
$orderColumnIndex = isset($_POST['order'][0]['column']) ? $_POST['order'][0]['column'] : '0';
$orderDir = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'ASC';
$searchValue = $_POST['searchValue'];

$conditions = $_POST['conditions'];

// Map the order column index to the actual column name
$columns = [
    0 => 'ut.time',
    1 => 'ut.title',
    2 => 'ut.notes',
    3 => 'CONCAT(l.firstName, " ", l.lastName)',
    4 => 'ut.created'
];

$orderColumn = $columns[$orderColumnIndex];

//build the base query
$baseQuery = "
    SELECT
        ut.ID,
        ut.userID,
        IF((ut.time IS NOT NULL) AND (ut.time != 0), ut.time, 'Not Set') AS `ActionBy`,
        IF((ut.title IS NOT NULL) AND (ut.title != ''), ut.title, 'Not Set') AS `Title`,
        IF((ut.notes IS NOT NULL) AND (ut.notes != ''), ut.notes, 'Not Set') AS `Notes`,
        IF((ut.learnerID IS NOT NULL) AND (ut.learnerID != 0), ut.learnerID, '0') AS `leadID`,
        IF((ut.created IS NOT NULL) AND (ut.created != 0), DATE_FORMAT(ut.created, '%d/%m/%Y at %H:%i'), 'Unknown') AS `Created`,
        IF((ut.learnerID IS NOT NULL) AND (ut.learnerID != 0), CONCAT(l.firstName, ' ', l.lastName), 'No Learner Attached') AS `Learner`
    FROM user_tasks AS ut
    LEFT JOIN leads AS l ON ut.learnerID = l.ID
    LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID
    LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID
    WHERE ut.ID > 0 AND ut.status = 0
";

//apply search filter
if (!empty($searchValue)) {
    $searchValueEscaped = $scdb->escape($searchValue);
    $baseQuery .= " AND (
        DATE_FORMAT(FROM_UNIXTIME(ut.time), '%d/%m/%Y %H:%i') LIKE '%$searchValueEscaped%' OR 
        ut.title LIKE '%$searchValueEscaped%' OR 
        ut.notes LIKE '%$searchValueEscaped%' OR
        DATE_FORMAT(FROM_UNIXTIME(ut.created), '%d/%m/%Y %H:%i') LIKE '%$searchValueEscaped%' OR
        CONCAT(l.firstName, ' ', l.lastName) LIKE '%$searchValueEscaped%' OR
        l.firstName LIKE '%$searchValueEscaped%' OR
        l.lastName LIKE '%$searchValueEscaped%'
    )";
}

// add conditions
$baseQuery .= $conditions;

//add GROUP BY clause
$baseQuery .= " GROUP BY ut.ID";

//count total records before filtering
$totalRecords = $scdb->get_var("SELECT COUNT(DISTINCT ut.ID) FROM user_tasks AS ut LEFT JOIN leads AS l ON ut.learnerID = l.ID
    LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID
    LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID WHERE ut.ID > 0 AND ut.status = 0 " . $conditions . ";");

//modify the ORDER BY clause based on the selected column
$baseQuery .= " ORDER BY $orderColumn $orderDir LIMIT $start, $length";

//fetch data
$dataResult = $scdb->get_results($baseQuery);

//prepare data for DataTables
$data = [];
foreach ($dataResult as $row) {
    $data[] = [
        'leadID' => $row->leadID,
        'userID' => $row->userID,
        'ActionBy' => stripslashes($row->ActionBy),
        'Title' => stripslashes($row->Title),
        'Notes' => stripslashes($row->Notes),
        'Learner' => stripslashes($row->Learner),
        'Created' => stripslashes($row->Created),
        'taskID' => $row->ID
    ];
}

//prepare ajax response
$response = [
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalRecords,
    "data" => $data
];

// var_dump($baseQuery, $response);

//return thhe JSON response
header('Content-Type: application/json');
echo json_encode($response);
