<?php
//this form needs to be mobile responsive and work on all devices
//the form needs to be styled to match the rest of the site
//the form needs to be responsive to the screen size
//the form needs to be easy to use and understand
//the form needs to be easy to navigate
//the form needs to be easy to submit
//the form needs to be easy to print
//the form needs to be easy to save


//include the load api file so that we can use the api to load the data
//this hold the db connection functions file etc


//get the secure link from the url
//if no secure link found then redirect the user to an error 404 page we need to create styled similar
//if secure link found then use extract learner id to get the learner id 
//use learner id to fetch the learner data from the leads table

//if learner data found then display the form

//build the form


//deal with form submission through ajax
//successful submission should redirect the user to a thank you page
//if submission fails then display an error message
//reset the form or redirect back to the form if error


//footer for page

session_start();
include '../load_api.php';

// Secure link authentication
$secureLink = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($secureLink)) {
    //header('Location: ../error-404.php');
    //exit();
}



$learnerID = extractLearnerID($secureLink);

// Fetch learner data
global $scdb;
$learner = $scdb->get_row("SELECT * FROM leads WHERE ID = '{$scdb->escape($learnerID)}'");

if (!$learner) {
    //header('Location: ../error-404.php');
    //exit();
}

// Fetch data from all onboarding tables
$contactDetails = $scdb->get_row("SELECT * FROM onboarding_contact_details WHERE leadID = '{$scdb->escape($learnerID)}'");
$address = $scdb->get_row("SELECT * FROM onboarding_address WHERE leadID = '{$scdb->escape($learnerID)}'");
$emergencyContact = $scdb->get_row("SELECT * FROM onboarding_emergency_contact WHERE leadID = '{$scdb->escape($learnerID)}'");
$priorAttainments = $scdb->get_row("SELECT * FROM onboarding_prior_attainments WHERE leadID = '{$scdb->escape($learnerID)}'");
$llddHealth = $scdb->get_row("SELECT * FROM onboarding_lldd_health WHERE leadID = '{$scdb->escape($learnerID)}'");
$convictions = $scdb->get_row("SELECT * FROM onboarding_criminal_convictions WHERE leadID = '{$scdb->escape($learnerID)}'");
$residence = $scdb->get_row("SELECT * FROM onboarding_residence_eligibility WHERE leadID = '{$scdb->escape($learnerID)}'");
$equalOpportunities = $scdb->get_row("SELECT * FROM onboarding_equal_opportunities WHERE leadID = '{$scdb->escape($learnerID)}'");
$personalGoals = $scdb->get_row("SELECT * FROM onboarding_personal_goals WHERE leadID = '{$scdb->escape($learnerID)}'");
$healthProblems = $scdb->get_results("SELECT * FROM onboarding_health_problems WHERE leadID = '{$scdb->escape($learnerID)}'");

//pre-populate form data
$existingData = [
    // From leads table
    'first_name' => $learner->firstName ?? '',
    'last_name' => $learner->lastName ?? '',
    'email' => $learner->emailAddress ?? '',
    'phone_number' => $learner->tel ?? '',
    'date_of_birth' => $learner->dob ? date('d/m/Y', strtotime($learner->dob)) : '',
    'employer_mentor' => $learner->employerMentor ?? '',
    'employment_start_date' => $learner->employmentStartDate ? date('d/m/Y', strtotime($learner->employmentStartDate)) : '',
    'employment_status' => $learner->learnerEmploymentStatus ?? '',
    'employment_hours' => $learner->employmentHours ?? '',
    'existing_qualifications' => $learner->existingQuals ?? '',
    'local_authority' => $learner->localAuthorityLookedAfter ?? '',
    'benefits' => $learner->benefits ?? '',
    'job_role' => $learner->jobRole ?? '',
    'role_type' => $learner->roleType ?? '',
    'start_date' => $learner->roleStartDate ? date('d/m/Y', strtotime($learner->roleStartDate)) : '',
    'contracted_hours' => $learner->contractedHours ?? '',
    'contact_preference' => $learner->contactPreferences ?? '',
    'ict_qualification' => $learner->ictQual ?? '',
    'maths_qualification' => $learner->mathsQual ?? '',
    'english_qualification' => $learner->englishQual ?? '',

    // From onboarding_contact_details table
    'title' => $contactDetails->titleID ?? $learner->titleID ?? '',
    'other_title' => $contactDetails->titleOther ?? $learner->titleOther ?? '',
    'middle_name' => $contactDetails->middleNames ?? '',
    'legal_sex' => $contactDetails->gender ? ($contactDetails->gender == 'M' ? 'Male' : 'Female') : '',
    'ni_number' => $contactDetails->niNumber ?? '',

    // From onboarding_address table
    'address' => $address->line1 ?? '',
    'postal_code' => $address->postcode ?? '',

    // From onboarding_emergency_contact table
    'next_of_kin_first_name' => $emergencyContact->firstName ?? '',
    'next_of_kin_last_name' => $emergencyContact->lastName ?? '',
    'relationship' => $emergencyContact->relationship ?? $learner->relationship ?? '',
    'next_of_kin_contact' => $emergencyContact->tel ?? '',

    // From onboarding_prior_attainments table
    'highest_education' => $priorAttainments->maxLevel ?? '',
    'learning_programme' => $priorAttainments && isset($priorAttainments->otherTraining) ? ($priorAttainments->otherTraining == 1 ? 'Yes' : 'No') : '',

    // From onboarding_lldd_health table
    'ehcp' => $llddHealth->ehcp ?? '',
    'health_condition' => $llddHealth->lldd ?? '',
    'support_needed' => $llddHealth->support ?? '',

    // From onboarding_criminal_convictions table
    'convictions' => $convictions && isset($convictions->hasConvictions) ? ($convictions->hasConvictions == 1 ? 'Yes' : 'No') : '',

    // From onboarding_residence_eligibility table
    'residency_status' => $residence->residencyStatus ?? '',
    // 'household_status' => $residence->householdStatus ?? '',

    // From onboarding_equal_opportunities table
    'ethnicity' => $equalOpportunities->ethnicity ?? '',

    // From onboarding_personal_goals table
    'why_apprenticeship' => $personalGoals->personalGoals ?? '',

    // Health problems (special handling for array)
    'health_problems' => $healthProblems ? array_column($healthProblems, 'healthProblemID') : [],
    'health_most_impact' => $healthProblems ? (function ($problems) {
        foreach ($problems as $problem) {
            if ($problem->isPrimary == 1) return $problem->healthProblemID;
        }
        return '';
    })($healthProblems) : '',
];
// Helper functions
function get_existing_value($field_name, $default = '')
{
    global $existingData;
    return isset($existingData[$field_name]) ? htmlspecialchars($existingData[$field_name]) : $default;
}

function is_selected($field_name, $value_to_check)
{
    global $existingData;
    return (isset($existingData[$field_name]) && $existingData[$field_name] == $value_to_check) ? 'selected' : '';
}

function is_checked($field_name, $value_to_check)
{
    global $existingData;
    if (isset($existingData[$field_name])) {
        // Handle arrays (like health_problems)
        if (is_array($existingData[$field_name])) {
            return in_array($value_to_check, $existingData[$field_name]) ? 'checked' : '';
        }
        // Handle regular values
        return ($existingData[$field_name] == $value_to_check) ? 'checked' : '';
    }
    return '';
}

$shortTitle = img_prefix();
$companyName = company_name();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Apprenticeship Application - <?php echo $companyName; ?></title>
    <meta name="description" content="Complete your apprenticeship application for Launch Training Solutions">
    <link rel="icon" type="image/png" href="../assets/images/launch-favicon.png">
</head>

