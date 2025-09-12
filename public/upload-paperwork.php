<?php
// upload-paperwork.php
// This script handles the paperwork upload including PDF file and metadata

// Turn off error display but keep error logging
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Ensure clean output
ob_clean();
ob_start();

include 'load.php';

// Set headers
header('Cache-Control: no-cache, must-revalidate');
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
header('Content-Type: application/json');

function sendJsonResponse($data)
{
    ob_clean();
    echo json_encode($data);
    exit;
}

try {
    // Check if all required fields are present
    // if (!isset($_FILES['pdf']) || !isset($_POST['paperworkName'])) {
    //     sendJsonResponse([
    //         'success' => false,
    //         'error' => 'Missing required fields'
    //     ]);
    // }

    // Check if file upload was successful
    if ($_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
        sendJsonResponse([
            'success' => false,
            'error' => 'File upload error: ' . $_FILES['pdf']['error']
        ]);
    }

    // Collect form data
    $paperworkName = $scdb->escape($_POST['paperworkName']);
    $paperworkDetails = $scdb->escape($_POST['paperworkDetails'] ?? '');
    $updatedBy = $auid ?? 1; //default to ID 1 if not in session
    $timestamp = time();

    //define the base upload directory - use absolute path
    $baseUploadDir = dirname(__FILE__) . '/uploaded_docs';
    $pdfUploadDir = $baseUploadDir . '/PDFUpload';

    //create directories if they don't exist
    if (!file_exists($baseUploadDir)) {
        mkdir($baseUploadDir, 0755, true);
    }
    if (!file_exists($pdfUploadDir)) {
        mkdir($pdfUploadDir, 0755, true);
    }

    //Generate unique filename with timestamp
    $originalName = $_FILES['pdf']['name'];
    $safeFilename = preg_replace("/[^a-zA-Z0-9\.]/", "_", $originalName);
    $filename = $timestamp . '_' . $safeFilename;
    $filePath = $pdfUploadDir . '/' . $filename;
    $relativeFilePath = 'uploaded_docs/PDFUpload/' . $filename;

    //move uploaded file check
    if (!move_uploaded_file($_FILES['pdf']['tmp_name'], $filePath)) {
        sendJsonResponse([
            'success' => false,
            'error' => 'Failed to move uploaded file'
        ]);
    }

    //database transaction so it can be rolled back if it fails
    $scdb->query("START TRANSACTION");

    //insert into pdfs table first
    $escapedFilePath = $scdb->escape($relativeFilePath);
    $query = "INSERT INTO pdfs (filePath) VALUES ('{$escapedFilePath}')";

    if (!$result = $scdb->query($query)) {
        // Rollback and remove the uploaded file
        $scdb->query("ROLLBACK");
        @unlink($filePath);
        sendJsonResponse([
            'success' => false,
            'error' => 'Database insert failed for pdfs table: ' . $scdb->error
        ]);
    }

    // Get the PDF ID
    $pdfId = $scdb->getInsert_Id();

    // Insert into paperworks table
    $paperworksQuery = "INSERT INTO paperworks (
        paperworkName, 
        paperworkDetails, 
        pdfID, 
        updatedAt, 
        updatedBy, 
        createdAt
    ) VALUES (
        '{$paperworkName}', 
        '{$paperworkDetails}', 
        {$pdfId}, 
        {$timestamp}, 
        {$updatedBy}, 
        {$timestamp}
    )";

    if (!$paperworksResult = $scdb->query($paperworksQuery)) {
        // Rollback and remove the uploaded file
        $scdb->query("ROLLBACK");
        @unlink($filePath);
        sendJsonResponse([
            'success' => false,
            'error' => 'Database insert failed for paperworks table: ' . $scdb->error
        ]);
    }

    // Commit transaction
    $scdb->query("COMMIT");

    // Return success response
    $pdfData = file_get_contents($filePath);
    $base64PdfData = base64_encode($pdfData);

    sendJsonResponse([
        'success' => true,
        'pdfId' => $pdfId,
        'paperworkId' => $scdb->getInsert_Id(),
        'filePath' => $relativeFilePath,
        'pdfData' => $base64PdfData
    ]);
} catch (Exception $e) {
    // Log error and return error response
    error_log('Paperwork Upload Error: ' . $e->getMessage());
    sendJsonResponse([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
