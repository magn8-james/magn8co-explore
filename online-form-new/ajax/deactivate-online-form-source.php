<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include '../../load.php';

// Check if it's an AJAX request
$isAjax = isset($_POST['ajax']) && $_POST['ajax'] == 1;

// Get the source ID from POST or GET
$id = isset($_POST['id']) ? $_POST['id'] : (isset($_GET['id']) ? $_GET['id'] : NULL);

// Validate ID
if ($id === NULL || !is_numeric($id)) {
    if ($isAjax) {
        echo json_encode(['success' => false, 'message' => 'Invalid source ID']);
        exit;
    } else {
        header('Location: /online-form-new/online-form-settings.php?error=invalid_id');
        exit;
    }
}

try {
    // First check if the source exists with the specified ID
    $source_exists = $scdb->get_var("SELECT COUNT(*) FROM lead_sources WHERE ID = '" . $id . "' AND active = '1'");
    
    if (!$source_exists) {
        throw new Exception("No active source found with ID: " . $id);
    }
    
    // If source exists, perform the soft delete
    $updated = $scdb->query("UPDATE lead_sources SET active = '0' WHERE ID = '" . $id . "' AND active = '1'");
    
    if ($updated === false) {
        throw new Exception("Database error: " . $scdb->last_error);
    }
    
    // Return success response for AJAX or redirect for normal request
    if ($isAjax) {
        echo json_encode(['success' => true]);
        exit;
    } else {
        header('Location: /online-form-new/online-form-settings.php?deleted=1');
        exit;
    }
} catch (Exception $e) {
    if ($isAjax) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    } else {
        header('Location: /online-form-new/online-form-settings.php?error=' . urlencode($e->getMessage()));
        exit;
    }
}