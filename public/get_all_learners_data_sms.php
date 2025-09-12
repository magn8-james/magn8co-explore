<?php
include 'load.php';
session_start();

// DataTables Parameters
$draw = intval($_POST['draw']);
$start = intval($_POST['start']);
$length = intval($_POST['length']);
$searchValue = $_POST['search']['value'];

// Order Parameters
$orderColumnIndex = $_POST['order'][0]['column'];
$orderColumnDir = $_POST['order'][0]['dir'];

$columns = array(
    0 => 'leads.firstName',
    1 => 'owner',
    1 => 'tel',
    2 => 'leads.postcode',
    3 => 'leads.area',
    4 => 'courseType',
    5 => 'status',
    7 => 'leads.dateAdded'
);
$orderColumn = $columns[$orderColumnIndex];
$filters = $_POST['filters'] ?? [];

// Extract individual filters
$filterStatus = $filters['Status'] ?? 'All';
$filterResourceID = $filters['ResourceID'] ?? 'All';
$filterGender = $filters['Gender'] ?? 'All';
$filterEthnicity = $filters['Ethnicity'] ?? 'All';
$filterDOB = $filters['DOB'] ?? 'All';
$filterDOBDate = $filters['DOBDate'] ?? '';
$filterEmployment = $filters['Employment'] ?? 'All';
$filterDisability = $filters['Disability'] ?? 'All';
$filterCourseType = $filters['CourseType'] ?? 'All';
$filterArea = $filters['Area'] ?? 'All';
$filterLicense = $filters['License'] ?? 'All';
$filterVehicle = $filters['Vehicle'] ?? 'All';
$filterRelease = $filters['Release'] ?? 'All';
$filterReleaseDate = $filters['ReleaseDate'] ?? '';
$filterServed = $filters['Served'] ?? 'All';
$filterCV = $filters['CV'] ?? 'All';
$filterCohortNumber = $filters['CohortNumber'] ?? 'All';
$filterCareersCoach = $filters['CareersCoach'] ?? 'All';
$listID = $filters['listID'] ?? 0;

$statusType = explode("_", $filterStatus)[0];
$filterStatus = explode("_", $filterStatus)[1];

// Build the WHERE clause
$queries = [];
if ($filterGender != "All") {
    $queries[] = "ocd.gender = '" . $scdb->escape($filterGender) . "'";
}
if ($filterEthnicity != "All") {
    $queries[] = "oeo.ethnicity = '" . $scdb->escape($filterEthnicity) . "'";
}
if ($filterDOB == "Before" && !empty($filterDOBDate)) {
    $queries[] = "ocd.dob <= '" . $scdb->escape($filterDOBDate) . "'";
}
if ($filterDOB == "After" && !empty($filterDOBDate)) {
    $queries[] = "ocd.dob >= '" . $scdb->escape($filterDOBDate) . "'";
}
if ($filterEmployment != "All") {
    $queries[] = "destination.OutType = '" . $scdb->escape($filterEmployment) . "'";
}
if ($filterDisability != "All") {
    $queries[] = "ohp.healthProblemID = '" . $scdb->escape($filterDisability) . "'";
}
if ($statusType != "All") 
{
    if ($statusType == "learner")
    {
        $queries[] = "leads.status = '" . $scdb->escape($filterStatus) . "'";
    }
    else
    {
        $queries[] = "lc.lcStatus = '" . $scdb->escape($filterStatus) . "'";
    }
}
if ($filterResourceID != "All") {
    if ($filterResourceID == "Unassigned") {
        $queries[] = "leads.resourceID = 0";
    } else {
        $queries[] = "leads.resourceID = '" . $scdb->escape($filterResourceID) . "'";
    }
}
if ($filterCourseType != "All") {
    $queries[] = "leads.courseChosen = '" . $scdb->escape($filterCourseType) . "'";
}
if ($filterArea != "All") {
    $queries[] = "leads.learnerLocation = '" . $scdb->escape($filterArea) . "'";
}
if ($filterCohortNumber != "All") {
    $queries[] = "cc.cohortNumber = '" . $scdb->escape($filterCohortNumber) . "'";
}
if ($filterCareersCoach != "All") {
    $queries[] = "leads.careersCoach = '" . $scdb->escape($filterCareersCoach) . "'";
}

