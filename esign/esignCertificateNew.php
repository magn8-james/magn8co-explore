<?php
include 'validate.php';
include '../send-email.php';
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set("display_errors", 1);

// Logging function
function logToLukesLog(...$values)
{
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/esigncertificate.log';
    $fileHandle = fopen($logFile, 'a');

    if ($fileHandle) {
        foreach ($values as $value) {
            $output = print_r($value, true);
            fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
        }
        fclose($fileHandle);
    } else {
        error_log("Failed to open esigncertificate.log for writing.");
    }
}

// Get parameters
$learnerSignedDocID = $_GET['docID'] ?? 0;

// Validate docID
if (!$learnerSignedDocID) {
    die("Error: No document ID provided");
}

// Get learner document
$learnerDocument = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $learnerSignedDocID . "'");
if (!$learnerDocument) {
    die("Error: Document not found");
}

$lid = $learnerDocument->leadID;
$displayName = $learnerDocument->displayName;

// Get learner details
$learnerDetails = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = " . $lid);
if (!$learnerDetails) {
    die("Error: Learner not found");
}

// Get signature from session
$learnerSignature = $_SESSION['learner_signature'] ?? '';
if (empty($learnerSignature)) {
    die("Error: No signature found in session");
}

// Get esign details - assuming we need to find the most recent one for this learner
$esignDetails = $scdb->get_row("SELECT * FROM esign_details WHERE leadID = $lid ORDER BY signedDate DESC LIMIT 1");

// Define the certificate save directory (outside web root)
$certificateDir = FILEPATH . '/esign_certificates/';
if (!file_exists($certificateDir)) {
    mkdir($certificateDir, 0755, true);
}

// Helper functions for OS/Browser detection
function getOS()
{
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    $os_platform = "Unknown OS";
    $os_array = array(
        '/windows nt 10/i'      =>  'Windows 10',
        '/windows nt 6.3/i'     =>  'Windows 8.1',
        '/windows nt 6.2/i'     =>  'Windows 8',
        '/windows nt 6.1/i'     =>  'Windows 7',
        '/windows nt 6.0/i'     =>  'Windows Vista',
        '/windows nt 5.2/i'     =>  'Windows Server 2003/XP x64',
        '/windows nt 5.1/i'     =>  'Windows XP',
        '/windows xp/i'         =>  'Windows XP',
        '/windows nt 5.0/i'     =>  'Windows 2000',
        '/windows me/i'         =>  'Windows ME',
        '/win98/i'              =>  'Windows 98',
        '/win95/i'              =>  'Windows 95',
        '/win16/i'              =>  'Windows 3.11',
        '/macintosh|mac os x/i' =>  'Mac OS X',
        '/mac_powerpc/i'        =>  'Mac OS 9',
        '/linux/i'              =>  'Linux',
        '/ubuntu/i'             =>  'Ubuntu',
        '/iphone/i'             =>  'iPhone',
        '/ipod/i'               =>  'iPod',
        '/ipad/i'               =>  'iPad',
        '/android/i'            =>  'Android',
        '/blackberry/i'         =>  'BlackBerry',
        '/webos/i'              =>  'Mobile'
    );

    foreach ($os_array as $regex => $value) {
        if (preg_match($regex, $user_agent)) {
            $os_platform = $value;
        }
    }
    return $os_platform;
}

function getBrowser()
{
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    $browser = "Unknown Browser";
    $browser_array = array(
        '/msie/i'       =>  'Internet Explorer',
        '/firefox/i'    =>  'Firefox',
        '/safari/i'     =>  'Safari',
        '/chrome/i'     =>  'Chrome',
        '/edge/i'       =>  'Edge',
        '/opera/i'      =>  'Opera',
        '/netscape/i'   =>  'Netscape',
        '/maxthon/i'    =>  'Maxthon',
        '/konqueror/i'  =>  'Konqueror',
        '/mobile/i'     =>  'Handheld Browser'
    );

    foreach ($browser_array as $regex => $value) {
        if (preg_match($regex, $user_agent)) {
            $browser = $value;
        }
    }
    return $browser;
}

// Determine file name and display name based on file type
$fileTypeMapping = [
    98 => ['name' => 'Neca', 'display' => 'Neca Learner Certificate'],
    99 => ['name' => 'Cumbria', 'display' => 'Cumbria Learner Certificate'],
    100 => ['name' => 'CheshireWarrington', 'display' => 'Cheshire/Warrington Learner Certificate'],
    101 => ['name' => 'Devon', 'display' => 'Devon Learner Certificate'],
    102 => ['name' => 'GLA', 'display' => 'GLA Learner Certificate'],
    104 => ['name' => 'Cornwall', 'display' => 'Cornwall Learner Certificate'],
];

$typeInfo = $fileTypeMapping[$learnerDocument->fileType] ?? $fileTypeMapping[98];
$displayNameInsert = $typeInfo['display'];
$fileName = $typeInfo['name'] . '_' . $lid . '_Signed_Certificate';

