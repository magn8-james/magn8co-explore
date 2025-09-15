<?php
include('load.php');

if (isset($_POST['reason']) && isset($_POST['tableName'])) {
    $reason = $_POST['reason'];
    $tableName = $_POST['tableName'];

    // Validate the table name against a known list to prevent SQL injection
    $validTables = ['identification_proof_documents', 'address_proof_documents', 'employment_proof_documents', 'benefits_proof_documents'];
    if (!in_array($tableName, $validTables)) {
        echo json_encode(['success' => false, 'error' => 'Invalid table name']);
        exit;
    }

    // Insert the new evidence type and set it as active
    $query = "INSERT INTO $tableName (type, active) VALUES ('$reason', 1)";
    $inserted = $scdb->query($query);

    if ($inserted) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Missing parameters']);
}
