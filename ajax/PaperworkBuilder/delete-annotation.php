<?php
include '../../load.php';
header('Content-Type: application/json');

// Enable error logging
error_reporting(E_ALL);
ini_set('display_errors', 0); // Change to 0 for production

try {
    if (!isset($_POST['id'])) {
        throw new Exception('Annotation ID is required');
    }

    $annotationId = (int)$_POST['id'];

    // Verify DB connection
    if (!$scdb) {
        throw new Exception('Database connection not available');
    }

    // Direct query without prepare
    $query = "DELETE FROM annotations WHERE id = $annotationId";
    $result = $scdb->query($query);

    if ($result === false) {
        throw new Exception('Failed to delete annotation: ' . $scdb->last_error);
    }

    // Check if any rows were affected
    $affected_rows = $scdb->affected_rows;

    echo json_encode([
        'success' => true,
        'message' => 'Annotation deleted successfully',
        'affected_rows' => $affected_rows
    ]);
} catch (Exception $e) {
    error_log('Error in delete-annotation.php: ' . $e->getMessage());

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
