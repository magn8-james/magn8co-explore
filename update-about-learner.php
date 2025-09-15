<?php
include 'load.php';

// Set the content type to JSON
header('Content-Type: application/json');

if (!isset($_POST['leadID'])) {
    echo json_encode(['status' => 'error', 'message' => 'Lead ID is missing']);
    exit;
}

$cus = $_POST['leadID'];

if (!$cus) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Lead ID']);
    exit;
}

$row = $scdb->get_row("SELECT * FROM learner_about WHERE leadID = $cus");

$careerAspirations = isset($_POST['career_aspirations']) ? $_POST['career_aspirations'] : 'NULL';
$hopeToGain = isset($_POST['hope_to_gain']) ? $_POST['hope_to_gain'] : 'NULL';
$empHistory = isset($_POST['emp_history']) ? $_POST['emp_history'] : 'NULL';
$skills = isset($_POST['skills']) ? $_POST['skills'] : 'NULL';
$areasForDevelopment = isset($_POST['areas_for_development']) ? $_POST['areas_for_development'] : 'NULL';
$otherCourses = isset($_POST['other_courses']) ? $_POST['other_courses'] : 'NULL';

if ($row) {
    $updated = $scdb->query("UPDATE learner_about SET careerAspirations = '$careerAspirations', hopeToGain = '$hopeToGain', empHistory = '$empHistory', skills = '$skills', areasForDevelopment = '$areasForDevelopment', otherCourses = '$otherCourses' WHERE leadID = $cus");
    if ($updated === false) {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update learner information.']);
        exit;
    }
} else {
    $inserted = $scdb->insert('learner_about', [
        'leadID' => $cus,
        'careerAspirations' => $careerAspirations,
        'hopeToGain' => $hopeToGain,
        'empHistory' => $empHistory,
        'skills' => $skills,
        'areasForDevelopment' => $areasForDevelopment,
        'otherCourses' => $otherCourses
    ]);
    if ($inserted === false) {
        echo json_encode(['status' => 'error', 'message' => 'Failed to insert learner information.']);
        exit;
    }
}

echo json_encode(['status' => 'success']);
