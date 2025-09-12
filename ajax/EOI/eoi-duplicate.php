<?php
session_start();
include('../../load.php');

// Verify AJAX request
header('Content-Type: application/json');

// Check if ID is provided
if (!isset($_POST['id']) || empty($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'Form ID is required']);
    exit;
}

$eoiId = intval($_POST['id']);

// Get user details from admin_users table
$userRow = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '$auid'");
$username = $userRow->firstName . ' ' . $userRow->lastName;

try {
    // Check if the EOI form exists
    $originalForm = $scdb->get_row("SELECT * FROM eoi WHERE ID = $eoiId AND active = 1");

    if (!$originalForm) {
        echo json_encode(['success' => false, 'message' => 'EOI form not found']);
        exit;
    }

    // Begin transaction
    $scdb->query("START TRANSACTION");

    // Create new form name with "Copy of" prefix
    $newFormName = "Copy of " . $originalForm->name;

    // Insert new record in eoi table
    $newEoiId = $scdb->insert('eoi', [
        'name' => $newFormName,
        'details' => $originalForm->details,
        'form_type' => $originalForm->form_type,
        'form_theme' => $originalForm->form_theme,
        'form_data' => $originalForm->form_data,
        'form_html' => $originalForm->form_html,
        'createdBy' => $username,
        'lastUpdatedBy' => $username,
        'active' => 1
    ]);

    // Get sections from original form
    $originalSections = $scdb->get_results("SELECT * FROM eoi_sections WHERE eoi_id = $eoiId ORDER BY display_order ASC");

    // If there are sections, duplicate them and their fields
    if ($originalSections) {
        foreach ($originalSections as $section) {
            // Create new section
            $newSectionId = $scdb->insert('eoi_sections', [
                'eoi_id' => $newEoiId,
                'section_id' => $section->section_id,
                'title' => $section->title,
                'description' => $section->description,
                'display_order' => $section->display_order
            ]);

            // Get questions from original section
            $originalQuestions = $scdb->get_results("SELECT * FROM custom_eoi_questions WHERE section_id = {$section->id} ORDER BY display_order ASC");

            if ($originalQuestions) {
                foreach ($originalQuestions as $question) {
                    // Create new question
                    $newQuestionId = $scdb->insert('custom_eoi_questions', [
                        'eoi_id' => $newEoiId,
                        'section_id' => $newSectionId,
                        'question_id' => $question->question_id,
                        'question_text' => $question->question_text,
                        'question_type' => $question->question_type,
                        'is_required' => $question->is_required,
                        'placeholder_text' => $question->placeholder_text,
                        'help_text' => $question->help_text,
                        'html_content' => $question->html_content,
                        'is_full_width' => $question->is_full_width,
                        'display_order' => $question->display_order
                    ]);

                    // Get options from original question
                    $originalOptions = $scdb->get_results("SELECT * FROM question_options WHERE question_id = {$question->id} ORDER BY display_order ASC");

                    if ($originalOptions) {
                        foreach ($originalOptions as $option) {
                            // Create new option
                            $scdb->insert('question_options', [
                                'question_id' => $newQuestionId,
                                'option_text' => $option->option_text,
                                'option_value' => $option->option_value,
                                'display_order' => $option->display_order
                            ]);
                        }
                    }
                }
            }
        }
    }

    // Update form_data with new IDs if needed
    $formData = json_decode($originalForm->form_data, true);

    // If form_data is a string, try to decode it
    if (is_string($formData)) {
        try {
            $formData = json_decode($formData, true);
        } catch (Exception $e) {
            $formData = [];
        }
    }

    // Commit transaction
    $scdb->query("COMMIT");

    // Log the duplication action
    $logMessage = "Duplicated EOI form: {$originalForm->name} to $newFormName";
    $scdb->insert('activity_log', [
        'user_id' => $auid,
        'action' => 'duplicate',
        'object_type' => 'eoi_form',
        'object_id' => $newEoiId,
        'description' => $logMessage,
        'ip_address' => $_SERVER['REMOTE_ADDR'],
        'created_at' => date('Y-m-d H:i:s')
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'EOI form has been duplicated successfully',
        'id' => $newEoiId
    ]);
} catch (Exception $e) {
    // Rollback transaction on error
    $scdb->query("ROLLBACK");

    echo json_encode([
        'success' => false,
        'message' => 'An error occurred: ' . $e->getMessage()
    ]);
}
