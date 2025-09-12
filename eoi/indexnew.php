<?php
session_start();
include '../load_api.php';
include '../send-email.php';

function logToLukesLog(...$values)
{
    //define the path to the log file in the root directory
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/eoi_index.log';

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

//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$sid = isset($_SESSION['ls']) && $_SESSION['ls'] ? $_SESSION['ls'] : 0;
$lu = isset($_SESSION['lu']) && $_SESSION['lu'] ? $_SESSION['lu'] : 0;
$ref = isset($_SESSION['ref']) && $_SESSION['ref'] ? $_SESSION['ref'] : 0;

$sid = $sid == 0 && isset($_GET['ls']) ? $_GET['ls'] : $sid;
$lu = $lu == 0 && isset($_GET['lu']) ? $_GET['lu'] : $lu;
$ref = $ref == 0 && isset($_GET['ref']) ? $_GET['ref'] : $ref;

$shortTitle = img_prefix();
$companyName = company_name();
$phoneNumber = phone_number();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['contactForm']) && $_POST['contactForm'] == 'contactForm') {
    $auid = $_POST['auid'];

    // Get employment status
    $employment_status = isset($_POST['employment_status']) ? $_POST['employment_status'] : '';

    if ($employment_status != 'Employer') {
        //checks if dob is above 19
        if (isset($_POST['dob'])) {
            $dob = new DateTime($_POST['dob']);
            $now = new DateTime();
            $interval = $now->diff($dob);
            if ($interval->y >= 19) {
                $older19 = "Yes";
            } else {
                $older19 = "No";
                header('Location: sorry.php');
                exit();
            }
        }

        // Get company name if provided
        $company_name = isset($_POST['company_name']) ? $_POST['company_name'] : '';

        // Handle multiple enquiry types
        if (isset($_POST['enquiry_type']) && is_array($_POST['enquiry_type'])) {
            $enquiry_type = implode(", ", $_POST['enquiry_type']);
        } else {
            $enquiry_type = '';
        }

        // Get CITB registration status
        $citb_registered = isset($_POST['citb_registered']) ? $_POST['citb_registered'] : '';



        // Learner Campaign Round Robin

        $learnerCampaignID = $scdb->get_var("SELECT learnerCampaignID FROM lead_sources WHERE ID = '" . $sid . "';");

        $learnerCampaign = $scdb->get_row("SELECT allUsers, lastUser FROM recruiting_campaigns WHERE ID = '" . $learnerCampaignID . "';");
        $allUsers = unserialize($learnerCampaign->allUsers);

        foreach ($allUsers as $userID) {
            $activeCheck = $scdb->get_var("SELECT availableRecruiter FROM admin_users WHERE userID = '" . $userID . "';");

            if ($activeCheck == 1) {
                $foundUsers[] = $userID;
                if ($userID > $employerCampaign->lastUser && ($userID < $foundUser || $foundUser == 0)) {
                    $foundUser = $userID;
                }
            }
        }

        if ($foundUser == 0 && count($foundUsers) >= 1) {
            $foundUser = min($foundUsers);
        }



        $insertArguments =
            [
                'firstName' => $_POST['first_name'],
                'lastName' => $_POST['last_name'],
                'emailAddress' => $_POST['email_address'],
                'tel' => $_POST['contact_tel'],
                'postcode' => $_POST['postcode'],
                'dob' => $_POST['dob'],
                'older19' => $older19,
                'employmentStatus' => $employment_status,
                'companyName' => $company_name,
                'enquiryType' => $enquiry_type,
                'citbRegistered' => $citb_registered,
                'status' => '1',
                'statusUpdate' => date('Y-m-d G:i:s'),
                'sourceID' => $sid,
                'sourceUser' => $lu,
                'referredBy' => $ref,
                'resourceID' => $foundUser
            ];




        //insert user into lead table
        $inserted = simpleInsert("leads", $insertArguments);

        //associative array for learner fetch
        $learnerConditions = [
            'emailAddress' => $_POST['email_address'],
        ];

        //get the learner so we can pass in there id into the send email and text function
        //and insert them in status history as well as new eoi
        $learnerID = $inserted->ID;

        logToLukesLog($learnerID);

        //associative array for status insert 
        $statusInsert =
            [
                'leadID' => $learnerID,
                'status' => "1"
            ];

        //simple insert for status insert 
        $inserted = simpleInsert("status_history", $statusInsert);

        $onboardingArguments =
            [
                'leadID' => $learnerID,
                'firstName' => $_POST['first_name'],
                'lastName' => $_POST['last_name'],
                'email' => $_POST['email_address'],
                'mobileTel' => $_POST['contact_tel'],
                'dob' => $_POST['dob']
            ];

        $addressArguments =
            [
                'leadID' => $learnerID,
                'line1' => '',
                'postcode' => $_POST['postcode']
            ];


        // Set the status code based on the selected employment status
        if ($employment_status == "Employed" || $employment_status == "Self Employed") {
            $statusCode = 10;
        } else if ($employment_status == "Unemployed") {
            $statusCode = 11;
        }


        $onboardingArguments =
            [
                'leadID' => $learnerID,
                'employmentCode' => $statusCode,
            ];

        $insertedOnboarding = simpleInsert("onboarding_contact_details", $onboardingArguments);
        $insertedAddress = simpleInsert("onboarding_address", $addressArguments);
        $insertedEmployment = simpleInsert("onboarding_employment", $onboardingArguments);

        //call function from send-email - bit deceiving also sends text
        sendEoiEmailNew($learnerID);

        $inserted = $scdb->insert(
            'learner_history',
            [
                'leadID' => $learnerID,
                'action' => "Learner Created",
                'userID' => $auid
            ]
        );
    } else {
        $employerName = isset($_POST['company_name']) ? addslashes($_POST['company_name']) : 'Unknown';
        $contactFirstName = isset($_POST['first_name']) ? addslashes($_POST['first_name']) : '';
        $contactLastName = isset($_POST['last_name']) ? addslashes($_POST['last_name']) : '';
        $contactFullName = $contactFirstName . ' ' . $contactLastName;
        $contactTel = isset($_POST['contact_tel']) ? addslashes($_POST['contact_tel']) : '';
        $contactEmail = isset($_POST['email_address']) ? addslashes($_POST['email_address']) : '';
        $postcode = isset($_POST['postcode']) ? addslashes($_POST['postcode']) : '';

        $inserted = $scdb->insert(
            'employers',
            [
                'companyName' => $employerName,
                'contactName' => serialize($contactFullName),
                'postcode' => $postcode,
                'companyTel' => $contactTel,
                'companyEmail' => $contactEmail,
                'contactTel' => serialize($contactTel),
                'contactEmail' => serialize($contactEmail)
            ]
        );

        $employerID = $scdb->getInsert_Id();

        $inserted = $scdb->insert(
            'employer_contacts',
            [
                'contactEmployer' => $employerID,
                'contactName' => $contactFullName,
                'contactTel' => $contactTel,
                'contactEmail' => $contactEmail
            ]
        );

        // Employer Campaign Round Robin

        $employerCampaignID = $scdb->get_var("SELECT employerCampaignID FROM lead_sources WHERE ID = '" . $sid . "';");

        $employerCampaign = $scdb->get_row("SELECT allUsers, lastUser FROM recruiting_campaigns WHERE ID = '" . $employerCampaignID . "';");
        $allUsers = unserialize($employerCampaign->allUsers);
        $foundUsers = [];
        $foundUser = 0;

        foreach ($allUsers as $userID) {
            $activeCheck = $scdb->get_var("SELECT availableRecruiter FROM admin_users WHERE userID = '" . $userID . "';");

            if ($activeCheck == 1) {
                $foundUsers[] = $userID;
                if ($userID > $employerCampaign->lastUser && ($userID < $foundUser || $foundUser == 0)) {
                    $foundUser = $userID;
                }
            }
        }

        if ($foundUser == 0 && count($foundUsers) >= 1) {
            $foundUser = min($foundUsers);
        }

        if ($foundUser != 0) {
            $updated = $scdb->query("UPDATE recruiting_campaigns SET lastUser = '" . $foundUser . "' WHERE ID = '" . $employerCampaignID . "';");

            $updated = $scdb->query("UPDATE employers SET intID = '" . $foundUser . "' WHERE ID = '" . $employerID . "';");
        }
    }

    header('Location: thank-you.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skills4 Bootcamp - Expression of Interest</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom, #f8f9fa, #eef2f7);
            color: var(--text-color);
            min-height: 100vh;
        }

        .nav-header {
            background-color: #D30047;
            padding: 15px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .logo img {
            max-height: 50px;
        }

        .welcome-container,
        .form-container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            padding: 2.5rem;
            margin-top: 100px;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
        }

        .welcome-header {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 15px;
        }

        .welcome-header:after {
            content: '';
            position: absolute;
            width: 60px;
            height: 3px;
            background-color: var(--primary-color);
            bottom: 0;
            left: 0;
        }

        .welcome-text {
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 0.8rem 2rem;
            font-weight: 600;
            border-radius: 5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        /* Form Styles */
        .form-section {
            margin-bottom: 2rem;
            background-color: #f9f9f9;
            border-radius: 8px;
            padding: 1.5rem;
        }

        .form-section-header {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1.25rem;
            border-bottom: 2px solid #eee;
            padding-bottom: 0.5rem;
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 0.6rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(211, 0, 71, 0.15);
        }

        .form-text {
            color: #6c757d;
            font-size: 0.85rem;
        }

        .form-check {
            margin-bottom: 0.75rem;
            padding: 0.5rem;
            transition: background-color 0.2s;
            border-radius: 5px;
        }

        .form-check:hover {
            background-color: rgba(0, 0, 0, 0.03);
        }

        .custom-radio-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 0.5rem;
        }

        .custom-radio-container {
            flex: 1;
            min-width: 100px;
            position: relative;
        }

        .custom-radio-input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
        }

        .custom-radio-label {
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ddd;
            border-radius: 6px;
            padding: 0.75rem 1rem;
            font-weight: 500;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            height: 100%;
            text-align: center;
        }

        .custom-radio-input:checked+.custom-radio-label {
            border-color: var(--primary-color);
            background-color: rgba(211, 0, 71, 0.05);
            color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        }

        .custom-radio-label:hover {
            border-color: #ccc;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .validation-icon {
            display: none;
            margin-left: 0.5rem;
            font-size: 1.2rem;
            vertical-align: middle;
        }

        .validation-icon.valid {
            color: var(--success-color);
            display: inline-block;
        }

        .validation-icon.warning {
            color: var(--warning-color);
            display: inline-block;
        }

        .validation-icon.invalid {
            color: var(--danger-color);
            display: inline-block;
        }

        .validation-message {
            display: none;
            margin-top: 0.5rem;
            padding: 0.5rem;
            border-radius: 4px;
            font-size: 0.875rem;
        }

        .validation-message.warning {
            background-color: rgba(255, 193, 7, 0.1);
            border: 1px solid rgba(255, 193, 7, 0.2);
            color: #856404;
            display: block;
        }

        .validation-message.invalid {
            background-color: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.2);
            color: #721c24;
            display: block;
        }

        /* Progress indicator */
        .form-progress {
            margin-bottom: 2rem;
        }

        .progress-bar {
            background-color: var(--primary-color);
            transition: width 0.3s ease;
        }

        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-top: 0.5rem;
        }

        .step {
            flex: 1;
            text-align: center;
            font-size: 0.8rem;
            color: #6c757d;
            position: relative;
        }

        .step.active {
            color: var(--primary-color);
            font-weight: 500;
        }

        .step.completed {
            color: var(--success-color);
        }

        .form-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
        }

        .btn-next,
        .btn-prev {
            min-width: 120px;
        }

        .btn-submit {
            background-color: var(--primary-color);
            color: white;
            min-width: 150px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {

            .welcome-container,
            .form-container {
                padding: 1.5rem;
                margin-top: 80px;
            }

            .custom-radio-container {
                min-width: 80px;
            }

            .form-section {
                padding: 1rem;
            }
        }

        @media (max-width: 576px) {
            .custom-radio-group {
                flex-direction: column;
                gap: 5px;
            }

            .custom-radio-container {
                width: 100%;
            }

            .form-navigation {
                flex-direction: column;
                gap: 10px;
            }

            .btn-next,
            .btn-prev,
            .btn-submit {
                width: 100%;
            }
        }

        /* Animation for form transitions */
        .fade-in {
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Hidden by default */
        #eligibilityForm {
            display: none;
        }

        /* Footer */
        footer {
            background-color: #333;
            color: #fff;
            padding: 1.5rem 0;
            margin-top: 2rem;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .footer-logo img {
            max-height: 40px;
            filter: brightness(0) invert(1);
        }

        .footer-links a {
            color: #fff;
            margin: 0 10px;
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: underline;
        }

        .copyright {
            font-size: 0.85rem;
            opacity: 0.8;
            text-align: center;
            margin-top: 1rem;
        }

        @media (max-width: 768px) {
            .footer-content {
                flex-direction: column;
                text-align: center;
            }

            .footer-links {
                margin-top: 1rem;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation Header -->
    <header class="nav-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <img src="https://placeholder.com/wp-content/uploads/2018/10/placeholder-150x50.png" alt="Skills4 Logo">
                </div>
                <nav class="d-none d-md-block">
                    <!-- Additional navigation items can be added here if needed -->
                </nav>
            </div>
        </div>
    </header>

    <!-- Welcome Container -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="welcome-container fade-in" id="welcomeContainer">
                    <h1 class="welcome-header">Welcome to the Skills4 Skills Bootcamp Programme</h1>

                    <p class="welcome-text">
                        Thank you for your interest in the Skills4 Skills Bootcamp programme.
                    </p>

                    <p class="welcome-text">
                        We're delighted you've taken the first step toward developing new skills and enhancing your career prospects. Skills Bootcamps are flexible, government-funded training courses designed to equip you with in-demand skills in growing industries, while also providing direct pathways to employment.
                    </p>

                    <p class="welcome-text">
                        As part of this programme, our team is here to support you throughout your journey, whether you're aiming to enter work, switch careers, or build confidence in a new field.
                    </p>

                    <p class="welcome-text">
                        We'll now guide you through a few high-level eligibility checks to help determine whether you may qualify for this funded opportunity. If your responses suggest that you meet the basic eligibility criteria, you'll be invited to complete a full application form. If not, we'll still provide you with helpful information about alternative programmes and services that may better suit your needs.
                    </p>

                    <div class="alert alert-info">
                        <p class="mb-0"><strong>Data Protection Notice:</strong> By completing this Expression of Interest form, you are providing us with your personal information voluntarily. In doing so, you give your consent for Skills4 to collect, store, and use the details provided for the purpose of contacting you regarding our training programmes and services.</p>

                        <p class="mb-0 mt-2">Your data will be handled securely and in accordance with the UK General Data Protection Regulation (UK GDPR) and Data Protection Act 2018. You have the right to withdraw your consent or request access to your data at any time by contacting us.</p>
                    </div>

                    <div class="text-center mt-4">
                        <button id="startFormButton" class="btn btn-primary btn-lg">
                            Continue to Eligibility Check
                            <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>

                <!-- Eligibility Form Container -->
                <div class="form-container fade-in" id="eligibilityForm">
                    <h2 class="text-center mb-4">Skills Bootcamp Eligibility Check</h2>

                    <!-- Progress Bar -->
                    <div class="form-progress">
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar" role="progressbar" style="width: 10%;" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="step-indicator">
                            <div class="step active">Personal Info</div>
                            <div class="step">Residence</div>
                            <div class="step">Eligibility</div>
                            <div class="step">Review</div>
                        </div>
                    </div>

                    <form id="bootcampEligibilityForm">
                        <!-- Step 1: Personal Information -->
                        <div class="form-step" id="step1">
                            <div class="form-section">
                                <h3 class="form-section-header">Personal Information</h3>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="firstName" class="form-label">First Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="firstName" name="firstName" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="lastName" class="form-label">Last Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="lastName" name="lastName" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control" id="phone" name="phone" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Sector of Interest <span class="text-danger">*</span></label>
                                    <div class="custom-radio-group">
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="sectorPharmacy" name="sector" value="Pharmacy" required>
                                            <label class="custom-radio-label" for="sectorPharmacy">Pharmacy</label>
                                        </div>
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="sectorDental" name="sector" value="Dental">
                                            <label class="custom-radio-label" for="sectorDental">Dental</label>
                                        </div>
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="sectorScience" name="sector" value="Science">
                                            <label class="custom-radio-label" for="sectorScience">Science</label>
                                        </div>
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="sectorAll" name="sector" value="All">
                                            <label class="custom-radio-label" for="sectorAll">All</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="dob" class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="dob" name="dob" required>
                                    <div class="mt-2">
                                        <span id="ageValidation">
                                            <span class="validation-icon" id="ageIcon"><i class="fas fa-check-circle"></i></span>
                                            <span class="ms-2">You are aged 19 or over?</span>
                                        </span>
                                        <div class="validation-message" id="ageMessage"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-navigation">
                                <button type="button" class="btn btn-outline-secondary btn-prev" disabled>
                                    <i class="fas fa-arrow-left me-2"></i> Previous
                                </button>
                                <button type="button" class="btn btn-primary btn-next" id="toStep2">
                                    Next <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 2: Residence Information -->
                        <div class="form-step" id="step2" style="display: none;">
                            <div class="form-section">
                                <h3 class="form-section-header">Residence Information</h3>

                                <div class="mb-4">
                                    <label for="postcode" class="form-label">Postcode <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="postcode" name="postcode" required placeholder="e.g. M1 1AA">
                                    <div class="mt-2">
                                        <span id="postcodeValidation">
                                            <span class="validation-icon" id="postcodeIcon"><i class="fas fa-check-circle"></i></span>
                                            <span class="ms-2">Your home address falls within our funded residents area?</span>
                                        </span>
                                        <div class="validation-message" id="postcodeMessage"></div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Right to Work: You have the right to live and work in the UK? <span class="text-danger">*</span></label>
                                    <div class="custom-radio-group">
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="rightToWorkYes" name="rightToWork" value="Yes" required>
                                            <label class="custom-radio-label" for="rightToWorkYes">Yes</label>
                                        </div>
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="rightToWorkNo" name="rightToWork" value="No">
                                            <label class="custom-radio-label" for="rightToWorkNo">No</label>
                                        </div>
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="rightToWorkNotSure" name="rightToWork" value="Not Sure">
                                            <label class="custom-radio-label" for="rightToWorkNotSure">Not Sure</label>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <span id="rightToWorkValidation">
                                            <span class="validation-icon" id="rightToWorkIcon"><i class="fas fa-check-circle"></i></span>
                                        </span>
                                        <div class="validation-message" id="rightToWorkMessage"></div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Residency: You have been ordinarily resident in the UK (or eligible country) for the past 3 years? <span class="text-danger">*</span></label>
                                    <div class="custom-radio-group">
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="residencyYes" name="residency" value="Yes" required>
                                            <label class="custom-radio-label" for="residencyYes">Yes</label>
                                        </div>
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="residencyNo" name="residency" value="No">
                                            <label class="custom-radio-label" for="residencyNo">No</label>
                                        </div>
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="residencyNotSure" name="residency" value="Not Sure">
                                            <label class="custom-radio-label" for="residencyNotSure">Not Sure</label>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <span id="residencyValidation">
                                            <span class="validation-icon" id="residencyIcon"><i class="fas fa-check-circle"></i></span>
                                        </span>
                                        <div class="validation-message" id="residencyMessage"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-navigation">
                                <button type="button" class="btn btn-outline-secondary btn-prev" id="toStep1">
                                    <i class="fas fa-arrow-left me-2"></i> Previous
                                </button>
                                <button type="button" class="btn btn-primary btn-next" id="toStep3">
                                    Next <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 3: Eligibility Information -->
                        <div class="form-step" id="step3" style="display: none;">
                            <div class="form-section">
                                <h3 class="form-section-header">Eligibility & Commitment</h3>

                                <div class="mb-4">
                                    <label class="form-label">Motivation to Learn: You are committed to completing the course? <span class="text-danger">*</span></label>
                                    <div class="custom-radio-group">
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="motivationYes" name="motivation" value="Yes" required>
                                            <label class="custom-radio-label" for="motivationYes">Yes</label>
                                        </div>
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="motivationNo" name="motivation" value="No">
                                            <label class="custom-radio-label" for="motivationNo">No</label>
                                        </div>
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="motivationNotSure" name="motivation" value="Not Sure">
                                            <label class="custom-radio-label" for="motivationNotSure">Not Sure</label>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <span id="motivationValidation">
                                            <span class="validation-icon" id="motivationIcon"><i class="fas fa-check-circle"></i></span>
                                        </span>
                                        <div class="validation-message" id="motivationMessage"></div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Employment Focus: You are looking to enter work, switch careers, or build confidence in a new field quickly after completing the bootcamp? <span class="text-danger">*</span></label>
                                    <div class="custom-radio-group">
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="employmentFocusYes" name="employmentFocus" value="Yes" required>
                                            <label class="custom-radio-label" for="employmentFocusYes">Yes</label>
                                        </div>
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="employmentFocusNo" name="employmentFocus" value="No">
                                            <label class="custom-radio-label" for="employmentFocusNo">No</label>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <span id="employmentFocusValidation">
                                            <span class="validation-icon" id="employmentFocusIcon"><i class="fas fa-check-circle"></i></span>
                                        </span>
                                        <div class="validation-message" id="employmentFocusMessage"></div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Not in Full-Time Education: You are not currently in full-time education? <span class="text-danger">*</span></label>
                                    <div class="form-text mb-2">If you are in full-time education currently, you may not be eligible to be funded to participate in this programme. We can check this for you when we gather more information.</div>
                                    <div class="custom-radio-group">
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="fullTimeEducationYes" name="notInFullTimeEducation" value="Yes" required>
                                            <label class="custom-radio-label" for="fullTimeEducationYes">Yes (Not in full-time education)</label>
                                        </div>
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="fullTimeEducationNo" name="notInFullTimeEducation" value="No">
                                            <label class="custom-radio-label" for="fullTimeEducationNo">No (I am in full-time education)</label>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <span id="fullTimeEducationValidation">
                                            <span class="validation-icon" id="fullTimeEducationIcon"><i class="fas fa-check-circle"></i></span>
                                        </span>
                                        <div class="validation-message" id="fullTimeEducationMessage"></div>
                                    </div>
                                </div>


                                <div class="mb-4">
                                    <label class="form-label">Previous Skills Bootcamp: You have not participated or completed in a skills bootcamp within the last 12 months? <span class="text-danger">*</span></label>
                                    <div class="form-text mb-2">If you have participated in a skills bootcamp programme before, you may not be eligible to be funded to participate in this programme. We can check this for you when we gather more information.</div>
                                    <div class="custom-radio-group">
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="previousBootcampYes" name="noPreviousBootcamp" value="Yes" required>
                                            <label class="custom-radio-label" for="previousBootcampYes">Yes (Have not participated)</label>
                                        </div>
                                        <div class="custom-radio-container">
                                            <input type="radio" class="custom-radio-input" id="previousBootcampNo" name="noPreviousBootcamp" value="No">
                                            <div class="custom-radio-group">
                                                <div class="custom-radio-container">
                                                    <input type="radio" class="custom-radio-input" id="previousBootcampYes" name="noPreviousBootcamp" value="Yes" required>
                                                    <label class="custom-radio-label" for="previousBootcampYes">Yes (Have not participated)</label>
                                                </div>
                                                <div class="custom-radio-container">
                                                    <input type="radio" class="custom-radio-input" id="previousBootcampNo" name="noPreviousBootcamp" value="No">
                                                    <label class="custom-radio-label" for="previousBootcampNo">No (Have participated)</label>
                                                </div>
                                                <div class="custom-radio-container">
                                                    <input type="radio" class="custom-radio-input" id="previousBootcampNotSure" name="noPreviousBootcamp" value="Not Sure">
                                                    <label class="custom-radio-label" for="previousBootcampNotSure">Not Sure</label>
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <span id="previousBootcampValidation">
                                                    <span class="validation-icon" id="previousBootcampIcon"><i class="fas fa-check-circle"></i></span>
                                                </span>
                                                <div class="validation-message" id="previousBootcampMessage"></div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Digital Access: Do you have access to a device that can access the internet and Microsoft Apps, for example Teams? <span class="text-danger">*</span></label>
                                            <div class="custom-radio-group">
                                                <div class="custom-radio-container">
                                                    <input type="radio" class="custom-radio-input" id="digitalAccessYes" name="digitalAccess" value="Yes" required>
                                                    <label class="custom-radio-label" for="digitalAccessYes">Yes</label>
                                                </div>
                                                <div class="custom-radio-container">
                                                    <input type="radio" class="custom-radio-input" id="digitalAccessNo" name="digitalAccess" value="No">
                                                    <label class="custom-radio-label" for="digitalAccessNo">No</label>
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <span id="digitalAccessValidation">
                                                    <span class="validation-icon" id="digitalAccessIcon"><i class="fas fa-check-circle"></i></span>
                                                </span>
                                                <div class="validation-message" id="digitalAccessMessage"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-navigation">
                                        <button type="button" class="btn btn-outline-secondary btn-prev" id="toStep2From3">
                                            <i class="fas fa-arrow-left me-2"></i> Previous
                                        </button>
                                        <button type="button" class="btn btn-primary btn-next" id="toStep4">
                                            Next <i class="fas fa-arrow-right ms-2"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Step 4: Review and Submit -->
                                <div class="form-step" id="step4" style="display: none;">
                                    <div class="form-section">
                                        <h3 class="form-section-header">Review Your Information</h3>

                                        <div id="eligibilitySummary" class="mb-4">
                                            <!-- This will be filled dynamically by JavaScript -->
                                        </div>

                                        <div id="overallEligibilityStatus" class="alert mb-4">
                                            <!-- This will be filled dynamically by JavaScript -->
                                        </div>

                                        <div class="mb-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="consentCheckbox" required>
                                                <label class="form-check-label" for="consentCheckbox">
                                                    By checking this box, I acknowledge that I will be contacted by a member of the Skills4 team. I agree to be automatically opted into email communications from Skills4. I also agree to the terms of the <a href="#" target="_blank">Privacy Policy</a>.
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-navigation">
                                        <button type="button" class="btn btn-outline-secondary btn-prev" id="toStep3From4">
                                            <i class="fas fa-arrow-left me-2"></i> Previous
                                        </button>
                                        <button type="submit" class="btn btn-primary btn-submit" id="submitBtn">
                                            Submit Application
                                        </button>
                                    </div>
                                </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <img src="https://placeholder.com/wp-content/uploads/2018/10/placeholder-150x50.png" alt="Skills4 Logo">
                </div>
                <div class="footer-links">
                    <a href="#">About Us</a>
                    <a href="#">Programmes</a>
                    <a href="#">Contact</a>
                    <a href="#">Privacy Policy</a>
                </div>
            </div>
            <div class="copyright">
                © 2025 Skills4. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Bootstrap & jQuery Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Form Validation & Logic Script -->
    <script>
        $(document).ready(function() {
            // Welcome page to form transition
            $("#startFormButton").click(function() {
                $("#welcomeContainer").hide();
                $("#eligibilityForm").fadeIn(500);
            });

            // Navigation between steps
            $("#toStep2").click(function() {
                if (validateStep1()) {
                    $("#step1").hide();
                    $("#step2").fadeIn(300);
                    $(".progress-bar").css("width", "40%");
                    updateStepIndicator(2);
                }
            });

            $("#toStep1").click(function() {
                $("#step2").hide();
                $("#step1").fadeIn(300);
                $(".progress-bar").css("width", "10%");
                updateStepIndicator(1);
            });

            $("#toStep3").click(function() {
                if (validateStep2()) {
                    $("#step2").hide();
                    $("#step3").fadeIn(300);
                    $(".progress-bar").css("width", "70%");
                    updateStepIndicator(3);
                }
            });

            $("#toStep2From3").click(function() {
                $("#step3").hide();
                $("#step2").fadeIn(300);
                $(".progress-bar").css("width", "40%");
                updateStepIndicator(2);
            });

            $("#toStep4").click(function() {
                if (validateStep3()) {
                    $("#step3").hide();
                    $("#step4").fadeIn(300);
                    $(".progress-bar").css("width", "100%");
                    updateStepIndicator(4);
                    generateSummary();
                }
            });

            $("#toStep3From4").click(function() {
                $("#step4").hide();
                $("#step3").fadeIn(300);
                $(".progress-bar").css("width", "70%");
                updateStepIndicator(3);
            });

            // Update step indicator
            function updateStepIndicator(stepNumber) {
                $(".step").removeClass("active completed");
                for (let i = 1; i <= 4; i++) {
                    if (i < stepNumber) {
                        $(`.step:nth-child(${i})`).addClass("completed");
                    } else if (i === stepNumber) {
                        $(`.step:nth-child(${i})`).addClass("active");
                    }
                }
            }

            // Age Validation (19+)
            $("#dob").change(function() {
                validateAge();
            });

            function validateAge() {
                const dobValue = $("#dob").val();
                if (!dobValue) return false;

                const dobDate = new Date(dobValue);
                const today = new Date();

                // Current funding year start (August 31 of current year)
                const fundingYearStart = new Date(today.getFullYear(), 7, 31); // Month is 0-indexed, so 7 = August

                // If today is before August 31 of current year, use last year's date
                if (today < fundingYearStart) {
                    fundingYearStart.setFullYear(fundingYearStart.getFullYear() - 1);
                }

                // Calculate age on the funding year start date
                let age = fundingYearStart.getFullYear() - dobDate.getFullYear();
                const monthDifference = fundingYearStart.getMonth() - dobDate.getMonth();

                if (monthDifference < 0 || (monthDifference === 0 && fundingYearStart.getDate() < dobDate.getDate())) {
                    age--;
                }

                const ageIcon = $("#ageIcon");
                const ageMessage = $("#ageMessage");

                if (age >= 19) {
                    ageIcon.html('<i class="fas fa-check-circle"></i>').addClass("valid").removeClass("warning invalid");
                    ageMessage.text("").removeClass("warning invalid");
                    return true;
                } else {
                    ageIcon.html('<i class="fas fa-times-circle"></i>').addClass("invalid").removeClass("warning valid");
                    ageMessage.text("You must be 19 or older to be eligible for this programme. Please contact us for alternative opportunities.").addClass("invalid").removeClass("warning");
                    return false;
                }
            }

            // Postcode Validation (simulated)
            $("#postcode").on("blur", function() {
                validatePostcode();
            });

            function validatePostcode() {
                const postcode = $("#postcode").val().trim();
                if (!postcode) return false;

                // Simulated postcode validation - in a real implementation, this would check against a database
                // This is just for demonstration purposes
                const validPostcodes = ["M1", "M2", "M3", "M4", "OL", "SK", "BL", "WA", "L"];

                const postcodeIcon = $("#postcodeIcon");
                const postcodeMessage = $("#postcodeMessage");

                // Simple check if postcode starts with any of the valid areas
                const isValid = validPostcodes.some(prefix => postcode.toUpperCase().startsWith(prefix));

                if (isValid) {
                    postcodeIcon.html('<i class="fas fa-check-circle"></i>').addClass("valid").removeClass("warning invalid");
                    postcodeMessage.text("").removeClass("warning invalid");
                    return true;
                } else {
                    postcodeIcon.html('<i class="fas fa-times-circle"></i>').addClass("invalid").removeClass("warning valid");
                    postcodeMessage.text("Your postcode appears to be outside our funded area. We may still be able to help - please submit the form and we'll contact you to discuss options.").addClass("invalid").removeClass("warning");
                    return false;
                }
            }

            // Right to Work validation
            $("input[name='rightToWork']").change(function() {
                validateRightToWork();
            });

            function validateRightToWork() {
                const rightToWork = $("input[name='rightToWork']:checked").val();
                if (!rightToWork) return false;

                const rightToWorkIcon = $("#rightToWorkIcon");
                const rightToWorkMessage = $("#rightToWorkMessage");

                if (rightToWork === "Yes") {
                    rightToWorkIcon.html('<i class="fas fa-check-circle"></i>').addClass("valid").removeClass("warning invalid");
                    rightToWorkMessage.text("").removeClass("warning invalid");
                    return true;
                } else if (rightToWork === "Not Sure") {
                    rightToWorkIcon.html('<i class="fas fa-exclamation-circle"></i>').addClass("warning").removeClass("valid invalid");
                    rightToWorkMessage.text("You've indicated you're unsure if you have the right to work in the UK. You can continue with your application, but further checks will be needed.").addClass("warning").removeClass("invalid");
                    return true; // Allow to continue but with warning
                } else {
                    rightToWorkIcon.html('<i class="fas fa-times-circle"></i>').addClass("invalid").removeClass("warning valid");
                    rightToWorkMessage.text("Having the right to work in the UK is a requirement for this programme. Please contact us for alternative options.").addClass("invalid").removeClass("warning");
                    return false;
                }
            }

            // Residency validation
            $("input[name='residency']").change(function() {
                validateResidency();
            });

            function validateResidency() {
                const residency = $("input[name='residency']:checked").val();
                if (!residency) return false;

                const residencyIcon = $("#residencyIcon");
                const residencyMessage = $("#residencyMessage");

                if (residency === "Yes") {
                    residencyIcon.html('<i class="fas fa-check-circle"></i>').addClass("valid").removeClass("warning invalid");
                    residencyMessage.text("").removeClass("warning invalid");
                    return true;
                } else if (residency === "Not Sure") {
                    residencyIcon.html('<i class="fas fa-exclamation-circle"></i>').addClass("warning").removeClass("valid invalid");
                    residencyMessage.text("You've indicated you're unsure about your residency status. You can continue with your application, but further checks will be needed.").addClass("warning").removeClass("invalid");
                    return true; // Allow to continue but with warning
                } else {
                    residencyIcon.html('<i class="fas fa-times-circle"></i>').addClass("invalid").removeClass("warning valid");
                    residencyMessage.text("Being ordinarily resident in the UK (or eligible country) for the past 3 years is a requirement for this programme. Please contact us for alternative options.").addClass("invalid").removeClass("warning");
                    return false;
                }
            }

            // Motivation validation
            $("input[name='motivation']").change(function() {
                validateMotivation();
            });

            function validateMotivation() {
                const motivation = $("input[name='motivation']:checked").val();
                if (!motivation) return false;

                const motivationIcon = $("#motivationIcon");
                const motivationMessage = $("#motivationMessage");

                if (motivation === "Yes") {
                    motivationIcon.html('<i class="fas fa-check-circle"></i>').addClass("valid").removeClass("warning invalid");
                    motivationMessage.text("").removeClass("warning invalid");
                    return true;
                } else if (motivation === "Not Sure") {
                    motivationIcon.html('<i class="fas fa-exclamation-circle"></i>').addClass("warning").removeClass("valid invalid");
                    motivationMessage.text("Commitment to completing the course is important for success. Please consider if you can fully engage with the programme.").addClass("warning").removeClass("invalid");
                    return true; // Allow to continue but with warning
                } else {
                    motivationIcon.html('<i class="fas fa-times-circle"></i>').addClass("invalid").removeClass("warning valid");
                    motivationMessage.text("Commitment to completing the course is a requirement for this programme. Please contact us to discuss your options.").addClass("invalid").removeClass("warning");
                    return false;
                }
            }

            // Employment Focus validation
            $("input[name='employmentFocus']").change(function() {
                validateEmploymentFocus();
            });

            function validateEmploymentFocus() {
                const employmentFocus = $("input[name='employmentFocus']:checked").val();
                if (!employmentFocus) return false;

                const employmentFocusIcon = $("#employmentFocusIcon");
                const employmentFocusMessage = $("#employmentFocusMessage");

                if (employmentFocus === "Yes") {
                    employmentFocusIcon.html('<i class="fas fa-check-circle"></i>').addClass("valid").removeClass("warning invalid");
                    employmentFocusMessage.text("").removeClass("warning invalid");
                    return true;
                } else {
                    employmentFocusIcon.html('<i class="fas fa-times-circle"></i>').addClass("invalid").removeClass("warning valid");
                    employmentFocusMessage.text("This programme is designed for individuals looking to enter work, switch careers, or build confidence in a new field. Please contact us to discuss other options.").addClass("invalid").removeClass("warning");
                    return false;
                }
            }

            // Not in Full-Time Education validation
            $("input[name='notInFullTimeEducation']").change(function() {
                validateFullTimeEducation();
            });

            function validateFullTimeEducation() {
                const notInFullTimeEducation = $("input[name='notInFullTimeEducation']:checked").val();
                if (!notInFullTimeEducation) return false;

                const fullTimeEducationIcon = $("#fullTimeEducationIcon");
                const fullTimeEducationMessage = $("#fullTimeEducationMessage");

                if (notInFullTimeEducation === "Yes") { // Not in full-time education
                    fullTimeEducationIcon.html('<i class="fas fa-check-circle"></i>').addClass("valid").removeClass("warning invalid");
                    fullTimeEducationMessage.text("").removeClass("warning invalid");
                    return true;
                } else {
                    fullTimeEducationIcon.html('<i class="fas fa-times-circle"></i>').addClass("invalid").removeClass("warning valid");
                    fullTimeEducationMessage.text("Being out of full-time education is typically a requirement for this programme. Please contact us to discuss your specific situation.").addClass("invalid").removeClass("warning");
                    return false;
                }
            }

            // Previous Skills Bootcamp validation
            $("input[name='noPreviousBootcamp']").change(function() {
                validatePreviousBootcamp();
            });

            function validatePreviousBootcamp() {
                const noPreviousBootcamp = $("input[name='noPreviousBootcamp']:checked").val();
                if (!noPreviousBootcamp) return false;

                const previousBootcampIcon = $("#previousBootcampIcon");
                const previousBootcampMessage = $("#previousBootcampMessage");

                if (noPreviousBootcamp === "Yes") { // Has not participated
                    previousBootcampIcon.html('<i class="fas fa-check-circle"></i>').addClass("valid").removeClass("warning invalid");
                    previousBootcampMessage.text("").removeClass("warning invalid");
                    return true;
                } else if (noPreviousBootcamp === "Not Sure") {
                    previousBootcampIcon.html('<i class="fas fa-exclamation-circle"></i>').addClass("warning").removeClass("valid invalid");
                    previousBootcampMessage.text("You've indicated you're unsure if you've participated in a Skills Bootcamp before. Further checks will be needed to determine your eligibility.").addClass("warning").removeClass("invalid");
                    return true; // Allow to continue but with warning
                } else {
                    previousBootcampIcon.html('<i class="fas fa-exclamation-circle"></i>').addClass("warning").removeClass("valid invalid");
                    previousBootcampMessage.text("You've indicated that you have participated in a Skills Bootcamp within the last 12 months. Further checks will be needed to determine your eligibility.").addClass("warning").removeClass("invalid");
                    return true; // Allow to continue but with warning
                }
            }

            // Digital Access validation
            $("input[name='digitalAccess']").change(function() {
                validateDigitalAccess();
            });

            function validateDigitalAccess() {
                const digitalAccess = $("input[name='digitalAccess']:checked").val();
                if (!digitalAccess) return false;

                const digitalAccessIcon = $("#digitalAccessIcon");
                const digitalAccessMessage = $("#digitalAccessMessage");

                if (digitalAccess === "Yes") {
                    digitalAccessIcon.html('<i class="fas fa-check-circle"></i>').addClass("valid").removeClass("warning invalid");
                    digitalAccessMessage.text("").removeClass("warning invalid");
                    return true;
                } else {
                    digitalAccessIcon.html('<i class="fas fa-times-circle"></i>').addClass("invalid").removeClass("warning valid");
                    digitalAccessMessage.text("Digital access is required for participation in this programme. Please contact us to discuss potential support options.").addClass("invalid").removeClass("warning");
                    return false;
                }
            }

            // Step validation functions
            function validateStep1() {
                let isValid = true;

                // Check required fields
                $("#step1 input[required]").each(function() {
                    if ($(this).val() === "") {
                        $(this).addClass("is-invalid");
                        isValid = false;
                    } else {
                        $(this).removeClass("is-invalid");
                    }
                });

                // Check radio buttons
                if (!$("input[name='sector']:checked").val()) {
                    $("input[name='sector']").first().addClass("is-invalid");
                    isValid = false;
                } else {
                    $("input[name='sector']").removeClass("is-invalid");
                }

                // Validate age
                if (!validateAge()) {
                    isValid = false;
                }

                return isValid;
            }

            function validateStep2() {
                let isValid = true;

                // Check required fields
                $("#step2 input[required]").each(function() {
                    if ($(this).val() === "") {
                        $(this).addClass("is-invalid");
                        isValid = false;
                    } else {
                        $(this).removeClass("is-invalid");
                    }
                });

                // Check radio buttons
                if (!$("input[name='rightToWork']:checked").val()) {
                    $("input[name='rightToWork']").first().addClass("is-invalid");
                    isValid = false;
                } else {
                    $("input[name='rightToWork']").removeClass("is-invalid");

                    // Validate right to work answer
                    if ($("input[name='rightToWork']:checked").val() === "No") {
                        isValid = false;
                    }
                }

                if (!$("input[name='residency']:checked").val()) {
                    $("input[name='residency']").first().addClass("is-invalid");
                    isValid = false;
                } else {
                    $("input[name='residency']").removeClass("is-invalid");

                    // Validate residency answer
                    if ($("input[name='residency']:checked").val() === "No") {
                        isValid = false;
                    }
                }

                // Validate postcode
                validatePostcode();

                return isValid;
            }

            function validateStep3() {
                let isValid = true;

                // Check radio buttons
                if (!$("input[name='motivation']:checked").val()) {
                    $("input[name='motivation']").first().addClass("is-invalid");
                    isValid = false;
                } else {
                    $("input[name='motivation']").removeClass("is-invalid");

                    // Validate motivation answer
                    if ($("input[name='motivation']:checked").val() === "No") {
                        isValid = false;
                    }
                }

                if (!$("input[name='employmentFocus']:checked").val()) {
                    $("input[name='employmentFocus']").first().addClass("is-invalid");
                    isValid = false;
                } else {
                    $("input[name='employmentFocus']").removeClass("is-invalid");

                    // Validate employment focus answer
                    if ($("input[name='employmentFocus']:checked").val() === "No") {
                        isValid = false;
                    }
                }

                if (!$("input[name='notInFullTimeEducation']:checked").val()) {
                    $("input[name='notInFullTimeEducation']").first().addClass("is-invalid");
                    isValid = false;
                } else {
                    $("input[name='notInFullTimeEducation']").removeClass("is-invalid");

                    // Validate not in full-time education answer
                    if ($("input[name='notInFullTimeEducation']:checked").val() === "No") {
                        isValid = false;
                    }
                }

                if (!$("input[name='noPreviousBootcamp']:checked").val()) {
                    $("input[name='noPreviousBootcamp']").first().addClass("is-invalid");
                    isValid = false;
                } else {
                    $("input[name='noPreviousBootcamp']").removeClass("is-invalid");
                }

                if (!$("input[name='digitalAccess']:checked").val()) {
                    $("input[name='digitalAccess']").first().addClass("is-invalid");
                    isValid = false;
                } else {
                    $("input[name='digitalAccess']").removeClass("is-invalid");

                    // Validate digital access answer
                    if ($("input[name='digitalAccess']:checked").val() === "No") {
                        isValid = false;
                    }
                }

                return isValid;
            }

            // Generate summary for review step
            function generateSummary() {
                const summaryContainer = $("#eligibilitySummary");
                const overallStatusContainer = $("#overallEligibilityStatus");

                let summaryHtml = `
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Personal Information</h4>
                            <p><strong>Name:</strong> ${$("#firstName").val()} ${$("#lastName").val()}</p>
                            <p><strong>Email:</strong> ${$("#email").val()}</p>
                            <p><strong>Phone:</strong> ${$("#phone").val()}</p>
                            <p><strong>Date of Birth:</strong> ${$("#dob").val()}</p>
                            <p><strong>Sector of Interest:</strong> ${$("input[name='sector']:checked").val()}</p>
                            <p><strong>Postcode:</strong> ${$("#postcode").val()}</p>
                        </div>
                        <div class="col-md-6">
                            <h4>Eligibility Criteria</h4>
                            <p><strong>Right to Work in UK:</strong> ${$("input[name='rightToWork']:checked").val()}</p>
                            <p><strong>UK Resident for 3+ Years:</strong> ${$("input[name='residency']:checked").val()}</p>
                            <p><strong>Committed to Completing Course:</strong> ${$("input[name='motivation']:checked").val()}</p>
                            <p><strong>Employment/Career Focus:</strong> ${$("input[name='employmentFocus']:checked").val()}</p>
                            <p><strong>Not in Full-Time Education:</strong> ${$("input[name='notInFullTimeEducation']:checked").val() === "Yes" ? "Confirmed" : "No"}</p>
                            <p><strong>Not Recently Completed Bootcamp:</strong> ${$("input[name='noPreviousBootcamp']:checked").val() === "Yes" ? "Confirmed" : "Needs verification"}</p>
                            <p><strong>Has Digital Access:</strong> ${$("input[name='digitalAccess']:checked").val()}</p>
                        </div>
                    </div>
                `;

                summaryContainer.html(summaryHtml);

                // Determine overall eligibility status
                let isEligible = true;
                let hasWarnings = false;

                // Age check
                if (!validateAge()) isEligible = false;

                // Right to Work check
                if ($("input[name='rightToWork']:checked").val() === "No") {
                    isEligible = false;
                } else if ($("input[name='rightToWork']:checked").val() === "Not Sure") {
                    hasWarnings = true;
                }

                // Residency check
                if ($("input[name='residency']:checked").val() === "No") {
                    isEligible = false;
                } else if ($("input[name='residency']:checked").val() === "Not Sure") {
                    hasWarnings = true;
                }

                // Motivation check
                if ($("input[name='motivation']:checked").val() === "No") {
                    isEligible = false;
                } else if ($("input[name='motivation']:checked").val() === "Not Sure") {
                    hasWarnings = true;
                }

                // Employment Focus check
                if ($("input[name='employmentFocus']:checked").val() === "No") {
                    isEligible = false;
                }

                // Not in Full-Time Education check
                if ($("input[name='notInFullTimeEducation']:checked").val() === "No") {
                    isEligible = false;
                }

                // Previous Bootcamp check
                if ($("input[name='noPreviousBootcamp']:checked").val() === "No" ||
                    $("input[name='noPreviousBootcamp']:checked").val() === "Not Sure") {
                    hasWarnings = true;
                }

                // Digital Access check
                if ($("input[name='digitalAccess']:checked").val() === "No") {
                    isEligible = false;
                }

                // Set status message
                if (isEligible && !hasWarnings) {
                    overallStatusContainer.html(`
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-3" style="font-size: 2rem;"></i>
                            <div>
                                <h4 class="mb-1">You appear to be eligible!</h4>
                                <p class="mb-0">Based on the information you've provided, you meet the basic eligibility criteria for the Skills Bootcamp programme. Please review your information, check the consent box, and submit your application.</p>
                            </div>
                        </div>
                    `).removeClass("alert-warning alert-danger").addClass("alert-success");
                } else if (isEligible && hasWarnings) {
                    overallStatusContainer.html(`
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-circle text-warning me-3" style="font-size: 2rem;"></i>
                            <div>
                                <h4 class="mb-1">Further verification needed</h4>
                                <p class="mb-0">Based on the information you've provided, you may be eligible, but we'll need to verify some details. Please review your information, check the consent box, and submit your application. A member of our team will contact you to discuss your eligibility further.</p>
                            </div>
                        </div>
                    `).removeClass("alert-success alert-danger").addClass("alert-warning");
                } else {
                    overallStatusContainer.html(`
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle text-danger me-3" style="font-size: 2rem;"></i>
                            <div>
                                <h4 class="mb-1">You may not be eligible</h4>
                                <p class="mb-0">Based on the information you've provided, you may not meet the basic eligibility criteria for this specific Skills Bootcamp programme. However, we still encourage you to submit your application, as we may be able to suggest alternative programmes that better suit your circumstances. A member of our team will contact you to discuss your options.</p>
                            </div>
                        </div>
                    `).removeClass("alert-success alert-warning").addClass("alert-danger");
                }
            }

            // Form submission
            $("#bootcampEligibilityForm").submit(function(e) {
                e.preventDefault();

                if (!$("#consentCheckbox").prop("checked")) {
                    alert("Please check the consent checkbox to proceed.");
                    return;
                }

                // Simulate form submission
                $("#submitBtn").html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...').prop("disabled", true);

                // In a real implementation, you would send the form data to the server here
                setTimeout(function() {
                    // Simulate successful submission
                    $("#eligibilityForm").html(`
                        <div class="text-center py-5">
                            <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                                <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                                <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                            </svg>
                            
                            <h2>Thank You!</h2>
                            <p class="lead">Your expression of interest has been submitted successfully.</p>
                            <p>A member of our team will review your application and contact you shortly.</p>
                            
                            <div class="mt-4">
                                <a href="#" class="btn btn-primary">Return to Homepage</a>
                            </div>
                        </div>
                    `);
                }, 2000);
            });
        });
    </script>
</body>

</html>