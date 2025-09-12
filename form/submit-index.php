<?php
include "../load_api.php";

// Set JSON response header
header('Content-Type: application/json');

// Check if this is a POST request with the correct form identifier
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['apprenticeshipForm'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

try {
    // Get learner ID
    $learnerID = $_POST['learner_id'] ?? '';
    $secureLink = $_POST['secure_link'] ?? '';

    if (empty($learnerID)) {
        throw new Exception('Learner ID is required');
    }

    // Initialize database log
    $dbLog = [];
    $dbLog[] = "=== DATABASE OPERATIONS LOG ===";
    $dbLog[] = "Timestamp: " . date('Y-m-d H:i:s');
    $dbLog[] = "Learner ID: " . $learnerID;
    $dbLog[] = "";

    // === UPDATE LEADS TABLE ===
    $leadsData = [];

    // Map form fields to leads table
    if (!empty($_POST['first_name'])) $leadsData['firstName'] = $_POST['first_name'];
    if (!empty($_POST['middle_name'])) $leadsData['middleNames'] = $_POST['middle_name'];
    if (!empty($_POST['last_name'])) $leadsData['lastName'] = $_POST['last_name'];
    if (!empty($_POST['date_of_birth'])) {
        // Convert DD/MM/YYYY to YYYY-MM-DD
        $dob = $_POST['date_of_birth'];
        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $dob, $matches)) {
            $leadsData['dob'] = $matches[3] . '-' . str_pad($matches[2], 2, '0', STR_PAD_LEFT) . '-' . str_pad($matches[1], 2, '0', STR_PAD_LEFT);
        }
    }
    if (!empty($_POST['email'])) $leadsData['emailAddress'] = $_POST['email'];
    if (!empty($_POST['phone_number'])) $leadsData['tel'] = $_POST['phone_number'];

    // Handle qualifications with pass logic
    if (!empty($_POST['ict_qualification'])) {
        $leadsData['ictQual'] = $_POST['ict_qualification'];
    }
    if (!empty($_POST['maths_qualification'])) {
        $leadsData['mathsQual'] = $_POST['maths_qualification'];
    }
    if (!empty($_POST['english_qualification'])) {
        $leadsData['englishQual'] = $_POST['english_qualification'];
    }

    if (!empty($_POST['existing_qualifications'])) $leadsData['existingQuals'] = $_POST['existing_qualifications'];
    if (!empty($_POST['local_authority'])) $leadsData['localAuthorityLookedAfter'] = $_POST['local_authority'];
    if (!empty($_POST['benefits'])) $leadsData['benefits'] = $_POST['benefits'];
    if (!empty($_POST['job_role'])) $leadsData['jobRole'] = $_POST['job_role'];
    if (!empty($_POST['role_type'])) $leadsData['roleType'] = $_POST['role_type'];
    if (!empty($_POST['start_date'])) {
        // Convert DD/MM/YYYY to YYYY-MM-DD
        $startDate = $_POST['start_date'];
        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $startDate, $matches)) {
            $leadsData['roleStartDate'] = $matches[3] . '-' . str_pad($matches[2], 2, '0', STR_PAD_LEFT) . '-' . str_pad($matches[1], 2, '0', STR_PAD_LEFT);
        }
    }
    if (!empty($_POST['contracted_hours'])) $leadsData['contractedHours'] = $_POST['contracted_hours'];
    if (!empty($_POST['contact_preference'])) $leadsData['contactPreferences'] = $_POST['contact_preference'];

    // Update leads table
    if (!empty($leadsData)) {
        $response = simpleUpdate('leads', $leadsData, ['ID' => $learnerID]);
        $dbLog[] = "✓ Updated leads table: " . $response->message;
    }

    $currentStatus = $scdb->get_var("SELECT status FROM leads WHERE ID = '{$learnerID}'");
    if ($currentStatus == 1) {
        $statusUpdate = simpleUpdate('leads', ['status' => 115, 'statusUpdate' => date('Y-m-d G:i:s')], ['ID' => $learnerID]);
        $dbLog[] = "✓ Status updated from 'New Application' to 'Application Form Completed': " . $statusUpdate->message;
    }

    // === ONBOARDING_CONTACT_DETAILS ===
    $contactData = [];
    if (!empty($_POST['title'])) $contactData['titleID'] = $_POST['title'];
    if (!empty($_POST['other_title'])) $contactData['titleOther'] = $_POST['other_title'];
    if (!empty($_POST['first_name'])) $contactData['firstName'] = $_POST['first_name'];
    if (!empty($_POST['middle_name'])) $contactData['middleNames'] = $_POST['middle_name'];
    if (!empty($_POST['last_name'])) $contactData['lastName'] = $_POST['last_name'];
    if (!empty($_POST['date_of_birth'])) {
        $dob = $_POST['date_of_birth'];
        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $dob, $matches)) {
            $contactData['dob'] = $matches[3] . '-' . str_pad($matches[2], 2, '0', STR_PAD_LEFT) . '-' . str_pad($matches[1], 2, '0', STR_PAD_LEFT);
        }
    }
    if (!empty($_POST['email'])) $contactData['email'] = $_POST['email'];
    if (!empty($_POST['legal_sex'])) $contactData['gender'] = ($_POST['legal_sex'] == 'Male') ? 'M' : 'F';
    if (!empty($_POST['phone_number'])) $contactData['mobileTel'] = $_POST['phone_number'];
    if (!empty($_POST['ni_number'])) $contactData['niNumber'] = $_POST['ni_number'];

    // Check if record exists
    global $scdb;
    $existingContact = $scdb->get_row("SELECT * FROM onboarding_contact_details WHERE leadID = '{$scdb->escape($learnerID)}'");

    if ($existingContact && !empty($contactData)) {
        $response = simpleUpdate('onboarding_contact_details', $contactData, ['leadID' => $learnerID]);
        $dbLog[] = "✓ Updated onboarding_contact_details: " . $response->message;
    } elseif (!empty($contactData)) {
        $contactData['leadID'] = $learnerID;
        $response = simpleInsert('onboarding_contact_details', $contactData);
        $dbLog[] = "✓ Inserted onboarding_contact_details: " . $response->message;
    }

    // === ONBOARDING_ADDRESS ===
    $addressData = [];
    if (!empty($_POST['address'])) $addressData['line1'] = $_POST['address'];
    if (!empty($_POST['postal_code'])) $addressData['postcode'] = $_POST['postal_code'];

    $existingAddress = $scdb->get_row("SELECT * FROM onboarding_address WHERE leadID = '{$scdb->escape($learnerID)}'");

    if ($existingAddress && !empty($addressData)) {
        $response = simpleUpdate('onboarding_address', $addressData, ['leadID' => $learnerID]);
        $dbLog[] = "✓ Updated onboarding_address: " . $response->message;
    } elseif (!empty($addressData)) {
        $addressData['leadID'] = $learnerID;
        $response = simpleInsert('onboarding_address', $addressData);
        $dbLog[] = "✓ Inserted onboarding_address: " . $response->message;
    }

    // === ONBOARDING_EMERGENCY_CONTACT ===
    $emergencyData = [];
    if (!empty($_POST['next_of_kin_first_name'])) $emergencyData['firstName'] = $_POST['next_of_kin_first_name'];
    if (!empty($_POST['next_of_kin_last_name'])) $emergencyData['lastName'] = $_POST['next_of_kin_last_name'];
    if (!empty($_POST['relationship'])) $emergencyData['relationship'] = $_POST['relationship'];
    if (!empty($_POST['next_of_kin_contact'])) $emergencyData['tel'] = $_POST['next_of_kin_contact'];

    $existingEmergency = $scdb->get_row("SELECT * FROM onboarding_emergency_contact WHERE leadID = '{$scdb->escape($learnerID)}'");

    if ($existingEmergency && !empty($emergencyData)) {
        $response = simpleUpdate('onboarding_emergency_contact', $emergencyData, ['leadID' => $learnerID]);
        $dbLog[] = "✓ Updated onboarding_emergency_contact: " . $response->message;
    } elseif (!empty($emergencyData)) {
        $emergencyData['leadID'] = $learnerID;
        $response = simpleInsert('onboarding_emergency_contact', $emergencyData);
        $dbLog[] = "✓ Inserted onboarding_emergency_contact: " . $response->message;
    }

    // === ONBOARDING_PRIOR_ATTAINMENTS ===
    $priorData = [];
    if (!empty($_POST['highest_education'])) $priorData['maxLevel'] = $_POST['highest_education'];

    // Handle qualification passes - set to 1 if Level 2+
    if (!empty($_POST['ict_qualification'])) {
        $priorData['itPass'] = ($_POST['ict_qualification'] == 'Level 2+') ? 1 : 0;
    }
    if (!empty($_POST['maths_qualification'])) {
        $priorData['mathsPass'] = ($_POST['maths_qualification'] == 'Level 2+') ? 1 : 0;
    }
    if (!empty($_POST['english_qualification'])) {
        $priorData['englishPass'] = ($_POST['english_qualification'] == 'Level 2+') ? 1 : 0;
    }
    if (!empty($_POST['learning_programme'])) {
        $priorData['otherTraining'] = ($_POST['learning_programme'] == 'Yes') ? 1 : 0;
    }

    $existingPrior = $scdb->get_row("SELECT * FROM onboarding_prior_attainments WHERE leadID = '{$scdb->escape($learnerID)}'");

    if ($existingPrior && !empty($priorData)) {
        $response = simpleUpdate('onboarding_prior_attainments', $priorData, ['leadID' => $learnerID]);
        $dbLog[] = "✓ Updated onboarding_prior_attainments: " . $response->message;
    } elseif (!empty($priorData)) {
        $priorData['leadID'] = $learnerID;
        $response = simpleInsert('onboarding_prior_attainments', $priorData);
        $dbLog[] = "✓ Inserted onboarding_prior_attainments: " . $response->message;
    }

    // === ONBOARDING_LLDD_HEALTH ===
    $llddData = [];
    if (!empty($_POST['ehcp'])) $llddData['ehcp'] = $_POST['ehcp'];
    if (!empty($_POST['health_condition'])) $llddData['lldd'] = $_POST['health_condition'];
    if (!empty($_POST['support_needed'])) $llddData['support'] = $_POST['support_needed'];

    $existingLldd = $scdb->get_row("SELECT * FROM onboarding_lldd_health WHERE leadID = '{$scdb->escape($learnerID)}'");

    if ($existingLldd && !empty($llddData)) {
        $response = simpleUpdate('onboarding_lldd_health', $llddData, ['leadID' => $learnerID]);
        $dbLog[] = "✓ Updated onboarding_lldd_health: " . $response->message;
    } elseif (!empty($llddData)) {
        $llddData['leadID'] = $learnerID;
        $response = simpleInsert('onboarding_lldd_health', $llddData);
        $dbLog[] = "✓ Inserted onboarding_lldd_health: " . $response->message;
    }

    // === ONBOARDING_CRIMINAL_CONVICTIONS ===
    if (!empty($_POST['convictions'])) {
        $convictionData = [
            'hasConvictions' => ($_POST['convictions'] == 'Yes') ? 1 : 0
        ];

        $existingConviction = $scdb->get_row("SELECT * FROM onboarding_criminal_convictions WHERE leadID = '{$scdb->escape($learnerID)}'");

        if ($existingConviction) {
            $response = simpleUpdate('onboarding_criminal_convictions', $convictionData, ['leadID' => $learnerID]);
            $dbLog[] = "✓ Updated onboarding_criminal_convictions: " . $response->message;
        } else {
            $convictionData['leadID'] = $learnerID;
            $response = simpleInsert('onboarding_criminal_convictions', $convictionData);
            $dbLog[] = "✓ Inserted onboarding_criminal_convictions: " . $response->message;
        }
    }

    // === ONBOARDING_RESIDENCE_ELIGIBILITY ===
    $residenceData = [];
    if (!empty($_POST['residency_status'])) $residenceData['residencyStatus'] = $_POST['residency_status'];
    // if (!empty($_POST['household_status'])) $residenceData['householdStatus'] = $_POST['household_status'];

    $existingResidence = $scdb->get_row("SELECT * FROM onboarding_residence_eligibility WHERE leadID = '{$scdb->escape($learnerID)}'");

    if ($existingResidence && !empty($residenceData)) {
        $response = simpleUpdate('onboarding_residence_eligibility', $residenceData, ['leadID' => $learnerID]);
        $dbLog[] = "✓ Updated onboarding_residence_eligibility: " . $response->message;
    } elseif (!empty($residenceData)) {
        $residenceData['leadID'] = $learnerID;
        $response = simpleInsert('onboarding_residence_eligibility', $residenceData);
        $dbLog[] = "✓ Inserted onboarding_residence_eligibility: " . $response->message;
    }

    // === ONBOARDING_EQUAL_OPPORTUNITIES ===
    if (!empty($_POST['ethnicity'])) {
        $equalOpData = [
            'ethnicity' => $_POST['ethnicity']
        ];

        $existingEqualOp = $scdb->get_row("SELECT * FROM onboarding_equal_opportunities WHERE leadID = '{$scdb->escape($learnerID)}'");

        if ($existingEqualOp) {
            $response = simpleUpdate('onboarding_equal_opportunities', $equalOpData, ['leadID' => $learnerID]);
            $dbLog[] = "✓ Updated onboarding_equal_opportunities: " . $response->message;
        } else {
            $equalOpData['leadID'] = $learnerID;
            $response = simpleInsert('onboarding_equal_opportunities', $equalOpData);
            $dbLog[] = "✓ Inserted onboarding_equal_opportunities: " . $response->message;
        }
    }

    // === ONBOARDING_PERSONAL_GOALS ===
    if (!empty($_POST['why_apprenticeship'])) {
        $goalsData = [
            'personalGoals' => $_POST['why_apprenticeship']
        ];

        $existingGoals = $scdb->get_row("SELECT * FROM onboarding_personal_goals WHERE leadID = '{$scdb->escape($learnerID)}'");

        if ($existingGoals) {
            $response = simpleUpdate('onboarding_personal_goals', $goalsData, ['leadID' => $learnerID]);
            $dbLog[] = "✓ Updated onboarding_personal_goals: " . $response->message;
        } else {
            $goalsData['leadID'] = $learnerID;
            $response = simpleInsert('onboarding_personal_goals', $goalsData);
            $dbLog[] = "✓ Inserted onboarding_personal_goals: " . $response->message;
        }
    }

    // === ONBOARDING_HEALTH_PROBLEMS (Special handling for multiple entries) ===
    if (!empty($_POST['health_problems']) && is_array($_POST['health_problems'])) {
        // First, delete existing health problems for this learner
        $scdb->query("DELETE FROM onboarding_health_problems WHERE leadID = '{$scdb->escape($learnerID)}'");
        $dbLog[] = "✓ Cleared existing health problems for learner " . $learnerID;

        // Insert new health problems
        foreach ($_POST['health_problems'] as $healthProblemID) {
            $healthData = [
                'leadID' => $learnerID,
                'healthProblemID' => $healthProblemID,
                'isPrimary' => 0 // Default to 0, will be updated below if this is the most impactful
            ];

            $response = simpleInsert('onboarding_health_problems', $healthData);
            $dbLog[] = "✓ Inserted health problem " . $healthProblemID . ": " . $response->message;
        }

        // Handle "most impact" selection
        if (!empty($_POST['health_most_impact'])) {
            $mostImpactID = $_POST['health_most_impact'];
            $response = simpleUpdate(
                'onboarding_health_problems',
                ['isPrimary' => 1],
                ['leadID' => $learnerID, 'healthProblemID' => $mostImpactID]
            );
            $dbLog[] = "✓ Set health problem " . $mostImpactID . " as primary: " . $response->message;
        }
    }

    // === FILE UPLOAD HANDLING ===
    $uploadedFileName = '';
    if (isset($_FILES['identification_document']) && $_FILES['identification_document']['size'] > 0) {
        try {
            $uploadedFileName = uploadFile($_FILES["identification_document"], "/learner_docs/");
            $dbLog[] = "✓ File uploaded successfully: " . $uploadedFileName;

            // Insert file reference into learner_docs table
            $learnerDocData = [
                'leadID' => $learnerID,
                'displayName' => $_POST['identification_form'] ?? 'Identification Document',
                'docname' => $uploadedFileName,
                'fileType' => 5
            ];

            $response = simpleInsert('learner_docs', $learnerDocData);
            $dbLog[] = "✓ Inserted learner_docs record: " . $response->message;
        } catch (Exception $e) {
            $dbLog[] = "✗ File upload failed: " . $e->getMessage();
        }
    }

    // === CREATE SUCCESS LOG FILE ===
    $dbLog[] = "";
    $dbLog[] = "=== FORM DATA SUMMARY ===";
    foreach ($_POST as $key => $value) {
        if (!in_array($key, ['apprenticeshipForm', 'learner_id', 'secure_link'])) {
            if (is_array($value)) {
                $dbLog[] = $key . ": " . implode(', ', $value);
            } else {
                $dbLog[] = $key . ": " . $value;
            }
        }
    }

    if ($uploadedFileName) {
        $dbLog[] = "uploaded_file: " . $uploadedFileName;
    }

    $dbLog[] = "";
    $dbLog[] = "=== END OF DATABASE OPERATIONS ===";

    // Write database log file
    $timestamp = date('Y-m-d_H-i-s');
    $learnerIdSafe = preg_replace('/[^a-zA-Z0-9]/', '', $learnerID);
    $dbLogFileName = "form-logs-db-save-{$timestamp}-{$learnerIdSafe}.txt";
    
    // var_dump($dbLogFileName, $dbLog);

    // if (file_put_contents($dbLogFileName, implode("\n", $dbLog)) === false) {
    //     throw new Exception('Failed to write database log file');
    // }

    // === SEND WELCOME EMAIL ===
    include "../send-email.php";

    try {
        $emailResult = apprenticeFinishFormEmail($learnerID);
        if ($emailResult) {
            $dbLog[] = "✓ Welcome email sent successfully to learner " . $learnerID;
        } else {
            $dbLog[] = "✗ Welcome email failed to send to learner " . $learnerID;
        }
    } catch (Exception $emailError) {
        $dbLog[] = "✗ Welcome email error: " . $emailError->getMessage();
        // Don't throw the error - we don't want email failure to prevent form submission success
        error_log("Welcome email sending failed: " . $emailError->getMessage());
    }

    // Update the log file with email status
    file_put_contents($dbLogFileName, implode("\n", $dbLog));

    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Application submitted and saved successfully',
        'redirect' => 'thank-you.php?id=' . urlencode($secureLink),
        'log_file' => $dbLogFileName,
        'operations_count' => count(array_filter($dbLog, function ($line) {
            return strpos($line, '✓') === 0;
        }))
    ]);
} catch (Exception $e) {
    // Log the error
    error_log("Apprenticeship form submission error: " . $e->getMessage());

    // Return error response
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while processing your application: ' . $e->getMessage()
    ]);
}
