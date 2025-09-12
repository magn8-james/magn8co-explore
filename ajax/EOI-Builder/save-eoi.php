<?php
session_start();
include('../../load.php');

// Get JSON data from request
$jsonData = file_get_contents('php://input');
$data = json_decode($jsonData, true);

// Verify necessary data is present
if (!$data || !isset($data['name']) || empty($data['name'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid data provided']);
    exit;
}

// Get user details from admin_users table
$userRow = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '$auid'");
$username = $userRow->firstName . ' ' . $userRow->lastName;

try {
    // Prepare data for insertion
    $formName = $data['name'];
    $formDetails = $data['details'] ?? '';
    $formType = $data['form_type'] ?? 'standard';
    $formTheme = $data['form_theme'] ?? 'default';
    $formData = $data['form_data'] ?? '{}';
    $formHtml = $data['form_html'] ?? '';

    // Get styling information (new)
    $formCSS = $data['form_css'] ?? '';
    $formStyling = $data['form_styling'] ?? '{}';

    // Begin transaction
    $scdb->query("START TRANSACTION");

    // Insert into eoi table with new fields for styling
    $eoiId = $scdb->insert('eoi', [
        'name' => $formName,
        'details' => $formDetails,
        'form_type' => $formType,
        'form_theme' => $formTheme,
        'form_data' => $formData,
        'form_html' => $formHtml,
        'form_css' => $formCSS, // New field for custom CSS
        'form_styling' => $formStyling, // New field for styling configuration
        'createdBy' => $username,
        'lastUpdatedBy' => $username,
        'active' => 1
    ]);

    // If using the old structure for backwards compatibility
    $formStructure = json_decode($formData, true);

    if (isset($formStructure['sections']) && is_array($formStructure['sections'])) {
        foreach ($formStructure['sections'] as $section) {
            // Store section in sections table
            $sectionId = $scdb->insert('eoi_sections', [
                'eoi_id' => $eoiId,
                'section_id' => $section['id'],
                'title' => $section['title'],
                'description' => $section['description'] ?? '',
                'display_order' => $section['order'] ?? 0
            ]);

            // Store section fields
            if (isset($section['fields']) && is_array($section['fields'])) {
                foreach ($section['fields'] as $index => $field) {
                    // Insert question
                    $fieldId = $scdb->insert('custom_eoi_questions', [
                        'eoi_id' => $eoiId,
                        'section_id' => $sectionId,
                        'question_id' => $field['id'],
                        'question_text' => $field['label'],
                        'question_type' => $field['type'],
                        'is_required' => $field['required'] ? 1 : 0,
                        'placeholder_text' => $field['placeholder'] ?? '',
                        'help_text' => $field['helpText'] ?? '',
                        'html_content' => $field['htmlContent'] ?? '',
                        'is_full_width' => $field['fullWidth'] ? 1 : 0,
                        'display_order' => $index
                    ]);

                    // Insert options if any
                    if (isset($field['options']) && is_array($field['options']) && count($field['options']) > 0) {
                        foreach ($field['options'] as $optIndex => $option) {
                            $scdb->insert('question_options', [
                                'question_id' => $fieldId,
                                'option_text' => $option['text'],
                                'option_value' => $option['value'],
                                'display_order' => $optIndex
                            ]);
                        }
                    }
                }
            }
        }
    }

    // Commit transaction
    $scdb->query("COMMIT");

    // Return success response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'EOI form created successfully',
        'id' => $eoiId
    ]);
} catch (Exception $e) {
    // Rollback transaction on error
    $scdb->query("ROLLBACK");

    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred: ' . $e->getMessage()
    ]);
}
