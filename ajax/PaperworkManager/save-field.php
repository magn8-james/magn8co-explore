<?php
// save-field.php
include '../../load.php';

// Prevent any output before JSON response
ob_clean();
header('Content-Type: application/json');

try {
    // Log received data for debugging
    error_log('POST data: ' . print_r($_POST, true));

    if (
        !isset($_POST['fieldName']) || !isset($_POST['queryFunction']) ||
        !isset($_POST['fieldTypeID']) || !isset($_POST['categoryID'])
    ) {
        throw new Exception("Missing required fields");
    }

    $fieldId = isset($_POST['id']) ? (int)$_POST['id'] : null;
    // Fix: Get values from $_POST before escaping
    $fieldName = $scdb->escape($_POST['fieldName']);
    $fieldDescription = $scdb->escape($_POST['fieldDescription'] ?? ''); // New field description with default empty value
    $queryFunction = $scdb->escape($_POST['queryFunction']);
    $fieldTypeID = (int)$_POST['fieldTypeID'];
    $categoryID = (int)$_POST['categoryID'];

    // Log the escaped values
    error_log('Escaped values: ' . print_r([
        'fieldName' => $fieldName,
        'fieldDescription' => $fieldDescription,
        'queryFunction' => $queryFunction,
        'fieldTypeID' => $fieldTypeID,
        'categoryID' => $categoryID
    ], true));

    if ($fieldId) {
        // Update using prepared statement or properly escaped values
        $query = "UPDATE paperwork_fields
                  SET fieldName = '$fieldName',
                      fieldDescription = '$fieldDescription',
                      queryFunction = '$queryFunction',
                      fieldTypeID = $fieldTypeID,
                      categoryID = $categoryID
                  WHERE ID = $fieldId";
        $result = $scdb->query($query);
    } else {
        // Insert using prepared statement or properly escaped values
        $query = "INSERT INTO paperwork_fields (fieldName, fieldDescription, queryFunction, fieldTypeID, categoryID)
                  VALUES ('$fieldName', '$fieldDescription', '$queryFunction', $fieldTypeID, $categoryID)";
        $result = $scdb->query($query);
        $fieldId = $scdb->getInsert_Id();
    }

    if ($result === false) {
        throw new Exception('Database operation failed: ' . $scdb->last_error);
    }

    // Log the actual query for debugging
    error_log('Executed query: ' . $query);

    die(json_encode([
        'success' => true,
        'id' => $fieldId,
        'message' => 'Field saved successfully'
    ]));
} catch (Exception $e) {
    error_log('Error in save-field.php: ' . $e->getMessage());
    die(json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]));
}
