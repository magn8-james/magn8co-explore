<?php
include '../load.php';

header('Content-Type: application/json');

if (!isset($_POST['group_id'])) {
    echo json_encode(['success' => false, 'message' => 'No group ID provided']);
    exit;
}

$group_id = intval($_POST['group_id']);

// Update the group's active status
$result = $scdb->query("UPDATE marketing_email_groups SET active = 0 WHERE ID = $group_id");

if ($result) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database update failed']);
}
