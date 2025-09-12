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
    'Learner Name',
    'Email', 
    'Tel', 
    'Duration', 
    'Start', 
    'End', 
    'Comments', 
    'Agent', 
    'Status'
];

$orderColumn = $columns[$orderColumnIndex];

//build the base query
$baseQuery = "
    SELECT
        b.userID,
        b.sessionLength,
        b.comments,
        cb.date,
        cb.startTime,
        cb.endTime,
        cb.attended,
        b.learnerID,
        CONCAT(l.firstName, ' ', l.lastName) AS `fullName`,
        l.emailAddress,
        l.tel,
        CONCAT(au.firstName, ' ', au.lastName) AS `agent`,
        bs.status
    FROM bookings AS b
    LEFT JOIN confirmed_bookings AS cb ON b.ID = cb.bid
    LEFT JOIN manual_bookings AS mb ON b.ID = mb.bid
    LEFT JOIN leads AS l ON b.learnerID = l.ID
    LEFT JOIN admin_users AS au ON b.userID = au.userID
    LEFT JOIN booking_status AS bs ON b.status = bs.ID
    LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID
    LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID
    WHERE b.status IN (3, 4, 5, 6) AND (cb.date = '" . date('Y-m-d') . "' OR mb.date = '" . date('Y-m-d') . "')
";

//apply search filter
// if (!empty($searchValue)) {
//     $searchValueEscaped = $scdb->escape($searchValue);
//     $baseQuery .= " AND (
//         l.firstName LIKE '%$searchValueEscaped%' OR 
//         l.lastName LIKE '%$searchValueEscaped%' OR 
//         CONCAT(l.firstName, ' ', l.lastName) LIKE '%$searchValueEscaped%' OR
//         l.emailAddress LIKE '%$searchValueEscaped%' OR
//         l.tel LIKE '%$searchValueEscaped%' OR 
//         oa.postcode LIKE '%$searchValueEscaped%' OR 
//         l.learnerLocation LIKE '%$searchValueEscaped%' OR 
//         l.dateAdded LIKE '%$searchValueEscaped%' OR 
//         cct.name LIKE '%$searchValueEscaped%' OR
//         ci.name LIKE '%$searchValueEscaped%' OR
//         au.firstName LIKE '%$searchValueEscaped%' OR 
//         au.lastName LIKE '%$searchValueEscaped%' OR 
//         CONCAT(au.firstName, ' ', au.lastName) LIKE '%$searchValueEscaped%' OR 
//         l.statusUpdate LIKE '%$searchValueEscaped%'
//     )";
// }

// add conditions
$baseQuery .= $conditions;

//add GROUP BY clause
$baseQuery .= " GROUP BY b.ID";

//count total records before filtering
$totalRecords = $scdb->get_var("SELECT COUNT(b.ID)
    FROM bookings AS b
    LEFT JOIN leads AS l ON b.learnerID = l.ID
    LEFT JOIN confirmed_bookings AS cb ON b.ID = cb.bid
    LEFT JOIN manual_bookings AS mb ON b.ID = mb.bid
    LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID
    LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID
    WHERE b.status IN (3, 4, 5, 6) AND (cb.date = '" . date('Y-m-d') . "' OR mb.date = '" . date('Y-m-d') . "') " . $conditions . ";");

//apply ordering and limit
if ($orderColumn && $orderDir && $start && $length)
{
    $baseQuery .= " ORDER BY $orderColumn $orderDir LIMIT $start, $length";
}

//fetch data
$dataResult = $scdb->get_results($baseQuery);

//prepare data for DataTables
$data = [];
foreach ($dataResult as $row) {
    $hours = floor($row->sessionLength / 60);
    $mins = $row->sessionLength % 60;
    $duration = ($hours > 0) ? $hours . " hour(s), " . $mins . " minutes" : $mins . " minutes";
    $startTime = isset($row->startTime) ? date('H:i', strtotime($row->startTime)) : 'Not Scheduled';
    $endTime = isset($row->endTime) ? date('H:i', strtotime($row->endTime)) : 'Not Scheduled';

    $data[] = [
        'Learner Name' => "<a href='get-learner.php?id=" . $row->learnerID . "' target='_blank'>" . stripslashes($row->fullName) . "</a>",

        'Email' => stripslashes($row->emailAddress),
        'Tel' => stripslashes($row->tel),
        'Duration' => $duration,
        'Start' => $startTime,
        'End' => $endTime,
        'Comments' => stripslashes($row->comments),
        'Agent' => stripslashes($row->agent),
        'Status' => stripslashes($row->status)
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
