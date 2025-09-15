<?php
include 'load.php';

$checkID      = $_POST['checkID'] ?? 0;
// By default, assume it's a multiple choice question if not specified.
$questionType = $_POST['questionType'] ?? 'multiple';

// Determine the next question order
$order = $scdb->get_var("
    SELECT MAX(questionOrder)
    FROM eps_knowledge_questions
    WHERE checkID = '" . intval($checkID) . "'
") + 1;

// Insert a new question row
$scdb->insert("eps_knowledge_questions", [
    "checkID"       => $_POST['checkID'],
    "title"         => "",
    "questionOrder" => $order,
    "difficulty"    => 1,
    "active"        => 1
]);
// Now retrieve the new question’s ID
$newID = $scdb->getInsert_Id(); // or $wpdb->insert_id in WP
echo $newID;