// Prepare form data for PDF
$formData = [
    'reference' => $lid,
    'createDate' => date('d-m-Y H:i:s'),
    'sentDate' => $esignDetails ? date('d-m-Y H:i:s', strtotime($esignDetails->sentDate)) : date('d-m-Y H:i:s'),
    'signedDate' => $esignDetails ? date('d-m-Y H:i:s', strtotime($esignDetails->signedDate)) : date('d-m-Y H:i:s'),
    'numDocs' => 1,
    'numSigners' => 1,
    'numSignatures' => 2,
    'sendMethod' => 'Adhoc Send',
    'cusName' => $learnerDetails->firstName . ' ' . $learnerDetails->lastName,
    'emailAddress' => $learnerDetails->emailAddress,
    'tel' => $learnerDetails->tel,
    'reference_2' => $esignDetails ? $esignDetails->seclink : 'N/A',
    'viewedDate' => $esignDetails ? date('d-m-Y H:i:s', strtotime($esignDetails->readDate)) : date('d-m-Y H:i:s'),
    'viewedBy' => 'Link',
    'dateSigned_2' => date('d-m-Y H:i:s'),
    'IPAddress' => $_SERVER["REMOTE_ADDR"],
    'device' => getOS(),
    'browser' => getBrowser(),
    'operatingSystem' => getOS(),
    'sigType' => 'Drawn',
    'sendName' => 'magn8 API',
    'sendIP' => '37.220.93.225',
    'timezone' => 'GMT Standard Time'
];

// Load required libraries
use mikehaertl\pdftk\Pdf;
use setasign\Fpdi\Fpdi;

// Include FPDI/FPDF libraries
include '../fpdi/autoload.php';
include '../portal/vendor/setasign/fpdf/fpdf.php';

try {
    // Step 1: Fill the PDF form with data
    $templatePath = '../blank_paperwork/certificate_template.pdf';
    if (!file_exists($templatePath)) {
        throw new Exception("Certificate template not found at: $templatePath");
    }

    $filledPdfPath = $certificateDir . $fileName . '_temp.pdf';

    $pdf = new Pdf($templatePath);
    $result = $pdf->fillForm($formData)
        ->flatten()
        ->saveAs($filledPdfPath);

    if ($result === false) {
        throw new Exception("Failed to fill PDF form: " . $pdf->getError());
    }

    logToLukesLog("PDF form filled successfully");

    // Step 2: Add signature to the filled PDF
    $finalPdfPath = $certificateDir . $fileName . '.pdf';

    // Initialize FPDI
    $fpdi = new Fpdi();
    $pageCount = $fpdi->setSourceFile($filledPdfPath);

    // Process each page
    for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
        $tplIdx = $fpdi->importPage($pageNo);
        $fpdi->AddPage();
        $fpdi->useTemplate($tplIdx);

        // Add signature to page 1
        if ($pageNo == 1 && !empty($learnerSignature)) {
            // Extract base64 image data
            $base64_data = substr($learnerSignature, strpos($learnerSignature, ',') + 1);
            $image_data = base64_decode($base64_data);

            // Create temporary signature image
            $tempSigPath = $certificateDir . 'temp_sig_' . $lid . '.png';
            file_put_contents($tempSigPath, $image_data);

            if (file_exists($tempSigPath)) {
                // Get image dimensions
                list($width, $height) = getimagesize($tempSigPath);

                // Calculate scaled dimensions to fit the signature area
                $maxHeight = 24;
                $ratio = $maxHeight / $height;
                $scaledWidth = $width * $ratio;

                // Limit width if too wide
                if ($scaledWidth > 70) {
                    $scaledWidth = 70;
                }

                // Add signature image to PDF
                $fpdi->Image($tempSigPath, 55, 227, $scaledWidth, $maxHeight);

                // Clean up temp file
                unlink($tempSigPath);
            }
        }
    }

    // Save the final PDF
    $fpdi->Output('F', $finalPdfPath);

    // Clean up temporary filled PDF
    if (file_exists($filledPdfPath)) {
        unlink($filledPdfPath);
    }

    logToLukesLog("Signature added successfully");

    // Step 3: Insert into database
    $dbFilePath = '/esign_certificates/' . $fileName . '.pdf';

    $inserted = $scdb->insert('learner_docs', [
        'leadID' => $lid,
        'docName' => $dbFilePath,
        'displayName' => $displayNameInsert,
        'fileType' => 91 // Certificate file type
    ]);

    if (!$inserted) {
        throw new Exception("Failed to insert document record into database");
    }

    logToLukesLog("Database record inserted successfully");

    // Step 4: Send confirmation email (if needed)
    // Get cohort and tutor information
    // $learnerCourse = $scdb->get_row("SELECT courseID FROM learner_courses WHERE leadID = $lid AND active = 1 ORDER BY ID DESC LIMIT 1");
    // if ($learnerCourse) {
    //     $cohort = $scdb->get_row("SELECT ID FROM cohort_aims WHERE courseID = " . $learnerCourse->courseID . " ORDER BY ID DESC LIMIT 1");
    //     if ($cohort) {
    //         $tutor = $scdb->get_var("SELECT tutorID FROM cohort_aims WHERE ID = " . $cohort->ID);

    //         // Send confirmation email
    //         sendEsignConfirmationEmail($lid, $tutor);
    //     }
    // }

    // Clear the signature from session
    unset($_SESSION['learner_signature']);

    // Redirect to thank you page
    header('Location: thank-you.php');
    exit;
} catch (Exception $e) {
    logToLukesLog("Error: " . $e->getMessage());
    die("Error generating certificate: " . $e->getMessage());
}
