<?php
//start session to access session variables
session_start();

//set header to return JSON
header('Content-Type: application/json');

//include database connection
require_once '../../load_api.php';

//initialize response array
$response = ['success' => false, 'message' => '', 'age' => null];

//validate request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Invalid request method.';
    echo json_encode($response);
    exit;
}

//check if leadID is set in the POST data
if (!isset($_POST['leadID']) || empty($_POST['leadID'])) {
    $response['message'] = 'Lead ID is required.';
    echo json_encode($response);
    exit;
}

$leadID = $_POST['leadID'];

//security check: Verify the requested leadID matches the session leadID
if (!isset($_SESSION['lead_id']) || $_SESSION['lead_id'] != $leadID) {
    $response['message'] = 'Unauthorized access.';
    echo json_encode($response);
    exit;
}

try {
    //get the user's date of birth from the database
    $lead = $scdb->get_row("SELECT dob FROM leads WHERE ID = '$leadID'");

    //check if DOB exists
    if (!$lead || empty($lead->dob)) {
        $response['message'] = 'Date of birth not found.';
        echo json_encode($response);
        exit;
    }

    //calculate age
    $dob = new DateTime($lead->dob);
    $today = new DateTime('today');
    $age = $dob->diff($today)->y;

    // Set success response
    $response['success'] = true;
    $response['age'] = $age;
} catch (Exception $e) {
    $response['message'] = 'Error calculating age: ' . $e->getMessage();
}

//return the response as JSON
echo json_encode($response);
exit;
