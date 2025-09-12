<?php
session_start();
include('../../load.php');

// Check if ID is provided
if (!isset($_POST['id']) || empty($_POST['id'])) {
    echo 'error';
    exit;
}

$eoiId = intval($_POST['id']);

// Get user details from admin_users table
$userRow = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '$auid'");
$username = $userRow->firstName . ' ' . $userRow->lastName;

try {
    // Check if the EOI form exists
    $form = $scdb->get_row("SELECT * FROM eoi WHERE ID = $eoiId AND active = 1");

    if (!$form) {
        echo 'error';
        exit;
    }

    // Begin transaction
    $scdb->query("START TRANSACTION");

    // Soft delete by setting active = 0
    $scdb->update('eoi', [
        'active' => 0,
        'lastUpdatedBy' => $username,
        'lastUpdated' => date('Y-m-d H:i:s')
    ], ['ID' => $eoiId]);

    // Log the deletion action
    $logMessage = "Deleted EOI form: {$form->name} (ID: $eoiId)";
    $scdb->insert('activity_log', [
        'user_id' => $auid,
        'action' => 'delete',
        'object_type' => 'eoi_form',
        'object_id' => $eoiId,
        'description' => $logMessage,
        'ip_address' => $_SERVER['REMOTE_ADDR'],
        'created_at' => date('Y-m-d H:i:s')
    ]);

    // Commit transaction
    $scdb->query("COMMIT");

    echo 'success';
} catch (Exception $e) {
    // Rollback transaction on error
    $scdb->query("ROLLBACK");

    echo 'error';
}
