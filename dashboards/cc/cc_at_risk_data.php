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
    4 => 'car.compStatus',
    5 => 'CASE
            WHEN es.sendDate IS NOT NULL AND cn.dateAdded IS NOT NULL THEN
                CASE
                    WHEN es.sendDate > cn.dateAdded THEN DATE_FORMAT(es.sendDate, "%d/%m/%Y \at\ %H:%i")
                    WHEN cn.dateAdded > es.sendDate THEN DATE_FORMAT(cn.dateAdded, "%d/%m/%Y \at\ %H:%i")
                END
            ELSE "N/A"
        END',
    6 => 'CASE
            WHEN es.sendDate IS NOT NULL AND cn.dateAdded IS NOT NULL THEN
                CASE
                    WHEN es.sendDate > cn.dateAdded THEN "Email/SMS"
                    WHEN cn.dateAdded > es.sendDate THEN "Note"
                END
            ELSE "N/A"
        END',
    7 => 'CASE
            WHEN es.sendDate IS NOT NULL AND cn.dateAdded IS NOT NULL THEN
                CASE
                    WHEN es.sendDate > cn.dateAdded THEN CONCAT(au.firstName, " ", au.lastName)
                    WHEN cn.dateAdded > es.sendDate THEN CONCAT(au.firstName, " ", au.lastName)
                END
            ELSE "N/A"
        END'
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
        IF((ics.be_display IS NOT NULL AND ics.be_display != ''), ics.be_display, 'N/A') AS `CompletionStatus`,
        CASE
            WHEN es.sendDate IS NOT NULL AND cn.dateAdded IS NOT NULL THEN
                CASE
                    WHEN es.sendDate > cn.dateAdded THEN DATE_FORMAT(es.sendDate, '%d/%m/%Y \at\ %H:%i')
                    WHEN cn.dateAdded > es.sendDate THEN DATE_FORMAT(cn.dateAdded, '%d/%m/%Y \at\ %H:%i')
                END
            ELSE 'N/A'
        END AS `LastContact`,
        CASE
            WHEN es.sendDate IS NOT NULL AND cn.dateAdded IS NOT NULL THEN
                CASE
                    WHEN es.sendDate > cn.dateAdded THEN 'Email/SMS'
                    WHEN cn.dateAdded > es.sendDate THEN 'Note'
                END
            ELSE 'N/A'
        END AS `ContactType`,
        CASE
            WHEN es.sendDate IS NOT NULL AND cn.dateAdded IS NOT NULL THEN
                CASE
                    WHEN es.sendDate > cn.dateAdded THEN CONCAT(au.firstName, ' ', au.lastName)
                    WHEN cn.dateAdded > es.sendDate THEN CONCAT(au.firstName, ' ', au.lastName)
                END
            ELSE 'N/A'
        END AS `ContactedBy`
    FROM careers_coach_cohorts AS ccc
    LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID
    LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID
    LEFT JOIN leads AS l ON lc.learnerID = l.ID
    LEFT JOIN cohort_aims_results AS car ON (lc.cohortID = car.cohortID AND lc.learnerID = car.learnerID)
    LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID
    LEFT JOIN email_send AS es ON lc.learnerID = es.leadID
    LEFT JOIN customer_notes AS cn ON lc.learnerID = cn.leadID
    LEFT JOIN admin_users AS au ON (es.sendDate > cn.dateAdded AND es.agentID = au.userID) OR (cn.dateAdded > es.sendDate AND cn.userID = au.userID)
    LEFT JOIN flags AS f ON (lc.learnerID = f.subjectID AND f.flagType = 4)
    LEFT JOIN ilr_CompStatus AS ics ON car.compStatus = ics.code
    WHERE cc.active = 1 AND f.flagType = 4 AND car.compStatus = 1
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
        ics.be_display LIKE '%$searchValueEscaped%' OR
        CASE
            WHEN es.sendDate IS NOT NULL AND cn.dateAdded IS NOT NULL THEN
                CASE
                    WHEN es.sendDate > cn.dateAdded THEN DATE_FORMAT(es.sendDate, '%d/%m/%Y \at\ %H:%i')
                    WHEN cn.dateAdded > es.sendDate THEN DATE_FORMAT(cn.dateAdded, '%d/%m/%Y \at\ %H:%i')
                END
            ELSE 'N/A'
        END LIKE '%$searchValueEscaped%' OR
        CASE
            WHEN es.sendDate IS NOT NULL AND cn.dateAdded IS NOT NULL THEN
                CASE
                    WHEN es.sendDate > cn.dateAdded THEN 'Email/SMS'
                    WHEN cn.dateAdded > es.sendDate THEN 'Note'
                END
            ELSE 'N/A'
        END LIKE '%$searchValueEscaped%' OR
        CASE
            WHEN es.sendDate IS NOT NULL AND cn.dateAdded IS NOT NULL THEN
                CASE
                    WHEN es.sendDate > cn.dateAdded THEN CONCAT(au.firstName, ' ', au.lastName)
                    WHEN cn.dateAdded > es.sendDate THEN CONCAT(au.firstName, ' ', au.lastName)
                END
            ELSE 'N/A'
        END LIKE '%$searchValueEscaped%'
    )";
}

// add conditions
$baseQuery .= $conditions;

//add GROUP BY clause
$baseQuery .= " GROUP BY lc.learnerID";

//count total records before filtering
$totalRecords = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM careers_coach_cohorts AS ccc LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID LEFT JOIN flags AS f ON lc.learnerID = f.subjectID LEFT JOIN cohort_aims_results AS car ON (lc.cohortID = car.cohortID AND lc.learnerID = car.learnerID) WHERE cc.active = 1 AND f.flagType = 4 AND car.compStatus = 1 " . $conditions . ";");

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
        'CompletionStatus' => stripslashes($row->CompletionStatus),
        'LastContact' => $row->LastContact,
        'ContactType' => stripslashes($row->ContactType),
        'ContactedBy' => stripslashes($row->ContactedBy)
    ];
}

//prepare ajax response
$response = [
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
];

// var_dump($response);

//return thhe JSON response
header('Content-Type: application/json');
echo json_encode($response);
