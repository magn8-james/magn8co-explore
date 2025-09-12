<?php
// merge-and-upload-pdfs.php
//script to handle multiple PDF uploads, merge them, and then process like a single PDF

// Turn off error display but keep error logging
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Ensure clean output
ob_clean();
ob_start();

include '../../load.php';
require_once '../../PDFMerger.php';  // Include the PDFMerger class

//set headers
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
    // Check if the upload mode is specified as multiple
    if (!isset($_POST['uploadMode']) || $_POST['uploadMode'] !== 'multiple') {
        sendJsonResponse([
            'success' => false,
            'error' => 'Invalid upload mode'
        ]);
    }

    // Check if all required fields are present
    if (!isset($_POST['paperworkName'])) {
        sendJsonResponse([
            'success' => false,
            'error' => 'Missing required field: paperworkName'
        ]);
    }

    // Check if PDF files are present
    if (!isset($_FILES['pdf_files'])) {
        sendJsonResponse([
            'success' => false,
            'error' => 'No PDF files were uploaded'
        ]);
    }

    // Collect form data
    $paperworkName = $scdb->escape($_POST['paperworkName']);
    $paperworkDetails = $scdb->escape($_POST['paperworkDetails'] ?? '');
    $updatedBy = $auid ?? 1; // default to ID 1 if not in session
    $timestamp = time();

    // Define the base upload directory - use absolute path
    $baseUploadDir = dirname(__FILE__, 2) . '/uploaded_docs';
    $pdfUploadDir = $baseUploadDir . '/PDFUpload';
    $tempDir = $baseUploadDir . '/temp';

    // Create directories if they don't exist
    if (!file_exists($baseUploadDir)) {
        mkdir($baseUploadDir, 0755, true);
    }
    if (!file_exists($pdfUploadDir)) {
        mkdir($pdfUploadDir, 0755, true);
    }
    if (!file_exists($tempDir)) {
        mkdir($tempDir, 0755, true);
    }

    // Process and validate uploaded files
    $tempPdfFiles = [];
    $filesCount = count($_FILES['pdf_files']['name']);

    for ($i = 0; $i < $filesCount; $i++) {
        // Check if the file was uploaded successfully
        if ($_FILES['pdf_files']['error'][$i] !== UPLOAD_ERR_OK) {
            sendJsonResponse([
                'success' => false,
                'error' => 'File upload error for file ' . ($i + 1) . ': ' . $_FILES['pdf_files']['error'][$i]
            ]);
        }

        // Check if it's a valid PDF
        $fileType = $_FILES['pdf_files']['type'][$i];
        if ($fileType !== 'application/pdf') {
            sendJsonResponse([
                'success' => false,
                'error' => 'Invalid file type for file ' . ($i + 1) . '. Only PDF files are accepted.'
            ]);
        }

        // Create a temporary file path
        $tempFile = $tempDir . '/' . $timestamp . '_temp_' . $i . '.pdf';

        // Move the uploaded file to the temporary location
        if (!move_uploaded_file($_FILES['pdf_files']['tmp_name'][$i], $tempFile)) {
            sendJsonResponse([
                'success' => false,
                'error' => 'Failed to move uploaded file ' . ($i + 1)
            ]);
        }

        // Add to our list of files to merge
        $tempPdfFiles[] = $tempFile;
    }

    // Merge the PDF files
    $merger = new PDFMerger();

    // Add each PDF to the merger
    foreach ($tempPdfFiles as $pdfFile) {
        $merger->addPDF($pdfFile, 'all');
    }

    // Generate unique filename for the merged PDF
    $safeFilename = preg_replace("/[^a-zA-Z0-9\.]/", "_", $paperworkName);
    $mergedFilename = $timestamp . '_merged_' . $safeFilename . '.pdf';
    $mergedFilePath = $pdfUploadDir . '/' . $mergedFilename;
    $relativeFilePath = 'uploaded_docs/PDFUpload/' . $mergedFilename;

    // Merge and save the PDF
    $merger->merge('file', $mergedFilePath);

    // Clean up temporary files
    foreach ($tempPdfFiles as $tempFile) {
        if (file_exists($tempFile)) {
            unlink($tempFile);
        }
    }

    // Database transaction so it can be rolled back if it fails
    $scdb->query("START TRANSACTION");

    // Insert into pdfs table first
    $escapedFilePath = $scdb->escape($relativeFilePath);
    $query = "INSERT INTO pdfs (filePath) VALUES ('{$escapedFilePath}')";

    if (!$result = $scdb->query($query)) {
        // Rollback and remove the uploaded file
        $scdb->query("ROLLBACK");
        @unlink($mergedFilePath);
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
        @unlink($mergedFilePath);
        sendJsonResponse([
            'success' => false,
            'error' => 'Database insert failed for paperworks table: ' . $scdb->error
        ]);
    }

    // Commit transaction
    $scdb->query("COMMIT");

    // Return success response with merged PDF data
    $pdfData = file_get_contents($mergedFilePath);
    $base64PdfData = base64_encode($pdfData);

    sendJsonResponse([
        'success' => true,
        'pdfId' => $pdfId,
        'paperworkId' => $scdb->getInsert_Id(),
        'filePath' => $relativeFilePath,
        'pdfData' => $base64PdfData,
        'message' => 'Multiple PDFs merged and uploaded successfully'
    ]);
} catch (Exception $e) {
    // Log error and return error response
    error_log('PDF Merge & Upload Error: ' . $e->getMessage());
    sendJsonResponse([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
