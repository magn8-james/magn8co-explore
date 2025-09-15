<?php
// update-paperwork.php - Simple version that only updates paperwork name and details
include 'load.php';

// Set headers
header('Content-Type: application/json');


// function logToLukesLog(...$values)
// {
//     //define the path to the log file in the root directory
//     $logFile = $_SERVER['DOCUMENT_ROOT'] . '/update_paperwork_logger.log';

//     //open the file for appending. If it doesn't exist, it will be created.
//     $fileHandle = fopen($logFile, 'a');

//     if ($fileHandle) {
//         //loop through each variable and write to the log file
//         foreach ($values as $value) {
//             //convert the variable to a readable string (for arrays/objects)
//             $output = print_r($value, true);
//             //write the output to the file, followed by a newline for separation
//             fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
//         }

//         //close the file after writing
//         fclose($fileHandle);
//     } else {
//         //if the file can't be opened, log an error to the default error log
//         error_log("Failed to open lukeTesting.log for writing.");
//     }
// }

// Function to send JSON response
function sendJsonResponse($data)
{
    echo json_encode($data);
    exit;
}

try {

    //logToLukesLog($_POST);
    //Check if required fields are present
    if (!isset($_POST['paperworkId']) || !isset($_POST['paperworkName'])) {
        sendJsonResponse([
            'success' => false,
            'error' => 'Missing required fields'
        ]);
    }

    // Collect form data
    $paperworkId = (int)$_POST['paperworkId'];
    $paperworkName = $scdb->escape($_POST['paperworkName']);
    $paperworkDetails = $scdb->escape($_POST['paperworkDetails'] ?? '');
    $updatedBy = $auid ?? 1; // default to ID 1 if not in session
    $timestamp = time();

    // Check if the paperwork exists
    $paperworkQuery = "SELECT * FROM paperworks WHERE ID = {$paperworkId}";
    $paperworkData = $scdb->get_row($paperworkQuery);

    if (!$paperworkData) {
        sendJsonResponse([
            'success' => false,
            'error' => 'Paperwork not found'
        ]);
    }

    // Get PDF ID from existing record
    $pdfId = $paperworkData->pdfID;

    // Update paperworks table with just the name and details
    $updateQuery = "UPDATE paperworks SET 
        paperworkName = '{$paperworkName}', 
        paperworkDetails = '{$paperworkDetails}', 
        updatedAt = {$timestamp}, 
        updatedBy = {$updatedBy}
        WHERE ID = {$paperworkId}";

    if (!$scdb->query($updateQuery)) {
        sendJsonResponse([
            'success' => false,
            'error' => 'Database update failed: ' . $scdb->error
        ]);
    }

    //if we get here, update was successful
    //prepare the response - if PDF data is needed, fetch it
    $pdfData = null;
    if ($pdfId) {
        $pdfQuery = "SELECT * FROM pdfs WHERE id = {$pdfId}";
        $pdfInfo = $scdb->get_row($pdfQuery);

        if ($pdfInfo && file_exists($pdfInfo->filePath)) {
            $pdfData = base64_encode(file_get_contents($pdfInfo->filePath));
        }
    }

    //return success response
    sendJsonResponse([
        'success' => true,
        'pdfId' => $pdfId,
        'paperworkId' => $paperworkId,
        'pdfData' => $pdfData
    ]);
} catch (Exception $e) {
    //log error and return error response
    error_log('Paperwork Update Error: ' . $e->getMessage());
    sendJsonResponse([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
