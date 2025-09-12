<?php
session_start();
include('../../load.php');

// Get JSON data from request
$jsonData = file_get_contents('php://input');
$data = json_decode($jsonData, true);

if (!$data || !isset($data['id']) || !isset($data['name']) || empty($data['name'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid data provided']);
    exit;
}

$eoiId = intval($data['id']);

// Get user details for logging
$userRow = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '$auid'");
$username = $userRow->firstName . ' ' . $userRow->lastName;

try {
    // First update the main EOI record using direct query instead of $scdb->update()
    $name = $scdb->escape($data['name']);
    $details = $scdb->escape($data['details']);
    $lastUpdatedBy = $scdb->escape($username);

    $updateQuery = "UPDATE eoi SET 
                    name = '$name', 
                    details = '$details', 
                    lastUpdatedBy = '$lastUpdatedBy' 
                    WHERE ID = $eoiId";

    $result = $scdb->query($updateQuery);

    if ($result === false) {
        throw new Exception("Failed to update EOI record");
    }

    // Get existing questions to determine which ones to delete
    $existingQuestions = $scdb->get_results("SELECT ID FROM custom_eoi_questions WHERE eoi_id = $eoiId");
    $existingQuestionIds = [];
    if ($existingQuestions) {
        foreach ($existingQuestions as $question) {
            $existingQuestionIds[] = $question->ID;
        }
    }

    // Track which questions we're keeping
    $keepQuestionIds = [];

    // Insert or update custom fields
    if (isset($data['customFields']) && is_array($data['customFields']) && count($data['customFields']) > 0) {
        foreach ($data['customFields'] as $field) {
            $isNewField = !is_numeric($field['id']);

            if ($isNewField) {
                // Insert new question
                $questionText = $scdb->escape($field['label']);
                $questionType = $scdb->escape($field['type']);
                $isRequired = $field['required'] ? 1 : 0;
                $placeholderText = $scdb->escape($field['placeholder'] ?? '');
                $helpText = $scdb->escape($field['helpText'] ?? '');
                $displayOrder = intval($field['order']);

                $insertQuery = "INSERT INTO custom_eoi_questions 
                                (eoi_id, question_text, question_type, is_required, placeholder_text, help_text, display_order) 
                                VALUES 
                                ($eoiId, '$questionText', '$questionType', $isRequired, '$placeholderText', '$helpText', $displayOrder)";

                $scdb->query($insertQuery);
                $questionId = $scdb->insert_id;
            } else {
                // Update existing question
                $questionId = intval($field['id']);
                $keepQuestionIds[] = $questionId;

                $questionText = $scdb->escape($field['label']);
                $questionType = $scdb->escape($field['type']);
                $isRequired = $field['required'] ? 1 : 0;
                $placeholderText = $scdb->escape($field['placeholder'] ?? '');
                $helpText = $scdb->escape($field['helpText'] ?? '');
                $displayOrder = intval($field['order']);

                $updateQuestionQuery = "UPDATE custom_eoi_questions SET 
                                      question_text = '$questionText', 
                                      question_type = '$questionType', 
                                      is_required = $isRequired, 
                                      placeholder_text = '$placeholderText', 
                                      help_text = '$helpText', 
                                      display_order = $displayOrder 
                                      WHERE ID = $questionId";

                $scdb->query($updateQuestionQuery);

                // Delete existing options for this question
                $scdb->query("DELETE FROM question_options WHERE question_id = $questionId");
            }

            // Insert options if applicable
            if (($field['type'] === 'select' || $field['type'] === 'radio' || $field['type'] === 'checkbox') &&
                isset($field['options']) && is_array($field['options']) && count($field['options']) > 0
            ) {
                foreach ($field['options'] as $index => $option) {
                    $optionText = $scdb->escape($option['text']);
                    $optionValue = $scdb->escape($option['value']);
                    $displayOrder = $index;

                    $insertOptionQuery = "INSERT INTO question_options 
                                         (question_id, option_text, option_value, display_order) 
                                         VALUES 
                                         ($questionId, '$optionText', '$optionValue', $displayOrder)";

                    $scdb->query($insertOptionQuery);
                }
            }
        }
    }

    // Delete questions that weren't kept
    $deleteQuestionIds = array_diff($existingQuestionIds, $keepQuestionIds);
    if (!empty($deleteQuestionIds)) {
        $deleteIdsStr = implode(',', $deleteQuestionIds);

        // Delete associated options first
        $scdb->query("DELETE FROM question_options WHERE question_id IN ($deleteIdsStr)");

        // Then delete the questions
        $scdb->query("DELETE FROM custom_eoi_questions WHERE ID IN ($deleteIdsStr)");
    }

    // Return success response
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => 'EOI form updated successfully']);
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}
