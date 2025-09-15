<?php
include 'load.php';
session_start();

//retrieve filters from $_POST
$filters = array(
    'Status' => $_POST['filterStatus2'] ?? 'All',
    'ResourceID' => $_POST['filterResourceID2'] ?? 'All',
    'DOB' => $_POST['filterDOB2'] ?? 'All',
    'DOBDate' => $_POST['filterDOBDate2'] ?? '',
    'CareersCoach' => $_POST['filterCareersCoach2'] ?? 'All',
    'Employment' => $_POST['filterEmployment2'] ?? 'All',
    'Event' => $_POST['filterEvent2'] ?? 'All',
    'Area' => $_POST['filterArea2'] ?? 'All',
    'CourseType' => $_POST['filterCourseType2'] ?? 'All',
    'CohortNumber' => $_POST['filterCohortNumber2'] ?? 'All',
    'Source' => $_POST['filterSource2'] ?? 'All',
    'Postcode' => $_POST['filterPostcode2'] ?? 'All'
);

//get the search value form the post
$searchValue = $_POST['searchValue'] ?? '';

function logToLukesLog(...$values)
{
    //define the path to the log file in the root directory
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/bulk_learner_data.log';

    //open the file for appending. If it doesn't exist, it will be created.
    $fileHandle = fopen($logFile, 'a');

    if ($fileHandle) {
        //loop through each variable and write to the log file
        foreach ($values as $value) {
            //convert the variable to a readable string (for arrays/objects)
            $output = print_r($value, true);
            //write the output to the file, followed by a newline for separation
            fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
        }

        //close the file after writing
        fclose($fileHandle);
    } else {
        //if the file can't be opened, log an error to the default error log
        error_log("Failed to open lukeTesting.log for writing.");
    }
}

//build the queries out 
$queries = [];

if ($filters['Status'] != "All" && !empty($filters['Status'])) {
    $parts = explode('_', $scdb->escape($filters['Status']));
    if ($parts[0] == "learner")
    {
        $queries[] = "leads.status = '" . $scdb->escape($parts[1]) . "'";
    }
    else
    {
        $queries[] = "lc.lcStatus = '" . $scdb->escape($parts[1]) . "'";
    }
}
if ($filters['ResourceID'] != "All" && !empty($filters['ResourceID'])) {
    if ($filters['ResourceID'] == "Unassigned") {
        $queries[] = "leads.resourceID = 0";
    } else {
        $queries[] = "leads.resourceID = '" . $scdb->escape($filters['ResourceID']) . "'";
    }
}
if ($filters['DOB'] == "Before" && !empty($filters['DOBDate'])) {
    $queries[] = "ocd.dob <= '" . $scdb->escape($filters['DOBDate']) . "'";
}
if ($filters['DOB'] == "After" && !empty($filters['DOBDate'])) {
    $queries[] = "ocd.dob >= '" . $scdb->escape($filters['DOBDate']) . "'";
}
if ($filters['Employment'] != "All" && !empty($filters['Employment'])) {
    $queries[] = "destination.OutType = '" . $scdb->escape($filters['Employment']) . "'";
}
if ($filters['Event'] != "All" && !empty($filters['Event'])) {
    $eventParts = explode('_', $scdb->escape($filters['Event']));
    if ($eventParts[0] == "lead")
    {
        $queries[] = "leads.event = '" . $scdb->escape($eventParts[1]) . "'";
    }
    else if ($eventParts[0] == "source")
    {
        $queries[] = "es.event = '" . $scdb->escape($eventParts[1]) . "'";
    }
}
if ($filters['Area'] != "All" && !empty($filters['Area'])) {
    $queries[] = "leads.learnerLocation = '" . $scdb->escape($filters['Area']) . "'";
}
if ($filters['CourseType'] != "All" && !empty($filters['CourseType'])) {
    $queries[] = "leads.courseChosen = '" . $scdb->escape($filters['CourseType']) . "'";
}
if ($filters['CohortNumber'] != "All" && !empty($filters['CohortNumber'])) {
    $queries[] = "cc.cohortNumber = '" . $scdb->escape($filters['CohortNumber']) . "'";
}
if ($filters['Source'] != "All" && !empty($filters['Source'])) {
    $queries[] = "(ls.source = '" . $scdb->escape($filters['Source']) . "' OR lt.utmSource = '" . $scdb->escape($filters['Source']) . "')";
}
if ($filters['Postcode'] != "All" && !empty($filters['Postcode'])) {
    if ($$filters['Postcode'] === 'no_postcode') {
        $queries[] = "(leads.postcode = '' OR leads.postcode IS NULL)";
    } elseif (substr($$filters['Postcode'], -4) === '*NUM') {
        $prefix = substr($$filters['Postcode'], 0, -4);
        $queries[] = "leads.postcode REGEXP '^" . $scdb->escape($prefix) . "[0-9]'";
    } elseif (substr($$filters['Postcode'], -1) === '*') {
        $prefix = substr($$filters['Postcode'], 0, -1);
        $queries[] = "leads.postcode LIKE '" . $scdb->escape($prefix) . "%'";
    } else {
        $queries[] = "leads.postcode = '" . $scdb->escape($$filters['Postcode']) . "'";
    }
}

