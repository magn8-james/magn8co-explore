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
    'leadID',
    'fullName', 
    'contractRef', 
    'courseName', 
    'learningAims', 
    'famType', 
    'famValue', 
    'employmentStatus', 
    'bsi', 
    'startDate', 
    'exportStatus', 
    'priorAttainment', 
    'startAge', 
    'completionStatus', 
    'lowWage', 
    'pocDate'
];

$orderColumn = $columns[$orderColumnIndex];

//build the base query
$baseQuery = "
    SELECT 
        l.ID AS `leadID`,
        CONCAT(l.firstName, ' ', l.lastName) AS `fullName`,
        IF((c.funderConRef IS NOT NULL) && (c.funderConRef != ''), c.funderConRef, 'N/A') AS `contractRef`,
        IF((c.courseName IS NOT NULL) && (c.courseName != ''), c.courseName, 'N/A') AS `courseName`,
        'N/A' AS `learningAims`,
        'N/A' AS `famType`,
        'N/A' AS `famValue`,
        IF(e.fe_display IS NOT NULL, e.fe_display, 'N/A') AS `employmentStatus`,
        IF(bsi.fe_display IS NOT NULL, bsi.fe_display, 'N/A') AS `bsi`,
        IF(lc.start_date != '0000-00-00', DATE_FORMAT(lc.start_date, '%d/%m/%Y'), 'N/A') AS `startDate`,
        IF(oi.ID IS NOT NULL, oi.ID, 'N/A') AS `exportStatus`,
        IF(q.level IS NOT NULL, q.level, 'No Prior Qualifications') AS `priorAttainment`,
        'N/A' AS `startAge`,
        'N/A' AS `completionStatus`,
        IF(oe.lowWage = '2', 'Yes', 'No') AS `lowWage`,
        'N/A' AS `pocDate`
    FROM leads AS l
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN on_ilr AS oi ON l.ID = oi.learnerID
    LEFT JOIN onboarding_prior_attainments AS opa ON l.ID = opa.leadID
    LEFT JOIN qualification_levels AS q ON opa.maxLevel = q.ID
    LEFT JOIN ilr_EmpStat AS e ON oi.employmentStatus = e.code
    LEFT JOIN ilr_ESMType_BSI AS bsi ON oi.benefitsStatusIndicator = bsi.code
    LEFT JOIN onboarding_employed AS oe ON l.ID = oe.leadId
    WHERE oi.learnerID >= 1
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
$baseQuery .= " GROUP BY l.ID";

//count total records before filtering
$totalRecordsResult = $scdb->get_row("SELECT COUNT(DISTINCT oi.ID) as total FROM on_ilr AS oi");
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
        'leadID' => $row->leadID,
        'fullName' => "<a href=\"get-learner.php?id={$row->leadID}\">" . htmlspecialchars(stripslashes($row->fullName)) . "</a>",
        'contractRef' => stripslashes($row->contractRef),
        'courseName' => stripslashes($row->courseName),
        'learningAims' => stripslashes($row->learningAims),
        'famType' => stripslashes($row->famType),
        'famValue' => stripslashes($row->famValue),
        'employmentStatus' => stripslashes($row->employmentStatus),
        'bsi' => stripslashes($row->bsi),
        'startDate' => $row->startDate,
        'exportStatus' => stripslashes($row->exportStatus),
        'priorAttainment' => stripslashes($row->priorAttainment),
        'startAge' => $row->startAge,
        'completionStatus' => stripslashes($row->completionStatus),
        'lowWage' => stripslashes($row->lowWage),
        'pocDate' => $row->pocDate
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
