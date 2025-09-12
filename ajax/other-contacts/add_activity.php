<?php
include '../../load.php';

// Check if request is POST and has all required fields
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $response = array();

    // Check if all required fields are set
    if (!empty($_POST['type']) && !empty($_POST['user']) && !empty($_POST['details'])) {
        $time = time();
        $companyID = $_POST['companyID']; // Make sure to pass this in the form

        // Insert activity into database
        $inserted = $scdb->insert(
            'other_contacts_activity',
            [
                'companyID' => $companyID,
                'typeID' => $_POST['type'],
                'userID' => $_POST['user'],
                'details' => $_POST['details'],
                'created' => $time
            ]
        );

        if ($inserted) {
            // Get the type name, user name, and format date for response
            $type = $scdb->get_row("SELECT name FROM activity_types WHERE ID = " . $_POST['type'] . ";")->name;
            $user = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = " . $_POST['user'] . ";");
            $date = date("jS F", $time);

            // Create success response
            $response['success'] = true;
            $response['type'] = $type;
            $response['user'] = $user->firstName . " " . $user->lastName;
            $response['date'] = $date;
            $response['details'] = $_POST['details'];
        } else {
            $response['success'] = false;
            $response['message'] = "Database insertion failed";
        }
    } else {
        $response['success'] = false;
        $response['message'] = "Missing required fields";
    }

    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
} else {
    // Invalid request
    header('HTTP/1.1 400 Bad Request');
    exit;
}
