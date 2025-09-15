<?php
include 'load.php';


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
    1 => 'l.emailAddress',
    2 => 'CASE
            WHEN (ocd.dob IS NOT NULL) AND (ocd.dob != "0000-00-00") THEN TIMESTAMPDIFF(YEAR, ocd.dob, CURDATE())
            WHEN (l.dob IS NOT NULL) AND (l.dob != "0000-00-00") THEN TIMESTAMPDIFF(YEAR, l.dob, CURDATE())
            ELSE "N/A"
        END',
    3 => 'l.tel',
    4 => 'CASE
            WHEN (oa.postcode IS NOT NULL) AND (oa.postcode != "") THEN oa.postcode
            WHEN (l.postcode IS NOT NULL) AND (l.postcode != "") THEN l.postcode
            ELSE "N/A"
        END',
    5 => 'l.learnerLocation',
    6 => 'CASE
            WHEN (cct.name IS NOT NULL) AND (cct.name != "") THEN cct.name
            WHEN (ci.name IS NOT NULL) AND (ci.name != "") THEN ci.name
            ELSE "Unknown"
        END',
    7 => 'l.dateAdded',
    8 => 'CONCAT(au.firstName, " ", au.lastName)',
    9 => 'l.statusUpdate'
];

$orderColumn = $columns[$orderColumnIndex];

//build the base query
$baseQuery = "
    SELECT 
        l.ID AS `leadID`,
        CONCAT(l.firstName, ' ', l.lastName) AS `Name`,
        IF((l.emailAddress IS NOT NULL) AND (l.emailAddress != ''), l.emailAddress, 'N/A') AS `Email`,
        CASE
            WHEN (ocd.dob IS NOT NULL) AND (ocd.dob != '0000-00-00') THEN TIMESTAMPDIFF(YEAR, ocd.dob, CURDATE())
            WHEN (l.dob IS NOT NULL) AND (l.dob != '0000-00-00') THEN TIMESTAMPDIFF(YEAR, l.dob, CURDATE())
            ELSE 'N/A'
        END AS `Age`,
        IF((l.tel IS NOT NULL) AND (l.tel != ''), l.tel, 'N/A') AS `Tel`,
        CASE
            WHEN (oa.postcode IS NOT NULL) AND (oa.postcode != '') THEN oa.postcode
            WHEN (l.postcode IS NOT NULL) AND (l.postcode != '') THEN l.postcode
            ELSE 'N/A'
        END AS `Postcode`,
        IF((l.learnerLocation IS NOT NULL) AND (l.learnerLocation != ''), l.learnerLocation, 'N/A') AS `Area`,
        CASE
            WHEN (cct.name IS NOT NULL) AND (cct.name != '') THEN cct.name
            WHEN (ci.name IS NOT NULL) AND (ci.name != '') THEN ci.name
            ELSE 'Unknown'
        END AS `CourseInterest`,
        IF((l.dateAdded IS NOT NULL) AND (l.dateAdded != '0000-00-00 00:00:00'), DATE_FORMAT(l.dateAdded, '%d/%m/%Y'), 'N/A') AS `DateAdded`,
        IF((l.dateAdded IS NOT NULL) AND (l.dateAdded != '0000-00-00 00:00:00'), l.dateAdded, 'N/A') AS `DateAddedSort`,
        IF((au.firstName IS NOT NULL) AND (au.firstName != ''), CONCAT(au.firstName, ' ', au.lastName), 'N/A') AS `Owner`,
        IF((l.statusUpdate IS NOT NULL) AND (l.statusUpdate != '0000-00-00'), DATE_FORMAT(l.statusUpdate, '%d/%m/%Y'), 'N/A') AS `LastUpdate`,
        IF((l.statusUpdate IS NOT NULL) AND (l.statusUpdate != '0000-00-00'), l.statusUpdate, 'N/A') AS `LastUpdateSort`
    FROM leads AS l
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
    LEFT JOIN cohort_aims_results AS car ON lc.cohortID = car.cohortID AND ca.aimID = car.aimID AND l.ID = car.learnerID
    LEFT JOIN onboarding_contact_details AS ocd ON l.ID = ocd.leadID
    LEFT JOIN onboarding_address AS oa ON l.ID = oa.leadID
    LEFT JOIN courses AS c ON lc.courseID = c.ID
    LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID
    LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID
    LEFT JOIN admin_users AS au ON l.resourceID = au.userID
    WHERE l.status = 1
";

//apply search filter
if (!empty($searchValue)) {
    $searchValueEscaped = $scdb->escape($searchValue);
    $baseQuery .= " AND (
        l.firstName LIKE '%$searchValueEscaped%' OR 
        l.lastName LIKE '%$searchValueEscaped%' OR 
        CONCAT(l.firstName, ' ', l.lastName) LIKE '%$searchValueEscaped%' OR
        l.emailAddress LIKE '%$searchValueEscaped%' OR 
        Age LIKE '%$searchValueEscaped%' OR 
        l.tel LIKE '%$searchValueEscaped%' OR 
        oa.postcode LIKE '%$searchValueEscaped%' OR 
        l.learnerLocation LIKE '%$searchValueEscaped%' OR 
        cct.name LIKE '%$searchValueEscaped%' OR
        ci.name LIKE '%$searchValueEscaped%' OR
        l.dateAdded LIKE '%$searchValueEscaped%' OR 
        au.firstName LIKE '%$searchValueEscaped%' OR 
        au.lastName LIKE '%$searchValueEscaped%' OR 
        CONCAT(au.firstName, ' ', au.lastName) LIKE '%$searchValueEscaped%' OR 
        l.statusUpdate LIKE '%$searchValueEscaped%'
    )";
}

// add conditions
$baseQuery .= $conditions;

//add GROUP BY clause
$baseQuery .= " GROUP BY l.ID";

//count total records before filtering
$totalRecords = $scdb->get_var("SELECT COUNT(DISTINCT l.ID) FROM leads AS l LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID WHERE l.status = 1 " . $conditions . ";");

//count total records after filtering
$totalFilteredResult = $scdb->get_row("SELECT COUNT(*) as total FROM ($baseQuery) as temp");
$totalFiltered = $totalFilteredResult->total;

//modify the ORDER BY clause based on the selected column
if ($orderColumnIndex == 7) {
    //special handling for date sorting
    $baseQuery .= " ORDER BY DateAddedSort $orderDir";
} else if ($orderColumnIndex == 9) {
    //special handling for date sorting
    $baseQuery .= " ORDER BY LastUpdateSort $orderDir";
} else {
    $baseQuery .= " ORDER BY $orderColumn $orderDir";
}

$baseQuery .= " LIMIT $start, $length";

//fetch data
$dataResult = $scdb->get_results($baseQuery);

//prepare data for DataTables
$data = [];
foreach ($dataResult as $row) {
    $data[] = [
        'Name' => "<a href=\"get-learner.php?id={$row->leadID}\">" . htmlspecialchars(stripslashes($row->Name)) . "</a>",
        'Email' => stripslashes($row->Email),
        'Age' => $row->Age,
        'Tel' => stripslashes($row->Tel),
        'Postcode' => stripslashes($row->Postcode),
        'Area' => stripslashes($row->Area),
        'CourseInterest' => stripslashes($row->CourseInterest),
        'DateAdded' => $row->DateAdded,
        'Owner' => stripslashes($row->Owner),
        'LastUpdate' => $row->LastUpdate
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
