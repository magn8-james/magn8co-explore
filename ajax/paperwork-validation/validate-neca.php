<?php

/**
 * Enhanced ESFA Paperwork Validation Script
 * 
 * This script checks for missing data before generating ESFA paperwork
 * Place this file in /ajax/paperwork-validation/validate-esfa.php
 */

// Include your database connection
include_once $_SERVER['DOCUMENT_ROOT'] . '/load.php';

// Optional debug logging - comment out in production
function debug_log($message)
{
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/debug_validation.log';
    if (is_array($message) || is_object($message)) {
        $message = print_r($message, true);
    }
    file_put_contents($logFile, date('[Y-m-d H:i:s] ') . $message . "\n", FILE_APPEND);
}

debug_log("Validation script started");
debug_log("GET parameters: " . print_r($_GET, true));

//improved function to check if a value is empty or null
function isEmpty($value, $zeroIsEmpty = true)
{
    // Handle null case first
    if ($value === null) {
        return true;
    }

    // Convert to string to handle numeric values properly
    $stringValue = (string)$value;

    // Check if string is empty or just whitespace
    if (trim($stringValue) === '') {
        return true;
    }

    // If we should treat 0 as empty (for fields where zero doesn't make sense)
    // Only check this if explicitly requested via parameter
    if ($zeroIsEmpty && ($value === 0 || $value === '0')) {
        return true;
    }

    return false;
}

// Get the lead ID and course ID from the request
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$learnerCourseID = isset($_GET['learnerCourseId']) ? intval($_GET['learnerCourseId']) : 0;

// Initialize the response array
$response = [
    'success' => true,
    'missingFields' => [],
    'message' => ''
];

debug_log("Lead ID: $id, Course ID: $learnerCourseID");

// Check if we have the required IDs
if ($id == 0 || $learnerCourseID == 0) {
    $response['success'] = false;
    $response['message'] = 'Missing learner ID or course ID';
    echo json_encode($response);
    exit;
}

