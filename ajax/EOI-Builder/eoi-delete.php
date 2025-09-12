<?php

include '../../load.php';

//get the EOI ID from POST
$eoiId = intval($_POST['id']);

// Get current date/time and username
$currentDate = date('Y-m-d H:i:s');
// Get user details from admin_users table
$userRow = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '$auid'");
$username = $userRow->firstName . ' ' . $userRow->lastName;

// Simple query to set the EOI to inactive
$query = "UPDATE eoi SET active = 0, lastUpdated = '$currentDate', lastUpdatedBy = '$username' WHERE ID = $eoiId";

// Execute the query
if ($scdb->query($query)) {
    echo 'success';
} else {
    echo 'error';
}
