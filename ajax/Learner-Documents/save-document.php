<?php
/*
 * save-document.php - Handles saving generated documents 
 * This file receives the PDF data from the AJAX request and saves it to the server
 */
include '../../load.php';

// Check if this is a document save request
if (isset($_POST['action']) && $_POST['action'] === 'saveDocument') {
    try {
        // Get the base64 encoded PDF data
        $pdfData = $_POST['pdfData'];
        $documentName = $_POST['documentName'];
        $paperworkId = (int)$_POST['paperworkId'];
        $leadId = (int)$_POST['leadId'];

        // Decode the base64 data
        $decodedData = base64_decode($pdfData);

        // Create the directory structure if it doesn't exist
        $uploadDir = '../../uploaded_docs/learner_documents/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Generate a unique filename
        $filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $documentName) . '.pdf';
        $filePath = $uploadDir . $filename;

        // Save the file
        file_put_contents($filePath, $decodedData);

        // Store relative path in the database
        $dbFilePath = 'uploaded_docs/learner_documents/' . $filename;

        // Get the paperwork type
        $paperworkType = $scdb->get_var("SELECT documentType FROM paperworks WHERE ID = '$paperworkId'");
        if (!$paperworkType) {
            $paperworkType = 1; // Default document type if not found
        }

        // Insert into learner_documents table
        $args = [
            'leadID' => $leadId,
            'documentFilePath' => $dbFilePath,
            'documentDisplayName' => $documentName,
            'documentState' => 1, // Set initial state to "Generated"
            'documentType' => $paperworkType,
            'createdByUser' => $auid,
            'active' => 1
        ];

        // Use the simpleInsert function to add the record
        $response = simpleInsert('learner_documents', $args);

        // Update the document history
        if ($response && isset($response->ID)) {
            $documentId = $response->ID;

            // Add the history record for initial creation
            $historyArgs = [
                'documentID' => $documentId,
                'previousStateID' => null, // No previous state for new document
                'newStateID' => 1, // Generated state
                'changedBy' => $auid,
                'changedAt' => time(),
                'notes' => 'Document initially generated'
            ];

            simpleInsert('document_history', $historyArgs);

            // Get the document URL for viewing
            $documentUrl = $filePath;

            // Return success response
            echo json_encode([
                'success' => true,
                'message' => 'Document saved successfully',
                'documentId' => $documentId,
                'documentUrl' => $documentUrl
            ]);
        } else {
            throw new Exception("Failed to insert document record into database");
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request'
    ]);
}