//build the base query
$baseQuery = "SELECT DISTINCT(leads.ID) FROM leads 
    LEFT JOIN onboarding_contact_details AS ocd ON leads.ID = ocd.leadID 
    LEFT JOIN onboarding_equal_opportunities AS oeo ON leads.ID = oeo.leadID 
    LEFT JOIN destination ON leads.ID = destination.learnerID 
    LEFT JOIN onboarding_health_problems AS ohp ON leads.ID = ohp.leadID
    LEFT JOIN learner_courses AS lc ON leads.ID = lc.learnerID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID AND lc.courseID = cc.courseID
    LEFT JOIN lead_sources AS ls ON leads.sourceID = ls.ID
    LEFT JOIN lead_tracking AS lt ON leads.ID = lt.leadID
    LEFT JOIN event_sources AS es ON leads.event = es.ID";

//build the WHERE clause
$whereClause = '';
if (!empty($queries)) {
    $whereClause .= " WHERE " . implode(' AND ', $queries);
}

//search Functionality
if (!empty($searchValue)) {
    $escapedSearchValue = $scdb->escape($searchValue);
    $searchQuery = " (leads.firstName LIKE '%" . $escapedSearchValue . "%' OR leads.lastName LIKE '%" . $escapedSearchValue . "%' OR leads.emailAddress LIKE '%" . $escapedSearchValue . "%')";
    $whereClause .= empty($queries) ? " WHERE $searchQuery" : " AND $searchQuery";
}

//fetch all matching learner IDs
$query = "$baseQuery $whereClause";
logToLukesLog($query);
$learnerIDsArray = $scdb->get_col($query);

//check if any learners were found
if (empty($learnerIDsArray)) {
    die("No learners found matching the selected filters.");
}

//concatenate filters for logging or storing
$filtersConcatenated = '';
foreach ($filters as $key => $value) {
    $filtersConcatenated .= $key . ': ' . $value . ', ';
}
$filtersConcatenated = rtrim($filtersConcatenated, ', ');

//convert learner IDs array into a comma-separated string
$learnerIDsString = implode(',', $learnerIDsArray);

$actionType = $_POST['bulkActionType'];

//retrieve the selected value
if ($actionType == 'status')
{
    $newVal = $_POST['bulkStatus'] ?? '';
    if (empty($newVal)) {
        die("No Status selected.");
    }
}
if ($actionType == 'learnerOwner')
{
    $newVal = $_POST['bulkLearnerOwner'] ?? '';
    if (empty($newVal)) {
        die("No Learner Owner selected.");
    }
}
if ($actionType == 'area')
{
    $newVal = $_POST['bulkArea'] ?? '';
    if (empty($newVal)) {
        die("No Area selected.");
    }
}
if ($actionType == 'source')
{
    $newVal = $_POST['bulkSource'] ?? '';
    if (empty($newVal)) {
        die("No Source selected.");
    }
}

//insert into bulk_action_groups
$statusGroupInsert = $scdb->insert("bulk_action_groups", [
    'filtersApplied' => $filtersConcatenated,
    'newVal' => $newVal,
    'leadIDs' => $learnerIDsString,
    'actionType' => addslashes($actionType),
    'userID' => $auid
]);

$statusGroupID = $scdb->getInsert_Id();

//batch insert into bulk_action_queue
$batchSize = 500; //adjust batch size as needed
$batchValues = [];

foreach ($learnerIDsArray as $index => $learnerID) {
    $learnerID = intval($learnerID); //ensure it's an integer
    $batchValues[] = "($learnerID, $statusGroupID, '$newVal', $auid, '$actionType', 'In Queue')";

    //if batch size is reached or we are at the last record
    if (($index + 1) % $batchSize === 0 || $index + 1 === count($learnerIDsArray)) {
        //build the SQL query for batch insertion
        $valuesString = implode(',', $batchValues);
        $sql = "INSERT INTO bulk_action_queue (leadID, statusGroupID, newVal, userID, actionType, changeStatus) VALUES $valuesString";
        //execute the query
        $scdb->query($sql);
        //reset the batch values array
        $batchValues = [];
    }
}

// Redirect back to all-learners.php or display a success message
header("Location: all-learners.php?bulkActionSuccess=1");
exit();
