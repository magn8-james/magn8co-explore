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
$columns = ['LearnerName', 'ULN', 'StartDate', 'CourseName', 'SOF', 'ILRExportStatus', 'ILRCompletionStatus', 'ILROutcomeStatus', 'ActualEndDate', 'ExpectedEndDate'];
$orderColumn = $columns[$orderColumnIndex];

//build the base query
$baseQuery = "
    SELECT
        l.ID AS `leadID`,
        IF((l.firstName IS NOT NULL) AND (l.firstName != ''), CONCAT(l.firstName, ' ', l.lastName), 'N/A') AS `LearnerName`,
        IF((ocd.ulNumber IS NOT NULL) AND (ocd.ulNumber != 0), ocd.ulNumber, 'N/A') AS `ULN`,
        IF((lc.start_date IS NOT NULL) AND (lc.start_date != '0000-00-00'), lc.start_date, IF((ca.start_date IS NOT NULL) AND (ca.start_date != '0000-00-00'), ca.start_date, 'N/A')) AS `StartDate`,
        IF((c.courseName IS NOT NULL) AND (c.courseName != ''), c.courseName, 'N/A') AS `CourseName`,
        IF((cc.sof IS NOT NULL) AND (cc.sof != 0), isof.be_display, 'N/A') AS `SOF`,
        IF((oia.ID IS NOT NULL) AND (oia.ID != 0), 'On ILR', 'Not On ILR') AS `ILRExportStatus`,
        IF((car.compStatus IS NOT NULL) AND (car.compStatus != 0), ics.be_display, 'N/A') AS `ILRCompletionStatus`,
        IF((car.outcome IS NOT NULL) AND (car.outcome != 0), io.be_display, 'N/A') AS `ILROutcomeStatus`,
        CASE
            WHEN car.dateAcheived >= '2021-01-01' THEN DATE_FORMAT(car.dateAcheived, '%d/%m/%Y')
            WHEN (car.dateWithdrawn IS NOT NULL) AND (car.dateWithdrawn != '0000-00-00') THEN DATE_FORMAT(car.dateWithdrawn, '%d/%m/%Y')
            ELSE 'N/A'
        END AS `ActualEndDate`,
        IF((car.endDate IS NOT NULL) AND (car.endDate != 0), DATE_FORMAT(FROM_UNIXTIME(car.endDate), '%d/%m/%Y'), 'N/A') AS `ExpectedEndDate`
    FROM leads AS l
    LEFT JOIN onboarding_contact_details AS ocd ON l.ID = ocd.leadID
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN course_cohorts AS cc ON lc.courseID = cc.courseID AND lc.cohortID = cc.ID
    LEFT JOIN funders AS f ON cc.sof = f.ID
    LEFT JOIN ilr_LearnDelFAMType_SOF AS isof ON f.sofCode = isof.code
    LEFT JOIN on_ilr_aims AS oia ON l.ID = oia.learnerID
    LEFT JOIN cohort_aims_results AS car ON ca.cohortID = car.cohortID AND ca.aimID = car.aimID AND l.ID = car.learnerID
    LEFT JOIN ilr_CompStatus AS ics ON car.compStatus = ics.code
    LEFT JOIN ilr_Outcome AS io ON car.outcome = io.code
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
        'LearnerName' => "<a href=\"get-learner.php?id={$row->leadID}\">" . htmlspecialchars(stripslashes($row->LearnerName)) . "</a>",
        'ULN' => stripslashes($row->ULN),
        'StartDate' => stripslashes($row->StartDate),
        'CourseName' => stripslashes($row->CourseName),
        'SOF' => stripslashes($row->SOF),
        'ILRExportStatus' => stripslashes($row->ILRExportStatus),
        'ILRCompletionStatus' => stripslashes($row->ILRCompletionStatus),
        'ILROutcomeStatus' => stripslashes($row->ILROutcomeStatus),
        'ActualEndDate' => stripslashes($row->ActualEndDate),
        'ExpectedEndDate' => stripslashes($row->ExpectedEndDate)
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
