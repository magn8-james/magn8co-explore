<?php
include 'load.php';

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
        'Area' => 'All'
    ], $filters);

    // First get all matching lead IDs (same as table query)
    $baseQuery = "
        SELECT DISTINCT(leads.ID), leads.emailAddress
        FROM leads 
        LEFT JOIN onboarding_contact_details ocd ON leads.ID = ocd.leadID 
        LEFT JOIN onboarding_equal_opportunities oeo ON leads.ID = oeo.leadID 
        LEFT JOIN destination ON leads.ID = destination.learnerID 
        LEFT JOIN onboarding_health_problems ohp ON leads.ID = ohp.leadID
        LEFT JOIN learner_courses AS lc ON leads.ID = lc.learnerID
        WHERE 1=1
    ";

    $queries = [];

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
        $statusType = explode("_", $filters['Status'])[0];
        $filterStatus = explode("_", $filters['Status'])[1];

        if ($statusType == "learner") {
            $queries[] = "leads.status = '" . $scdb->escape($filterStatus) . "'";
        } else {
            $queries[] = "lc.lcStatus = '" . $scdb->escape($filterStatus) . "'";
        }
    }
    if (isset($filters['CourseType']) && $filters['CourseType'] != "All") {
        $queries[] = "leads.courseChosen = '" . $scdb->escape($filters['CourseType']) . "'";
    }
    if (isset($filters['Area']) && $filters['Area'] != "All") {
        $queries[] = "leads.learnerLocation = '" . $scdb->escape($filters['Area']) . "'";
    }

    // Append filters to the base query
    if (!empty($queries)) {
        $baseQuery .= ' AND ' . implode(' AND ', $queries);
    }

    logToLukesLog("Initial query:", $baseQuery);

    // Get results
    $results = $scdb->get_results($baseQuery);

    if ($results === false) {
        logToLukesLog("Query error:", $scdb->last_error);
        echo json_encode(['success' => false, 'error' => $scdb->last_error]);
        exit;
    }

    // Initialize counters and arrays
    $totalLeads = count($results);
    $validEmails = [];
    $invalidCount = 0;
    $duplicateCount = 0;
    $emailToLeadIds = []; // Track which leads have which emails

    // Process each result and validate email
    foreach ($results as $result) {
        if (!empty($result->emailAddress) && filter_var($result->emailAddress, FILTER_VALIDATE_EMAIL)) {
            $email = strtolower(trim($result->emailAddress)); // Normalize email

            if (!isset($emailToLeadIds[$email])) {
                $validEmails[] = $email;
                $emailToLeadIds[$email] = [$result->ID];
            } else {
                $duplicateCount++;
                $emailToLeadIds[$email][] = $result->ID;
            }
        } else {
            $invalidCount++;
        }
    }

    // Get details about duplicates
    $duplicateDetails = [];
    foreach ($emailToLeadIds as $email => $leadIds) {
        if (count($leadIds) > 1) {
            $duplicateDetails[] = [
                'email' => $email,
                'count' => count($leadIds),
                'leadIds' => $leadIds
            ];
        }
    }

    logToLukesLog("Total leads found:", $totalLeads);
    logToLukesLog("Valid unique emails found:", count($validEmails));
    logToLukesLog("Invalid/empty emails:", $invalidCount);
    logToLukesLog("Duplicate emails found:", $duplicateCount);

    echo json_encode([
        'success' => true,
        'emails' => $validEmails,
        'count' => count($validEmails),
        'stats' => [
            'total_leads' => $totalLeads,
            'valid_emails' => count($validEmails),
            'invalid_emails' => $invalidCount,
            'duplicate_emails' => $duplicateCount,
            'duplicate_details' => $duplicateDetails
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
