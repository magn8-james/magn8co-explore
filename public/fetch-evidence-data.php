<?php
include 'load.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = isset($_POST['type']) ? $_POST['type'] : '';

    if ($type) {
        $table = '';
        switch ($type) {
            case 'identification':
                $table = 'identification_proof_documents';
                break;
            case 'address':
                $table = 'address_proof_documents';
                break;
            case 'employment':
                $table = 'employment_proof_documents';
                break;
            case 'benefits':
                $table = 'benefits_proof_documents';
                break;
            default:
                echo json_encode(['success' => false, 'message' => 'Invalid type.']);
                exit;
        }

        $results = $scdb->get_results("SELECT ID, type FROM $table WHERE active = 1", ARRAY_A);

        echo json_encode(['success' => true, 'data' => $results]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Type not specified.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
