<?php

include 'load.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $evidenceType = isset($_POST['evidenceType']) ? intval($_POST['evidenceType']) : null;
    $evidenceText = isset($_POST['evidenceText']) ? trim($_POST['evidenceText']) : '';

    //check if the variables are set and not empty
    if ($evidenceType !== null && !empty($evidenceText)) {
        //determine the table to insert into based on the evidenceType
        $tableName = '';
        switch ($evidenceType) {
            case 1:
                $tableName = 'identification_proof_documents';
                break;
            case 2:
                $tableName = 'address_proof_documents';
                break;
            case 3:
                $tableName = 'employment_proof_documents';
                break;
            case 4:
                $tableName = 'benefits_proof_documents';
                break;
            default:
                echo json_encode(['success' => false, 'message' => 'Invalid evidence type.']);
                exit;
        }

        //data to be inserted
        $data = [
            'type' => $evidenceText,
            'active' => 1
        ];

        //insert the data into the selected table
        $result = simpleInsert($tableName, $data);

        echo json_encode(['success' => true, 'message' => 'Data inserted successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid input.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
