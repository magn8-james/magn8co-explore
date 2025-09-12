<?php
// delete-field.php
include '../../load.php';
header('Content-Type: application/json');

try {
    if (!isset($_POST['id'])) {
        throw new Exception('Field ID is required');
    }

    $fieldId = (int)$_POST['id'];

    // Use direct query for delete
    $query = "DELETE FROM paperwork_fields WHERE ID = $fieldId";
    $result = $scdb->query($query);

    if ($result === false) {
        throw new Exception('Failed to delete field');
    }

    die(json_encode([
        'success' => true,
        'message' => 'Field deleted successfully'
    ]));
} catch (Exception $e) {
    error_log('Error in delete-field.php: ' . $e->getMessage());
    die(json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]));
}
