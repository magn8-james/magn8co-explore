<?php
include 'load.php';
header('Content-Type: application/json');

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the filters from POST
    $filters = isset($_POST['filters']) ? $_POST['filters'] : [];

    // Default filter values
    $filters = array_merge([
        'Gender' => 'All',
        'Ethnicity' => 'All',
        'DOB' => 'All',
        'DOBDate' => '',
        'Employment' => 'All',
        'Disability' => 'All',
        'Status' => 'All',
        'CourseType' => 'All',
        'Area' => 'All',
        'Course' => [] // Default to empty array for multi-select
    ], $filters);

    // If Course is a JSON string (from the hidden input), parse it
    if (isset($filters['Course']) && is_string($filters['Course']) && substr($filters['Course'], 0, 1) === '[') {
        $filters['Course'] = json_decode($filters['Course'], true);
    }

    logToLukesLog("Received filters in get-all-leadID:", $filters);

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

        logToLukesLog("Regular courses in get-all-leadID:", $regularCourses);
        logToLukesLog("PICS courses in get-all-leadID:", $picsCourses);
    }

    // Build the base query using a subquery approach for consistency
    $subquery = "
        SELECT 
            leads.ID,
            leads.emailAddress
        FROM leads
        LEFT JOIN onboarding_contact_details ocd ON leads.ID = ocd.leadID
        LEFT JOIN onboarding_equal_opportunities oeo ON leads.ID = oeo.leadID
        LEFT JOIN destination ON leads.ID = destination.learnerID
        LEFT JOIN onboarding_health_problems ohp ON leads.ID = ohp.leadID
        LEFT JOIN learner_courses lc ON leads.ID = lc.learnerID
        LEFT JOIN PICSFull20241008 pics ON leads.ID = pics.leadID AND pics.AimCompletionStatus = '2'
        WHERE 1=1
    ";

    $queries = [];

    // Apply course filters
    if (!empty($regularCourses)) {
        $courseIdsStr = implode("','", $regularCourses);
        $queries[] = "EXISTS (
            SELECT 1 FROM learner_courses 
            WHERE learner_courses.learnerID = leads.ID 
            AND learner_courses.courseID IN ('" . $courseIdsStr . "')
        )";
    }

    if (!empty($picsCourses)) {
        $picsConditions = [];
        foreach ($picsCourses as $picsTitle) {
            $picsConditions[] = "pics.AimTitle = '" . $picsTitle . "'";
        }
        if (!empty($picsConditions)) {
            if (!empty($regularCourses)) {
                $queries[] = "(" . implode(" OR ", $picsConditions) . ")";
            } else {
                $queries[] = "(" . implode(" OR ", $picsConditions) . ")";
            }
        }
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
            $queries[] = "leads.status = '" . $scdb->escape($statusParts[1]) . "'";
        } else if ($statusParts[0] == "course") {
            $queries[] = "lc.lcStatus = '" . $scdb->escape($statusParts[1]) . "'";
        }
    }
    if (isset($filters['CourseType']) && $filters['CourseType'] != "All") {
        if ($filters['CourseType'] == 'Not Provided') {
            $queries[] = "(leads.courseChosen IS NULL OR leads.courseChosen = '' OR leads.courseChosen = 0)";
        } else {
            $queries[] = "leads.courseChosen = '" . $scdb->escape($filters['CourseType']) . "'";
        }
    }
    if (isset($filters['Area']) && $filters['Area'] != "All") {
        $queries[] = "leads.learnerLocation = '" . $scdb->escape($filters['Area']) . "'";
    }

    // Append filters to the subquery
    if (!empty($queries)) {
        $subquery .= ' AND ' . implode(' AND ', $queries);
    }

    // Final query
    $baseQuery = "SELECT DISTINCT * FROM ($subquery) AS t";

    logToLukesLog("Final query in get-all-leadID:", $baseQuery);

    // Get the results
    $results = $scdb->get_results($baseQuery);

    if ($results === false) {
        logToLukesLog("Query error in get-all-leadID:", $scdb->last_error);
        echo json_encode(['success' => false, 'error' => $scdb->last_error]);
        exit;
    }

    // Set results to empty array if null
    $results = $results ?: array();
    logToLukesLog("Initial results count in get-all-leadID:", count($results));

    // Initialize counters
    $totalLeads = count($results);
    $noEmail = 0;
    $hasEmail = 0;
    $riskyEmails = 0;
    $invalidEmails = 0;
    $validEmails = 0;
    $notValidated = 0;
    $filteredLeadIDs = [];
    $leadsWithEmail = [];

    // First check for email addresses
    foreach ($results as $result) {
        if (empty($result->emailAddress) || !filter_var($result->emailAddress, FILTER_VALIDATE_EMAIL)) {
            $noEmail++;
        } else {
            $hasEmail++;
            $leadsWithEmail[] = $result->ID;
            // Include all emails in filtered list initially
            $filteredLeadIDs[] = $result->ID;
        }
    }

    logToLukesLog("Leads with email in get-all-leadID:", count($leadsWithEmail));

    // Then process flags for statistics (not filtering anymore)
    $duplicateEmails = 0;
    $uniqueEmails = [];

    foreach ($leadsWithEmail as $leadID) {
        $emailQuery = "SELECT emailAddress FROM leads WHERE ID = '{$leadID}'";
        $email = $scdb->get_var($emailQuery);

        if (!empty($email)) {
            if (in_array(strtolower($email), $uniqueEmails)) {
                $duplicateEmails++;
            } else {
                $uniqueEmails[] = strtolower($email);
            }
        }

        $flagQuery = "SELECT flagType FROM flags WHERE subjectID = '{$leadID}' AND subjectType = 'learner' AND flagType IN (9,10,11) ORDER BY ID DESC LIMIT 1";
        $flag = $scdb->get_var($flagQuery);

        if ($flag === null) {
            // No validation flag exists
            $notValidated++;
        } else {
            switch ($flag) {
                case 9:
                    $riskyEmails++;
                    break;
                case 10:
                    $invalidEmails++;
                    break;
                case 11:
                    $validEmails++;
                    break;
            }
        }
    }

    $response = array(
        'success' => true,
        'ids' => $filteredLeadIDs,
        'stats' => array(
            'total_leads' => $totalLeads,
            'no_email' => $noEmail,
            'has_email' => $hasEmail,
            'total_filtered' => count($filteredLeadIDs),
            'risky_emails' => $riskyEmails,
            'invalid_emails' => $invalidEmails,
            'valid_emails' => $validEmails,
            'not_validated' => $notValidated,
            'duplicate_emails' => $duplicateEmails
        )
    );

    logToLukesLog("Final response in get-all-leadID:", $response);
    echo json_encode($response);
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
