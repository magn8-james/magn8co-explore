<?php
include 'load.php';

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
    4 => 'cc.cohortNumber',
    5 => 'c.courseName',
    6 => 'lc.start_date',
    7 => 'lc.end_date',
    8 => 'ilc.fe_display',
    9 => 'ies.be_display',
    10 => 'pc.M2Claim',
    11 => 'pc.M3Claim'
];

$orderColumn = $columns[$orderColumnIndex];

//build the base query
$baseQuery = "
    SELECT 
        l.ID AS `leadID`,
        CONCAT(l.firstName, ' ', l.lastName) AS `Learner`,
        IF((lcs.status IS NOT NULL) AND (lcs.status != ''), lcs.status, 'N/A') AS `Status`,
        IF((l.emailAddress IS NOT NULL) AND (l.emailAddress != ''), l.emailAddress, 'N/A') AS `Email`,
        IF((l.tel IS NOT NULL) AND (l.tel != ''), l.tel, 'N/A') AS `Tel`,
        cc.ID AS `cohortID`,
        IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `Cohort`,
        c.ID AS `courseID`,
        IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `Course`,
        IF((lc.start_date IS NOT NULL) AND (lc.start_date != '0000-00-00'), DATE_FORMAT(lc.start_date, '%d/%m/%Y'), 'N/A') AS `StartDate`,
        IF((lc.end_date IS NOT NULL) AND (lc.end_date != '0000-00-00'), DATE_FORMAT(lc.end_date, '%d/%m/%Y'), 'N/A') AS `EndDate`,
        IF(ilc.fe_display IS NOT NULL, GROUP_CONCAT(DISTINCT CONCAT(ilc.fe_display, IF(ohp.isPrimary, ' (primary)', '')) SEPARATOR '|'), 'No LLDD') AS `LLDD`,
        IF((ies.be_display IS NOT NULL) AND (ies.be_display != ''), ies.be_display, 'N/A') AS `EmploymentStatus`,
        IF(pc.M2Claim = 'Yes', 'Yes', 'No') AS `M2Claimed`,
        IF(pc.M3Claim = 'Yes', 'Yes', 'No') AS `M3Claimed`
    FROM careers_coach_cohorts AS ccc
    LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID
    LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID
    LEFT JOIN leads AS l ON lc.learnerID = l.ID
    LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID
    LEFT JOIN courses AS c ON cc.courseID = c.ID
    LEFT JOIN cohort_aims_results AS car ON (lc.cohortID = car.cohortID AND lc.learnerID = car.learnerID)
    LEFT JOIN onboarding_health_problems AS ohp ON lc.learnerID = ohp.leadID
    LEFT JOIN ilr_LDDCat AS ilc ON ohp.healthProblemID = ilc.code
    LEFT JOIN onboarding_employment AS oe ON lc.learnerID = oe.leadID
    LEFT JOIN ilr_EmpStat AS ies ON oe.employmentCode = ies.code
    LEFT JOIN pics_claims AS pc ON lc.learnerID = pc.leadID
    WHERE cc.active = 1 AND lc.learnerID > 0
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
        cc.cohortNumber LIKE '%$searchValueEscaped%' OR 
        c.courseName LIKE '%$searchValueEscaped%' OR 
        DATE_FORMAT(car.startDate, '%d/%m/%Y') LIKE '%$searchValueEscaped%' OR 
        DATE_FORMAT(car.endDate, '%d/%m/%Y') LIKE '%$searchValueEscaped%' OR 
        ilc.fe_display LIKE '%$searchValueEscaped%' OR 
        ies.be_display LIKE '%$searchValueEscaped%' OR
        pc.M2Claim LIKE '%$searchValueEscaped%' OR
        pc.M3Claim LIKE '%$searchValueEscaped%'
    )";
}

// add conditions
$baseQuery .= $conditions;

//add GROUP BY clause
$baseQuery .= " GROUP BY lc.learnerID";

//count total records before filtering
$totalRecords = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM careers_coach_cohorts AS ccc LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID WHERE cc.active = 1 AND lc.learnerID > 0 " . $conditions . ";");

//count total records after filtering
$totalFilteredResult = $scdb->get_row("SELECT COUNT(*) as total FROM ($baseQuery) as temp");
$totalFiltered = $totalFilteredResult->total;

$baseQuery .= " ORDER BY $orderColumn $orderDir LIMIT $start, $length";

//fetch data
$dataResult = $scdb->get_results($baseQuery);

//prepare data for DataTables
$data = [];
if (is_array($dataResult) && !empty($dataResult)){
    foreach ($dataResult as $row) {
        $data[] = [
            'Learner' => "<a href=\"get-learner.php?id={$row->leadID}\">" . htmlspecialchars(stripslashes($row->Learner)) . "</a>",
            'Status' => stripslashes($row->Status),
            'Email' => stripslashes($row->Email),
            'Tel' => stripslashes($row->Tel),
            'Cohort' => "<a href=\"view-cohort.php?cid={$row->cohortID}\">" . htmlspecialchars(stripslashes($row->Cohort)) . "</a>",
            'Course' => "<a href=\"view-course.php?tcid={$row->courseID}\">" . htmlspecialchars(stripslashes($row->Course)) . "</a>",
            'StartDate' => $row->StartDate,
            'EndDate' => $row->EndDate,
            'LLDD' => stripslashes($row->LLDD),
            'EmploymentStatus' => stripslashes($row->EmploymentStatus),
            'M2Claimed' => stripslashes($row->M2Claimed),
            'M3Claimed' => stripslashes($row->M3Claimed)
        ];
    }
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
