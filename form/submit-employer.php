<?php
include "../load_api.php";

$employer = isset($_POST['employer']) ? addslashes($_POST['employer']) : "";
$orgType = isset($_POST['orgType']) ? addslashes($_POST['orgType']) : "";
$website = isset($_POST['website']) ? addslashes($_POST['website']) : "";
$employees = isset($_POST['employees']) ? addslashes($_POST['employees']) : 0;
$address1 = isset($_POST['address1']) ? addslashes($_POST['address1']) : "";
$address2 = isset($_POST['address2']) ? addslashes($_POST['address2']) : "";
$postcode = isset($_POST['postcode']) ? addslashes($_POST['postcode']) : "";
$contactFirstName = isset($_POST['contactFirstName']) ? addslashes($_POST['contactFirstName']) : "";
$contactLastName = isset($_POST['contactLastName']) ? addslashes($_POST['contactLastName']) : "";
$contactRole = isset($_POST['contactRole']) ? addslashes($_POST['contactRole']) : "";
$contactEmail = isset($_POST['contactEmail']) ? addslashes($_POST['contactEmail']) : "";
$contactTel = isset($_POST['contactTel']) ? addslashes($_POST['contactTel']) : "";
$financePOC = isset($_POST['financePOC']) ? addslashes($_POST['financePOC']) : "";
$financeFirstName = isset($_POST['financeFirstName']) ? addslashes($_POST['financeFirstName']) : "";
$financeLastName = isset($_POST['financeLastName']) ? addslashes($_POST['financeLastName']) : "";
$financeEmail = isset($_POST['financeEmail']) ? addslashes($_POST['financeEmail']) : "";
$financeTel = isset($_POST['financeTel']) ? addslashes($_POST['financeTel']) : "";

if ($employer == "") {
    echo json_encode("No Employer");
    exit;
}

$inserted = $scdb->insert(
    "employers",
    [
        "companyName" => $employer,
        "website" => $website,
        "employeeCount" => $employees,
        "address1" => $address1,
        "address2" => $address2,
        "postcode" => $postcode,
        "createdAt" => time()
    ]
);

$employerID = $scdb->getInsert_Id();

if (!$employerID) {
    echo json_encode("No Contact");
    exit;
}

$inserted = $scdb->insert(
    "employer_contacts",
    [
        "contactEmployer" => $employerID,
        "contactName" => $contactFirstName . " " . $contactLastName,
        "contactRole" => $contactRole,
        "contactEmail" => $contactEmail,
        "contactTel" => $contactTel
    ]
);

if ($financePOC == 2) {
    $inserted = $scdb->insert(
        "employer_contacts",
        [
            "contactEmployer" => $employerID,
            "contactName" => $financeFirstName . " " . $financeLastName,
            "contactRole" => "Finance POC",
            "contactEmail" => $financeEmail,
            "contactTel" => $financeTel
        ]
    );
}

// Send welcome email to employer
include "../send-email.php";
try {
    $emailResult = employerWelcomeEmail($employerID);
    if ($emailResult) {
        // Email sent successfully
        error_log("Employer welcome email sent successfully to employer ID: " . $employerID);
    } else {
        // Email failed but registration was successful
        error_log("Employer welcome email failed to send to employer ID: " . $employerID);
    }
} catch (Exception $emailError) {
    error_log("Employer welcome email error: " . $emailError->getMessage());
    // Don't fail the registration if email fails
}

echo json_encode("Complete");
