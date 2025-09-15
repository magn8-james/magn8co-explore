<?php
include 'load.php';

ini_set('display_errors', 0);
error_reporting(E_ALL);

// Function to log debugging information
function logToLukesLog(...$values)
{
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/marketing-learners.log';
    $fileHandle = fopen($logFile, 'a');
    if ($fileHandle) {
        foreach ($values as $value) {
            $output = print_r($value, true);
            fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
        }
        fclose($fileHandle);
    }
}

//datatables parameters
$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 0;
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$orderColumnIndex = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
$orderDir = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'asc';
$searchValue = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';
$filters = isset($_POST['filters']) ? $_POST['filters'] : [];

//initialize the filters with default values to prevent undefined index errors
$filters = array_merge([
    'Gender' => 'All',
    'Ethnicity' => 'All',
    'DOB' => 'All',
    'DOBDate' => '',
    'Employment' => 'All',
    'Disability' => 'All',
    'Status' => 'All',
    'ResourceID' => 'All',
    'CourseType' => 'All',
    'Area' => 'All',
    'License' => 'All',
    'Vehicle' => 'All',
    'Release' => 'All',
    'ReleaseDate' => '',
    'Served' => 'All',
    'CV' => 'All',
    'Course' => [] // Default to empty array
], $filters);

// If Course is a JSON string (from the hidden input), parse it
if (isset($filters['Course']) && is_string($filters['Course']) && substr($filters['Course'], 0, 1) === '[') {
    $filters['Course'] = json_decode($filters['Course'], true);
}

// Log the received filters for debugging
logToLukesLog("Received filters for datatable:", $filters);

$columns = [
    0 => 'ID',
    1 => 'firstName',
    2 => 'postcode',
    3 => 'learnerLocation',
    4 => 'courseType',
    5 => 'course_display', // Column for course display
    6 => 'lstatus',
    7 => 'lcstatus',
    8 => 'statusUpdate',
    9 => 'dateAdded'
];

$orderBy = isset($columns[$orderColumnIndex]) ? $columns[$orderColumnIndex] : 'firstName';

// Define the JOINs as separate variables to make them easier to modify conditionally
$joins = [
    "LEFT JOIN onboarding_contact_details ocd ON l.ID = ocd.leadID",
    "LEFT JOIN onboarding_equal_opportunities oeo ON l.ID = oeo.leadID",
    "LEFT JOIN destination ON l.ID = destination.learnerID",
    "LEFT JOIN onboarding_health_problems ohp ON l.ID = ohp.leadID",
    "LEFT JOIN learner_courses lc ON l.ID = lc.learnerID",
    "LEFT JOIN courses c ON lc.courseID = c.ID",
    "LEFT JOIN status AS s ON l.status = s.ID",
    "LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID",
    "LEFT JOIN PICSFull20241008 pics ON l.ID = pics.leadID AND pics.AimCompletionStatus = '2'" // Using AimCompletionStatus = '2'
];

// Initialize query parts array
$queries = [];

// Separate regular courses and PICS courses
$regularCourses = [];
$picsCourses = [];

if (isset($filters['Course']) && is_array($filters['Course']) && !empty($filters['Course']) && !in_array('All', $filters['Course'])) {
    foreach ($filters['Course'] as $courseFilter) {
        if (strpos($courseFilter, 'course_') === 0) {
            // Regular course
            $regularCourses[] = $scdb->escape(str_replace('course_', '', $courseFilter));
        } elseif (strpos($courseFilter, 'pics_') === 0) {
            // PICS course
            $picsCourses[] = $scdb->escape(str_replace('pics_', '', $courseFilter));
        }
    }

    // Log the parsed course filters
    logToLukesLog("Regular courses:", $regularCourses);
    logToLukesLog("PICS courses:", $picsCourses);
}