// Fetch all the required data with error handling
try {
    // Main data queries
    $lead = $scdb->get_row("SELECT * FROM leads WHERE ID = '" . $id . "'");
    //contact details
    $cont = $scdb->get_row("SELECT * FROM onboarding_contact_details WHERE leadID = '" . $id . "';");
    //address
    $add = $scdb->get_row("SELECT * FROM onboarding_address WHERE leadID = '" . $id . "';");
    //emergency contact
    $ec = $scdb->get_row("SELECT * FROM onboarding_emergency_contact WHERE leadID = '" . $id . "';");
    //residence eligibility
    $res = $scdb->get_row("SELECT * FROM onboarding_residence_eligibility WHERE leadID = '" . $id . "';");
    //Identification
    $ide = $scdb->get_row("SELECT * FROM onboarding_identification WHERE leadID = '" . $id . "';");
    //equal opportunities
    $eth = $scdb->get_row("SELECT * FROM onboarding_equal_opportunities WHERE leadID = '" . $id . "';");
    //employment details
    $emp = $scdb->get_row("SELECT * FROM onboarding_employment WHERE leadID = '" . $id . "';");
    $unemp = $scdb->get_row("SELECT * FROM onboarding_unemployed WHERE leadID = '" . $id . "';");
    $employed = $scdb->get_row("SELECT * FROM onboarding_employed WHERE leadID = '" . $id . "'");
    //LLDD Health Concerns
    $lldd = $scdb->get_row("SELECT * FROM onboarding_lldd_health WHERE leadID = '" . $id . "';");
    $problems = $scdb->get_results("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $id . "';");
    //criminal convictions
    $crim = $scdb->get_row("SELECT * FROM onboarding_criminal_convictions WHERE leadID = '" . $id . "';");
    //prior attainments
    $pa = $scdb->get_row("SELECT * FROM onboarding_prior_attainments WHERE leadID = '" . $id . "';");

    //self declaration part here - futures

    //declaration
    $dec = $scdb->get_row("SELECT * FROM onboarding_declaration WHERE leadID = '" . $id . "';");

    $progJust = $scdb->get_row("SELECT * FROM learner_programme_justification WHERE leadID = '" . $id . "';");
    $about = $scdb->get_row("SELECT * FROM learner_about WHERE leadID = '" . $id . "';");
    $learnerCourse = $scdb->get_row("SELECT courseID, cohortID FROM learner_courses WHERE ID = '" . $learnerCourseID . "';");
    $extraQuestions = $scdb->get_row("SELECT * FROM paperwork_extra_questions WHERE leadID = '" . $id . "'");
    $ias = $scdb->get_results("SELECT * FROM learner_initial_assessments WHERE leadID = '" . $id . "';");
    $learnings = $scdb->get_results("SELECT * FROM learner_prior_learning WHERE leadID = '" . $id . "';");

    // Get title, course and related data
    $title = isset($cont->titleID) ? $scdb->get_var("SELECT title FROM titles WHERE ID = '" . $cont->titleID . "';") : null;
    $courseDetails = $learnerCourse ? $scdb->get_row("SELECT * FROM courses WHERE ID = '" . $learnerCourse->courseID . "';") : null;
    $cohortDetails = ($learnerCourse && $learnerCourse->cohortID) ? $scdb->get_row("SELECT * FROM course_cohorts WHERE ID = '" . $learnerCourse->cohortID . "';") : null;
    $staff = ($lead && $lead->courseCO) ? $scdb->get_row("SELECT * FROM admin_users WHERE userID = '" . $lead->courseCO . "';") : null;
    $coordinator = $staff ? $staff->firstName . " " . $staff->lastName : null;

    // Parse assessments
    $english = "";
    $maths = "";
    $ict = "";
    $englishDate = "";
    $mathsDate = "";
    $ictDate = "";

    if ($ias) {
        foreach ($ias as $ia) {
            if ($ia->subject == "english") {
                $english = $ia->result;
                $englishDate = !empty($ia->date) ? date("jS F Y", strtotime($ia->date)) : "";
            }
            if ($ia->subject == "maths") {
                $maths = $ia->result;
                $mathsDate = !empty($ia->date) ? date("jS F Y", strtotime($ia->date)) : "";
            }
            if ($ia->subject == "ict") {
                $ict = $ia->result;
                $ictDate = !empty($ia->date) ? date("jS F Y", strtotime($ia->date)) : "";
            }
        }
    }
} catch (Exception $e) {
    debug_log("Database error: " . $e->getMessage());
    $response['success'] = false;
    $response['message'] = 'Error fetching data from database: ' . $e->getMessage();
    echo json_encode($response);
    exit;
}


//this kind of validations is organised as 3 key value pairs in an array
//1.'field'=> 'field name in database',
//2. 'label' => 'Label for field for modal',
//3. 'value' => $scdb->columnName,



$fieldGroups = [
    'Personal Information' => [
        'fields' => [
            ['field' => 'title', 'label' => 'Title', 'value' => $title],
            ['field' => 'uln', 'label' => 'ULN', 'value' => $cont ? $cont->ulNumber : null],
            ['field' => 'first_name', 'label' => 'First Name', 'value' => $cont ? $cont->firstName : null],
            ['field' => 'last_name', 'label' => 'Last Name', 'value' => $cont ? $cont->lastName : null],
            ['field' => 'preferred_name', 'label' => 'Preferred Name', 'value' => $cont ? $cont->preferredName : null],
            ['field' => 'previous_name', 'label' => 'Previous Name', 'value' => $cont ? $cont->previousName : null],
            ['field' => 'dob', 'label' => 'Date of Birth', 'value' => $cont ? $cont->dob : null],
            ['field' => 'ni_number', 'label' => 'NI Number', 'value' => $cont ? $cont->niNumber : null],
            ['field' => 'email_address', 'label' => 'Email Address', 'value' => $cont ? $cont->email : null],
            ['field' => 'tel', 'label' => 'Telephone', 'value' => $cont ? $cont->mobileTel : null],
            ['field' => 'gender', 'label' => 'Gender', 'value' => $cont ? $cont->gender : null],
        ]
    ],
    'Address Information' => [
        'fields' => [
            ['field' => 'address', 'label' => 'Address', 'value' => $add ? trim(
                ($add->line1 ? $add->line1 : '') . ' ' .
                    ($add->line2 ? $add->line2 : '') . ' ' .
                    ($add->line3 ? $add->line3 : '')
            ) : null],
            ['field' => 'postcode', 'label' => 'Postcode', 'value' => $add ? $add->postcode : null],
            ['field' => 'month', 'label' => 'Month - Lived at address', 'value' => $add ? $add->month : null, 'zeroIsEmpty' => false],
            ['field' => 'year', 'label' => 'Year - Lived at address', 'value' => $add ? $add->year : null, 'zeroIsEmpty' => false],
        ]
    ],
    'Emergency Contact' => [
        'fields' => [
            ['field' => 'ec_name', 'label' => 'Name', 'value' => $ec ? $ec->firstName . ' ' . $ec->lastName : null],
            ['field' => 'ec_relation', 'label' => 'Relationship', 'value' => $ec && $ec->relationship ? $scdb->get_var("SELECT status FROM relationship_statuses WHERE ID = '" . $ec->relationship . "';") : null],
            ['field' => 'ed_number', 'label' => 'Contact Number', 'value' => $ec ? $ec->tel : null]
        ]
    ],
    'Residency & Immigration' => [
        'fields' => [
            ['field' => 'uk_national', 'label' => 'Currently Living in England', 'value' => $res ? $res->ukNational : null, 'zeroIsEmpty' => false],
            ['field' => 'nationality', 'label' => 'Nationality', 'value' => $res ? $res->nationality : null],
            ['field' => 'uk_eu_eea', 'label' => 'UK/EU/EEA Residency Length', 'value' => $res ? $res->residentLength : null],
            ['field' => 'armed_forces', 'label' => 'Armed Forces Service', 'value' => $res ? $res->served : null, 'zeroIsEmpty' => false],
            ['field' => 'last_country', 'label' => 'Last Country of Residence', 'value' => $res ? $res->lastResidence : null],
            ['field' => 'work_permit', 'label' => 'Work Permit Required', 'value' => $res ? $res->workPermit : null, 'zeroIsEmpty' => false],
            ['field' => 'residency', 'label' => 'Residency Status', 'value' => $res ? $res->ukStatus : null],
            ['field' => 'uk_settled', 'label' => 'UK Settlement Before 31/12/2020', 'value' => $res ? $res->ukSettle : null, 'zeroIsEmpty' => false],
            ['field' => 'pre_settled', 'label' => 'Pre-Settled Status', 'value' => $res ? $res->preSettledStatus : null, 'zeroIsEmpty' => false],
            ['field' => 'settled', 'label' => 'Settled Status', 'value' => $res ? $res->settledStatus : null, 'zeroIsEmpty' => false],
            ['field' => 'details_confirmed', 'label' => 'Details Confirmed on Gov Website', 'value' => $res ? $res->detailsConfirmed : null, 'zeroIsEmpty' => false],
            ['field' => 'immigration_evidence', 'label' => 'Immigration Evidence Seen', 'value' => $res ? $res->immigrationEvidence : null, 'zeroIsEmpty' => false],
            ['field' => 'residence_criteria', 'label' => 'Meets Residency Criteria', 'value' => $res ? $res->residenceCriteria : null, 'zeroIsEmpty' => false]
        ]
    ],
    'Identification' => [
        'fields' => [
            ['field' => 'identification', 'label' => 'ID Document Provided', 'value' => $ide ? $ide->typeProvided : null],
            ['field' => 'right_work_seen', 'label' => 'Right to Work Verified', 'value' => $ide ? $ide->idEvidence : null, 'zeroIsEmpty' => false]
        ]
    ],
    'Equal Opportunities' => [
        'fields' => [
            ['field' => 'ethnicity', 'label' => 'Ethnicity', 'value' => $eth ? $eth->ethnicity : null]
        ]
    ],
    'Employment Status' => [
        'fields' => [
            ['field' => 'employment_code', 'label' => 'Employment Status', 'value' => $emp ? $emp->employmentCode : null],
            ['field' => 'benefits', 'label' => 'Benefits Status', 'value' => $emp ? $emp->benefits : null, 'zeroIsEmpty' => false]
        ]
    ],
    'Employed Details' => [
        'fields' => [
            ['field' => 'employed_hours', 'label' => 'Hours Worked', 'value' => ($emp && $emp->employmentCode == 10) ? ($employed ? $employed->hoursWorked : null) : 'N/A'],
            ['field' => 'employed_length', 'label' => 'Length of Employment', 'value' => ($emp && $emp->employmentCode == 10) ? ($employed ? $employed->employmentLength : null) : 'N/A'],
            ['field' => 'self_employed', 'label' => 'Self Employment Status', 'value' => ($emp && $emp->employmentCode == 10) ? ($employed ? $employed->selfEmployed : null) : 'N/A', 'zeroIsEmpty' => false]
        ]
    ],
    'Unemployed Details' => [
        'fields' => [
            ['field' => 'unemployed_length', 'label' => 'Length of Unemployment', 'value' => ($emp && ($emp->employmentCode == 11 || $emp->employmentCode == 12)) ? ($unemp ? $unemp->unemploymentLength : null) : 'N/A'],
            ['field' => 'benefit_type', 'label' => 'Benefit Type', 'value' => ($emp && $emp->benefits != 0) ? ($unemp ? $unemp->benefitsType : null) : 'N/A'],
            ['field' => 'unemployed_support', 'label' => 'Support Needed', 'value' => ($emp && ($emp->employmentCode == 11 || $emp->employmentCode == 12)) ? ($unemp ? $unemp->support : null) : 'N/A']
        ]
    ],
    'Health & LLDD Information' => [
        'fields' => [
            ['field' => 'consider_health', 'label' => 'Health Consideration Declaration', 'value' => $lldd ? $lldd->lldd : null, 'zeroIsEmpty' => false],
            ['field' => 'health_support', 'label' => 'Health Support Information', 'value' => $lldd ? $lldd->support : null],
            ['field' => 'medication', 'label' => 'Medication Declaration', 'value' => $lldd ? $lldd->medication : null, 'zeroIsEmpty' => false],
            ['field' => 'allergies', 'label' => 'Allergies Declaration', 'value' => $lldd ? $lldd->allergies : null, 'zeroIsEmpty' => false]
        ]
    ],
    'Criminal Convictions' => [
        'fields' => [
            ['field' => 'criminal_yes_no', 'label' => 'Has Criminal Convictions', 'value' => $crim ? $crim->hasConvictions : null, 'zeroIsEmpty' => false],
            ['field' => 'criminal_details', 'label' => 'Criminal Details', 'value' => $crim ? $crim->details : null],
            ['field' => 'supervision_status', 'label' => 'Supervision Status', 'value' => $crim ? ($crim->supervision != "" && $crim->supervision != null ? "Yes" : "No") : null]
        ]
    ],
    'Prior Attainment' => [
        'fields' => [
            ['field' => 'prior_attainment', 'label' => 'Prior Attainment Level', 'value' => $pa ? $pa->maxLevel : null],
            ['field' => 'prior_attainment_name', 'label' => 'Highest Qualification', 'value' => $pa ? $pa->maxLevelName : null],
            ['field' => 'gcse_english', 'label' => 'GCSE English', 'value' => $pa ? $pa->englishPass : null, 'zeroIsEmpty' => false],
            ['field' => 'gcse_maths', 'label' => 'GCSE Maths', 'value' => $pa ? $pa->mathsPass : null, 'zeroIsEmpty' => false]
        ]
    ],
    'Initial Assessment' => [
        'fields' => [
            ['field' => 'ia_english', 'label' => 'English Assessment', 'value' => $english],
            ['field' => 'ia_english_date', 'label' => 'English Assessment Date', 'value' => $englishDate],
            ['field' => 'ia_maths', 'label' => 'Maths Assessment', 'value' => $maths],
            ['field' => 'ia_maths_date', 'label' => 'Maths Assessment Date', 'value' => $mathsDate],
            ['field' => 'ia_ict', 'label' => 'ICT Assessment', 'value' => $ict],
            ['field' => 'ia_ict_date', 'label' => 'ICT Assessment Date', 'value' => $ictDate]
        ]
    ],
    'Declarations' => [
        'fields' => [
            ['field' => 'contact_preferences', 'label' => 'Contact Preferences', 'value' => ($dec && ($dec->phone || $dec->text || $dec->email || $dec->post)) ? 'Set' : null],
            ['field' => 'learning_plan', 'label' => 'Learning Plan Confirmations', 'value' => ($dec && ($dec->learningPlan1 || $dec->learningPlan2 || $dec->learningPlan3 || $dec->learningPlan4)) ? 'Set' : null],
            ['field' => 'plr_confirm', 'label' => 'PLR Confirmation', 'value' => $dec ? $dec->confirmPLR : null, 'zeroIsEmpty' => false],
            ['field' => 'plr_share', 'label' => 'PLR Sharing', 'value' => $dec ? $dec->sharePLR : null, 'zeroIsEmpty' => false]
        ]
    ],
    'Course Information' => [
        'fields' => [
            ['field' => 'programme_title', 'label' => 'Programme Title', 'value' => $courseDetails ? $courseDetails->courseName : null],
            ['field' => 'programme_start_date', 'label' => 'Start Date', 'value' => null], // Will be filled below if course exists
            ['field' => 'programme_end_date', 'label' => 'End Date', 'value' => null],  // Will be filled below if course exists
            ['field' => 'programme_weeks', 'label' => 'Programme Weeks', 'value' => null], // Will be filled below
            ['field' => 'lpq_glh_total', 'label' => 'Total GLH', 'value' => null] // Will be filled below
        ]
    ],
    'Programme Justification' => [
        'fields' => [
            ['field' => 'justification', 'label' => 'Programme Justification', 'value' => $progJust ? $progJust->summary : null],
            ['field' => 'support_requirements', 'label' => 'Support Requirements', 'value' => $progJust ? $progJust->support : null]
        ]
    ],
    'About Learner' => [
        'fields' => [
            ['field' => 'learner_info_gain', 'label' => 'Hope to Gain', 'value' => $about ? $about->hopeToGain : null],
            ['field' => 'learner_info_aspirations', 'label' => 'Career Aspirations', 'value' => $about ? $about->careerAspirations : null],
            ['field' => 'learner_info_history', 'label' => 'Employment History', 'value' => $about ? $about->empHistory : null],
            ['field' => 'learner_info_prev_employment', 'label' => 'Previous Employment Skills', 'value' => $about ? $about->skills : null],
            ['field' => 'learner_info_development', 'label' => 'Areas for Development', 'value' => $about ? $about->areasForDevelopment : null],
            ['field' => 'learner_info_enrolled_status', 'label' => 'Currently Enrolled', 'value' => $about ? ($about->currentlyEnrolled == 1 ? 'Yes' : 'No') : null],
            ['field' => 'learner_info_enrolled_info', 'label' => 'Enrollment Details', 'value' => $about ? $about->currentlyEnrolledDetails : null]
        ]
    ],
    'ESFA Extra Questions' => [
        'fields' => [
            ['field' => 'esfa_funding_indicator', 'label' => 'ESFA Funding Indicator', 'value' => $extraQuestions ? $extraQuestions->esfaFundingIndicator : null],
            ['field' => 'uc_confirmation', 'label' => 'Universal Credit Confirmation', 'value' => $extraQuestions ? $extraQuestions->esfaUcConfirmation : null],
            ['field' => 'other_benefit_confirmation', 'label' => 'Other Benefit Confirmation', 'value' => $extraQuestions ? $extraQuestions->esfaOtherBenefitConfirmation : null],
            ['field' => 'earnings_declaration', 'label' => 'Earnings Declaration', 'value' => $extraQuestions ? $extraQuestions->esfaEarnings : null],
            ['field' => 'earnings_evidence', 'label' => 'Earnings Evidence Type', 'value' => $extraQuestions ? $extraQuestions->esfaEvidenceType : null],
            ['field' => 'benefit_type', 'label' => 'Benefit Type', 'value' => $extraQuestions ? $extraQuestions->esfaBenefitType : null]
        ]
    ]
];


// Check for course dates and cohort aims
if ($learnerCourse && $learnerCourse->cohortID) {
    try {
        $cohortAims = $scdb->get_results("
            SELECT ca.* 
            FROM cohort_aims ca 
            WHERE ca.cohortID = '" . $learnerCourse->cohortID . "' 
            ORDER BY STR_TO_DATE(ca.start_date, '%Y-%m-%d') ASC
        ");

        if ($cohortAims) {
            $earliestStartDate = null;
            $latestEndDate = null;
            $glhTotal = 0;

            foreach ($cohortAims as $cohortAim) {
                $startTimestamp = strtotime($cohortAim->start_date);
                $endTimestamp = strtotime($cohortAim->end_date);
                $glhTotal += $cohortAim->plh;

                if ($earliestStartDate === null || $startTimestamp < strtotime($earliestStartDate)) {
                    $earliestStartDate = $cohortAim->start_date;
                }

                if ($latestEndDate === null || $endTimestamp > strtotime($latestEndDate)) {
                    $latestEndDate = $cohortAim->end_date;
                }
            }

            // Calculate weeks
            $weeksOnProgramme = $earliestStartDate && $latestEndDate ?
                ceil((strtotime($latestEndDate) - strtotime($earliestStartDate)) / (60 * 60 * 24 * 7)) : null;

            // Update the values in the fieldGroups array
            foreach ($fieldGroups['Course Information']['fields'] as &$field) {
                if ($field['field'] === 'programme_start_date') {
                    $field['value'] = $earliestStartDate ? date('d/m/Y', strtotime($earliestStartDate)) : null;
                } else if ($field['field'] === 'programme_end_date') {
                    $field['value'] = $latestEndDate ? date('d/m/Y', strtotime($latestEndDate)) : null;
                } else if ($field['field'] === 'programme_weeks') {
                    $field['value'] = $weeksOnProgramme;
                } else if ($field['field'] === 'lpq_glh_total') {
                    $field['value'] = $glhTotal;
                }
            }

            // Check if there are any cohort aims
            if (count($cohortAims) == 0) {
                if (!isset($response['missingFields']['Critical Issues'])) {
                    $response['missingFields']['Critical Issues'] = [];
                }
                $response['missingFields']['Critical Issues'][] = 'No course aims found for the selected cohort';
                $response['success'] = false;
            }
        } else {
            if (!isset($response['missingFields']['Critical Issues'])) {
                $response['missingFields']['Critical Issues'] = [];
            }
            $response['missingFields']['Critical Issues'][] = 'No cohort aims found';
            $response['success'] = false;
        }
    } catch (Exception $e) {
        debug_log("Error getting course aims: " . $e->getMessage());
        if (!isset($response['missingFields']['Critical Issues'])) {
            $response['missingFields']['Critical Issues'] = [];
        }
        $response['missingFields']['Critical Issues'][] = 'Error retrieving course aims: ' . $e->getMessage();
        $response['success'] = false;
    }
}

// Standard field validation for groups without custom validation
foreach ($fieldGroups as $groupName => &$group) {
    // Skip sections with custom validation
    if (
        $groupName === 'Residency & Immigration' ||
        $groupName === 'Employment Status' ||
        $groupName === 'Employed Details' ||
        $groupName === 'Unemployed Details' ||
        $groupName === 'Address Information' ||
        $groupName === 'Equal Opportunities' ||
        $groupName === 'Identification'
    ) {
        continue;
    }

    $missingInGroup = [];

    foreach ($group['fields'] as $field) {
        // Check if we should treat zero as empty for this field
        $zeroIsEmpty = isset($field['zeroIsEmpty']) ? $field['zeroIsEmpty'] : true;

        if (isEmpty($field['value'], $zeroIsEmpty)) {
            $missingInGroup[] = $field['label'];
        }
    }

    if (!empty($missingInGroup)) {
        $response['missingFields'][$groupName] = $missingInGroup;
        $response['success'] = false;
    }
}

// Special validation for health consideration
if (!$lldd || $lldd->lldd === null) {
    if (!isset($response['missingFields']['Health & LLDD Information'])) {
        $response['missingFields']['Health & LLDD Information'] = [];
    }
    $response['missingFields']['Health & LLDD Information'][] = 'Health Consideration Declaration needs completing (Yes or No)';
    $response['success'] = false;
}

// Check for missing medication and allergy declarations
if ($lldd && $lldd->lldd == 1) {
    if ($lldd->medication === null) {
        if (!isset($response['missingFields']['Health & LLDD Information'])) {
            $response['missingFields']['Health & LLDD Information'] = [];
        }
        $response['missingFields']['Health & LLDD Information'][] = 'Medication Declaration needs completing';
        $response['success'] = false;
    }

    if ($lldd->allergies === null) {
        if (!isset($response['missingFields']['Health & LLDD Information'])) {
            $response['missingFields']['Health & LLDD Information'] = [];
        }
        $response['missingFields']['Health & LLDD Information'][] = 'Allergies Declaration needs completing';
        $response['success'] = false;
    }
}

// Check for required ESFA extra questions based on context
if ($extraQuestions) {
    $missingExtraQuestions = [];

    // Always check for ESFA funding indicator
    if (isEmpty($extraQuestions->esfaFundingIndicator)) {
        $missingExtraQuestions[] = 'ESFA Funding Indicator is required';
    }

    // If claiming benefits, check for appropriate confirmations
    if ($emp && $emp->benefits != 0) {
        if (isEmpty($extraQuestions->esfaUcConfirmation) && isEmpty($extraQuestions->esfaOtherBenefitConfirmation)) {
            $missingExtraQuestions[] = 'Either Universal Credit or Other Benefit confirmation is required for benefit claimants';
        }

        // If other benefit confirmation is set to yes, check for benefit type
        if ($extraQuestions->esfaOtherBenefitConfirmation === "yes" && isEmpty($extraQuestions->esfaBenefitType)) {
            $missingExtraQuestions[] = 'Benefit Type is required when Other Benefit is confirmed';
        }
    }

    // If employed, check for earnings declaration
    if ($employed && !isEmpty($employed->hoursWorked, false)) {
        if (isEmpty($extraQuestions->esfaEarnings)) {
            $missingExtraQuestions[] = 'Earnings Declaration is required for employed learners';
        }

        // If earnings declaration is yes, check for evidence type
        if ($extraQuestions->esfaEarnings === "yes" && isEmpty($extraQuestions->esfaEvidenceType)) {
            $missingExtraQuestions[] = 'Earnings Evidence Type is required when earnings are declared';
        }
    }

    // Add any missing ESFA extra questions to the response
    if (!empty($missingExtraQuestions)) {
        if (!isset($response['missingFields']['ESFA Extra Questions'])) {
            $response['missingFields']['ESFA Extra Questions'] = [];
        }
        foreach ($missingExtraQuestions as $missing) {
            $response['missingFields']['ESFA Extra Questions'][] = $missing;
        }
        $response['success'] = false;
    }
} else {
    // The entire ESFA extra questions record is missing
    if (!isset($response['missingFields']['Critical Issues'])) {
        $response['missingFields']['Critical Issues'] = [];
    }
    $response['missingFields']['Critical Issues'][] = 'ESFA Extra Questions record is missing';
    $response['success'] = false;
}

// Employment/Unemployment specific validation
if (!$emp) {
    if (!isset($response['missingFields']['Critical Issues'])) {
        $response['missingFields']['Critical Issues'] = [];
    }
    $response['missingFields']['Critical Issues'][] = 'Employment information is missing';
    $response['success'] = false;

    // Also add a more specific message to the Employment Status section
    if (!isset($response['missingFields']['Employment Status'])) {
        $response['missingFields']['Employment Status'] = [];
    }
    $response['missingFields']['Employment Status'][] = 'Employment record not found - please complete the employment section';
} else {
    // Only perform these checks if the employment record exists
    // Check if employment code is set - basic employment status validation
    if (isEmpty($emp->employmentCode)) {
        if (!isset($response['missingFields']['Employment Status'])) {
            $response['missingFields']['Employment Status'] = [];
        }
        $response['missingFields']['Employment Status'][] = 'Employment status not selected';
        $response['success'] = false;
    }

    // Benefits status validation - zero is a valid value here
    if (isEmpty($emp->benefits, false) && $emp->benefits !== 0) {
        if (!isset($response['missingFields']['Employment Status'])) {
            $response['missingFields']['Employment Status'] = [];
        }
        $response['missingFields']['Employment Status'][] = 'Benefits status not selected';
        $response['success'] = false;
    }

    // Employed-specific validation
    if ($emp->employmentCode == 10) {
        // Employed - check for employed details
        if (!$employed) {
            if (!isset($response['missingFields']['Employed Details'])) {
                $response['missingFields']['Employed Details'] = [];
            }
            $response['missingFields']['Employed Details'][] = 'Employed details are missing';
            $response['success'] = false;
        } else {
            // Check for required employed fields
            if (isEmpty($employed->hoursWorked) || $employed->hoursWorked === 0) {
                if (!isset($response['missingFields']['Employed Details'])) {
                    $response['missingFields']['Employed Details'] = [];
                }
                $response['missingFields']['Employed Details'][] = 'Hours worked is required';
                $response['success'] = false;
            }

            if (isEmpty($employed->employmentLength) || $employed->employmentLength === 0) {
                if (!isset($response['missingFields']['Employed Details'])) {
                    $response['missingFields']['Employed Details'] = [];
                }
                $response['missingFields']['Employed Details'][] = 'Length of employment is required';
                $response['success'] = false;
            }

            // Self-employed is a yes/no field, 0 could be valid (meaning "no")
            if ($employed->selfEmployed === null) {
                if (!isset($response['missingFields']['Employed Details'])) {
                    $response['missingFields']['Employed Details'] = [];
                }
                $response['missingFields']['Employed Details'][] = 'Self-employment status is required';
                $response['success'] = false;
            }
        }
    } else if ($emp->employmentCode == 11 || $emp->employmentCode == 12) {
        // Unemployed - check for unemployed details
        if (!$unemp) {
            if (!isset($response['missingFields']['Unemployed Details'])) {
                $response['missingFields']['Unemployed Details'] = [];
            }
            $response['missingFields']['Unemployed Details'][] = 'Unemployment details are missing';
            $response['success'] = false;
        } else {
            // Check for required unemployed fields
            if (isEmpty($unemp->unemploymentLength) || $unemp->unemploymentLength === 0) {
                if (!isset($response['missingFields']['Unemployed Details'])) {
                    $response['missingFields']['Unemployed Details'] = [];
                }
                $response['missingFields']['Unemployed Details'][] = 'Length of unemployment is required';
                $response['success'] = false;
            }

            if (isEmpty($unemp->support)) {
                if (!isset($response['missingFields']['Unemployed Details'])) {
                    $response['missingFields']['Unemployed Details'] = [];
                }
                $response['missingFields']['Unemployed Details'][] = 'How Learner is supporting themselves question required';
                $response['success'] = false;
            }

            if ($emp->benefits != 0 && isEmpty($unemp->benefitsType)) {
                if (!isset($response['missingFields']['Unemployed Details'])) {
                    $response['missingFields']['Unemployed Details'] = [];
                }
                $response['missingFields']['Unemployed Details'][] = 'Benefit type is required';
                $response['success'] = false;
            }
        }
    } else if ($emp->employmentCode == 98) {
        // Not known / not provided - this is acceptable
    }
}

// Identification validation
if ($ide) {
    $idMissing = [];

    // Check if ID type is provided
    if (isEmpty($ide->typeProvided)) {
        $idMissing[] = 'ID type not provided on identification page';
    }

    // Check if right to work evidence question is answered (yes/no field)
    if ($ide->idEvidence === null) {
        $idMissing[] = 'Copy of evidence question not answered';
    }

    // If ID type is provided, check for reference number
    if (!isEmpty($ide->typeProvided)) {
        if (isEmpty($ide->reference)) {
            $idMissing[] = 'ID reference number is missing';
        }

        // Special case: check expiry date for passport, driving license, BRP or other ID types
        if (in_array($ide->typeProvided, [1, 2, 4, 5])) {
            if (isEmpty($ide->expiry)) {
                $idMissing[] = 'Missing identification expiry date';
            }
        }

        // Special case: check visa dates for eVisa
        if ($ide->typeProvided == 6) {
            if (isEmpty($ide->visaExpiryDate) || $ide->visaExpiryDate === 0) {
                $idMissing[] = 'eVisa expiry date is missing';
            }

            if (isEmpty($ide->visaStartDate) || $ide->visaStartDate === 0) {
                $idMissing[] = 'eVisa start date is missing';
            }
        }
    }

    // Add any missing identification fields to the response
    if (!empty($idMissing)) {
        if (!isset($response['missingFields']['Identification'])) {
            $response['missingFields']['Identification'] = [];
        }

        foreach ($idMissing as $missing) {
            $response['missingFields']['Identification'][] = $missing;
        }

        $response['success'] = false;
    }
} else {
    if (!isset($response['missingFields']['Critical Issues'])) {
        $response['missingFields']['Critical Issues'] = [];
    }
    $response['missingFields']['Critical Issues'][] = 'Identification information is missing';
    $response['success'] = false;
}

// Check if contact details records are missing
if (!$cont) {
    if (!isset($response['missingFields']['Critical Issues'])) {
        $response['missingFields']['Critical Issues'] = [];
    }
    $response['missingFields']['Critical Issues'][] = 'Contact details are missing';
    $response['success'] = false;
}

// Address validation
if ($add) {
    $addressMissing = [];

    // Check for address (combined lines)
    $address = trim(
        ($add->line1 ? $add->line1 : '') . ' ' .
            ($add->line2 ? $add->line2 : '') . ' ' .
            ($add->line3 ? $add->line3 : '')
    );
    if (empty($address)) {
        $addressMissing[] = 'Address is required';
    }

    // Check for postcode
    if (empty($add->postcode)) {
        $addressMissing[] = 'Postcode is required';
    }

    // Month and year - zero is not valid for these fields
    if ($add->month === null || $add->month === '' || $add->month <= 0) {
        $addressMissing[] = 'Month - Lived at address is required';
    }

    if ($add->year === null || $add->year === '' || $add->year <= 0) {
        $addressMissing[] = 'Year - Lived at address is required';
    }

    // Add any missing address fields to the response
    if (!empty($addressMissing)) {
        if (!isset($response['missingFields']['Address Information'])) {
            $response['missingFields']['Address Information'] = [];
        }

        foreach ($addressMissing as $missing) {
            $response['missingFields']['Address Information'][] = $missing;
        }

        $response['success'] = false;
    }
} else {
    if (!isset($response['missingFields']['Critical Issues'])) {
        $response['missingFields']['Critical Issues'] = [];
    }
    $response['missingFields']['Critical Issues'][] = 'Address information is missing';
    $response['success'] = false;
}

// Equal opportunities validation
if (!$eth) {
    if (!isset($response['missingFields']['Critical Issues'])) {
        $response['missingFields']['Critical Issues'] = [];
    }
    $response['missingFields']['Critical Issues'][] = 'Equal opportunities information is missing';
    $response['success'] = false;
} else if (isEmpty($eth->ethnicity)) {
    if (!isset($response['missingFields']['Equal Opportunities'])) {
        $response['missingFields']['Equal Opportunities'] = [];
    }
    $response['missingFields']['Equal Opportunities'][] = 'Ethnicity is required';
    $response['success'] = false;
}

// Criminal convictions validation
if (!$crim) {
    if (!isset($response['missingFields']['Critical Issues'])) {
        $response['missingFields']['Critical Issues'] = [];
    }
    $response['missingFields']['Critical Issues'][] = 'Criminal convictions information is missing';
    $response['success'] = false;
} else {
    // hasConvictions is a yes/no field, 0 is valid (meaning "no")
    if ($crim->hasConvictions === null) {
        if (!isset($response['missingFields']['Criminal Convictions'])) {
            $response['missingFields']['Criminal Convictions'] = [];
        }
        $response['missingFields']['Criminal Convictions'][] = 'Criminal convictions declaration is required';
        $response['success'] = false;
    } else if ($crim->hasConvictions == 1 && isEmpty($crim->details)) {
        if (!isset($response['missingFields']['Criminal Convictions'])) {
            $response['missingFields']['Criminal Convictions'] = [];
        }
        $response['missingFields']['Criminal Convictions'][] = 'Criminal conviction details are required';
        $response['success'] = false;
    }
}

// Special validation for Residency & Immigration
if ($res) {
    $residencyMissing = [];

    // Basic check for "Currently Living in England?" (required for all)
    // This is a yes/no field, so 0 is valid
    if ($res->ukNational === null) {
        $residencyMissing[] = 'Currently Living in England declaration is missing';
    }

    // If living in England (ukNational = 1), do complete validation
    if ($res->ukNational === '1' || $res->ukNational === 1) {
        // Nationality check for all
        if (isEmpty($res->nationality)) {
            $residencyMissing[] = 'Nationality is missing';
        }

        // Residency length check for all
        if (isEmpty($res->residentLength)) {
            $residencyMissing[] = 'Residency length in the UK is missing';
        }

        // Armed forces service is a yes/no field, 0 is valid
        if ($res->served === null) {
            $residencyMissing[] = 'Armed Forces service declaration is missing';
        }

        // Conditional validation based on citizenship
        if ($res->citizen === '0' || $res->citizen === 0) {
            // Non-EU citizen checks
            if (isEmpty($res->lastResidence)) {
                $residencyMissing[] = 'Last country of residence is missing';
            }

            // Work permit is a yes/no field, 0 is valid
            if ($res->workPermit === null) {
                $residencyMissing[] = 'Work permit requirement declaration is missing';
            }

            if (isEmpty($res->ukStatus)) {
                $residencyMissing[] = 'Residency status in the UK is missing';
            }

            // UK settlement is a yes/no field, 0 is valid
            if ($res->ukSettle === null) {
                $residencyMissing[] = 'UK settlement before 31/12/2020 declaration is missing';
            }
        } else if ($res->citizen === '1' || $res->citizen === 1) {
            // EU citizen checks
            // These are all yes/no fields, 0 is valid
            if ($res->preSettledStatus === null) {
                $residencyMissing[] = 'Pre-settled status declaration is missing';
            }

            if ($res->settledStatus === null) {
                $residencyMissing[] = 'Settled status declaration is missing';
            }

            if ($res->detailsConfirmed === null) {
                $residencyMissing[] = 'Government website details confirmation is missing';
            }
        } else {
            // If citizen field not set at all, flag it
            $residencyMissing[] = 'EU citizen status is missing';
        }

        // General validation for all living in England
        // These are yes/no fields, 0 is valid
        if ($res->immigrationEvidence === null) {
            $residencyMissing[] = 'Immigration evidence declaration is missing';
        }

        if ($res->residenceCriteria === null) {
            $residencyMissing[] = 'Residency criteria confirmation is missing';
        }
    }
    // If not living in England (ukNational = 0), no additional checks needed

    // Add any missing residency fields to the response
    if (!empty($residencyMissing)) {
        if (!isset($response['missingFields']['Residency & Immigration'])) {
            $response['missingFields']['Residency & Immigration'] = [];
        }

        foreach ($residencyMissing as $missing) {
            $response['missingFields']['Residency & Immigration'][] = $missing;
        }

        $response['success'] = false;
    }
} else {
    if (!isset($response['missingFields']['Critical Issues'])) {
        $response['missingFields']['Critical Issues'] = [];
    }
    $response['missingFields']['Critical Issues'][] = 'Residency information is missing';
    $response['success'] = false;
}

// Check for required record existence
if (!$learnerCourse) {
    if (!isset($response['missingFields']['Critical Issues'])) {
        $response['missingFields']['Critical Issues'] = [];
    }
    $response['missingFields']['Critical Issues'][] = 'No course selected or course details missing';
    $response['success'] = false;
}

if (!$pa) {
    if (!isset($response['missingFields']['Critical Issues'])) {
        $response['missingFields']['Critical Issues'] = [];
    }
    $response['missingFields']['Critical Issues'][] = 'Prior attainment information is missing';
    $response['success'] = false;
}

if (!$dec) {
    if (!isset($response['missingFields']['Critical Issues'])) {
        $response['missingFields']['Critical Issues'] = [];
    }
    $response['missingFields']['Critical Issues'][] = 'Declaration information is missing';
    $response['success'] = false;
}

if (!$progJust) {
    if (!isset($response['missingFields']['Critical Issues'])) {
        $response['missingFields']['Critical Issues'] = [];
    }
    $response['missingFields']['Critical Issues'][] = 'Programme justification is missing';
    $response['success'] = false;
}

if (!$about) {
    if (!isset($response['missingFields']['Critical Issues'])) {
        $response['missingFields']['Critical Issues'] = [];
    }
    $response['missingFields']['Critical Issues'][] = 'Learner information is missing';
    $response['success'] = false;
}

// Check if English and Maths assessments are present
if (empty($english) || empty($maths)) {
    if (!isset($response['missingFields']['Assessment Issues'])) {
        $response['missingFields']['Assessment Issues'] = [];
    }
    if (empty($english)) {
        $response['missingFields']['Assessment Issues'][] = 'English Initial Assessment is missing';
    }
    if (empty($maths)) {
        $response['missingFields']['Assessment Issues'][] = 'Maths Initial Assessment is missing';
    }
    $response['success'] = false;
}

// Set a message based on the results
if (!$response['success']) {
    $response['message'] = 'Please complete the missing information before generating the ESFA paperwork.';
} else {
    $response['message'] = 'All required information is present. You can proceed with generating the ESFA paperwork.';
}

// Return the JSON response
header('Content-Type: application/json');
echo json_encode($response);
exit;
