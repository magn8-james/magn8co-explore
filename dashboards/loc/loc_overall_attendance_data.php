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
    0 => 'cc.cohortNumber',
    1 => 'COUNT(lc.learnerID)',
    2 => 'COUNT(car.learnerID)',
    3 => 'COUNT(f1.subjectID)',
    4 => 'COUNT(f2.subjectID)',
    5 => 'COUNT(f3.subjectID)',
    6 => 'COUNT(f4.subjectID)'
];

$orderColumn = $columns[$orderColumnIndex];

//build the base query
$baseQuery = "
    SELECT 
        cc.ID AS `cohortID`
        , IF((cc.cohortNumber IS NOT NULL) AND (cc.cohortNumber != ''), cc.cohortNumber, 'N/A') AS `Cohort`
        , oa.aimName as `AimName`
        , COUNT(DISTINCT lc.learnerID) AS `TotalLearners`
        , COUNT(DISTINCT CASE WHEN car.compStatus IN (3, 6) THEN car.learnerID END) AS `Withdrawn`
        , COUNT(DISTINCT f1.subjectID) AS `PotentialRisk`
        , COUNT(DISTINCT f2.subjectID) AS `AtRisk`
        , COUNT(DISTINCT f3.subjectID) AS `ActionRequired`
        , COUNT(DISTINCT f4.subjectID) AS `Sporadic`
    FROM (SELECT learnerID, cohortAimID FROM cohort_aim_register GROUP BY learnerID, cohortAimID HAVING COUNT(regDate) < 15) AS d 
    JOIN cohort_aims AS ca ON d.cohortAimID = ca.ID
    JOIN our_aims AS oa ON ca.aimID = oa.ID
    JOIN course_cohorts AS cc on ca.cohortID = cc.ID
    JOIN learner_courses AS lc ON cc.ID = lc.cohortID AND lc.learnerID = d.learnerID
    JOIN onboarding_coach_cohorts AS occ ON occ.cohortID = cc.ID
    JOIN cohort_aims_results AS car ON (lc.cohortID = car.cohortID AND lc.learnerID = car.learnerID)
    LEFT JOIN flags AS f1 ON (d.learnerID = f1.subjectID AND f1.flagType = 3 AND car.compStatus = 1) 
    Left JOIN flags AS f2 ON (d.learnerID = f2.subjectID AND f2.flagType = 4 AND car.compStatus = 1) 
    Left JOIN flags AS f3 ON (d.learnerID = f3.subjectID AND f3.flagType = 5 AND car.compStatus = 1) 
    LEFT JOIN flags AS f4 ON (d.learnerID = f4.subjectID AND f4.flagType = 6 AND car.compStatus = 1) 
    WHERE cc.active = 1
";

//apply search filter
if (!empty($searchValue)) {
    $searchValueEscaped = $scdb->escape($searchValue);
    $baseQuery .= " AND (
        cc.cohortNumber LIKE '%$searchValueEscaped%'
    )";
}

// add conditions
$baseQuery .= $conditions;

//add GROUP BY clause
$baseQuery .= " GROUP BY cc.ID";

//count total records before filtering
$totalRecords = $scdb->get_var("SELECT COUNT(DISTINCT cc.ID) FROM onboarding_coach_cohorts AS occ LEFT JOIN course_cohorts AS cc ON occ.cohortID = cc.ID WHERE cc.active = 1 " . $conditions . ";");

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
        'Cohort' => "<a href=\"view-cohort.php?cid={$row->cohortID}\" target=\"_blank\">" . htmlspecialchars(stripslashes($row->Cohort)) . "</a>",
        'TotalLearners' => stripslashes($row->TotalLearners),
        'Withdrawn' => stripslashes($row->Withdrawn),
        'PotentialRisk' => stripslashes($row->PotentialRisk),
        'AtRisk' => stripslashes($row->AtRisk),
        'ActionRequired' => stripslashes($row->ActionRequired),
        'Sporadic' => stripslashes($row->Sporadic)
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