// Handle user access levels
if ($aul == 18) {
    $queries[] = "leads.sourceID = 34";
}
if ($aul == 17) {
    $queries[] = "leads.uploaderID = '" . $scdb->escape($auid) . "'";
}

// Build the base query without limit and order
$baseQuery = "FROM leads 
    LEFT JOIN onboarding_contact_details AS ocd ON leads.ID = ocd.leadID 
    LEFT JOIN onboarding_equal_opportunities AS oeo ON leads.ID = oeo.leadID 
    LEFT JOIN destination ON leads.ID = destination.learnerID 
    LEFT JOIN onboarding_health_problems AS ohp ON leads.ID = ohp.leadID
    LEFT JOIN learner_courses AS lc ON leads.ID = lc.learnerID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID AND lc.courseID = cc.courseID";


// Build the WHERE clause
$whereClause = '';
if (!empty($queries)) {
    $whereClause .= " WHERE " . implode(' AND ', $queries);
}

// Search Functionality
if (!empty($searchValue)) {
    $escapedSearchValue = $scdb->escape($searchValue);
    $searchQuery = " (leads.firstName LIKE '%" . $escapedSearchValue . "%' OR leads.lastName LIKE '%" . $escapedSearchValue . "%' OR leads.emailAddress LIKE '%" . $escapedSearchValue . "%')";
    $whereClause .= empty($queries) ? " WHERE $searchQuery" : " AND $searchQuery";
}

// Total filtered records
$totalFilteredRecordsQuery = "SELECT COUNT(DISTINCT leads.ID) $baseQuery $whereClause";
$totalFilteredRecords = $scdb->get_var($totalFilteredRecordsQuery);

// Total records without filtering (but with user access level conditions)
$totalRecordsQuery = "SELECT COUNT(DISTINCT leads.ID) FROM leads";
$totalRecordsConditions = [];
if ($aul == 18) {
    $totalRecordsConditions[] = "leads.sourceID = 34";
}
if ($aul == 17) {
    $totalRecordsConditions[] = "leads.uploaderID = '" . $scdb->escape($auid) . "'";
}
if (!empty($totalRecordsConditions)) {
    $totalRecordsQuery .= " WHERE " . implode(' AND ', $totalRecordsConditions);
}
$totalRecords = $scdb->get_var($totalRecordsQuery);

// Fetch data
$mainQuery = "SELECT DISTINCT(leads.ID), leads.firstName, leads.lastName, leads.emailAddress, leads.tel, leads.status, leads.postcode, leads.learnerLocation, leads.resourceID, leads.courseChosen, leads.dateAdded $baseQuery $whereClause ORDER BY $orderColumn $orderColumnDir LIMIT $start, $length";
$apps = $scdb->get_results($mainQuery);
// Prepare Data for DataTables
$data = [];

foreach ($apps as $app) 
{
    $status = $scdb->get_var("SELECT status FROM status WHERE ID = '" . $app->status . "';");
    $updatedAt = $app->statusUpdate > '2000-12-12' ? date('jS F Y', strtotime($app->statusUpdate)) : 'No Updates';
    $ownerRow = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $app->resourceID . "';");
    $owner = $ownerRow ? $ownerRow->firstName . " " . $ownerRow->lastName : "Not Assigned";
    $courseType = $scdb->get_var("SELECT name FROM course_interests WHERE ID = '" . $app->courseChosen . "';");
    $creation = (new DateTime($app->dateAdded))->format('jS M Y \a\\t H:i');
    $added = $scdb->get_var("SELECT COUNT(*) FROM sms_campaign_list_contacts WHERE learnerID = '" . $app->ID . "' AND listID = '" . $listID . "';");
    $added = $added >= 1 ? "fa-user-minus removeLearner" : "fa-user-plus addLearner";
    $addButton = "<i class='fas fa-lg " . $added . "' title='Add Learner to list' id='learner_" . $app->ID . "'></i>";

    $data[] = [
        'name' => '<a href="get-learner.php?id=' . $app->ID . '">' . stripslashes($app->firstName) . " " . stripslashes($app->lastName) . '</a>',
        'owner' => $owner,
        'tel' => $app->tel,
        'postcode' => $app->postcode,
        'area' => $app->learnerLocation ?? "None",
        'courseType' => $courseType ?? "None",
        'status' => $status,
        'creation' => $creation,
        'add' => $addButton
    ];
}

// Return JSON Response
$response = [
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalFilteredRecords,
    "data" => $data
];

echo json_encode($response);