<body class="apprenticeship-body">
    <script>
    function setCSSVariables() {
        var r = document.querySelector(':root');
        r.style.setProperty('--primaryColour', '<?php echo header_colour(); ?>');
        r.style.setProperty('--secondaryColour', '<?php echo secondary_colour(); ?>');
        r.style.setProperty('--topbarColour', '<?php echo topbar_colour(); ?>');
        r.style.setProperty('--textColour', '<?php echo text_colour(); ?>');
        r.style.setProperty('--sectionColour', '<?php echo section_colour(); ?>');
    }
    setCSSVariables();
    </script>

    <style>
    /* Reset and base styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html {
        height: 100%;
        background: #f8fafc;
    }

    body,
    body.apprenticeship-body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        background: #f8fafc;
        color: #2d3748;
        min-height: 100vh;
        overflow-x: hidden;
        margin: 0;
        padding: 0;
    }

    /* Header */
    .application-header {
        background: linear-gradient(135deg, var(--primaryColour), var(--secondaryColour));
        color: white;
        padding: 3rem 0;
        position: relative;
        overflow: hidden;
    }

    .application-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="white" opacity="0.1"><polygon points="0,100 1000,0 1000,100"/></svg>') no-repeat center bottom;
        background-size: cover;
    }

    .header-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
        text-align: center;
        position: relative;
        z-index: 1;
    }

    .header-content h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 1rem;
        letter-spacing: -0.025em;
    }

    .header-content p {
        font-size: 1.3rem;
        opacity: 0.95;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Aspire Logo at Top of Form */
    .form-logo {
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .form-logo img {
        height: 60px;
        width: auto;
        background: white;
        padding: 10px 15px;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .form-logo img:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    /* Form Container */
    .apprenticeship-container {
        max-width: 1000px;
        margin: 2rem auto 4rem;
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        position: relative;
        z-index: 2;
    }

    /* Progress Indicator */
    .progress-indicator {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem 1rem 1rem;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        flex-wrap: nowrap;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .progress-step {
        flex: 0 0 auto;
        text-align: center;
        position: relative;
        min-width: 60px;
        margin: 0 0.25rem;
    }

    .progress-step::before {
        display: none;
    }

    .step-circle {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #6b7280;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.3rem;
        position: relative;
        z-index: 1;
        font-weight: 600;
        font-size: 0.7rem;
    }

    .step-circle.active {
        background: var(--primaryColour);
        color: white;
    }

    .step-circle.completed {
        background: #10b981;
        color: white;
    }

    .step-title {
        font-size: 0.6rem;
        color: #6b7280;
        font-weight: 500;
        line-height: 1.1;
        word-break: break-word;
        hyphens: auto;
    }

    .step-title.active {
        color: var(--primaryColour);
        font-weight: 600;
    }

    /* Form Content */
    .form-content {
        padding: 3rem;
    }

    /* Form sections */
    .form-section {
        margin-bottom: 3rem;
        display: none;
    }

    .form-section.active {
        display: block;
    }

    /* Mobile: Clean spacing and layout */
    @media (max-width: 767px) {
        .form-section {
            margin-bottom: 1.5rem;
        }

        /* Ensure no grid behavior on mobile */
        .form-grid {
            display: block !important;
            gap: 0 !important;
        }
    }

    .section-header {
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .section-icon {
        width: 50px;
        height: 50px;
        background: var(--primaryColour);
        color: white;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .section-title {
        font-size: 1.8rem;
        font-weight: 600;
        color: #1a202c;
        margin: 0;
    }

    /* Form fields - Mobile first approach */
    .form-grid {
        display: block;
        /* Remove grid on mobile */
    }

    .form-group {
        width: 100%;
        margin-bottom: 2.5rem;
    }

    /* Add extra space before section headers */
    .section-header {
        margin-top: 1rem;
    }

    /* Desktop: Multi-column layouts */
    @media (min-width: 768px) {
        .form-grid {
            display: grid;
            gap: 2rem;
        }

        .form-grid.grid-2 {
            grid-template-columns: repeat(2, 1fr);
        }

        .form-grid.grid-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        .form-group {
            margin-bottom: 0;
        }
    }

    /* Large desktop: More spacing */
    @media (min-width: 1200px) {
        .form-grid {
            gap: 2.5rem;
        }
    }

    .form-group {
        position: relative;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.75rem;
        font-size: 1rem;
    }

    .required {
        color: #dc2626;
        margin-left: 3px;
    }

    .form-input,
    .form-select,
    .form-textarea {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 1rem;
        background: white;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .form-textarea {
        min-height: 120px;
        resize: vertical;
        font-family: inherit;
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        outline: none;
        border-color: var(--primaryColour);
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        transform: translateY(-2px);
    }

    /* Radio groups */
    .radio-group {
        display: grid;
        gap: 1rem;
    }

    .radio-option {
        display: flex;
        align-items: center;
        padding: 1rem;
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .radio-option:hover {
        border-color: var(--primaryColour);
        background: #f1f5f9;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(139, 92, 246, 0.1);
    }

    .radio-option.selected {
        border-color: var(--primaryColour);
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(139, 92, 246, 0.05));
    }

    .radio-option input {
        margin-right: 1rem;
        transform: scale(1.3);
        cursor: pointer;
    }

    .radio-option label {
        flex: 1;
        cursor: pointer;
        font-weight: 500;
    }

    /* Navigation buttons */
    .form-navigation {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 2rem 3rem;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        position: relative;
        min-height: 100px;
    }

    .btn {
        padding: 1rem 2rem;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        min-height: 50px;
        min-width: 120px;
    }

    .btn-primary {
        background: var(--primaryColour);
        color: white;
        box-shadow: 0 6px 20px rgba(139, 92, 246, 0.2);
    }

    .btn-primary:hover {
        background: var(--secondaryColour);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(139, 92, 246, 0.4);
    }

    /* Back button - styled as a subtle link */
    .btn-back {
        background: transparent;
        color: #6b7280;
        border: none;
        box-shadow: none;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        min-width: auto;
    }

    .btn-back:hover {
        color: var(--primaryColour);
        background: rgba(139, 92, 246, 0.05);
        border-radius: 8px;
        transform: translateX(-3px);
        box-shadow: none;
    }

    .btn-back i {
        font-size: 0.875rem;
    }

    /* Error states */
    .form-input.error,
    .form-select.error,
    .form-textarea.error {
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
    }

    /* Mobile responsive adjustments */
    @media (max-width: 767px) {

        body,
        body.apprenticeship-body {
            font-size: 16px;
            /* Prevent zoom on input focus */
            padding-bottom: 120px;
            /* Add bottom padding to avoid Safari bar */
        }

        /* Mobile form logo adjustments */
        .form-logo img {
            height: 45px;
            padding: 8px 12px;
        }

        .header-content h1 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .header-content p {
            font-size: 1rem;
        }

        .application-header {
            padding: 2rem 0;
        }

        .apprenticeship-container {
            margin: 1rem auto 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .form-content {
            padding: 1rem;
        }

        .section-header {
            flex-direction: column;
            text-align: center;
            gap: 0.75rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
        }

        .section-icon {
            width: 45px;
            height: 45px;
            font-size: 1.3rem;
            align-self: center;
        }

        .section-title {
            font-size: 1.5rem;
            margin: 0;
        }

        /* Form groups - one per row with generous spacing */
        .form-group {
            margin-bottom: 2.5rem !important;
            width: 100% !important;
            display: block !important;
        }

        .form-label {
            font-size: 1rem;
            margin-bottom: 0.75rem;
            font-weight: 600;
            display: block;
        }

        .form-input,
        .form-select,
        .form-textarea {
            padding: 1.25rem 1.25rem;
            /* Increased padding for better touch */
            font-size: 16px;
            /* Prevent zoom on iOS */
            border-radius: 12px;
            width: 100%;
            display: block;
            margin: 0;
            min-height: 56px;
            /* Increased minimum height for better touch targets */
        }

        /* Make selects taller and more touch-friendly */
        .form-select {
            min-height: 60px;
            /* Even taller for selects */
            padding: 1.5rem 1.25rem;
            background-size: 20px;
            background-position: calc(100% - 1rem) center;
        }

        .form-textarea {
            min-height: 120px;
        }

        /* Radio groups - stack vertically with more space */
        .radio-group {
            gap: 1rem;
        }

        .radio-option {
            padding: 1.25rem;
            margin-bottom: 0.75rem;
            border-radius: 12px;
            display: flex;
            align-items: flex-start;
            min-height: 60px;
            /* Make radio options taller for better touch */
        }

        .radio-option input {
            margin-right: 1rem;
            margin-top: 0.25rem;
            transform: scale(1.3);
            flex-shrink: 0;
        }

        .radio-option label {
            flex: 1;
            font-size: 1rem;
            line-height: 1.4;
        }

        /* Mobile navigation - completely redesigned */
        .form-navigation {
            padding: 2rem 1.5rem 2.5rem;
            /* Extra bottom padding */
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            min-height: 140px;
            /* Ensure enough height */
            position: relative;
        }

        .btn-back {
            align-self: flex-start;
            padding: 0.75rem 0;
            font-size: 1rem;
            margin-bottom: 0.5rem;
            min-height: auto;
            background: transparent;
            order: -1;
            /* Put back button at top */
        }

        .btn-primary,
        .btn[type="submit"] {
            padding: 1.25rem 2rem;
            font-size: 1.1rem;
            width: 100%;
            justify-content: center;
            border-radius: 12px;
            min-height: 56px;
            /* Touch-friendly height */
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
        }

        /* Ensure buttons don't trigger Safari bottom bar */
        .form-navigation::after {
            content: '';
            height: 20px;
            display: block;
        }

        .progress-indicator {
            padding: 1rem 0.5rem;
            min-height: 60px;
        }

        .progress-step {
            min-width: 50px;
            margin: 0 0.15rem;
        }

        /* Hide connecting lines on mobile for cleaner look */
        .progress-step::before {
            display: none;
        }

        .step-circle {
            width: 20px;
            height: 20px;
            font-size: 0.6rem;
            margin: 0 auto 0.25rem;
        }

        .step-title {
            font-size: 0.55rem;
            line-height: 1;
        }

        /* Remove any grid layouts completely on mobile */
        .form-grid,
        .form-grid.grid-2,
        .form-grid.grid-3 {
            display: block !important;
            grid-template-columns: none !important;
        }
    }

    /* Small mobile devices */
    @media (max-width: 480px) {
        .header-content {
            padding: 0 1rem;
        }

        .header-content h1 {
            font-size: 1.75rem;
        }

        .form-content {
            padding: 1rem;
        }

        .section-title {
            font-size: 1.2rem;
        }

        .form-navigation {
            padding: 1rem;
        }

        .progress-indicator {
            padding: 0.75rem 0.25rem;
        }

        .progress-step {
            min-width: 45px;
            margin: 0 0.1rem;
        }

        .progress-step::before {
            display: none;
        }

        .step-circle {
            width: 18px;
            height: 18px;
            font-size: 0.55rem;
        }

        .step-title {
            font-size: 0.5rem;
        }
    }

    /* Print styles */
    @media print {

        .form-navigation,
        .progress-indicator,
        .btn {
            display: none !important;
        }

        .apprenticeship-container {
            box-shadow: none;
            margin: 0;
        }

        .form-section {
            display: block !important;
            page-break-inside: avoid;
        }

        .section-header {
            page-break-after: avoid;
        }
    }

    /* MOBILE FORCE OVERRIDES - Highest priority */
    @media screen and (max-width: 767px) {

        /* Force container to be mobile-friendly */
        .apprenticeship-container {
            margin: 0.5rem !important;
            border-radius: 10px !important;
            width: calc(100% - 1rem) !important;
            max-width: none !important;
        }

        /* Force all grids to be single column */
        .form-grid,
        .form-grid.grid-2,
        .form-grid.grid-3 {
            display: block !important;
            grid-template-columns: none !important;
            grid-template-rows: none !important;
            grid-gap: 0 !important;
            gap: 0 !important;
            width: 100% !important;
        }

        /* Force all form groups to full width */
        .form-group {
            width: 100% !important;
            display: block !important;
            float: none !important;
            margin: 0 0 2rem 0 !important;
            padding: 0 !important;
            clear: both !important;
        }

        /* Exception for conditionally hidden groups - preserve JavaScript hide/show functionality */
        .form-group[style*="display: none"] {
            display: none !important;
        }

        /* Ensure form inputs are touch-friendly with proper sizing */
        .form-input,
        .form-textarea {
            width: 100% !important;
            box-sizing: border-box !important;
            display: block !important;
            margin: 0 !important;
            padding: 1.25rem 1.25rem !important;
            font-size: 16px !important;
            /* Prevent zoom on iOS */
            border-radius: 12px !important;
            min-height: 56px !important;
        }

        /* Special styling for select elements to make them bigger */
        .form-select {
            width: 100% !important;
            box-sizing: border-box !important;
            display: block !important;
            margin: 0 !important;
            padding: 1.5rem 1.25rem !important;
            font-size: 16px !important;
            border-radius: 12px !important;
            min-height: 60px !important;
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='%23374151' d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: calc(100% - 1rem) center !important;
            background-size: 20px !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
        }

        /* Radio options full width and touch-friendly */
        .radio-option {
            width: 100% !important;
            display: flex !important;
            align-items: flex-start !important;
            margin-bottom: 1rem !important;
            padding: 1.25rem !important;
            min-height: 60px !important;
            border-radius: 12px !important;
        }

        /* Content padding for mobile */
        .form-content {
            padding: 1rem !important;
        }

        /* Section headers mobile-friendly */
        .section-header {
            flex-direction: column !important;
            text-align: center !important;
            margin-bottom: 1.5rem !important;
        }

        .section-title {
            font-size: 1.3rem !important;
        }

        /* Navigation buttons mobile optimization */
        .form-navigation {
            padding: 2rem 1.5rem 3rem !important;
            flex-direction: column !important;
            gap: 1.5rem !important;
            min-height: 160px !important;
        }

        .btn-primary,
        .btn[type="submit"] {
            width: 100% !important;
            min-height: 60px !important;
            padding: 1.5rem 2rem !important;
            font-size: 1.1rem !important;
            font-weight: 600 !important;
            border-radius: 12px !important;
            touch-action: manipulation !important;
        }

        .btn-back {
            order: -1 !important;
            align-self: flex-start !important;
            padding: 1rem 0 !important;
            font-size: 1rem !important;
            min-height: auto !important;
            width: auto !important;
            background: transparent !important;
            box-shadow: none !important;
        }

        /* Force text size to prevent zoom */
        * {
            -webkit-text-size-adjust: 100% !important;
            text-size-adjust: 100% !important;
        }

        /* File upload mobile styles */
        .file-upload-area {
            min-height: 120px !important;
            padding: 1.5rem !important;
        }

        .file-upload-icon {
            font-size: 2.5rem !important;
        }

        .file-upload-title {
            font-size: 1rem !important;
        }

        .file-upload-subtitle {
            font-size: 0.8rem !important;
        }

        .file-selected {
            padding: 1rem !important;
            flex-wrap: wrap !important;
            gap: 0.5rem !important;
        }

        .file-name {
            font-size: 0.9rem !important;
            word-break: break-word !important;
        }

        /* Add safe area for iOS devices with notches */
        body.apprenticeship-body {
            padding-bottom: max(120px, env(safe-area-inset-bottom)) !important;
        }

    }

    .radio-group {
        display: grid;
        gap: 1rem;
    }

    /* Inline radio group for compact layouts like Legal Sex */
    .radio-group-inline {
        display: flex;
        gap: 1rem;

    }

    .radio-option {
        display: flex;
        align-items: center;
        padding: 1rem;
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .radio-option-compact {
        flex: 0 1 auto;
        min-width: auto;
        width: 100%;
        padding: 0.75rem 1rem;
        margin-bottom: 0;
    }

    /* Additional styles for checkbox interactions */
    .checkbox-option:hover {
        border-color: var(--primaryColour) !important;
        background: #f1f5f9 !important;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(139, 92, 246, 0.1);
    }

    .checkbox-option input[type="checkbox"]:checked+label {
        font-weight: 600;
        color: var(--primaryColour);
    }

    .checkbox-option:has(input[type="checkbox"]:checked) {
        border-color: var(--primaryColour) !important;
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(139, 92, 246, 0.05)) !important;
    }

    /* File Upload Styles */
    .file-upload-container {
        width: 100%;
    }

    .file-upload-area {
        position: relative;
        border: 2px dashed #e2e8f0;
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        background: #f8fafc;
        transition: all 0.3s ease;
        cursor: pointer;
        min-height: 140px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .file-upload-area:hover {
        border-color: var(--primaryColour);
        background: #f1f5f9;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(139, 92, 246, 0.1);
    }

    .file-upload-area.dragover {
        border-color: var(--primaryColour);
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(139, 92, 246, 0.05));
        transform: scale(1.02);
    }

    .file-upload-area.error {
        border-color: #dc2626 !important;
        background: #fef2f2 !important;
    }

    .file-upload-input {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 2;
    }

    .file-upload-content {
        pointer-events: none;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
    }

    .file-upload-icon {
        font-size: 3rem;
        color: #9ca3af;
        margin-bottom: 0.5rem;
    }

    .file-upload-text {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .file-upload-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #374151;
    }

    .file-upload-subtitle {
        font-size: 0.875rem;
        color: #6b7280;
    }

    .file-upload-feedback {
        margin-top: 1rem;
    }

    .file-selected {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem;
        background: #f0fdf4;
        border: 2px solid #22c55e;
        border-radius: 8px;
        font-size: 0.875rem;
    }

    .file-selected i {
        color: #22c55e;
        font-size: 1.2rem;
    }

    .file-name {
        font-weight: 600;
        color: #374151;
        flex: 1;
    }

    .file-size {
        color: #6b7280;
        font-size: 0.8rem;
    }

    .file-remove {
        background: none;
        border: none;
        color: #dc2626;
        cursor: pointer;
        padding: 0.25rem;
        border-radius: 4px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
    }

    .file-remove:hover {
        background: #fef2f2;
        color: #b91c1c;
    }

    .form-help {
        display: block;
        margin-top: 0.5rem;
        color: #6b7280;
        font-size: 0.875rem;
        font-style: italic;
    }

    /* Mobile responsive adjustments */
    @media (max-width: 767px) {
        .checkbox-group {
            gap: 1rem !important;
        }

        .checkbox-option {
            padding: 1rem !important;
            align-items: flex-start !important;
        }

        .checkbox-option input[type="checkbox"] {
            margin-top: 0.25rem;
            flex-shrink: 0;
        }

        .checkbox-option label {
            line-height: 1.4;
        }
    }

    .mt-4 {
        margin-top: 1.5rem !important;
    }
    </style>

    <!-- Header -->
    <div class="application-header">
        <div class="header-content">
            <h1>Apprenticeship Application</h1>
            <p>Complete your application for Launch Training Solutions</p>
        </div>
    </div>

    <!-- Form container -->
    <div class="apprenticeship-container">
        <!-- Progress Indicator -->
        <div class="progress-indicator">
            <div class="progress-step">
                <div class="step-circle active">1</div>
                <div class="step-title active">Personal</div>
            </div>
            <div class="progress-step">
                <div class="step-circle">2</div>
                <div class="step-title">Qualifications</div>
            </div>
            <div class="progress-step">
                <div class="step-circle">3</div>
                <div class="step-title">Additional</div>
            </div>
            <div class="progress-step">
                <div class="step-circle">4</div>
                <div class="step-title">Support</div>
            </div>
            <div class="progress-step">
                <div class="step-circle">5</div>
                <div class="step-title">Employment</div>
            </div>
            <div class="progress-step">
                <div class="step-circle">6</div>
                <div class="step-title">Communication</div>
            </div>
            <div class="progress-step">
                <div class="step-circle">7</div>
                <div class="step-title">Policies</div>
            </div>
        </div>

        <form method="POST" action="" id="apprenticeshipForm" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="apprenticeshipForm" value="apprenticeshipForm">
            <input type="hidden" name="learner_id" value="<?php echo $learnerID; ?>">
            <input type="hidden" name="secure_link" value="<?php echo $secureLink; ?>">

            <div class="form-content">
                <!-- Aspire Logo at top of form -->
                <div class="form-logo">
                    <img src="../assets/images/launch-logo.png" alt="launch Training Solutions">
                </div>

                <!-- Section 1: Personal Information -->
                <div class="form-section active" data-section="1">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <h2 class="section-title">Personal Information</h2>
                    </div>



                    <div class="form-grid grid-3">
                        <div class="form-group">
                            <label class="form-label" for="title">Title <span class="required">*</span></label>
                            <select class="form-select" id="title" name="title" required>
                                <option value="" <?php echo empty(get_existing_value('title')) ? ' selected' : ''; ?>>
                                    Please Select</option>
                                <?php
                                global $scdb;
                                $titles = $scdb->get_results("SELECT * FROM titles ORDER BY ID ASC");
                                foreach ($titles as $title) {
                                ?>
                                <option value="<?php echo $title->ID; ?>"
                                    <?php echo is_selected('title', $title->ID); ?>><?php echo $title->title; ?>
                                </option>
                                <?php } ?>
                            </select>
                            <div id="other_title_group" class="form-group" style="margin-top: 1rem; display: none;">
                                <label class="form-label" for="other_title">Your Title</label>
                                <input type="text" class="form-input" id="other_title" name="other_title"
                                    placeholder="Please specify your title"
                                    value="<?php echo get_existing_value('other_title'); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="first_name">First Name <span
                                    class="required">*</span></label>
                            <input type="text" class="form-input" id="first_name" name="first_name" required
                                value="<?php echo get_existing_value('first_name'); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="middle_name">Middle Name</label>
                            <input type="text" class="form-input" id="middle_name" name="middle_name"
                                value="<?php echo get_existing_value('middle_name'); ?>">
                        </div>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="form-group">
                            <label class="form-label" for="last_name">Last Name <span class="required">*</span></label>
                            <input type="text" class="form-input" id="last_name" name="last_name" required
                                value="<?php echo get_existing_value('last_name'); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="date_of_birth">Date of Birth <span
                                    class="required">*</span></label>
                            <input type="text" class="form-input" id="date_of_birth" name="date_of_birth"
                                placeholder="DD/MM/YYYY" required
                                value="<?php echo get_existing_value('date_of_birth'); ?>">
                        </div>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="form-group">
                            <label class="form-label" for="email">Email Address <span class="required">*</span></label>
                            <input type="email" class="form-input" id="email" name="email" required
                                value="<?php echo get_existing_value('email'); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Legal Sex <span class="required">*</span></label>
                            <div class="radio-group radio-group-inline">
                                <div class="radio-option radio-option-compact">
                                    <input type="radio" id="sex_male" name="legal_sex" value="Male" required
                                        <?php echo is_checked('legal_sex', 'Male'); ?>>
                                    <label for="sex_male">Male</label>
                                </div>
                                <div class="radio-option radio-option-compact">
                                    <input type="radio" id="sex_female" name="legal_sex" value="Female" required
                                        <?php echo is_checked('legal_sex', 'Female'); ?>>
                                    <label for="sex_female">Female</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="form-group">
                            <label class="form-label" for="phone_number">Phone Number <span
                                    class="required">*</span></label>
                            <input type="tel" class="form-input" id="phone_number" name="phone_number" required
                                value="<?php echo get_existing_value('phone_number'); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="ni_number">National Insurance Number <span
                                    class="required">*</span></label>
                            <input type="text" class="form-input" id="ni_number" name="ni_number"
                                placeholder="AB123456C (no spaces)" required
                                value="<?php echo get_existing_value('ni_number'); ?>">
                        </div>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="form-group">
                            <label class="form-label" for="address">House Number and Street Name <span
                                    class="required">*</span></label>
                            <input type="text" class="form-input" id="address" name="address" required
                                value="<?php echo get_existing_value('address'); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="postal_code">Postal Code <span
                                    class="required">*</span></label>
                            <input type="text" class="form-input" id="postal_code" name="postal_code" required
                                value="<?php echo get_existing_value('postal_code'); ?>">
                        </div>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="form-group">
                            <label class="form-label" for="next_of_kin_first_name">Next of Kin First Name <span
                                    class="required">*</span></label>
                            <input type="text" class="form-input" id="next_of_kin_first_name"
                                name="next_of_kin_first_name" required
                                value="<?php echo get_existing_value('next_of_kin_first_name'); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="next_of_kin_last_name">Next of Kin Last Name <span
                                    class="required">*</span></label>
                            <input type="text" class="form-input" id="next_of_kin_last_name"
                                name="next_of_kin_last_name" required
                                value="<?php echo get_existing_value('next_of_kin_last_name'); ?>">
                        </div>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="form-group">
                            <label class="form-label" for="relationship">Relationship to You <span
                                    class="required">*</span></label>
                            <select class="form-select" id="relationship" name="relationship" required>
                                <option value=""
                                    <?php echo empty(get_existing_value('relationship')) ? ' selected' : ''; ?>>Please
                                    Select</option>
                                <?php
                                global $scdb;
                                $relationship_statuses = $scdb->get_results("SELECT * FROM relationship_statuses ORDER BY ID ASC");
                                foreach ($relationship_statuses as $relationship_status) {
                                ?>
                                <option value="<?php echo $relationship_status->ID; ?>"
                                    <?php echo is_selected('relationship', $relationship_status->ID); ?>>
                                    <?php echo $relationship_status->status; ?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="next_of_kin_contact">Contact Number for Next of Kin <span
                                    class="required">*</span></label>
                            <input type="tel" class="form-input" id="next_of_kin_contact" name="next_of_kin_contact"
                                required value="<?php echo get_existing_value('next_of_kin_contact'); ?>">
                        </div>
                    </div>
                </div>

                <!-- Section 2: Qualifications -->
                <div class="form-section" data-section="2">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h2 class="section-title">Qualifications</h2>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="highest_education">Highest Level of Education <span
                                class="required">*</span></label>
                        <select class="form-select" id="highest_education" name="highest_education" required>
                            <option value=""
                                <?php echo empty(get_existing_value('highest_education')) ? ' selected' : ''; ?>>Please
                                Select</option>
                            <?php
                            global $scdb;
                            $education_levels = $scdb->get_results("SELECT * FROM ilr_PriorLevel ORDER BY code ASC");
                            foreach ($education_levels as $level) {
                            ?>
                            <option value="<?php echo $level->code; ?>"
                                <?php echo is_selected('highest_education', $level->code); ?>>
                                <?php echo $level->fe_display; ?>
                            </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-grid grid-3">
                        <div class="form-group">
                            <label class="form-label" for="ict_qualification">ICT Qualification <span
                                    class="required">*</span></label>
                            <select class="form-select" id="ict_qualification" name="ict_qualification" required>
                                <option value="">Please Select</option>
                                <option value="Level 1" <?php echo is_selected('ict_qualification', 'Level 1'); ?>>Level
                                    1 (equivalent GCSE grade D-G or 1-3)</option>
                                <option value="Level 2+" <?php echo is_selected('ict_qualification', 'Level 2+'); ?>>
                                    Level 2+ (equivalent GCSE grade A*-C or 4-9, O level grade A-C) and above</option>
                                <option value="No qualification"
                                    <?php echo is_selected('ict_qualification', 'No qualification'); ?>>No qualification
                                </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="maths_qualification">Maths Qualification <span
                                    class="required">*</span></label>
                            <select class="form-select" id="maths_qualification" name="maths_qualification" required>
                                <option value="">Please Select</option>
                                <option value="Level 1" <?php echo is_selected('maths_qualification', 'Level 1'); ?>>
                                    Level 1 (equivalent GCSE grade D-G or 1-3)</option>
                                <option value="Level 2+" <?php echo is_selected('maths_qualification', 'Level 2+'); ?>>
                                    Level 2+ (equivalent GCSE grade A*-C or 4-9, O level grade A-C) and above</option>
                                <option value="No qualification"
                                    <?php echo is_selected('maths_qualification', 'No qualification'); ?>>No
                                    qualification</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="english_qualification">English Qualification <span
                                    class="required">*</span></label>
                            <select class="form-select" id="english_qualification" name="english_qualification"
                                required>
                                <option value="">Please Select</option>
                                <option value="Level 1" <?php echo is_selected('english_qualification', 'Level 1'); ?>>
                                    Level 1 (equivalent GCSE grade D-G or 1-3)</option>
                                <option value="Level 2+"
                                    <?php echo is_selected('english_qualification', 'Level 2+'); ?>>Level 2+ (equivalent
                                    GCSE grade A*-C or 4-9, O level grade A-C) and above</option>
                                <option value="No qualification"
                                    <?php echo is_selected('english_qualification', 'No qualification'); ?>>No
                                    qualification</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Are you actively undertaking any learning programme? <span
                                class="required">*</span></label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" id="learning_programme_yes" name="learning_programme" value="Yes"
                                    required <?php echo is_checked('learning_programme', 'Yes'); ?>>
                                <label for="learning_programme_yes">Yes</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="learning_programme_no" name="learning_programme" value="No"
                                    required <?php echo is_checked('learning_programme', 'No'); ?>>
                                <label for="learning_programme_no">No</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="existing_qualifications">Existing Qualifications <span
                                class="required">*</span></label>
                        <textarea class="form-textarea" id="existing_qualifications" name="existing_qualifications"
                            required
                            placeholder="Please list your qualifications in the following format:&#10;&#10;Qualification Name - Grade - Year Achieved - Awarding Body&#10;Example: GCSE Mathematics - Grade B - 2018 - AQA"><?php echo get_existing_value('existing_qualifications'); ?></textarea>
                    </div>
                </div>

                <!-- Section 3: Additional Details -->
                <div class="form-section" data-section="3">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <h2 class="section-title">Additional Details</h2>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="form-group">
                            <label class="form-label">Do you have an Educational Health Care Plan? <span
                                    class="required">*</span></label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" id="ehcp_yes" name="ehcp" value="Yes" required
                                        <?php echo is_checked('ehcp', 'Yes'); ?>>
                                    <label for="ehcp_yes">Yes</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" id="ehcp_no" name="ehcp" value="No" required
                                        <?php echo is_checked('ehcp', 'No'); ?>>
                                    <label for="ehcp_no">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Do you have any criminal convictions? <span
                                    class="required">*</span></label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" id="convictions_yes" name="convictions" value="Yes" required
                                        <?php echo is_checked('convictions', 'Yes'); ?>>
                                    <label for="convictions_yes">Yes</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" id="convictions_no" name="convictions" value="No" required
                                        <?php echo is_checked('convictions', 'No'); ?>>
                                    <label for="convictions_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="form-group">
                            <label class="form-label">Have you been looked after by Local Authority? <span
                                    class="required">*</span></label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" id="local_authority_yes" name="local_authority" value="Yes"
                                        required <?php echo is_checked('local_authority', 'Yes'); ?>>
                                    <label for="local_authority_yes">Yes</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" id="local_authority_no" name="local_authority" value="No"
                                        required <?php echo is_checked('local_authority', 'No'); ?>>
                                    <label for="local_authority_no">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Do you receive state benefits? <span
                                    class="required">*</span></label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" id="benefits_yes" name="benefits" value="Yes" required
                                        <?php echo is_checked('benefits', 'Yes'); ?>>
                                    <label for="benefits_yes">Yes</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" id="benefits_no" name="benefits" value="No" required
                                        <?php echo is_checked('benefits', 'No'); ?>>
                                    <label for="benefits_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="residency_status">Residency Status <span
                                class="required">*</span></label>
                        <select class="form-select" id="residency_status" name="residency_status" required>
                            <option value="">Please Select</option>
                            <option value="UK national" <?php echo is_selected('residency_status', 'UK national'); ?>>UK
                                national and have been ordinarily resident in the UK, British Overseas Territories or
                                Crown Dependencies for at least the previous three years</option>
                            <option value="Right of abode"
                                <?php echo is_selected('residency_status', 'Right of abode'); ?>>Have the right of abode
                                in the UK and have been ordinarily resident in the UK, British Overseas Territories or
                                Crown Dependencies for at least the previous three years</option>
                            <option value="UK national in EEA"
                                <?php echo is_selected('residency_status', 'UK national in EEA'); ?>>UK national living
                                in the EEA and Switzerland prior to the start of the apprenticeship</option>
                            <option value="Irish national"
                                <?php echo is_selected('residency_status', 'Irish national'); ?>>Irish national living
                                in the UK and have been ordinarily resident in the UK, Ireland, Switzerland, or the EEA
                                for at least the previous three years</option>
                            <option value="EEA Switzerland national"
                                <?php echo is_selected('residency_status', 'EEA Switzerland national'); ?>>EEA and
                                Switzerland national living in the UK, have obtained pre-settled or settled status under
                                the EU Settlement Scheme</option>
                            <option value="Non-UK with permission"
                                <?php echo is_selected('residency_status', 'Non-UK with permission'); ?>>A non-UK
                                national with permission to live in the UK and have been ordinarily resident in the UK
                                for at least the previous three years</option>
                            <option value="Family member EEA"
                                <?php echo is_selected('residency_status', 'Family member EEA'); ?>>A family member of
                                an EEA national who has obtained pre-settled or settled status under the EU Settlement
                                Scheme</option>
                            <option value="Family member Northern Ireland"
                                <?php echo is_selected('residency_status', 'Family member Northern Ireland'); ?>>A
                                family member of an eligible person of Northern Ireland who has been living in the UK by
                                31 December 2020</option>
                            <option value="Joining family members"
                                <?php echo is_selected('residency_status', 'Joining family members'); ?>>Joining family
                                members under the EU Settlement Scheme and are joining family in the UK on or after 1
                                April 2021</option>
                            <option value="None of the above"
                                <?php echo is_selected('residency_status', 'None of the above'); ?>>None of the Above
                            </option>
                        </select>
                    </div>

                    <!-- <div class="form-group">
                        <label class="form-label">Household Status <span class="required">*</span></label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" id="household_no_employment_children" name="household_status"
                                    value="No employment with children" required
                                    <?php echo is_checked('household_status', 'No employment with children'); ?>>
                                <label for="household_no_employment_children">No household member is in employment and
                                    the household includes one or more dependent children</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="household_no_employment_no_children" name="household_status"
                                    value="No employment no children" required
                                    <?php echo is_checked('household_status', 'No employment no children'); ?>>
                                <label for="household_no_employment_no_children">No household member is in employment
                                    and the household does not include any dependent children</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="household_single_adult" name="household_status"
                                    value="Single adult with children" required
                                    <?php echo is_checked('household_status', 'Single adult with children'); ?>>
                                <label for="household_single_adult">I live in a single adult household with dependent
                                    children</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="household_none_apply" name="household_status" value="None apply"
                                    required <?php echo is_checked('household_status', 'None apply'); ?>>
                                <label for="household_none_apply">None of these statements apply</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="household_withhold" name="household_status"
                                    value="Withhold information" required
                                    <?php echo is_checked('household_status', 'Withhold information'); ?>>
                                <label for="household_withhold">I confirm I wish to withhold this information</label>
                            </div>
                        </div>
                    </div> -->

                    <div class="form-group">
                        <label class="form-label" for="ethnicity">Ethnicity <span class="required">*</span></label>
                        <select class="form-select" id="ethnicity" name="ethnicity" required>
                            <option value="" <?php echo empty(get_existing_value('ethnicity')) ? ' selected' : ''; ?>>
                                Please Select</option>
                            <?php
                            global $scdb;
                            $ethnicities = $scdb->get_results("SELECT * FROM ilr_ethnicity ORDER BY code ASC");
                            foreach ($ethnicities as $ethnicity) {
                            ?>
                            <option value="<?php echo $ethnicity->code; ?>"
                                <?php echo is_selected('ethnicity', $ethnicity->code); ?>>
                                <?php echo $ethnicity->be_display; ?>
                            </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="why_apprenticeship">Why do you want this apprenticeship? <span
                                class="required">*</span></label>
                        <textarea class="form-textarea" id="why_apprenticeship" name="why_apprenticeship" required
                            placeholder="Please explain your motivation for applying for this apprenticeship and how it aligns with your career goals..."><?php echo get_existing_value('why_apprenticeship'); ?></textarea>
                    </div>
                </div>

                <!-- Section 4: Support and Access Requirements -->
                <div class="form-section" data-section="4">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h2 class="section-title">Support and Access Requirements</h2>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="health_condition">Do you consider that you have a learning difficulty, disability or long term health condition? <span class="required">*</span></label>
                        <select name="health_condition" id="health_condition" class="form-select" required>
                            <option value="" <?php echo empty(get_existing_value('health_condition')) ? ' selected' : ''; ?>>Please select...</option>
                            <option value="1" <?php echo is_selected('health_condition', 1) ? ' selected' : ''; ?>>Yes</option>
                            <option value="2" <?php echo is_selected('health_condition', 2) ? ' selected' : ''; ?>>No</option>
                            <option value="9" <?php echo is_selected('health_condition', 9) ? ' selected' : ''; ?>>Prefer Not To Say</option>
                        </select>
                    </div>

                    <div class="form-group" id="health_problems_group" style="display: none;">
                        <label class="form-label">Disability, Learning Difficulty and/or Long Term Health
                            Condition</label>
                        <div class="form-help" style="margin-bottom: 1rem; color: #6b7280; font-style: italic;">Please
                            tick all that apply:</div>
                        <?php
                        $lldd_categories = $scdb->get_results("SELECT * FROM lldd_categories WHERE active = 1 ORDER BY lldd_code");
                        ?>
                        <div class="checkbox-group" style="display: grid; gap: 0.75rem;">
                            <?php if ($lldd_categories): ?>
                            <?php
                                foreach ($lldd_categories as $category): ?>
                            <div class="checkbox-option"
                                style="display: flex; align-items: center; padding: 0.75rem; background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; transition: all 0.3s ease;">
                                <input type="checkbox" name="health_problems[]"
                                    id="health_<?php echo $category->lldd_code; ?>"
                                    value="<?php echo htmlspecialchars($category->lldd_code); ?>"
                                    style="margin-right: 0.75rem; transform: scale(1.2);"
                                    <?php echo is_checked('health_problems', $category->lldd_code); ?>>
                                <label for="health_<?php echo $category->lldd_code; ?>"
                                    style="cursor: pointer; flex: 1; margin: 0;">
                                    <?php echo htmlspecialchars($category->user_friendly_name); ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <p style="color: #dc2626; font-style: italic;">No health condition categories found in
                                database.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-group" id="health_most_impact_group" style="display: none;">
                        <label class="form-label" for="health_most_impact">Which disability impacts most on
                            learning?</label>
                        <select name="health_most_impact" id="health_most_impact" class="form-select">
                            <option value=""
                                <?php echo empty(get_existing_value('health_most_impact')) ? ' selected' : ''; ?>>Please
                                select...</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="support_needed">What support would you benefit from?</label>
                        <textarea class="form-textarea" id="support_needed" name="support_needed"
                            placeholder="Please describe any support you might need during your apprenticeship (e.g., accessibility requirements, learning support, equipment needs)..."><?php echo get_existing_value('support_needed'); ?></textarea>
                        <small style="color: #6b7280; font-style: italic;">This field is optional but helps us provide
                            the best support for your learning journey.</small>
                    </div>
                </div>


                <!-- Section 5: Employment -->
                <div class="form-section" data-section="5">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h2 class="section-title">Employment Details</h2>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="form-group">
                            <label class="form-label" for="job_role">Job Role <span class="required">*</span></label>
                            <input type="text" class="form-input" id="job_role" name="job_role" required
                                value="<?php echo get_existing_value('job_role'); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Is this a new or existing role? <span
                                    class="required">*</span></label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" id="role_new" name="role_type" value="New role" required
                                        <?php echo is_checked('role_type', 'New role'); ?>>
                                    <label for="role_new">New role</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" id="role_existing" name="role_type" value="Existing role"
                                        required <?php echo is_checked('role_type', 'Existing role'); ?>>
                                    <label for="role_existing">Existing role</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-grid grid-2">
                        <div class="form-group">
                            <label class="form-label" for="start_date">Start Date <span
                                    class="required">*</span></label>
                            <input type="text" class="form-input" id="start_date" name="start_date"
                                placeholder="DD/MM/YYYY" required
                                value="<?php echo get_existing_value('start_date'); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="contracted_hours">Contracted Hours per Week <span
                                    class="required">*</span></label>
                            <input type="number" class="form-input" id="contracted_hours" name="contracted_hours"
                                min="1" max="48" required value="<?php echo get_existing_value('contracted_hours'); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="identification_form">Form of Identification <span
                                class="required">*</span></label>
                        <select class="form-select" id="identification_form" name="identification_form" required>
                            <option value="">Please Select</option>
                            <option value="Passport" <?php echo is_selected('identification_form', 'Passport'); ?>>
                                Passport</option>
                            <option value="UK Biometric Residence Permit"
                                <?php echo is_selected('identification_form', 'UK Biometric Residence Permit'); ?>>UK
                                Biometric Residence Permit</option>
                            <option value="EU Identity Card"
                                <?php echo is_selected('identification_form', 'EU Identity Card'); ?>>EU Identity Card
                            </option>
                            <option value="Driving Licence"
                                <?php echo is_selected('identification_form', 'Driving Licence'); ?>>Driving Licence
                            </option>
                            <option value="Other" <?php echo is_selected('identification_form', 'Other'); ?>>Other
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="identification_document">Upload Identification Document</label>
                        <div class="file-upload-container">
                            <div class="file-upload-area" id="fileUploadArea">
                                <div class="file-upload-content">
                                    <i class="fas fa-cloud-upload-alt file-upload-icon"></i>
                                    <div class="file-upload-text">
                                        <span class="file-upload-title">Choose a file or drag it here</span>
                                        <span class="file-upload-subtitle">PDF, JPG, PNG files up to 10MB</span>
                                    </div>
                                </div>
                                <input type="file" id="identification_document" name="identification_document"
                                    accept=".pdf,.jpg,.jpeg,.png" class="file-upload-input">
                            </div>
                            <div class="file-upload-feedback" id="fileUploadFeedback" style="display: none;">
                                <div class="file-selected">
                                    <i class="fas fa-file-alt"></i>
                                    <span class="file-name"></span>
                                    <span class="file-size"></span>
                                    <button type="button" class="file-remove" onclick="removeFile()">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <small class="form-help">Please upload a clear, readable copy of your identification document
                            selected above (optional).</small>
                    </div>
                </div>

                <!-- Section 6: Communication Preferences -->
                <div class="form-section" data-section="6">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h2 class="section-title">Communication Preferences</h2>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Are you happy to be contacted by Launch Training Solutions for
                            information about courses, events, and opportunities? <span
                                class="required">*</span></label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" id="contact_yes" name="contact_preference" value="Yes" required
                                    <?php echo is_checked('contact_preference', 'Yes'); ?>>
                                <label for="contact_yes">Yes, I am happy to be contacted</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="contact_no" name="contact_preference" value="No" required
                                    <?php echo is_checked('contact_preference', 'No'); ?>>
                                <label for="contact_no">No, please do not contact me</label>
                            </div>
                        </div>
                        <small style="color: #6b7280; font-style: italic; display: block; margin-top: 0.5rem;">
                            You can change your communication preferences at any time by contacting us. This consent is
                            separate from essential communications about your application and apprenticeship.
                        </small>
                    </div>
                </div>

                <!-- Section 7: Policies & Notices -->
                <div class="form-section" data-section="7">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <h2 class="section-title">Policies & Notices</h2>
                    </div>

                    <div class="form-group">
                        <h4><strong>GDPR and Privacy Notice</strong></h4>
                        <p>Launch Training Solutions is committed to protecting your personal data and complying with the UK General Data Protection Regulation (UK GDPR) and the Data Protection Act 2018. This notice explains how we collect, use, store, and share your personal information as part of your apprenticeship journey.</p>
                    </div>

                    <div class="form-group mt-4">
                        <h4><strong>ILR Privacy Notice</strong></h4>
                        <p>This privacy notice is issued on behalf of the Secretary of State for the Department of Education (DfE) to inform learners about the Individualised Learner Record (ILR) and how their personal information is used in the ILR. Your personal information is used by the DfE to exercise our functions under article 6(1)(e) of the UK GDPR and to meet our statutory responsibilities, including under the Apprenticeships, Skills, Children and Learning Act 2009. Our lawful basis for using your special category personal data is covered under Substantial Public Interest based in law (Article 9(2)(g)) of UK GDPR legislation. This processing is under Section 54 of the Further and Higher Education Act (1992).</p>
                    </div>

                    <div class="form-group mt-4">
                        <h4><strong>GDPR and Privacy Notice</strong></h4>
                        <p>Launch Training Solutions is committed to protecting your personal data and complying with the UK General Data Protection Regulation (UK GDPR) and the Data Protection Act 2018. This notice explains how we collect, use, store, and share your personal information as part of your apprenticeship journey.<br><br>Full details of what data is collected and how it is used, can be found at <a href="https://guidance.submit-learner-data.service.gov.uk/25-26/ilr/ilrprivacynotice" target="_blank">https://guidance.submit-learner-data.service.gov.uk/25-26/ilr/ilrprivacynotice</a><br><br>Full details of how Launch Training Solutions will use your data can be found in our Privacy and Data Protection policies, available at <a href="https://www.magn8.co.uk/policies" target="_blank">https://www.magn8.co.uk/policies</a></p>
                    </div>

                    <div class="form-group mt-4">
                        <h4><strong>LRS Privacy Notice</strong></h4>
                        <p>The Learning Records Service (LRS) collects and uses personal data to create and maintain a Unique Learner Number (ULN) and a Personal Learning Record. This helps record your qualifications and training throughout your education and career. The LRS shares this data securely with authorised organisations such as training providers, awarding bodies, and government agencies involved in funding and regulating education. Your data is used solely to support your learning and ensure accurate record-keeping for education and funding purposes.<br><br>You can read the full LRS Privacy Notice here: <a href="https://www.gov.uk/government/publications/lrs-privacy-notices/lrs-privacy-notice" target="_blank">https://www.gov.uk/government/publications/lrs-privacy-notices/lrs-privacy-notice</a></p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="form-navigation">
                <button type="button" class="btn btn-back" id="prevBtn" onclick="changeSection(-1)"
                    style="display: none;">
                    <i class="fas fa-arrow-left"></i> Back
                </button>
                <button type="button" class="btn btn-primary" id="nextBtn" onclick="changeSection(1)">
                    Continue <i class="fas fa-arrow-right"></i>
                </button>
                <button type="submit" class="btn btn-primary" id="submitBtn" style="display: none;">
                    Submit Application <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Include required libraries -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
    let currentSection = 1;
    const totalSections = 7;

    // Initialize form
    $(document).ready(function() {
        initializeForm();
        initializeHealthConditions();
        initializeValidation();
    });

    function initializeForm() {
        // Radio button interactions
        $('.radio-option').on('click', function() {
            const $input = $(this).find('input[type="radio"]');
            const $group = $input.closest('.form-group').find('.radio-option');

            $group.removeClass('selected');
            $input.prop('checked', true);
            $(this).addClass('selected');
        });

        // File upload functionality
        initializeFileUpload();

        // Title dropdown functionality - show/hide "Other" input
        $('#title').on('change', function() {
            const selectedValue = $(this).val();
            const selectedText = $(this).find('option:selected').text().toLowerCase();
            const $otherGroup = $('#other_title_group');
            const $otherInput = $('#other_title');

            // Check if "Other" option is selected (check by text content)
            if (selectedText.includes('other') && selectedValue !== '') {
                $otherGroup.show();
                $otherInput.attr('required', true);
            } else {
                $otherGroup.hide();
                $otherInput.attr('required', false);
                if (!selectedText.includes('other')) {
                    $otherInput.val(''); // Clear the value when hiding (but not on page load)
                }
            }
        });

        // Initialize the title field on page load
        $('#title').trigger('change');

        // Date formatting for date of birth
        $('#date_of_birth').on('input', function() {
            let value = $(this).val().replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2);
            }
            if (value.length >= 5) {
                value = value.substring(0, 5) + '/' + value.substring(5, 9);
            }
            $(this).val(value);
        });

        // Date formatting for start date
        $('#start_date').on('input', function() {
            let value = $(this).val().replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2);
            }
            if (value.length >= 5) {
                value = value.substring(0, 5) + '/' + value.substring(5, 9);
            }
            $(this).val(value);
        });

        // NI Number formatting
        $('#ni_number').on('input', function() {
            let value = $(this).val().toUpperCase().replace(/\s/g, '');
            $(this).val(value);
        });

        // Phone number formatting
        $('#phone_number, #next_of_kin_contact').on('input', function() {
            $(this).val($(this).val().replace(/[^+\d\s()-]/g, ''));
        });

        // Auto-save functionality (every 30 seconds)
        setInterval(saveFormData, 30000);

        // Load saved data on page load
        loadSavedData();
    }

    function saveFormData() {
        const formData = $('#apprenticeshipForm').serializeArray();
        const dataObject = {};

        formData.forEach(function(item) {
            if (dataObject[item.name]) {
                if (!Array.isArray(dataObject[item.name])) {
                    dataObject[item.name] = [dataObject[item.name]];
                }
                dataObject[item.name].push(item.value);
            } else {
                dataObject[item.name] = item.value;
            }
        });

        // Use unique key based on secure link to prevent data mixing between different forms
        const storageKey = 'apprenticeship_form_data_<?php echo $secureLink; ?>';
        localStorage.setItem(storageKey, JSON.stringify(dataObject));

        // Show auto-save indicator
        showAutoSaveIndicator();
    }

    function loadSavedData() {
        // Use unique key based on secure link to prevent data mixing between different forms
        const storageKey = 'apprenticeship_form_data_<?php echo $secureLink; ?>';
        const savedData = localStorage.getItem(storageKey);
        if (savedData) {
            try {
                const dataObject = JSON.parse(savedData);

                Object.keys(dataObject).forEach(function(key) {
                    const $field = $(`[name="${key}"]`);

                    if ($field.attr('type') === 'radio') {
                        $field.filter(`[value="${dataObject[key]}"]`).prop('checked', true).closest(
                            '.radio-option').addClass('selected');
                    } else if ($field.is('select') || $field.is('input') || $field.is('textarea')) {
                        $field.val(dataObject[key]);
                    }
                });
            } catch (e) {
                console.log('Error loading saved data:', e);
            }
        }
    }

    function showAutoSaveIndicator() {
        const $indicator = $('<div>').css({
            'position': 'fixed',
            'top': '20px',
            'right': '20px',
            'background': '#10b981',
            'color': 'white',
            'padding': '0.5rem 1rem',
            'border-radius': '6px',
            'z-index': '10000',
            'font-size': '0.875rem'
        }).html('<i class="fas fa-check"></i> Auto-saved');

        $('body').append($indicator);

        setTimeout(function() {
            $indicator.remove();
        }, 2000);
    }

    function clearSavedData() {
        // Use unique key based on secure link to prevent data mixing between different forms
        const storageKey = 'apprenticeship_form_data_<?php echo $secureLink; ?>';
        localStorage.removeItem(storageKey);
    }

    function changeSection(direction) {
        if (direction === 1 && currentSection < totalSections) {
            if (validateCurrentSection()) {
                saveFormData(); // Auto-save when moving between sections
                hideSection(currentSection);
                currentSection++;
                showSection(currentSection);
                updateProgress();
                scrollToTop();
            }
        } else if (direction === -1 && currentSection > 1) {
            hideSection(currentSection);
            currentSection--;
            showSection(currentSection);
            updateProgress();
            scrollToTop();
        }
    }

    function scrollToTop() {
        $('html, body').animate({
            scrollTop: $('.form-content').offset().top - 100
        }, 300);
    }

    function showSection(section) {
        $(`.form-section[data-section="${section}"]`).addClass('active');
        updateNavigationButtons();
    }

    function hideSection(section) {
        $(`.form-section[data-section="${section}"]`).removeClass('active');
    }

    function updateProgress() {
        $('.progress-step').each(function(index) {
            const stepNum = index + 1;
            const $circle = $(this).find('.step-circle');
            const $title = $(this).find('.step-title');

            if (stepNum < currentSection) {
                $circle.removeClass('active').addClass('completed');
                $title.removeClass('active');
            } else if (stepNum === currentSection) {
                $circle.removeClass('completed').addClass('active');
                $title.addClass('active');
            } else {
                $circle.removeClass('active completed');
                $title.removeClass('active');
            }
        });
    }

    function updateNavigationButtons() {
        $('#prevBtn').toggle(currentSection > 1);
        $('#nextBtn').toggle(currentSection < totalSections);
        $('#submitBtn').toggle(currentSection === totalSections);
    }

    function validateCurrentSection() {
        const $currentSection = $(`.form-section[data-section="${currentSection}"]`);
        const $requiredFields = $currentSection.find('[required]');
        let isValid = true;

        $requiredFields.removeClass('error');
        $('.radio-option').removeClass('error');

        $requiredFields.each(function() {
            const $field = $(this);

            if ($field.attr('type') === 'radio') {
                const $radioGroup = $currentSection.find(`[name="${$field.attr('name')}"]`);
                const isChecked = $radioGroup.is(':checked');

                if (!isChecked) {
                    isValid = false;
                    $radioGroup.each(function() {
                        $(this).closest('.radio-option').addClass('error');
                    });
                }
            } else if (!$field.val().trim()) {
                isValid = false;
                $field.addClass('error');
            }
        });

        // Special validation for specific fields
        if (currentSection === 1) {
            // Date of birth validation
            const dob = $('#date_of_birth').val();
            if (dob && !isValidDate(dob)) {
                isValid = false;
                $('#date_of_birth').addClass('error');
            }

            // NI Number validation - just check for 9 digits
            const niNumber = $('#ni_number').val();
            if (niNumber && !isValidNINumber(niNumber)) {
                isValid = false;
                $('#ni_number').addClass('error');
            }
        }

        if (currentSection === 5) {
            // Start date validation
            const startDate = $('#start_date').val();
            if (startDate && !isValidDate(startDate)) {
                isValid = false;
                $('#start_date').addClass('error');
            }
        }

        if (!isValid) {
            $('html, body').animate({
                scrollTop: $currentSection.find('.error').first().offset().top - 100
            }, 300);

            showValidationError('Please complete all required fields correctly before proceeding.');
        }

        return isValid;
    }

    function isValidDate(dateString) {
        // Handle multiple date formats: DD/MM/YYYY, DD-MM-YYYY, YYYY-MM-DD
        let regex = /^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/;
        let match = dateString.match(regex);

        if (!match) {
            // Try YYYY-MM-DD format
            regex = /^(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})$/;
            match = dateString.match(regex);
            if (match) {
                // Rearrange for YYYY-MM-DD format
                const year = parseInt(match[1], 10);
                const month = parseInt(match[2], 10);
                const day = parseInt(match[3], 10);

                const date = new Date(year, month - 1, day);
                return date.getFullYear() === year &&
                    date.getMonth() === month - 1 &&
                    date.getDate() === day &&
                    year >= 1900 &&
                    year <= new Date().getFullYear() + 10;
            }
            return false;
        }

        const day = parseInt(match[1], 10);
        const month = parseInt(match[2], 10);
        const year = parseInt(match[3], 10);

        const date = new Date(year, month - 1, day);

        return date.getFullYear() === year &&
            date.getMonth() === month - 1 &&
            date.getDate() === day &&
            year >= 1900 &&
            year <= new Date().getFullYear() + 10;
    }

    function isValidNINumber(niNumber) {
        // Just check for 9 characters (letters or numbers, remove spaces and special characters)
        const alphanumericOnly = niNumber.replace(/[^A-Za-z0-9]/g, '');
        return alphanumericOnly.length === 9;
    }

    function showValidationError(message) {
        const $errorDiv = $('<div>').css({
            'position': 'fixed',
            'top': '20px',
            'right': '20px',
            'background': '#dc2626',
            'color': 'white',
            'padding': '1rem 1.5rem',
            'border-radius': '10px',
            'box-shadow': '0 4px 12px rgba(220, 38, 38, 0.3)',
            'z-index': '10000',
            'font-weight': '500',
            'max-width': '400px'
        }).html(`<i class="fas fa-exclamation-circle"></i> ${message}`);

        $('body').append($errorDiv);

        setTimeout(function() {
            $errorDiv.remove();
        }, 5000);
    }

    function initializeValidation() {
        // Remove error styling when fields are corrected
        $('.form-input, .form-select, .form-textarea').on('input change', function() {
            $(this).removeClass('error');
        });

        $('input[type="radio"]').on('change', function() {
            const $radioGroup = $(`[name="${$(this).attr('name')}"]`);
            $radioGroup.each(function() {
                $(this).closest('.radio-option').removeClass('error');
            });
        });

        // Form submission
        $('#apprenticeshipForm').on('submit', function(e) {
            e.preventDefault();

            if (!validateCurrentSection()) {
                return;
            }

            const $submitBtn = $('#submitBtn');
            $submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Submitting...').prop('disabled', true);

            // Create FormData object to handle file uploads
            const formData = new FormData(this);

            // Submit via AJAX
            $.ajax({
                url: 'submit-index.php',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        // Clear saved data after successful submission
                        clearSavedData();

                        // Redirect to thank you page
                        window.location.href = response.redirect;
                    } else {
                        showValidationError(response.message);
                        $submitBtn.html('Submit Application <i class="fas fa-paper-plane"></i>')
                            .prop('disabled', false);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Submission error:', error);
                    showValidationError(
                        'An error occurred while submitting your application. Please try again.'
                    );
                    $submitBtn.html('Submit Application <i class="fas fa-paper-plane"></i>').prop(
                        'disabled', false);
                }
            });
        });
    }

    // Add visual feedback for progress
    $('.progress-step').on('click', function() {
        const targetSection = $(this).index() + 1;

        if (targetSection < currentSection || validateCurrentSection()) {
            hideSection(currentSection);
            currentSection = targetSection;
            showSection(currentSection);
            updateProgress();
            scrollToTop();
        }
    });


    function initializeHealthConditions() {
        console.log('Initializing health conditions...');

        // Debug: Check if elements exist
        const healthConditionSelect = document.getElementById('health_condition');
        const healthProblemsGroup = document.getElementById('health_problems_group');
        const healthMostImpactGroup = document.getElementById('health_most_impact_group');



        if (!healthConditionSelect) {
            console.error('Health condition select not found!');
            return;
        }

        // Show/hide health problems checkbox group
        $('#health_condition').on('change', function() {
            const $healthProblemsGroup = $('#health_problems_group');
            const $healthMostImpactGroup = $('#health_most_impact_group');
            const selectedValue = $(this).val();

            console.log('Health condition changed to:', selectedValue);

            // Show health problems if "Yes" is selected (code '1' means Yes)
            if (selectedValue && selectedValue == '1') {

                $healthProblemsGroup.show();
            } else {

                $healthProblemsGroup.hide();
                $healthMostImpactGroup.hide();
                $('input[name="health_problems[]"]').prop('checked', false);
                $('#health_most_impact').val('');
            }
        });

        // Update "most impact" dropdown when health problems are selected
        $('input[name="health_problems[]"]').on('change', function() {
            const $healthMostImpactGroup = $('#health_most_impact_group');
            const $healthMostImpactSelect = $('#health_most_impact');
            const checkedBoxes = $('input[name="health_problems[]"]:checked');

            console.log('Health problems checkboxes changed, checked count:', checkedBoxes.length);

            if (checkedBoxes.length > 0) {
                $healthMostImpactGroup.show();

                // Clear and populate the select with checked options
                $healthMostImpactSelect.empty().append('<option value="">Please select...</option>');

                checkedBoxes.each(function() {
                    const value = $(this).val();
                    const text = $(this).next('label').text();
                    $healthMostImpactSelect.append(`<option value="${value}">${text}</option>`);
                });
            } else {
                $healthMostImpactGroup.hide();
                $healthMostImpactSelect.val('');
            }
        });

        // **FIXED: Make entire checkbox option clickable**
        $(document).on('click', '.checkbox-option', function(e) {
            // Prevent double-clicking if user clicks directly on checkbox or label
            if (e.target.type === 'checkbox' || e.target.tagName === 'LABEL') {
                return;
            }

            // Find the checkbox within this option
            const $checkbox = $(this).find('input[type="checkbox"]');

            // Toggle the checkbox
            $checkbox.prop('checked', !$checkbox.prop('checked'));

            // Trigger the change event to update the "most impact" dropdown
            $checkbox.trigger('change');

        });

        // Initialize on page load
        $('#health_condition').trigger('change');
    }

    // File upload functionality
    function initializeFileUpload() {
        const $fileInput = $('#identification_document');
        const $uploadArea = $('#fileUploadArea');
        const $feedback = $('#fileUploadFeedback');

        // Handle file selection
        $fileInput.on('change', function(e) {
            handleFileSelect(e.target.files[0]);
        });

        // Handle drag and drop
        $uploadArea.on('dragover', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).addClass('dragover');
        });

        $uploadArea.on('dragleave', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).removeClass('dragover');
        });

        $uploadArea.on('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).removeClass('dragover');

            const files = e.originalEvent.dataTransfer.files;
            if (files.length > 0) {
                handleFileSelect(files[0]);
            }
        });
    }

    function handleFileSelect(file) {
        if (!file) return;

        // Validate file type
        const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
        if (!allowedTypes.includes(file.type)) {
            showValidationError('Please select a PDF, JPG, or PNG file.');
            return;
        }

        // Validate file size (10MB)
        const maxSize = 10 * 1024 * 1024;
        if (file.size > maxSize) {
            showValidationError('File size must be less than 10MB.');
            return;
        }

        // Update UI
        const $feedback = $('#fileUploadFeedback');
        const $uploadArea = $('#fileUploadArea');

        $feedback.find('.file-name').text(file.name);
        $feedback.find('.file-size').text(formatFileSize(file.size));

        $uploadArea.hide();
        $feedback.show();

        // Remove error styling
        $('#identification_document').removeClass('error');
    }

    function removeFile() {
        const $fileInput = $('#identification_document');
        const $uploadArea = $('#fileUploadArea');
        const $feedback = $('#fileUploadFeedback');

        $fileInput.val('');
        $uploadArea.show();
        $feedback.hide();
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    </script>
</body>

</html>