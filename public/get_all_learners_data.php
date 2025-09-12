<?php
include 'load.php';
session_start();

// DataTables Parameters
$draw = intval($_POST['draw']);
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 25;
$searchValue = $_POST['search']['value'];

// Order Parameters
$orderColumnIndex = $_POST['order'][0]['column'];
$orderColumnDir = $_POST['order'][0]['dir'];

$columns = array(
    0 => "CONCAT(TRIM(l.firstName), ' ', TRIM(l.lastName))",
    1 => "IF(au.firstName IS NOT NULL AND au.firstName != '',CONCAT(TRIM(au.firstName), ' ', TRIM(au.lastName)), 'N/A')",
    2 => "COALESCE(oa.postcode, 'N/A')",
    3 => "COALESCE(l.learnerLocation, 'N/A')",
    4 => "COALESCE(ci.name, 'N/A')",
    5 => "COALESCE(s.status, 'N/A')",
    6 => "IF(l.statusUpdate IS NOT NULL AND l.statusUpdate != '0000-00-00', l.statusUpdate, 'N/A')",
    7 => "IF(l.dateAdded IS NOT NULL AND l.dateAdded != '0000-00-00 00:00:00', l.dateAdded, 'N/A')"
);
$orderColumn = $columns[$orderColumnIndex];

//retrieve filters from $_POST
$filters = array(
    'Area' => $_POST['filters']['Area'] ?? 'All',
    'CareersCoach' => $_POST['filters']['CareersCoach'] ?? 'All',
    'CohortNumber' => $_POST['filters']['CohortNumber'] ?? 'All',
    'CourseType' => $_POST['filters']['CourseType'] ?? 'All',
    'DOB' => $_POST['filters']['DOB'] ?? 'All',
    'DOBDate' => $_POST['filters']['DOBDate'] ?? '',
    'Employment' => $_POST['filters']['Employment'] ?? 'All',
    'Event' => $_POST['filters']['Event'] ?? 'All',
    'Postcode' => $_POST['filters']['Postcode'] ?? 'All',
    'LearnerOwner' => $_POST['filters']['LearnerOwner'] ?? 'All',
    'Status' => $_POST['filters']['Status'] ?? 'All',
    'Source' => $_POST['filters']['Source'] ?? 'All'
);

//build the queries out 
$queries = [];

// var_dump($filters);

if ($filters['Area'] != "All")
{
    $queries[] = "l.area = '" . $scdb->escape($filters['Area']) . "'";
}
if ($filters['CareersCoach'] != "All")
{
    $queries[] = "l.careersCoach = '" . $scdb->escape($filters['CareersCoach']) . "'";
}
if ($filters['CohortNumber'] != "All")
{
    $queries[] = "cc.cohortNumber = '" . $scdb->escape($filters['CohortNumber']) . "'";
}
if ($filters['CourseType'] != "All")
{
    $queries[] = "l.courseChosen = '" . $scdb->escape($filters['CourseType']) . "'";
}
if ($filters['DOB'] == "Before" && !empty($filters['DOBDate']))
{
    $queries[] = "ocd.dob <= '" . $scdb->escape($filters['DOBDate']) . "'";
}
if ($filters['DOB'] == "After" && !empty($filters['DOBDate']))
{
    $queries[] = "ocd.dob >= '" . $scdb->escape($filters['DOBDate']) . "'";
}
if ($filters['Employment'] != "All")
{
    $queries[] = "d.OutType = '" . $scdb->escape($filters['Employment']) . "'";
}
if ($filters['Event'] != "All")
{
    $queries[] = "l.event = '" . $scdb->escape($filters['Event']) . "'";
}
if ($filters['LearnerOwner'] != "All")
{
    if ($filters['LearnerOwner'] == "Unassigned")
    {
        $queries[] = "l.resourceID = 0";
    }
    else
    {
        $queries[] = "l.resourceID = '" . $scdb->escape($filters['LearnerOwner']) . "'";
    }
}
if ($filters['Postcode'] != "All")
{
    if ($$filters['Postcode'] === 'no_postcode')
    {
        $queries[] = "(leads.postcode = '' OR leads.postcode IS NULL)";
    }
    elseif (substr($$filters['Postcode'], -4) === '*NUM')
    {
        $prefix = substr($$filters['Postcode'], 0, -4);
        $queries[] = "leads.postcode REGEXP '^" . $scdb->escape($prefix) . "[0-9]'";
    }
    elseif (substr($$filters['Postcode'], -1) === '*')
    {
        $prefix = substr($$filters['Postcode'], 0, -1);
        $queries[] = "leads.postcode LIKE '" . $scdb->escape($prefix) . "%'";
    }
    else
    {
        $queries[] = "leads.postcode = '" . $scdb->escape($$filters['Postcode']) . "'";
    }
}
if ($filters['Status'] != "All")
{
    $explodedStatusFilter = explode('_', $filters['Status']);

    if ($explodedStatusFilter[0] == 'learner')
    {
        $queries[] = "l.status = '" . $scdb->escape($explodedStatusFilter[1]) . "'";
    }
    else
    {
        $queries[] = "lc.lcStatus = '" . $scdb->escape($explodedStatusFilter[1]) . "'";
    }
}
if ($filters['Source'] != "All")
{
    $queries[] = "l.sourceID = '" . $scdb->escape($filters['Source']) . "'";
}

// var_dump($filters);

