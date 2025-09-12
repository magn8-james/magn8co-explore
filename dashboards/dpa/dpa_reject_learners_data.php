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
    0 => 'l.ID',
    1 => 'CONCAT(l.firstName, " ", l.lastName)',
    2 => 's.status',
    3 => 'l.statusUpdate',
    4 => 'GROUP_CONCAT(DISTINCT c.courseName SEPARATOR ", ")',
    5 => 'cc.cohortNumber',
    6 => 'IF(lc.start_date != "0000-00-00", lc.start_date, car.startDate)',
    7 => 'GROUP_CONCAT(DISTINCT rr.name SEPARATOR ", ")',
    8 => 'CONCAT(au.firstName, " ", au.lastName)'
];

$orderColumn = $columns[$orderColumnIndex];

//build the base query
$baseQuery = "
    SELECT
        l.ID AS `leadID`,
        CONCAT(l.firstName, ' ', l.lastName) AS `Name`,
        IF((s.status IS NOT NULL) AND (s.status != ''), s.status, 'N/A') AS `Status`,
        IF((l.statusUpdate IS NOT NULL) AND (l.statusUpdate != '0000-00-00'), DATE_FORMAT(l.statusUpdate, '%d/%m/%Y'), 'N/A') AS `LastUpdate`,
        IF((l.statusUpdate IS NOT NULL) AND (l.statusUpdate != '0000-00-00'), l.statusUpdate, 'N/A') AS `LastUpdateSort`,
        GROUP_CONCAT(DISTINCT c.courseName SEPARATOR ', ') AS `Courses`, 
        IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `CohortNumber`,
        IF(lc.start_date != '0000-00-00', DATE_FORMAT(lc.start_date, '%d/%m/%Y'), DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%d/%m/%Y')) AS `StartDate`,
        IF(lc.start_date != '0000-00-00', lc.start_date, car.startDate) AS `StartDateSort`,
        IF((au.firstName IS NOT NULL) AND (au.firstName != ''), CONCAT(au.firstName, ' ', au.lastName), 'N/A') AS `Owner`,
        GROUP_CONCAT(DISTINCT rr.name SEPARATOR ', ') AS `RejectionReasons`
    FROM leads AS l
    LEFT JOIN status AS s ON l.status = s.ID
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID 
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
    LEFT JOIN cohort_aims_results AS car ON lc.cohortID = car.cohortID AND ca.aimID = car.aimID AND l.ID = car.learnerID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID
    LEFT JOIN admin_users AS au ON l.resourceID = au.userID
    LEFT JOIN learner_docs AS ld ON l.ID = ld.leadID
    LEFT JOIN rejection_reasons AS rr ON ld.rejectReason = rr.ID
    LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID
    LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID
    WHERE l.active = 1 AND (l.status = 96 OR (l.status = 89 AND rr.active = 1))
";

//apply search filter
if (!empty($searchValue)) {
    $searchValueEscaped = $scdb->escape($searchValue);
    $baseQuery .= " AND (
        l.ID LIKE '%$searchValueEscaped%' OR
        l.firstName LIKE '%$searchValueEscaped%' OR 
        l.lastName LIKE '%$searchValueEscaped%' OR 
        CONCAT(l.firstName, ' ', l.lastName) LIKE '%$searchValueEscaped%' OR
        s.status LIKE '%$searchValueEscaped%' OR
        l.statusUpdate LIKE '%$searchValueEscaped%' OR 
        c.courseName LIKE '%$searchValueEscaped%' OR 
        cc.cohortNumber LIKE '%$searchValueEscaped%' OR 
        lc.start_date LIKE '%$searchValueEscaped%' OR 
        au.firstName LIKE '%$searchValueEscaped%' OR 
        au.lastName LIKE '%$searchValueEscaped%' OR 
        CONCAT(au.firstName, ' ', au.lastName) LIKE '%$searchValueEscaped%' OR 
        rr.name LIKE '%$searchValueEscaped%'
    )";
}

// add conditions
$baseQuery .= $conditions;

//add GROUP BY clause
$baseQuery .= " GROUP BY l.ID";

//count total records before filtering
$totalRecords = $scdb->get_var("SELECT COUNT(DISTINCT l.ID) FROM leads AS l LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID
    LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID LEFT JOIN learner_docs AS ld ON l.ID = ld.leadID LEFT JOIN rejection_reasons AS rr ON ld.rejectReason = rr.ID WHERE l.active = 1 AND (l.status = 96 OR (l.status = 89 AND rr.active = 1)) " . $conditions . ";");

//modify the ORDER BY clause based on the selected column
if ($orderColumnIndex == 3) {
    //special handling for date sorting
    $baseQuery .= " ORDER BY LastUpdateSort $orderDir";
} else if ($orderColumnIndex == 6) {
    //special handling for date sorting
    $baseQuery .= " ORDER BY StartDateSort $orderDir";
} else {
    $baseQuery .= " ORDER BY $orderColumn $orderDir";
}

$baseQuery .= " LIMIT $start, $length";

//fetch data
$dataResult = $scdb->get_results($baseQuery);

//prepare data for DataTables
$data = [];
foreach ($dataResult as $row) {
    $data[] = [
        'System ID' => $row->leadID,
        'Full Name' => "<a href=\"get-learner.php?id={$row->leadID}\" target=\"_blank\">" . htmlspecialchars(stripslashes($row->Name)) . "</a>",
        'Status' => stripslashes($row->Status),
        'Last Status Change' => $row->LastUpdate,
        'Course Name' => stripslashes($row->Courses),
        'Cohort ID' => stripslashes($row->CohortNumber),
        'Start Date' => $row->StartDate,
        'Rejection Reason' => stripslashes($row->RejectionReasons),
        'Recruitment Officer' => stripslashes($row->Owner)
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
