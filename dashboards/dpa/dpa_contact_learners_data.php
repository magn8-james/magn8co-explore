<?php
include '../../load.php';


//params
$draw = intval($_POST['draw']);
$start = intval($_POST['start']);
$length = intval($_POST['length']);
$orderColumnIndex = $_POST['order'][0]['column'];
$orderDir = $_POST['order'][0]['dir'];
$contactStatus = $_POST['contactStatus'];
$searchValue = $_POST['searchValue'];

if ($contactStatus != 'All')
{
    $whereStatus = " WHERE l.active = 1 AND l.status = '" . $contactStatus . "'";
}
else
{
    $whereStatus = " WHERE l.active = 1 AND l.status IN (63, 64, 65, 66, 67)";
}

$conditions = $_POST['conditions'];

// Map the order column index to the actual column name
$columns = [
    0 => 'CONCAT(l.firstName, " ", l.lastName)',
    1 => 's.status',
    2 => 'l.emailAddress',
    3 => 'l.tel',
    4 => 'CASE
            WHEN (oa.postcode IS NOT NULL) AND (oa.postcode != "") THEN oa.postcode
            WHEN (l.postcode IS NOT NULL) AND (l.postcode != "") THEN l.postcode
            ELSE "N/A"
        END',
    5 => 'l.learnerLocation',
    6 => 'l.dateAdded',
    7 => 'l.scalefasterSMSAIStatus',
    8 => 'l.scalefasterVoiceAIStatus',
    9 => 'CASE
            WHEN (cct.name IS NOT NULL) AND (cct.name != "") THEN cct.name
            WHEN (ci.name IS NOT NULL) AND (ci.name != "") THEN ci.name
            ELSE "Unknown"
        END',
    10 => 'CONCAT(au.firstName, " ", au.lastName)',
    11 => 'l.statusUpdate'
];

$orderColumn = $columns[$orderColumnIndex];

//build the base query
$baseQuery = "
    SELECT 
        l.ID AS `leadID`,
        CONCAT(l.firstName, ' ', l.lastName) AS `Name`,
        IF((s.status IS NOT NULL) AND (s.status != ''), s.status, 'N/A') AS `Status`,
        IF((l.emailAddress IS NOT NULL) AND (l.emailAddress != ''), l.emailAddress, 'N/A') AS `Email`,
        IF((l.tel IS NOT NULL) AND (l.tel != ''), l.tel, 'N/A') AS `Tel`,
        IF((oa.postcode IS NOT NULL) AND (oa.postcode != ''), oa.postcode, 'N/A') AS `Postcode`,
        IF((l.learnerLocation IS NOT NULL) AND (l.learnerLocation != ''), l.learnerLocation, 'N/A') AS `Area`,
        IF((l.dateAdded IS NOT NULL) AND (l.dateAdded != '0000-00-00 00:00:00'), DATE_FORMAT(l.dateAdded, '%d/%m/%Y'), 'N/A') AS `DateAdded`,
        IF((l.dateAdded IS NOT NULL) AND (l.dateAdded != '0000-00-00 00:00:00'), l.dateAdded, 'N/A') AS `DateAddedSort`,
        IF(l.scalefasterSMSAIStatus IS NOT NULL AND l.scalefasterSMSAIStatus != 0, smsais.name, 'N/A') AS `AISMSStatus`,
        IF(l.scalefasterVoiceAIStatus IS NOT NULL AND l.scalefasterVoiceAIStatus != 0, vais.name, 'N/A') AS `AIVoiceStatus`,
        CASE
            WHEN (cct.name IS NOT NULL) AND (cct.name != '') THEN cct.name
            WHEN (ci.name IS NOT NULL) AND (ci.name != '') THEN ci.name
            ELSE 'Unknown'
        END AS `CourseInterest`,
        IF((au.firstName IS NOT NULL) AND (au.firstName != ''), CONCAT(au.firstName, ' ', au.lastName), 'N/A') AS `Owner`,
        IF((l.statusUpdate IS NOT NULL) AND (l.statusUpdate != '0000-00-00'), DATE_FORMAT(l.statusUpdate, '%d/%m/%Y'), 'N/A') AS `LastUpdate`,
        IF((l.statusUpdate IS NOT NULL) AND (l.statusUpdate != '0000-00-00'), l.statusUpdate, 'N/A') AS `LastUpdateSort`
    FROM leads AS l
    LEFT JOIN status AS s ON l.status = s.ID
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID
    LEFT JOIN cohort_aims_results AS car ON lc.cohortID = car.cohortID AND ca.aimID = car.aimID AND l.ID = car.learnerID
    LEFT JOIN onboarding_contact_details AS ocd ON l.ID = ocd.leadID
    LEFT JOIN onboarding_address AS oa ON l.ID = oa.leadID
    LEFT JOIN scalefaster_ai_statuses AS smsais ON l.scalefasterSMSAIStatus = smsais.id
    LEFT JOIN scalefaster_voice_ai_statuses AS vais ON l.scalefasterVoiceAIStatus = vais.id
    LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID
    LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID
    LEFT JOIN admin_users AS au ON l.resourceID = au.userID
";

$baseQuery .= $whereStatus;

//apply search filter
if (!empty($searchValue)) {
    $searchValueEscaped = $scdb->escape($searchValue);
    $baseQuery .= " AND (
        l.firstName LIKE '%$searchValueEscaped%' OR 
        l.lastName LIKE '%$searchValueEscaped%' OR 
        CONCAT(l.firstName, ' ', l.lastName) LIKE '%$searchValueEscaped%' OR
        s.status LIKE '%$searchValueEscaped%' OR
        l.emailAddress LIKE '%$searchValueEscaped%' OR
        l.tel LIKE '%$searchValueEscaped%' OR 
        oa.postcode LIKE '%$searchValueEscaped%' OR 
        l.learnerLocation LIKE '%$searchValueEscaped%' OR 
        l.dateAdded LIKE '%$searchValueEscaped%' OR 
        cct.name LIKE '%$searchValueEscaped%' OR
        ci.name LIKE '%$searchValueEscaped%' OR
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
$totalRecords = $scdb->get_var("SELECT COUNT(DISTINCT l.ID) FROM leads AS l LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID
    LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID " . $whereStatus . $conditions . ";");

//modify the ORDER BY clause based on the selected column
if ($orderColumnIndex == 7) {
    //special handling for date sorting
    $baseQuery .= " ORDER BY DateAddedSort $orderDir";
} else if ($orderColumnIndex == 10) {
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
        'Name' => "<a href=\"get-learner.php?id={$row->leadID}\" target=\"_blank\">" . htmlspecialchars(stripslashes($row->Name)) . "</a>",
        'Status' => stripslashes($row->Status),
        'Email' => stripslashes($row->Email),
        'Tel' => stripslashes($row->Tel),
        'Postcode' => stripslashes($row->Postcode),
        'Area' => stripslashes($row->Area),
        'Date Added' => $row->DateAdded,
        'AISMSStatus' => stripslashes($row->AISMSStatus),
        'AIVoiceStatus' => stripslashes($row->AIVoiceStatus),
        'Course Interest' => stripslashes($row->CourseInterest),
        'Owner' => stripslashes($row->Owner),
        'Last Update' => $row->LastUpdate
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
