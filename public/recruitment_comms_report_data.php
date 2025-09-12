<?php
include 'load.php';


//params
$draw = intval($_POST['draw']);
$start = intval($_POST['start']);
$length = intval($_POST['length']);
$orderColumnIndex = $_POST['order'][0]['column'];
$orderDir = $_POST['order'][0]['dir'];
$searchValue = $_POST['search']['value'];

// Map the order column index to the actual column name
$columns = [
    'fullName', 
    'exportStatus', 
    'startDate', 
    'courseName', 
    'cohortNumber', 
    'recruiter'
];

$orderColumn = $columns[$orderColumnIndex];

//build the base query
$baseQuery = "
    SELECT
        CONCAT(l.firstName, ' ', l.lastName) AS `fullName`,
        IF(oia.learnerID IS NOT NULL, 'On ILR', 'Not On ILR') AS `exportStatus`,
        IF(lc.start_date != '0000-00-00', DATE_FORMAT(lc.start_date, '%d/%m/%Y'), DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%d/%m/%Y')) AS `startDate`,
        IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `courseName`,
        IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `cohortNumber`,
        IF((au.firstName IS NOT NULL) AND (au.firstName != ''), CONCAT(au.firstName, ' ', au.lastName), 'N/A') AS `recruiter`
    FROM leads AS l
    LEFT JOIN on_ilr_aims AS oia ON l.ID = oia.learnerID
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID
    LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
    LEFT JOIN our_aims AS oa ON ca.aimID = oa.ID
    LEFT JOIN cohort_aims_results AS car ON ca.cohortID = car.cohortID AND oa.ID = car.aimID AND l.ID = car.learnerID
    LEFT JOIN admin_users AS au ON l.resourceID = au.userID
    WHERE l.ID >= 1
";

//apply search filter
// if (!empty($searchValue)) {
//     $searchValueEscaped = $scdb->escape($searchValue);
//     $baseQuery .= " AND (
//         l.firstName LIKE '%$searchValueEscaped%' OR 
//         l.lastName LIKE '%$searchValueEscaped%' OR 
//         c.funderConRef LIKE '%$searchValueEscaped%' OR 
//         oi.ID LIKE '%$searchValueEscaped%' OR 
//         fl.name LIKE '%$searchValueEscaped%' OR 
//         lci.type LIKE '%$searchValueEscaped%'
//     )";
// }

//add GROUP BY clause
$baseQuery .= " GROUP BY l.ID, c.courseName";

//count total records before filtering
$totalRecordsResult = $scdb->get_row("SELECT COUNT(DISTINCT l.ID) as total FROM leads AS l");
$totalRecords = $totalRecordsResult->total;

//count total records after filtering
$totalFilteredResult = $scdb->get_row("SELECT COUNT(*) as total FROM ($baseQuery) as temp");
$totalFiltered = $totalFilteredResult->total;

//apply ordering and limit
$baseQuery .= " ORDER BY $orderColumn $orderDir LIMIT $start, $length";

//fetch data
$dataResult = $scdb->get_results($baseQuery);

//prepare data for DataTables
$data = [];
foreach ($dataResult as $row) {
    $data[] = [
        'fullName' => "<a href=\"get-learner.php?id={$row->leadID}\">" . htmlspecialchars(stripslashes($row->fullName)) . "</a>",
        'exportStatus' => stripslashes($row->exportStatus),
        'startDate' => $row->startDate,
        'courseName' => stripslashes($row->courseName),
        'cohortNumber' => stripslashes($row->cohortNumber),
        'recruiter' => stripslashes($row->recruiter)
    ];
}

//prepare ajax response
$response = [
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
];

//return thhe JSON response
header('Content-Type: application/json');
echo json_encode($response);
