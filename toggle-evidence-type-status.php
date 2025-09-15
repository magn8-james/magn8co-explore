<?php
include('load.php');

if (isset($_POST['id']) && isset($_POST['status']) && isset($_POST['tableName'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $tableName = $_POST['tableName'];

    $validTables = ['identification_proof_documents', 'address_proof_documents', 'employment_proof_documents', 'benefits_proof_documents'];
    if (!in_array($tableName, $validTables)) {
        echo json_encode(['success' => false, 'error' => 'Invalid table name']);
        exit;
    }

    $query = "UPDATE $tableName SET active = $status WHERE ID = $id";
    $updated = $scdb->query($query);

    if ($updated !== false) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Missing parameters']);
}
