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
    1 => 'lcs.status',
    2 => 'l.emailAddress',
    3 => 'l.tel',
    4 => 'c.courseName',
    5 => 'cc.cohortNumber',
    6 => 'car.startDate',
    7 => 'CONCAT(au.firstName, " ", au.lastName)'
];

$orderColumn = $columns[$orderColumnIndex];

//build the base query
$baseQuery = "
    SELECT 
        l.ID AS `leadID`
        , CONCAT(l.firstName, ' ', l.lastName) AS `Learner`
        , IF((lcs.status IS NOT NULL) AND (lcs.status != ''), lcs.status, 'N/A') AS `Status`
        , IF((l.emailAddress IS NOT NULL) AND (l.emailAddress != ''), l.emailAddress, 'N/A') AS `Email`
        , IF((l.tel IS NOT NULL) AND (l.tel != ''), l.tel, 'N/A') AS `Tel`
        , c.ID AS `courseID`
        , IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `Course`
        , cc.ID AS `cohortID`
        , IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `Cohort`
        , IF(MIN(car.startDate) IS NOT NULL AND MIN(car.startDate) != 0, DATE_FORMAT(FROM_UNIXTIME(MIN(car.startDate)), '%d/%m/%Y'), 'N/A') AS `StartDate`
        , IF(au.firstName IS NOT NULL AND au.firstName != '', CONCAT(au.firstName, ' ', au.lastName), 'N/A') AS `LOC`
    FROM onboarding_coach_cohorts AS occ
    LEFT JOIN course_cohorts AS cc ON occ.cohortID = cc.ID
    LEFT JOIN cohort_aims AS ca ON cc.ID = ca.cohortID
    LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID
    LEFT JOIN leads AS l ON lc.learnerID = l.ID
    LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID
    LEFT JOIN courses AS c ON cc.courseID = c.ID
    LEFT JOIN cohort_aims_results AS car ON (lc.cohortID = car.cohortID AND lc.learnerID = car.learnerID)
    LEFT JOIN admin_users AS au ON occ.userID = au.userID
    LEFT JOIN (SELECT learnerID, cohortAimID, COUNT(DISTINCT regDate) AS `days` FROM cohort_aim_register GROUP BY learnerID, cohortAimID) AS d ON (lc.learnerID = d.learnerID AND ca.ID = d.cohortAimID)
    WHERE cc.active = 1 AND lc.learnerID > 0 AND (lc.startILPLink != '' AND lc.startILPStatus != 1) AND (DATE(FROM_UNIXTIME(car.startDate)) BETWEEN CURDATE() AND CURDATE() + INTERVAL 7 DAY) AND car.compStatus NOT IN (3, 6) AND lc.lcStatus != 16
";

//apply search filter
if (!empty($searchValue)) {
    $searchValueEscaped = $scdb->escape($searchValue);
    $baseQuery .= " AND (
        l.firstName LIKE '%$searchValueEscaped%' OR 
        l.lastName LIKE '%$searchValueEscaped%' OR 
        CONCAT(l.firstName, ' ', l.lastName) LIKE '%$searchValueEscaped%' OR OR 
        lcs.status LIKE '%$searchValueEscaped%' OR
        l.emailAddress LIKE '%$searchValueEscaped%' OR 
        l.tel LIKE '%$searchValueEscaped%' OR 
        c.courseName LIKE '%$searchValueEscaped%' OR 
        cc.cohortNumber LIKE '%$searchValueEscaped%' OR
        DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%d/%m/%Y') LIKE '%$searchValueEscaped%' OR
        au.firstName LIKE '%$searchValueEscaped%' OR
        au.lastName LIKE '%$searchValueEscaped%' OR
        CONCAT(au.firstName, ' ', au.lastName) LIKE '%$searchValueEscaped%'
    )";
}

// add conditions
$baseQuery .= $conditions;

//add GROUP BY clause
$baseQuery .= " GROUP BY lc.learnerID";

//count total records before filtering
$totalRecords = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM onboarding_coach_cohorts AS occ LEFT JOIN course_cohorts AS cc ON occ.cohortID = cc.ID LEFT JOIN cohort_aims AS ca ON cc.ID = ca.cohortID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID LEFT JOIN cohort_aims_results AS car ON (lc.cohortID = car.cohortID AND lc.learnerID = car.learnerID) LEFT JOIN (SELECT learnerID, cohortAimID, COUNT(DISTINCT regDate) AS `days` FROM cohort_aim_register GROUP BY learnerID, cohortAimID) AS d ON (lc.learnerID = d.learnerID AND ca.ID = d.cohortAimID) WHERE cc.active = 1 AND lc.learnerID > 0 AND (lc.startILPLink != '' AND lc.startILPStatus != 1) AND (DATE(FROM_UNIXTIME(car.startDate)) BETWEEN CURDATE() AND CURDATE() + INTERVAL 7 DAY) AND car.compStatus NOT IN (3, 6) AND lc.lcStatus != 16 " . $conditions . ";");

//count total records after filtering
$totalFilteredResult = $scdb->get_row("SELECT COUNT(*) as total FROM ($baseQuery) as temp");
$totalFiltered = $totalFilteredResult->total;

$baseQuery .= " ORDER BY $orderColumn $orderDir LIMIT $start, $length";

//fetch data
$dataResult = $scdb->get_results($baseQuery);

//prepare data for DataTables
$data = [];
foreach ($dataResult as $row) {
    $data[] = [
        'Learner' => "<a href=\"get-learner.php?id={$row->leadID}\" target=\"_blank\">" . htmlspecialchars(stripslashes($row->Learner)) . "</a>",
        'Status' => stripslashes($row->Status),
        'Email' => stripslashes($row->Email),
        'Tel' => stripslashes($row->Tel),
        'Course' => "<a href=\"view-course.php?tcid={$row->courseID}\" target=\"_blank\">" . htmlspecialchars(stripslashes($row->Course)) . "</a>",
        'Cohort' => "<a href=\"view-cohort.php?cid={$row->cohortID}\" target=\"_blank\">" . htmlspecialchars(stripslashes($row->Cohort)) . "</a>",
        'StartDate' => stripslashes($row->StartDate),
        'LOC' => stripslashes($row->LOC)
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