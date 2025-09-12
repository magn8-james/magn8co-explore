<?php
include '../../load.php';
header('Content-Type: application/json');

try {
    $categoryId = isset($_GET['categoryId']) ? (int)$_GET['categoryId'] : null;
    $fieldId = isset($_GET['fieldId']) ? (int)$_GET['fieldId'] : null;

    $query = "SELECT 
        f.*, 
        c.categoryName,
        t.fieldTypeName
    FROM paperwork_fields f
    LEFT JOIN paperwork_categories c ON f.categoryID = c.ID
    LEFT JOIN paperwork_field_types t ON f.fieldTypeID = t.ID";

    if ($fieldId) {
        $query .= " WHERE f.ID = $fieldId";
    } else if ($categoryId) {
        $query .= " WHERE f.categoryID = $categoryId";
    }

    $query .= " ORDER BY f.ID";

    $fields = $scdb->get_results($query);

    echo json_encode([
        'success' => true,
        'data' => $fields
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
