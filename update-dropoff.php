<?php
include "load.php";
header('Content-Type: application/json');

// Check required fields
if (!isset($_POST['leadId']) || !isset($_POST['field']) || !isset($_POST['value'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$leadId = intval($_POST['leadId']);
$field = $_POST['field'];
$value = addslashes($_POST['value']);

//add new dropOffReasonNew to allowed fields
$allowedFields = ['dropOffReason', 'dropOffInfo', 'dropOffReasonNew'];
if (!in_array($field, $allowedFields)) {
    echo json_encode(['success' => false, 'message' => 'Invalid field']);
    exit;
}

//additional validation for dropOffReasonNew
if ($field === 'dropOffReasonNew') {
    //validate that value is one of the valid dropdown options
    $validReasons = [
        'Unable to contact learner',
        'New employment',
        'New work commitments',
        'Existing work commitments',
        'Family commitments',
        'Ill-health or injury',
        'Personal commitments',
        'Other time commitments',
        'Course too easy',
        'Course too difficult',
        'Course not as expected',
        'Course not enjoyable',
        'Technical issues',
        'Not had enough support',
        'No longer wants IT career',
        'Unsuitable competency'
    ];

    //stops any other values been put in - not necessary but always best to be careful
    if (!in_array($value, $validReasons)) {
        echo json_encode(['success' => false, 'message' => 'Invalid reason selected']);
        exit;
    }
}

try {
    //check if record exists
    $checkQuery = "SELECT COUNT(*) as count FROM pics_dropoff WHERE leadID = $leadId";
    $checkResult = $scdb->get_var($checkQuery);

    if ($checkResult > 0) {
        $query = "UPDATE pics_dropoff SET $field = '$value' WHERE leadID = $leadId";
    } else {
        $query = "INSERT INTO pics_dropoff (leadID, $field) VALUES ($leadId, '$value')";
    }

    $result = $scdb->query($query);

    if ($result) {
        echo json_encode([
            'success' => true,
            'data' => [
                'field' => $field,
                'value' => stripslashes($value) //return unescaped value for display
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database operation failed']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
