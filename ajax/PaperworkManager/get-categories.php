<?php
include '../../load.php';
header('Content-Type: application/json');

try {
    // Enable error reporting for debugging
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    // Get categories with field count
    $categories = $scdb->get_results("
        SELECT 
            c.*,
            COUNT(f.ID) as fieldCount
        FROM paperwork_categories c
        LEFT JOIN paperwork_fields f ON c.ID = f.categoryID
        GROUP BY c.ID, c.categoryName
        ORDER BY c.categoryName
    ");

    // Debug output
    if (!$categories) {
        error_log("No categories found or query failed");
        error_log($scdb->last_error);
    }

    echo json_encode([
        'success' => true,
        'data' => $categories
    ]);
} catch (Exception $e) {
    error_log("Error in get-categories.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
