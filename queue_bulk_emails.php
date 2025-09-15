<?php
include 'load.php';
session_start();

//retrieve filters from $_POST
$filters = array(
    'Area' => $_POST['filterArea'] ?? 'All',
    'CareersCoach' => $_POST['filterCareersCoach'] ?? 'All',
    'CohortNumber' => $_POST['filterCohortNumber'] ?? 'All',
    'CourseType' => $_POST['filterCourseType'] ?? 'All',
    'DOB' => $_POST['filterDOB'] ?? 'All',
    'DOBDate' => $_POST['filterDOBDate'] ?? '',
    'Employment' => $_POST['filterEmployment'] ?? 'All',
    'Event' => $_POST['filterEvent'] ?? 'All',
    'Postcode' => $_POST['filterPostcode'] ?? 'All',
    'LearnerOwner' => $_POST['filterLearnerOwner'] ?? 'All',
    'Status' => $_POST['filterStatus'] ?? 'All',
    'Source' => $_POST['filterSource'] ?? 'All'
);

//get the search value form the post
$searchValue = $_POST['searchValue'] ?? '';

//build the queries out 
$queries = [];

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
    $queries[] = "l.status = '" . end(explode('_', $scdb->escape($filters['Status']))) . "'";
}
if ($filters['Source'] != "All")
{
    $queries[] = "l.sourceID = '" . $scdb->escape($filters['Source']) . "'";
}

//build the base query
$baseQuery = "
    SELECT
        DISTINCT(l.ID)
    FROM leads AS l
    LEFT JOIN onboarding_contact_details AS ocd ON l.ID = ocd.leadID 
    LEFT JOIN onboarding_equal_opportunities AS oeo ON l.ID = oeo.leadID 
    LEFT JOIN destination AS d ON l.ID = d.learnerID 
    LEFT JOIN onboarding_health_problems AS ohp ON l.ID = ohp.leadID
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID
    WHERE l.active = 1
";

//build the WHERE clause
$whereClause = '';
if (!empty($queries)) {
    $whereClause .= " AND " . implode(' AND ', $queries);
}

//search Functionality
if (!empty($searchValue)) {
    $escapedSearchValue = $scdb->escape($searchValue);
    $searchQuery = " (l.firstName LIKE '%" . $escapedSearchValue . "%' OR l.lastName LIKE '%" . $escapedSearchValue . "%' OR l.emailAddress LIKE '%" . $escapedSearchValue . "%')";
    $whereClause .= empty($queries) ? " WHERE $searchQuery" : " AND $searchQuery";
}

$baseQuery .= $whereClause;

//fetch all matching learner IDs
$learnerIDsArray = $scdb->get_col($baseQuery);

//check if any learners were found
if (empty($learnerIDsArray)) {
    die("No learners found matching the selected filters.");
}

//retrieve the selected email template
$emailTemplateID = $_POST['bulkEmailTemplates'] ?? '';
if (empty($emailTemplateID)) {
    die("No email template selected.");
}

//concatenate filters for logging or storing
$filtersConcatenated = '';
foreach ($filters as $key => $value) {
    $filtersConcatenated .= $key . ': ' . $value . ', ';
}
$filtersConcatenated = rtrim($filtersConcatenated, ', ');

//convert learner IDs array into a comma-separated string
$learnerIDsString = implode(',', $learnerIDsArray);

//insert into bulk_email_groups (or marketing_email_groups)
$emailGroupInsert = $scdb->insert("bulk_email_groups", [
    'filtersApplied' => $filtersConcatenated,
    'emailID' => $emailTemplateID,
    'leadIDs' => $learnerIDsString
]);

$emailGroupID = $scdb->getInsert_Id();

//batch insert into bulk_emails_queue (or marketing_emails_queue)
$batchSize = 500; //adjust batch size as needed
$batchValues = [];

foreach ($learnerIDsArray as $index => $learnerID) {
    $learnerID = intval($learnerID); //ensure it's an integer
    $batchValues[] = "($learnerID, $emailGroupID, $emailTemplateID, $auid ,'In Queue')";

    //if batch size is reached or we are at the last record
    if (($index + 1) % $batchSize === 0 || $index + 1 === count($learnerIDsArray)) {
        //build the SQL query for batch insertion
        $valuesString = implode(',', $batchValues);
        $sql = "INSERT INTO bulk_emails_queue (leadID, emailGroupID, emailID, userID ,emailStatus) VALUES $valuesString";
        //execute the query
        $scdb->query($sql);
        //reset the batch values array
        $batchValues = [];
    }
}

// Redirect back to all-learners.php or display a success message
header("Location: all-learners.php?bulkEmailSuccess=1");
exit();
