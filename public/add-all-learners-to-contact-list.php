<?php
include 'load.php';

$filterStatus = $_POST['Status'] ?? 'All';
$filterResourceID = $_POST['ResourceID'] ?? 'All';
$filterGender = $_POST['Gender'] ?? 'All';
$filterEthnicity = $_POST['Ethnicity'] ?? 'All';
$filterDOB = $_POST['DOB'] ?? 'All';
$filterDOBDate = $_POST['DOBDate'] ?? '';
$filterEmployment = $_POST['Employment'] ?? 'All';
$filterDisability = $_POST['Disability'] ?? 'All';
$filterCourseType = $_POST['CourseType'] ?? 'All';
$filterArea = $_POST['Area'] ?? 'All';
$filterLicense = $_POST['License'] ?? 'All';
$filterVehicle = $_POST['Vehicle'] ?? 'All';
$filterRelease = $_POST['Release'] ?? 'All';
$filterReleaseDate = $_POST['ReleaseDate'] ?? '';
$filterServed = $_POST['Served'] ?? 'All';
$filterCV = $_POST['CV'] ?? 'All';
$filterCohortNumber = $_POST['CohortNumber'] ?? 'All';
$filterCareersCoach = $_POST['CareersCoach'] ?? 'All';
$searchValue = $_POST['search']['value'];

$learnerID = isset($_POST['learnerID']) ? $_POST['learnerID'] : 0;
$listID = isset($_POST['listID']) ? $_POST['listID'] : 0;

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

$filteredRecordsQuery = "SELECT DISTINCT(leads.ID) $baseQuery $whereClause";
$learners = $scdb->get_col($filteredRecordsQuery);

$objects = [];

foreach ($learners as $learnerID)
{
    $tel = $scdb->get_var("SELECT tel FROM leads WHERE ID = '" . $learnerID . "';");
    $tel = formatNumber($tel);
    
    $existing = $scdb->get_var("SELECT COUNT(*) FROM sms_campaign_list_contacts WHERE listID = '" . $listID . "' AND learnerID = '" . $learnerID . "';");

    if (($tel != "" || $tel != "+44") && $existing == 0)
    {
        $inserted = $scdb->insert("sms_campaign_list_contacts",
        [
            "listID" => $listID,
            "learnerID" => $learnerID,
            "number" => $tel,
            "addedBy" => $auid,
            "addedAt" => time()
        ]);

        $name = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = '" . $learnerID . "';");
        $name = $name->firstName . " " . $name->lastName;

        $object = (object)
        [
            "ID" => $learnerID,
            "name" => $name,
            "number" => $tel
        ];
        
        $objects[] = $object;
    }
}

echo json_encode($objects);