// Apply other filters
if (isset($filters['Gender']) && $filters['Gender'] != "All") {
    $queries[] = "ocd.gender = '" . $scdb->escape($filters['Gender']) . "'";
}
if (isset($filters['Ethnicity']) && $filters['Ethnicity'] != "All") {
    $queries[] = "oeo.ethnicity = '" . $scdb->escape($filters['Ethnicity']) . "'";
}
if (isset($filters['DOB']) && $filters['DOB'] == "Before" && isset($filters['DOBDate']) && $filters['DOBDate'] != '') {
    $queries[] = "ocd.dob <= '" . $scdb->escape($filters['DOBDate']) . "'";
}
if (isset($filters['DOB']) && $filters['DOB'] == "After" && isset($filters['DOBDate']) && $filters['DOBDate'] != '') {
    $queries[] = "ocd.dob >= '" . $scdb->escape($filters['DOBDate']) . "'";
}
if (isset($filters['Employment']) && $filters['Employment'] != "All") {
    $queries[] = "destination.OutType = '" . $scdb->escape($filters['Employment']) . "'";
}
if (isset($filters['Disability']) && $filters['Disability'] != "All") {
    $queries[] = "ohp.healthProblemID = '" . $scdb->escape($filters['Disability']) . "'";
}
if (isset($filters['Status']) && $filters['Status'] != "All") {
    $statusParts = explode('_', $scdb->escape($filters['Status']));
    if ($statusParts[0] == "learner") {
        $queries[] = "l.status = '" . $scdb->escape($statusParts[1]) . "'";
    } else if ($statusParts[0] == "course") {
        $queries[] = "lc.lcStatus = '" . $scdb->escape($statusParts[1]) . "'";
    }
}
if (isset($filters['ResourceID']) && $filters['ResourceID'] != "All" && $filters['ResourceID'] != "Unassigned") {
    $queries[] = "l.resourceID = '" . $scdb->escape($filters['ResourceID']) . "'";
}
if (isset($filters['ResourceID']) && $filters['ResourceID'] == "Unassigned") {
    $queries[] = "l.resourceID = 0";
}
if ($filters['CourseType'] != "All" && !empty($filters['CourseType'])) {
    if ($filters['CourseType'] == 'Not Provided') {
        $queries[] = "(l.courseChosen IS NULL OR l.courseChosen = '' OR l.courseChosen = 0)";
    } else {
        $queries[] = "l.courseChosen = '" . $scdb->escape($filters['CourseType']) . "'";
    }
}
if (isset($filters['Area']) && $filters['Area'] != "All") {
    $queries[] = "l.learnerLocation = '" . $scdb->escape($filters['Area']) . "'";
}

// Count total records before filtering
$totalRecordsResult = $scdb->get_row("SELECT COUNT(DISTINCT ID) as total FROM leads");
$totalRecords = $totalRecordsResult ? $totalRecordsResult->total : 0;
logToLukesLog("Total records:", $totalRecords);

// Build the query for getting filtered count
$countQuery = "
    SELECT COUNT(DISTINCT l.ID) as total 
    FROM leads l
    " . implode("\n    ", $joins) . "
    WHERE 1=1
";

// Apply regular course filter to count query
if (!empty($regularCourses)) {
    $courseIdsStr = implode("','", $regularCourses);
    $countQuery .= " AND EXISTS (
        SELECT 1 FROM learner_courses 
        WHERE learner_courses.learnerID = l.ID 
        AND learner_courses.courseID IN ('" . $courseIdsStr . "')
    )";
}

// Apply PICS course filter to count query
if (!empty($picsCourses)) {
    $picsConditions = [];
    foreach ($picsCourses as $picsTitle) {
        $picsConditions[] = "pics.AimTitle = '" . $picsTitle . "'";
    }
    if (!empty($picsConditions)) {
        $countQuery .= " AND (" . implode(" OR ", $picsConditions) . ")";
    }
}

// Apply other filters to count query
if (!empty($queries)) {
    $countQuery .= ' AND ' . implode(' AND ', $queries);
}

// Apply search to count query if provided
if (!empty($searchValue)) {
    $searchEscaped = $scdb->escape($searchValue);
    $countQuery .= " AND (l.firstName LIKE '%$searchEscaped%' OR l.lastName LIKE '%$searchEscaped%' OR l.emailAddress LIKE '%$searchEscaped%')";
}

// Execute count query
$totalFilteredResult = $scdb->get_row($countQuery);
$totalFiltered = $totalFilteredResult ? $totalFilteredResult->total : 0;
logToLukesLog("Total filtered records:", $totalFiltered);

