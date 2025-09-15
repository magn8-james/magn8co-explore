<?php
include 'load.php';

// Get parameters from DataTables
$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 1;
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 25;
$groupId = isset($_POST['groupId']) ? intval($_POST['groupId']) : 0;
$format = isset($_GET['format']) ? $_GET['format'] : 'E'; // Default to Email if not specified
$searchValue = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';

// Get ordering parameters
$orderColumn = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
$orderDir = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'asc';

// Map DataTables columns to database columns
$columns = [
    0 => "l.lastName, l.firstName", // Names column
    1 => "meq.emailStatus",        // Status column
    2 => $format !== 'S' ? "met.openTime" : null // Open Time column (null if SMS-only)
];

// Determine the column for ordering
$orderBy = isset($columns[$orderColumn]) && $columns[$orderColumn] ? $columns[$orderColumn] : "l.lastName, l.firstName";

// Get total count first
$totalQuery = "SELECT COUNT(*) as total FROM marketing_emails_queue WHERE emailGroupID = $groupId";
$totalRecords = $scdb->get_var($totalQuery);

//build main query
$query = "SELECT 
    l.ID as leadID,    
    l.firstName, 
    l.lastName,
    meq.emailStatus" .
    ($format !== 'S' ? ", met.openTime" : "") . //include openTime only for non-SMS formats
    " FROM marketing_emails_queue meq
LEFT JOIN leads l ON meq.leadID = l.ID" .
    ($format !== 'S' ? " LEFT JOIN marketing_emails_tracker met ON (
    meq.leadID = met.leadID 
    AND meq.emailGroupID = met.groupID 
    AND meq.emailID = met.emailID
)" : "") .
    " WHERE meq.emailGroupID = $groupId";

// Add search if provided
if (!empty($searchValue)) {
    $query .= " AND (l.firstName LIKE '%$searchValue%' OR l.lastName LIKE '%$searchValue%')";
}

// Get filtered count
$filteredQuery = $query;
$totalFiltered = $scdb->get_var("SELECT COUNT(*) FROM ($filteredQuery) as filtered");

// Add ordering
$query .= " ORDER BY $orderBy $orderDir";

// Add pagination
$query .= " LIMIT $start, $length";

$results = $scdb->get_results($query);

$data = [];
foreach ($results as $row) {
    $fullName = htmlspecialchars($row->firstName . ' ' . $row->lastName);

    // Handle open time only if it's not SMS-only
    $openTimeDisplay = "N/A";
    if ($format !== 'S') {
        $openTime = $row->openTime;
        $openTimeDisplay = ($openTime && $openTime != '0000-00-00 00:00:00')
            ? date('d/m/Y H:i', strtotime($openTime))
            : 'Not opened';
    }

    // Determine status and badge color
    if ($row->emailStatus != 'Sent') {
        $status = $row->emailStatus;
        $statusClass = 'badge badge-warning';
    } else {
        if ($format === 'S' || $openTime === '0000-00-00 00:00:00' || $openTime === null) {
            $status = 'Delivered';
            $statusClass = 'badge badge-info';
        } else {
            $status = 'Opened';
            $statusClass = 'badge badge-success';
        }
    }

    $dataRow = [
        'learner' => '<a href="get-learner.php?id=' . $row->leadID . '" class="learner-link">' . $fullName . '</a>',
        'status' => '<span class="' . $statusClass . '">' . $status . '</span>'
    ];

    //only include openTime for non-SMS formats
    if ($format !== 'S') {
        $dataRow['openTime'] = $openTimeDisplay;
    }

    $data[] = $dataRow;
}

// Return JSON response
echo json_encode([
    'draw' => $draw,
    'recordsTotal' => $totalRecords,
    'recordsFiltered' => $totalFiltered,
    'data' => $data
]);
