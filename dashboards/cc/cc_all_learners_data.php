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

$conditions2 = "";
$status = $_POST['status'];
$employmentStatus = $_POST['employmentStatus'];
$m2Claimed = $_POST['m2Claimed'];
$m3Claimed = $_POST['m3Claimed'];

if ($status != 'All')
{
    $conditions2 .= " AND lc.lcStatus = '" . $status . "'";
}
if ($employmentStatus != 'All')
{
    $conditions2 .= " AND oe.employmentCode = '" . $employmentStatus . "'";
}
if ($m2Claimed == 'Yes')
{
    $conditions2 .= " AND pc.M2Claim = 'Yes'";
}
if ($m2Claimed == 'No')
{
    $conditions2 .= " AND pc.M2Claim != 'Yes'";
}
if ($m3Claimed == 'Yes')
{
    $conditions2 .= " AND pc.M3Claim = 'Yes'";
}
if ($m3Claimed == 'No')
{
    $conditions2 .= " AND pc.M3Claim != 'Yes'";
}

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
        l.ID AS `leadID`
        , CONCAT(l.firstName, ' ', l.lastName) AS `Learner`
        , IF((lcs.status IS NOT NULL) AND (lcs.status != ''), lcs.status, 'N/A') AS `Status`
        , IF((l.emailAddress IS NOT NULL) AND (l.emailAddress != ''), l.emailAddress, 'N/A') AS `Email`
        , IF((l.tel IS NOT NULL) AND (l.tel != ''), l.tel, 'N/A') AS `Tel`
        , cc.ID AS `cohortID`
        , IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `Cohort`
        , c.ID AS `courseID`
        , IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `Course`
        , IF((car.startDate IS NOT NULL) AND (car.startDate != '0'), DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%d/%m/%Y'), 'N/A') AS `StartDate`
        , IF((car.endDate IS NOT NULL) AND (car.endDate != '0'), DATE_FORMAT(FROM_UNIXTIME(car.endDate), '%d/%m/%Y'), 'N/A') AS `EndDate`
        , IF(ilc.fe_display IS NOT NULL, GROUP_CONCAT(DISTINCT CONCAT(ilc.fe_display, IF(ohp.isPrimary, ' (primary)', '')) SEPARATOR '|'), 'No LLDD') AS `LLDD`
        , IF((ies.be_display IS NOT NULL) AND (ies.be_display != ''), ies.be_display, 'N/A') AS `EmploymentStatus`
        , IF(pc.M2Claim = 'Yes', 'Yes', 'No') AS `M2Claimed`
        , IF(pc.M3Claim = 'Yes', 'Yes', 'No') AS `M3Claimed`
        , CASE
            WHEN 
                COUNT(CASE WHEN lci.type = 'start' THEN 1 ELSE NULL END) >= 1 THEN CASE WHEN lc.startILPStatus = 1 THEN 'Signed' ELSE 'Completed' END
            ELSE 'Outstanding'
        END AS `StartILP`
        , CASE
            WHEN 
                COUNT(CASE WHEN lci.type = 'middle' THEN 1 ELSE NULL END) >= 1 THEN CASE WHEN lc.middleILPStatus = 1 THEN 'Signed' ELSE 'Completed' END
            ELSE 'Outstanding'
        END AS `MiddleILP`
        , CASE
            WHEN 
                COUNT(CASE WHEN lci.type = 'end' THEN 1 ELSE NULL END) >= 1 THEN CASE WHEN lc.endILPStatus = 1 THEN 'Signed' ELSE 'Completed' END
            ELSE 'Outstanding'
        END AS `EndILP`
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
    LEFT JOIN learner_course_ilp AS lci ON lc.ID = lci.learnerCourseID
    WHERE cc.active = 1 AND lc.learnerID > 0 AND lc.actual != 0 AND car.compStatus NOT IN (3, 6)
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
        l.tel LIKE '%$searchValueEscaped%'
    )";
}

// add conditions
$baseQuery .= $conditions . " " . $conditions2;

//add GROUP BY clause
$baseQuery .= " GROUP BY lc.learnerID";

//count total records before filtering
$totalRecords = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM careers_coach_cohorts AS ccc LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID LEFT JOIN cohort_aims_results AS car ON (lc.cohortID = car.cohortID AND lc.learnerID = car.learnerID) WHERE cc.active = 1 AND lc.learnerID > 0 AND lc.actual != 0 AND car.compStatus NOT IN (3, 6) " . $conditions . ";");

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
        'Cohort' => "<a href=\"view-cohort.php?cid={$row->cohortID}\" target=\"_blank\">" . htmlspecialchars(stripslashes($row->Cohort)) . "</a>",
        'Course' => "<a href=\"view-course.php?tcid={$row->courseID}\" target=\"_blank\">" . htmlspecialchars(stripslashes($row->Course)) . "</a>",
        'StartDate' => $row->StartDate,
        'EndDate' => $row->EndDate,
        'LLDD' => stripslashes($row->LLDD),
        'EmploymentStatus' => stripslashes($row->EmploymentStatus),
        'M2Claimed' => stripslashes($row->M2Claimed),
        'M3Claimed' => stripslashes($row->M3Claimed),
        'StartILP' => stripslashes($row->StartILP),
        'MiddleILP' => stripslashes($row->MiddleILP),
        'EndILP' => stripslashes($row->EndILP)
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