// Build the main query for data retrieval
$baseQuery = "
    SELECT 
        l.ID,
        l.firstName,
        l.lastName, 
        l.emailAddress, 
        l.statusUpdate, 
        s.status AS lstatus, 
        lcs.status AS lcstatus, 
        l.postcode, 
        l.learnerLocation, 
        l.resourceID, 
        l.courseChosen, 
        l.dateAdded,
        c.courseName AS currentCourseName, 
        c.ID AS currentCourseID,
        pics.AimTitle AS picsCourseName,
        CASE 
            WHEN c.courseName IS NOT NULL AND pics.AimTitle IS NOT NULL THEN CONCAT(c.courseName, ' (PICS: ', pics.AimTitle, ')')
            WHEN c.courseName IS NOT NULL THEN c.courseName
            WHEN pics.AimTitle IS NOT NULL THEN CONCAT('PICS: ', pics.AimTitle)
            ELSE 'None'
        END AS course_display
    FROM leads AS l
    " . implode("\n    ", $joins) . "
    WHERE 1=1
";

// Apply course filters to main query
if (!empty($regularCourses)) {
    $courseIdsStr = implode("','", $regularCourses);
    $baseQuery .= " AND EXISTS (
        SELECT 1 FROM learner_courses 
        WHERE learner_courses.learnerID = l.ID 
        AND learner_courses.courseID IN ('" . $courseIdsStr . "')
    )";
}

if (!empty($picsCourses)) {
    $picsConditions = [];
    foreach ($picsCourses as $picsTitle) {
        $picsConditions[] = "pics.AimTitle = '" . $picsTitle . "'";
    }
    if (!empty($picsConditions)) {
        $baseQuery .= " AND (" . implode(" OR ", $picsConditions) . ")";
    }
}

// Apply other filters to main query
if (!empty($queries)) {
    $baseQuery .= ' AND ' . implode(' AND ', $queries);
}

// Apply search to main query
if (!empty($searchValue)) {
    $searchEscaped = $scdb->escape($searchValue);
    $baseQuery .= " AND (l.firstName LIKE '%$searchEscaped%' OR l.lastName LIKE '%$searchEscaped%' OR l.emailAddress LIKE '%$searchEscaped%')";
}

// Apply ordering
if ($orderBy == 'lstatus') {
    $baseQuery .= " ORDER BY lstatus $orderDir";
} else if ($orderBy == 'lcstatus') {
    $baseQuery .= " ORDER BY lcstatus $orderDir";
} else if ($orderBy == 'course_display') {
    $baseQuery .= " ORDER BY course_display $orderDir";
} else {
    $baseQuery .= " ORDER BY $orderBy $orderDir";
}

// Add LIMIT clause for pagination
$baseQuery .= " LIMIT $start, $length";

// Log the final query for debugging
logToLukesLog("Final data query:", $baseQuery);

// Fetch data
$dataResult = $scdb->get_results($baseQuery);

// Error handling for query
if ($dataResult === false) {
    $error = $scdb->last_error;
    $response = [
        "draw" => $draw,
        "recordsTotal" => $totalRecords,
        "recordsFiltered" => $totalFiltered,
        "data" => [],
        "error" => $error,
        "query" => $baseQuery
    ];
    echo json_encode($response);
    exit;
}

// Log the number of results found
logToLukesLog("Query results count:", is_array($dataResult) ? count($dataResult) : 0);

// Prepare data
$data = [];
if (is_array($dataResult)) {
    foreach ($dataResult as $app) {
        $updatedAt = $app->statusUpdate > '2000-12-12' ? date('jS F Y', strtotime($app->statusUpdate)) : 'No Updates';
        $courseType = $scdb->get_var("SELECT name FROM course_interests WHERE ID = '" . $app->courseChosen . "';");
        $creation = new DateTime($app->dateAdded);
        $creation = $creation->format('d-m-Y H:i:s');

        $data[] = [
            'id' => $app->ID,
            'name' => "<a href=\"get-learner.php?id={$app->ID}\">" . stripslashes($app->firstName) . " " . stripslashes($app->lastName) . "</a>",
            'postcode' => $app->postcode,
            'area' => $app->learnerLocation ?? "None",
            'courseType' => $courseType ?? "None",
            'currentCourse' => $app->course_display, // Make sure this matches the JS expected key
            'lstatus' => $app->lstatus,
            'lcstatus' => $app->lcstatus,
            'lastUpdate' => $updatedAt,
            'creation' => $creation
        ];
    }
}

// Log first few data entries for debugging
if (!empty($data)) {
    logToLukesLog("First data entry:", $data[0]);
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
