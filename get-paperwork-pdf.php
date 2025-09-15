<?php
// get-paperwork-pdf.php
// This script retrieves the PDF data for an existing paperwork

// Turn off error display but keep error logging
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Include database connection
include 'load.php';

// Set headers
header('Content-Type: application/json');

try {
    // Check if ID is provided
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        echo json_encode([
            'success' => false,
            'error' => 'Missing paperwork ID'
        ]);
        exit;
    }

    $paperworkId = (int)$_GET['id'];

    // Get paperwork details
    $paperworkQuery = "SELECT * FROM paperworks WHERE paperworkID = {$paperworkId}";
    $paperworkData = $scdb->get_row($paperworkQuery);

    if (!$paperworkData) {
        echo json_encode([
            'success' => false,
            'error' => 'Paperwork not found'
        ]);
        exit;
    }

    $pdfId = $paperworkData->pdfID;

    if (!$pdfId) {
        echo json_encode([
            'success' => false,
            'error' => 'No PDF associated with this paperwork'
        ]);
        exit;
    }

    // Get PDF file path
    $pdfQuery = "SELECT * FROM pdfs WHERE id = {$pdfId}";
    $pdfInfo = $scdb->get_row($pdfQuery);

    if (!$pdfInfo || !file_exists($pdfInfo->filePath)) {
        echo json_encode([
            'success' => false,
            'error' => 'PDF file not found'
        ]);
        exit;
    }

    // Read PDF data and convert to base64
    $pdfData = file_get_contents($pdfInfo->filePath);
    $base64PdfData = base64_encode($pdfData);

    // Return success with data
    echo json_encode([
        'success' => true,
        'pdfId' => $pdfId,
        'pdfData' => $base64PdfData
    ]);
} catch (Exception $e) {
    // Log error and return error response
    error_log('Paperwork PDF Retrieval Error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
