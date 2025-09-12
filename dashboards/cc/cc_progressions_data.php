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
$status = isset($_POST['status']) ? $_POST['status'] : 'All';
$m2Claimed = isset($_POST['m2Claimed']) ? $_POST['m2Claimed'] : 'All';
$m3Claimed = isset($_POST['m3Claimed']) ? $_POST['m3Claimed'] : 'All';

if ($status != 'All')
{
    $conditions2 .= " AND lc.lcStatus = '" . $status . "'";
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
    4 => 'pp.cvRec',
    5 => 'IF(pp.typeProg IS NOT NULL AND pp.typeProg != 0, "Yes", "No")',
    6 => 'pc.M2Claim',
    7 => 'pc.M2ClaimDate',
    8 => 'pc.M3Claim',
    9 => 'pc.M3ClaimDate'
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
        , MAX(CASE
            WHEN ld.fileType = 32 THEN 'Yes'
            ELSE 'No'
        END) AS 'FirstDraft'
        , MAX(CASE
            WHEN ld.fileType = 95 THEN 'Yes'
            ELSE 'No'
        END) AS 'FinalCV' 
        , IF((pp.typeProg IS NOT NULL) AND (pp.typeProg != 0), 'Yes', 'No') AS `HasProgression`
        , IF(pc.M2Claim = 'Yes', 'Yes', 'No') AS `M2Claimed`
        , IF((pc.M2ClaimDate IS NOT NULL) AND (pc.M2ClaimDate != '0000-00-00') AND (pc.M2ClaimDate != ''), DATE_FORMAT(pc.M2ClaimDate, '%d/%m/%Y'), 'N/A') AS `M2ClaimDate`
        , IF(pc.M3Claim = 'Yes', 'Yes', 'No') AS `M3Claimed`
        , IF((pc.M3ClaimDate IS NOT NULL) AND (pc.M3ClaimDate != '0000-00-00') AND (pc.M3ClaimDate != ''), DATE_FORMAT(pc.M3ClaimDate, '%d/%m/%Y'), 'N/A') AS `M3ClaimDate`
    FROM careers_coach_cohorts AS ccc
    LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID
    LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID
    LEFT JOIN cohort_aims_results AS car ON (lc.cohortID = car.cohortID AND lc.learnerID = car.learnerID)
    LEFT JOIN leads AS l ON lc.learnerID = l.ID
    LEFT JOIN learner_docs AS ld ON lc.learnerID = ld.leadID
    LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID
    LEFT JOIN pics_progressions AS pp ON lc.learnerID = pp.leadID
    LEFT JOIN pics_claims AS pc ON lc.learnerID = pc.leadID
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
        'FirstDraft' => stripslashes($row->FirstDraft),
        'FinalCV' => stripslashes($row->FinalCV),
        'HasProgression' => stripslashes($row->HasProgression),
        'M2Claimed' => stripslashes($row->M2Claimed),
        'M2ClaimDate' => $row->M2ClaimDate,
        'M3Claimed' => stripslashes($row->M3Claimed),
        'M3ClaimDate' => $row->M3ClaimDate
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