// Build the base query without limit and order
$baseQuery = "
    SELECT
        l.ID AS `leadID`
        , CONCAT(TRIM(l.firstName), ' ', TRIM(l.lastName)) AS `fullName`
        , IF(au.firstName IS NOT NULL AND au.firstName != '',CONCAT(TRIM(au.firstName), ' ', TRIM(au.lastName)), 'N/A') AS `owner`
        , COALESCE(oa.postcode, 'N/A') AS `postcode`
        , COALESCE(l.learnerLocation, 'N/A') AS `area`
        , COALESCE(ci.name, 'N/A') AS `courseType`
        , COALESCE(s.status, 'N/A') AS `status`
        , IF(l.statusUpdate IS NOT NULL AND l.statusUpdate != '0000-00-00', DATE_FORMAT(l.statusUpdate, '%d/%m/%Y'), 'N/A') AS `lastUpdate`
        , IF(l.dateAdded IS NOT NULL AND l.dateAdded != '0000-00-00 00:00:00', DATE_FORMAT(l.dateAdded, '%d/%m/%Y'), 'N/A') AS `creation`
    FROM leads AS l
    LEFT JOIN admin_users AS au ON l.resourceID = au.userID
    LEFT JOIN onboarding_contact_details AS ocd ON l.ID = ocd.leadID
    LEFT JOIN onboarding_address AS oa ON l.ID = oa.leadID
    LEFT JOIN destination AS d ON l.ID = d.leadID
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID AND lc.courseID = cc.courseID
    LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID
    LEFT JOIN status AS s ON l.status = s.ID
    WHERE l.active = 1
";

if (!empty($queries))
{
    $baseQuery .= " AND " . implode(' AND ', $queries);
}

// Search Functionality
if (!empty($searchValue))
{
    $escapedSearchValue = $scdb->escape($searchValue);

    $baseQuery .= " AND (
        TRIM(l.firstName) LIKE '%" . $escapedSearchValue . "%'
        OR TRIM(l.lastName) LIKE '%" . $escapedSearchValue . "%' 
        OR CONCAT(TRIM(l.firstName), ' ', TRIM(l.lastName)) LIKE '%" . $escapedSearchValue . "%'
        OR TRIM(l.tel) LIKE '%" . $escapedSearchValue . "%'
        OR REPLACE(l.tel, ' ', '') LIKE '%" . $escapedSearchValue . "%'
        OR TRIM(l.emailAddress) LIKE '%" . $escapedSearchValue . "%'
        OR TRIM(ocd.niNumber) LIKE '%" . $escapedSearchValue . "%'
        OR TRIM(ocd.lrNumber) LIKE '%" . $escapedSearchValue . "%'
        OR TRIM(ocd.ulNumber) LIKE '%" . $escapedSearchValue . "%'
    )";
};

$totalRecordsQuery = "
    SELECT
        COUNT(DISTINCT l.ID)
    FROM leads AS l
    LEFT JOIN admin_users AS au ON l.resourceID = au.userID
    LEFT JOIN onboarding_contact_details AS ocd ON l.ID = ocd.leadID
    LEFT JOIN onboarding_address AS oa ON l.ID = oa.leadID
    LEFT JOIN destination AS d ON l.ID = d.leadID
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID AND lc.courseID = cc.courseID
    LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID
    LEFT JOIN status AS s ON l.status = s.ID
    WHERE l.active = 1
";

if (!empty($queries))
{
    $totalRecordsQuery .= " AND " . implode(' AND ', $queries);
}

if (!empty($searchValue))
{
    $escapedSearchValue = $scdb->escape($searchValue);

    $totalRecordsQuery .= " AND (
        TRIM(l.firstName) LIKE '%" . $escapedSearchValue . "%'
        OR TRIM(l.lastName) LIKE '%" . $escapedSearchValue . "%' 
        OR CONCAT(TRIM(l.firstName), ' ', TRIM(l.lastName)) LIKE '%" . $escapedSearchValue . "%'
        OR TRIM(l.tel) LIKE '%" . $escapedSearchValue . "%'
        OR REPLACE(l.tel, ' ', '') LIKE '%" . $escapedSearchValue . "%'
        OR TRIM(l.emailAddress) LIKE '%" . $escapedSearchValue . "%'
        OR TRIM(ocd.niNumber) LIKE '%" . $escapedSearchValue . "%'
        OR TRIM(ocd.lrNumber) LIKE '%" . $escapedSearchValue . "%'
        OR TRIM(ocd.ulNumber) LIKE '%" . $escapedSearchValue . "%'
    )";
};

$totalRecords = $scdb->get_var($totalRecordsQuery);

if (!$orderColumn)
{
    $orderColumn = 'l.ID';
    $orderColumnDir = 'ASC';
}

$baseQuery .= " GROUP BY l.ID ORDER BY $orderColumn $orderColumnDir LIMIT $start, $length";

$apps = $scdb->get_results($baseQuery);

$data = [];
foreach ($apps as $app)
{
    $data[] =
    [
        'name' => '<a href="get-learner.php?id=' . $app->leadID . '">' . stripslashes($app->fullName) . '</a>',
        'owner' => stripslashes($app->owner),
        'postcode' => stripslashes($app->postcode),
        'area' => stripslashes($app->area),
        'courseType' => stripslashes($app->courseType),
        'status' => stripslashes($app->status),
        'lastUpdate' => stripslashes($app->lastUpdate),
        'creation' => stripslashes($app->creation)
    ];
}

// Return JSON Response
$response = [
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalRecords,
    "data" => $data
];

echo json_encode($response);
