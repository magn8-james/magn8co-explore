<?php
include 'load.php';

$draw = intval($_POST['draw']);
$start = intval($_POST['start']);
$length = intval($_POST['length']);
$orderColumnIndex = $_POST['order'][0]['column'];
$orderDir = $_POST['order'][0]['dir'];
$searchValue = $_POST['search']['value'];

//update column mapping to match the new query structure
$columns = [
    0 => 'CONCAT(l.firstName, " ", l.lastName)',
    1 => 'ocd.ulNumber',
    2 => 'c.courseName',
    3 => 'CASE 
            WHEN lc.start_date != "0000-00-00" THEN lc.start_date 
            WHEN car.startDate IS NOT NULL THEN FROM_UNIXTIME(car.startDate)
            ELSE NULL 
        END',
    4 => 'cc.cohortNumber',
    5 => 'c.funderConRef',
    6 => 'IF(oia.learnerID IS NOT NULL, "On ILR", "Not On ILR")',
    7 => 'ics.fe_display',
    8 => 'io.fe_display',
    9 => 'GROUP_CONCAT(DISTINCT f.type)'
];

$orderColumn = $columns[$orderColumnIndex];

//base query without GROUP BY for counting total records
$countQuery = "
    SELECT COUNT(DISTINCT l.ID) as total 
    FROM leads AS l
    LEFT JOIN status AS s ON l.status = s.ID 
    WHERE s.ordering >= 44
";

//get total records
$totalRecordsResult = $scdb->get_row($countQuery);
$totalRecords = $totalRecordsResult->total;

//base query for data and filtered count
$baseQuery = "
    SELECT 
        l.ID,
        CONCAT(l.firstName, ' ', l.lastName) AS `fullName`,
        COALESCE(ocd.ulNumber, 'N/A') AS `ULN`,
        COALESCE(c.courseName, 'N/A') AS `CourseName`,
        CASE 
            WHEN lc.start_date != '0000-00-00' THEN DATE_FORMAT(lc.start_date, '%d/%m/%Y')
            WHEN car.startDate IS NOT NULL THEN DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%d/%m/%Y')
            ELSE 'N/A'
        END AS `StartDate`,
        CASE 
            WHEN lc.start_date != '0000-00-00' THEN lc.start_date
            WHEN car.startDate IS NOT NULL THEN FROM_UNIXTIME(car.startDate)
            ELSE NULL
        END AS `StartDateSort`,
        COALESCE(cc.cohortNumber, 'N/A') AS `cohortNumber`,
        COALESCE(c.funderConRef, 'N/A') AS `contractRef`,
        IF(oia.learnerID IS NOT NULL, 'On ILR', 'Not On ILR') AS `exportStatus`,
        COALESCE(ics.fe_display, 'N/A') AS `completionStatus`,
        COALESCE(io.fe_display, 'N/A') AS `outcomeStatus`,
        GROUP_CONCAT(DISTINCT f.type) AS `fileTypes`
    FROM leads AS l
    LEFT JOIN onboarding_contact_details AS ocd ON l.ID = ocd.leadID
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID
    LEFT JOIN cohort_aims AS ca ON cc.ID = ca.cohortID
    LEFT JOIN cohort_aims_results AS car ON ca.cohortID = car.cohortID AND ca.aimID = car.aimID AND l.ID = car.learnerID
    LEFT JOIN on_ilr_aims as oia ON l.ID = oia.learnerID
    LEFT JOIN ilr_CompStatus as ics ON car.compStatus = ics.code
    LEFT JOIN ilr_Outcome as io ON car.outcome = io.code
    LEFT JOIN learner_docs AS ld ON l.ID = ld.leadID
    LEFT JOIN file_types AS f ON ld.fileType = f.ID
    LEFT JOIN status AS s ON l.status = s.ID
    WHERE s.ordering >= 44
";

//apply search filter
if (!empty($searchValue)) {
    $searchValueEscaped = $scdb->escape($searchValue);
    $baseQuery .= " AND (
        l.firstName LIKE '%$searchValueEscaped%' OR 
        l.lastName LIKE '%$searchValueEscaped%' OR 
        ocd.ulNumber LIKE '%$searchValueEscaped%' OR
        c.courseName LIKE '%$searchValueEscaped%' OR
        cc.cohortNumber LIKE '%$searchValueEscaped%' OR 
        c.funderConRef LIKE '%$searchValueEscaped%' OR 
        IF(oia.learnerID IS NOT NULL, 'On ILR', 'Not On ILR') LIKE '%$searchValueEscaped%' OR 
        ics.fe_display LIKE '%$searchValueEscaped%' OR 
        io.fe_display LIKE '%$searchValueEscaped%' OR
        f.type LIKE '%$searchValueEscaped%'
    )";
}

//add GROUP BY clause
$baseQuery .= " GROUP BY l.ID";

//get filtered count
$filteredCountQuery = "SELECT COUNT(*) as total FROM ($baseQuery) as filtered_count";
$totalFilteredResult = $scdb->get_row($filteredCountQuery);
$totalFiltered = $totalFilteredResult->total;

//modify the ORDER BY clause based on the selected column
if ($orderColumnIndex == 3) {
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
    $fileTypes = $row->fileTypes ? explode(',', $row->fileTypes) : [];
    $fileTypesList = '';
    foreach ($fileTypes as $file) {
        $fileTypesList .= htmlspecialchars(trim($file)) . '<br>';
    }

    $data[] = [
        'fullName' => "<a href=\"get-learner.php?id={$row->ID}\">" . htmlspecialchars(stripslashes($row->fullName)) . "</a>",
        'uln' => htmlspecialchars($row->ULN),
        'courseName' => htmlspecialchars($row->CourseName),
        'startDate' => $row->StartDate,
        'cohortNumber' => htmlspecialchars($row->cohortNumber),
        'contractRef' => htmlspecialchars($row->contractRef),
        'exportStatus' => htmlspecialchars($row->exportStatus),
        'completionStatus' => htmlspecialchars($row->completionStatus),
        'outcomeStatus' => htmlspecialchars($row->outcomeStatus),
        'fileTypes' => $fileTypesList
    ];
}

//prepare response
$response = [
    "draw" => $draw,
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($totalFiltered),
    "data" => $data
];

//return JSON response
header('Content-Type: application/json');
echo json_encode($response);
