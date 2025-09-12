<?php
include 'validate.php';

// Get parameters from URL
$id = isset($_GET['id']) ? $_GET['id'] : '';
$sec = isset($_GET['sec']) ? $_GET['sec'] : '';
$type = isset($_GET['type']) ? $_GET['type'] : '';
$download = isset($_GET['download']) ? true : false;

if (empty($id) || empty($sec)) {
    http_response_code(400);
    echo "Missing required parameters";
    exit;
}

// Validate the request - handle both with and without type parameter
if (!empty($type)) {
    $details = $scdb->get_row("SELECT * FROM esign_details WHERE docID = '" . $id . "' AND seclink = '" . $sec . "' AND type = '" . $type . "' ;");
} else {
    $details = $scdb->get_row("SELECT * FROM esign_details WHERE docID = '" . $id . "' AND seclink = '" . $sec . "' ;");
}

if (!isset($details)) {
    http_response_code(403);
    echo "Invalid access";
    exit;
}

// Get document details based on type
$filePath = '';
if ($details->docType == "exit-review") {
    $doc = $scdb->get_row("SELECT * FROM cohort_exit_reviews WHERE ID = '" . $id . "';");
    if ($doc && isset($doc->filePath)) {
        $filePath = $doc->filePath;
    }
} else if ($details->docType == "timesheet") {
    if (!empty($type)) {
        $doc = $scdb->get_row("SELECT * FROM cohort_timesheets WHERE ID = '" . $id . "' AND type = '" . $type . "';");
    } else {
        $doc = $scdb->get_row("SELECT * FROM cohort_timesheets WHERE ID = '" . $id . "';");
    }
    if ($doc && isset($doc->filePath)) {
        $filePath = $doc->filePath;
    }
} else {
    $doc = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $id . "';");
    // For regular documents, the field is docName, not filePath
    if ($doc && isset($doc->docName)) {
        $filePath = $doc->docName;
    } else if ($doc && isset($doc->filePath)) {
        $filePath = $doc->filePath;
    }
}

if (!$doc || empty($filePath)) {
    http_response_code(404);
    echo "Document not found";
    exit;
}

// Construct full file path
$fullFilePath = FILEPATH . $filePath;

// Check if file exists
if (!file_exists($fullFilePath)) {
    http_response_code(404);
    echo "File not found: " . basename($filePath);
    exit;
}

// Get file info
$fileExtension = strtolower(pathinfo($fullFilePath, PATHINFO_EXTENSION));
$fileName = basename($fullFilePath);
$fileSize = filesize($fullFilePath);

// Set content type based on extension
$contentTypes = [
    'pdf' => 'application/pdf',
    'doc' => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'xls' => 'application/vnd.ms-excel',
    'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'ppt' => 'application/vnd.ms-powerpoint',
    'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    'txt' => 'text/plain',
    'png' => 'image/png',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'gif' => 'image/gif'
];

$contentType = isset($contentTypes[$fileExtension]) ? $contentTypes[$fileExtension] : 'application/octet-stream';

// Check if mobile device
function isMobileDevice()
{
    return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}

// Set appropriate headers
header("Content-Description: File Transfer");
header("Content-Type: " . $contentType);

// For mobile or when download is requested, force download
if ($download || (isMobileDevice() && in_array($fileExtension, ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx']))) {
    header("Content-Disposition: attachment; filename=\"" . $fileName . "\"");
} else {
    header("Content-Disposition: inline; filename=\"" . $fileName . "\"");
}

header("Content-Transfer-Encoding: binary");
header("Content-Length: " . $fileSize);
header("Cache-Control: public, max-age=3600"); // Cache for 1 hour
header("Expires: " . gmdate('D, d M Y H:i:s \G\M\T', time() + 3600));

// Add mobile-friendly headers
if (isMobileDevice()) {
    header("X-Content-Type-Options: nosniff");
    header("X-Frame-Options: SAMEORIGIN");
}

// Update read date - handle both with and without type parameter
if (!empty($type)) {
    $updated = $scdb->query("UPDATE esign_details SET readDate = '" . date('Y-m-d H:i:s') . "' WHERE docID = '" . $id . "' AND seclink = '" . $sec . "' AND type = '" . $type . "';");
} else {
    $updated = $scdb->query("UPDATE esign_details SET readDate = '" . date('Y-m-d H:i:s') . "' WHERE docID = '" . $id . "' AND seclink = '" . $sec . "';");
}

// Clear any previous output
ob_clean();
flush();

// Output file
readfile($fullFilePath);
exit;
