<?php
include 'load.php';

// Read request parameters
$draw = intval($_POST['draw']);
$start = intval($_POST['start']);
$length = intval($_POST['length']);
$orderColumnIndex = $_POST['order'][0]['column'];
$orderColumn = $_POST['columns'][$orderColumnIndex]['data'];
$orderDir = $_POST['order'][0]['dir'];
$searchValue = $_POST['search']['value'];

// Build the base query
$baseQuery = "
    SELECT l.ID, CONCAT(l.firstName, ' ', l.lastName) as fullName,
    IF((lcs.status IS NOT NULL) AND (lcs.status != ''), lcs.status, 'N/A') as statusName,
    IF((lc.lcStatusUpdate IS NOT NULL) AND (lc.lcStatusUpdate != '0000-00-00'), DATE_FORMAT(FROM_UNIXTIME(lc.lcStatusUpdate), '%d/%m/%Y'), 'N/A') as statusUpdate,
    IF(es.sendDate IS NOT NULL, DATE_FORMAT(es.sendDate, '%d/%m/%Y'), 'N/A') as lastContact,
    IF(c.courseName IS NOT NULL, c.courseName, 'N/A') as courseName,
    IF(lc.start_date IS NOT NULL, DATE_FORMAT(lc.start_date, '%d/%m/%Y'), 'N/A') as startDate,
    IF(lc.end_date IS NOT NULL, DATE_FORMAT(lc.end_date, '%d/%m/%Y'), 'N/A') as endDate,
    IF(oi.ID IS NOT NULL, 'On ILR', 'Not On ILR') as exportStatus,
    IF(ics.fe_display IS NOT NULL, ics.fe_display, 'N/A') as completionStatus,
    IF(io.fe_display IS NOT NULL, io.fe_display, 'N/A') as outcomeStatus,
    IF(li.status IN ('1','4','6') AND li.active = '1', 'Yes', 'No') as interviewBooked,
    IF(li2.status = '5', 'Job Attained', 'Job Not Attained') as jobAttained,
    IF(li.active = '1' AND li.interviewDate >= CURDATE(), 
        IF(li.jobTitle != '9999999', j.jobTitle, li.othJobTitle), 'N/A') as awaitingOffer,
    IF((pc.M2Claim IS NOT NULL) AND (pc.M2Claim != ''), pc.M2Claim, 'N/A') AS `M2Claimed`,
    IF((pc.M2ClaimDate IS NOT NULL) AND (pc.M2ClaimDate != '0000-00-00'), DATE_FORMAT(pc.M2ClaimDate, '%d/%m/%Y'), 'N/A') AS `M2ClaimDate`,
    IF((pc.M3Claim IS NOT NULL) AND (pc.M3Claim != ''), pc.M3Claim, 'N/A') AS `M3Claimed`,
    IF((pc.M3ClaimDate IS NOT NULL) AND (pc.M3ClaimDate != '0000-00-00'), DATE_FORMAT(pc.M3ClaimDate, '%d/%m/%Y'), 'N/A') AS `M3ClaimDate`,
    l.interestedIn AS `roleTypes`
    FROM leads as l
    LEFT JOIN email_send AS es ON l.ID = es.leadID
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID
    LEFT JOIN courses AS c on lc.courseID = c.ID
    LEFT JOIN (
        SELECT li.* FROM learner_interviews as li 
        WHERE li.interviewDate >= CURDATE()
        GROUP BY li.leadID
    ) as li ON l.ID = li.leadID
    LEFT JOIN learner_interviews AS li2 ON l.ID = li2.leadID
    LEFT JOIN jobs AS j ON li2.jobTitle = j.ID
    LEFT JOIN on_ilr AS oi ON l.ID = oi.learnerID
    LEFT JOIN on_ilr_aims as oia ON oi.ID = oia.onIlrID
    LEFT JOIN ilr_CompStatus as ics ON oia.completionStatus = ics.code
    LEFT JOIN ilr_Outcome as io ON oia.outcome = io.code
    LEFT JOIN pics_claims AS pc ON l.ID = pc.leadID
    WHERE (lc.start_date BETWEEN '2024-08-01' AND '2025-07-31')
";

// Count total records before filtering
$totalRecordsResult = $scdb->get_row("SELECT COUNT(*) as total FROM ($baseQuery) as temp");
$totalRecords = $totalRecordsResult->total;

// Apply search filter
if (!empty($searchValue)) {
    $searchValueEscaped = $scdb->escape($searchValue);
    $baseQuery .= " AND (
        l.firstName LIKE '%$searchValueEscaped%' OR 
        l.lastName LIKE '%$searchValueEscaped%' OR 
        status.status LIKE '%$searchValueEscaped%' OR 
        c.courseName LIKE '%$searchValueEscaped%'
    )";
}

// Count total records after filtering
$totalFilteredResult = $scdb->get_row("SELECT COUNT(*) as total FROM ($baseQuery) as temp");
$totalFiltered = $totalFilteredResult->total;

// Apply order and limit
$baseQuery .= " GROUP BY l.ID ORDER BY $orderColumn $orderDir LIMIT $start, $length";

// Fetch data
$dataResult = $scdb->get_results($baseQuery);

// Prepare data for DataTables
$data = [];
foreach ($dataResult as $row) {
    $roleTypes = $row->roleTypes;
    $roleTypes = unserialize($roleTypes);
    $roleTypeList = "";
    if ($roleTypes != "" || $roleTypes != NULL) {
        foreach ($roleTypes as $roleType) {
            $roleTypeList .= "<li>" . $roleType . "</li><br>";
        }
    } else {
        $roleTypeList = "No Details Supplied.";
    }

    $data[] = [
        'fullName' => "<a href=\"get-learner.php?id={$row->ID}\">" . stripslashes($row->fullName) . "</a>",
        'statusName' => $row->statusName,
        'statusUpdate' => $row->statusUpdate,
        'lastContact' => $row->lastContact,
        'courseName' => $row->courseName,
        'startDate' => $row->startDate,
        'endDate' => $row->endDate,
        'exportStatus' => $row->exportStatus,
        'completionStatus' => $row->completionStatus,
        'outcomeStatus' => $row->outcomeStatus,
        'awaitingOffer' => $row->awaitingOffer,
        'interviewBooked' => $row->interviewBooked,
        'jobAttained' => $row->jobAttained,
        'm2Claimed' => $row->M2Claimed,
        'm2ClaimDate' => $row->M2ClaimDate,
        'm3Claimed' => $row->M3Claimed,
        'm3ClaimDate' => $row->M3ClaimDate,
        'roleTypes' => $roleTypeList
    ];
}

// Prepare response
$response = [
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
];

// Return JSON response
echo json_encode($response);
