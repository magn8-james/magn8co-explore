<?php
include '../../load.php';
header('Content-Type: application/json');

try {
    $fieldTypes = $scdb->get_results("
        SELECT ID, fieldTypeName
        FROM paperwork_field_types
        ORDER BY fieldTypeName
    ");

    echo json_encode([
        'success' => true,
        'data' => $fieldTypes
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
