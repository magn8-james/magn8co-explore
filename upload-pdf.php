<?php
// Add this at the start of your upload-pdf.php file
file_put_contents('debug.log', 'Headers sent: ' . (headers_sent() ? 'yes' : 'no') . "\n", FILE_APPEND);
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
    if (!isset($_FILES['pdf'])) {
        sendJsonResponse([
            'success' => false,
            'error' => 'No PDF file received'
        ]);
    }

    if ($_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
        sendJsonResponse([
            'success' => false,
            'error' => 'File upload error: ' . $_FILES['pdf']['error']
        ]);
    }

    // Define the base upload directory - use absolute path
    $baseUploadDir = dirname(__FILE__) . '/uploaded_docs';
    $pdfUploadDir = $baseUploadDir . '/PDFUpload';

    // Create directories if they don't exist
    if (!file_exists($baseUploadDir)) {
        mkdir($baseUploadDir, 0755, true);
    }
    if (!file_exists($pdfUploadDir)) {
        mkdir($pdfUploadDir, 0755, true);
    }

    // Generate unique filename with timestamp
    $timestamp = time();
    $originalName = $_FILES['pdf']['name'];
    $safeFilename = preg_replace("/[^a-zA-Z0-9\.]/", "_", $originalName);
    $filename = $timestamp . '_' . $safeFilename;
    $filePath = $pdfUploadDir . '/' . $filename;
    $relativeFilePath = 'uploaded_docs/PDFUpload/' . $filename;

    // Move uploaded file
    if (!move_uploaded_file($_FILES['pdf']['tmp_name'], $filePath)) {
        sendJsonResponse([
            'success' => false,
            'error' => 'Failed to move uploaded file'
        ]);
    }

    // Database insert
    $escapedFilePath = $scdb->escape($relativeFilePath);
    $query = "INSERT INTO pdfs (filePath) VALUES ('{$escapedFilePath}')";

    if (!$result = $scdb->query($query)) {
        // If database insert fails, remove the uploaded file
        @unlink($filePath);
        sendJsonResponse([
            'success' => false,
            'error' => 'Database insert failed: ' . $scdb->error
        ]);
    }

    $pdfId = $scdb->getInsert_Id();

    sendJsonResponse([
        'success' => true,
        'pdfId' => $pdfId,
        'filePath' => $relativeFilePath
    ]);
} catch (Exception $e) {
    error_log('PDF Upload Error: ' . $e->getMessage());
    sendJsonResponse([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
