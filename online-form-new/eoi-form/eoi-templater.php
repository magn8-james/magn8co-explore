<?php
/*
 * EOI Form Templater
 * This file dynamically builds and renders EOI forms based on the EOI ID passed through URL
 */
include '../../load_api.php';



/**
 * EOI Form Data Helper Functions
 * 
 * This file contains helper functions to retrieve and process form data
 * for Expression of Interest (EOI) forms.
 */

/**
 * Get form fields for a specific EOI form
 * 
 * This function tries to retrieve form fields from either the database tables
 * or from the JSON form_data field in the eoi table.
 * 
 * @param int $eoiId The EOI form ID
 * @return array Associative array of sections and their fields
 */
function getEOIFormFields($eoiId)
{
    global $scdb;

    $formFieldsData = [];

    // Get EOI form details
    $eoiForm = $scdb->get_row("SELECT * FROM eoi WHERE ID = '$eoiId' AND active = 1");
    if (!$eoiForm) {
        return $formFieldsData;
    }

    // Get form sections
    $sections = $scdb->get_results("SELECT * FROM eoi_sections WHERE eoi_id = '$eoiId' ORDER BY display_order ASC");

    // If sections are found in the database, get fields for each section
    if ($sections) {
        foreach ($sections as $section) {
            $sectionId = $section->ID;

            // Get fields for this section from custom_eoi_questions table
            $fields = $scdb->get_results("
                SELECT * FROM custom_eoi_questions 
                WHERE eoi_id = '$eoiId' AND section_id = '$sectionId'
                ORDER BY display_order ASC
            ");

            if ($fields) {
                // For each field, get its options if applicable
                foreach ($fields as &$field) {
                    if (in_array($field->question_type, ['select', 'radio', 'checkbox'])) {
                        // Get options from question_options table
                        $field->options = $scdb->get_results("
                            SELECT * FROM question_options 
                            WHERE question_id = '{$field->ID}' 
                            ORDER BY display_order ASC
                        ");
                    }
                }

                $formFieldsData[$section->section_id] = $fields;
            }
        }
    }

    // If no fields found in the database tables, try to extract from form_data JSON
    if (empty($formFieldsData) && !empty($eoiForm->form_data)) {
        $formDataObj = json_decode($eoiForm->form_data, true);

        if (isset($formDataObj['sections']) && is_array($formDataObj['sections'])) {
            // If no sections found in the database, use sections from form_data
            if (empty($sections)) {
                $sections = array_map(function ($section) use ($eoiId) {
                    $sectionObj = new stdClass();
                    $sectionObj->ID = $section['id'];
                    $sectionObj->eoi_id = $eoiId;
                    $sectionObj->section_id = $section['id'];
                    $sectionObj->title = $section['title'];
                    $sectionObj->description = $section['description'] ?? '';
                    $sectionObj->display_order = $section['order'] ?? 0;
                    return $sectionObj;
                }, $formDataObj['sections']);
            }

            foreach ($formDataObj['sections'] as $section) {
                if (isset($section['id']) && isset($section['fields']) && is_array($section['fields'])) {
                    $sectionFields = [];

                    foreach ($section['fields'] as $fieldIndex => $field) {
                        $fieldObj = new stdClass();
                        $fieldObj->ID = $fieldIndex + 1; // Generate an ID for the field
                        $fieldObj->eoi_id = $eoiId;
                        $fieldObj->section_id = $section['id'];
                        $fieldObj->question_id = $field['id'];
                        $fieldObj->question_text = $field['label'];
                        $fieldObj->question_type = $field['type'];
                        $fieldObj->is_required = isset($field['required']) ? ($field['required'] ? 1 : 0) : 0;
                        $fieldObj->placeholder_text = $field['placeholder'] ?? '';
                        $fieldObj->help_text = $field['helpText'] ?? '';
                        $fieldObj->html_content = $field['htmlContent'] ?? '';
                        $fieldObj->is_full_width = isset($field['fullWidth']) ? ($field['fullWidth'] ? 1 : 0) : 0;
                        $fieldObj->display_order = $fieldIndex;

                        // Handle field options
                        if (isset($field['options']) && is_array($field['options'])) {
                            $fieldObj->options = array_map(function ($option) {
                                $optionObj = new stdClass();
                                $optionObj->option_text = $option['text'];
                                $optionObj->option_value = $option['value'];
                                return $optionObj;
                            }, $field['options']);
                        } else {
                            $fieldObj->options = [];
                        }

                        $sectionFields[] = $fieldObj;
                    }

                    $formFieldsData[$section['id']] = $sectionFields;
                }
            }
        }
    }

    return [
        'fields' => $formFieldsData,
        'sections' => $sections
    ];
}

/**
 * Save EOI form submission to the database
 * 
 * @param int $eoiId EOI form ID
 * @param int $leadSourceId Lead source ID
 * @param array $formData Form data from POST
 * @return array Result with success status and message
 */
function saveEOISubmission($eoiId, $leadSourceId, $formData)
{
    global $scdb;

    $result = [
        'success' => false,
        'message' => '',
        'submission_id' => 0
    ];

    try {
        // Start transaction
        $scdb->query("START TRANSACTION");

        // Create submission record
        $submissionData = [
            'eoi_id' => $eoiId,
            'source_id' => $leadSourceId,
            'submission_date' => date('Y-m-d H:i:s'),
            'ip_address' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT'],
            'status' => 'new' // Default status for new submissions
        ];

        $submissionId = $scdb->insert('eoi_submissions', $submissionData);

        // Save form responses
        foreach ($formData as $questionId => $response) {
            // Skip submit button and other non-field values
            if ($questionId === 'submit_eoi') continue;

            // Handle arrays (checkboxes, multi-selects)
            if (is_array($response)) {
                $response = implode(', ', $response);
            }

            $responseData = [
                'submission_id' => $submissionId,
                'question_id' => $questionId,
                'response' => $response
            ];

            $scdb->insert('eoi_responses', $responseData);
        }

        // Commit transaction
        $scdb->query("COMMIT");

        $result['success'] = true;
        $result['message'] = 'Submission saved successfully.';
        $result['submission_id'] = $submissionId;
    } catch (Exception $e) {
        // Rollback transaction on error
        $scdb->query("ROLLBACK");
        $result['message'] = "An error occurred: " . $e->getMessage();
    }

    return $result;
}

/**
 * Validate EOI form submission
 * 
 * @param int $eoiId EOI form ID
 * @param array $formData Form data from POST
 * @return array Result with validation status and errors
 */
function validateEOISubmission($eoiId, $formData)
{
    global $scdb;

    $errors = [];

    // Get required fields from custom_eoi_questions table
    $requiredFields = $scdb->get_results("
        SELECT q.question_id, q.question_text 
        FROM custom_eoi_questions q 
        WHERE q.eoi_id = '$eoiId' AND q.is_required = 1
    ");

    // If no required fields found in the table, try to extract from form_data
    if (empty($requiredFields)) {
        $eoiForm = $scdb->get_row("SELECT form_data FROM eoi WHERE ID = '$eoiId' AND active = 1");

        if ($eoiForm && !empty($eoiForm->form_data)) {
            $formDataObj = json_decode($eoiForm->form_data, true);

            if (isset($formDataObj['sections']) && is_array($formDataObj['sections'])) {
                $requiredFields = [];

                foreach ($formDataObj['sections'] as $section) {
                    if (isset($section['fields']) && is_array($section['fields'])) {
                        foreach ($section['fields'] as $field) {
                            if (isset($field['required']) && $field['required']) {
                                $requiredField = new stdClass();
                                $requiredField->question_id = $field['id'];
                                $requiredField->question_text = $field['label'];
                                $requiredFields[] = $requiredField;
                            }
                        }
                    }
                }
            }
        }
    }

    // Validate required fields
    foreach ($requiredFields as $field) {
        $fieldId = $field->question_id;
        if (!isset($formData[$fieldId]) || empty($formData[$fieldId])) {
            $errors[] = "The field '{$field->question_text}' is required.";
        }
    }

    return [
        'valid' => empty($errors),
        'errors' => $errors
    ];
}





// Check if a lead source ID is provided in the URL
$leadSourceId = isset($_GET['ls']) ? intval($_GET['ls']) : 0;

if (!$leadSourceId) {
    die("Error: No lead source specified.");
}

// Get the lead source details and associated EOI form
$leadSource = $scdb->get_row("SELECT * FROM lead_sources WHERE ID = '$leadSourceId' AND active = 1");
if (!$leadSource || $leadSource->eoiOrOnline !== 'EOI' || empty($leadSource->eoiID)) {
    die("Error: Invalid lead source or EOI form not found.");
}

$eoiId = $leadSource->eoiID;

// Get EOI form details
$eoiForm = $scdb->get_row("SELECT * FROM eoi WHERE ID = '$eoiId' AND active = 1");
if (!$eoiForm) {
    die("Error: EOI form not found.");
}

// Get form sections with proper ordering
$sections = $scdb->get_results("SELECT * FROM eoi_sections WHERE eoi_id = '$eoiId' ORDER BY display_order ASC");
if (!$sections) {
    // Try to extract sections from form_data if eoi_sections table doesn't have records
    if (!empty($eoiForm->form_data)) {
        $formData = json_decode($eoiForm->form_data, true);
        if (isset($formData['sections']) && is_array($formData['sections'])) {
            $sections = array_map(function ($section) use ($eoiId) {
                $sectionObj = new stdClass();
                $sectionObj->ID = $section['id'];
                $sectionObj->eoi_id = $eoiId;
                $sectionObj->section_id = $section['id'];
                $sectionObj->title = $section['title'];
                $sectionObj->description = $section['description'] ?? '';
                $sectionObj->display_order = $section['order'] ?? 0;
                return $sectionObj;
            }, $formData['sections']);

            if (empty($sections)) {
                die("Error: Form structure not available.");
            }
        } else {
            die("Error: Form structure not available.");
        }
    } else {
        die("Error: Form structure not available.");
    }
}

// Process form submission
$formSubmitted = false;
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_eoi'])) {
    $formSubmitted = true;
    $formData = $_POST;

    // Get required fields - either from custom_eoi_questions table or from form_data
    $requiredFields = $scdb->get_results("
        SELECT q.question_id, q.question_text 
        FROM custom_eoi_questions q 
        WHERE q.eoi_id = '$eoiId' AND q.is_required = 1
    ");

    // If no required fields found in the table, try to extract from form_data
    if (empty($requiredFields) && !empty($eoiForm->form_data)) {
        $formDataObj = json_decode($eoiForm->form_data, true);
        if (isset($formDataObj['sections']) && is_array($formDataObj['sections'])) {
            $requiredFields = [];
            foreach ($formDataObj['sections'] as $section) {
                if (isset($section['fields']) && is_array($section['fields'])) {
                    foreach ($section['fields'] as $field) {
                        if (isset($field['required']) && $field['required']) {
                            $requiredField = new stdClass();
                            $requiredField->question_id = $field['id'];
                            $requiredField->question_text = $field['label'];
                            $requiredFields[] = $requiredField;
                        }
                    }
                }
            }
        }
    }

    // Validate required fields
    foreach ($requiredFields as $field) {
        $fieldId = $field->question_id;
        if (!isset($formData[$fieldId]) || empty($formData[$fieldId])) {
            $errors[] = "The field '{$field->question_text}' is required.";
        }
    }

    // If no errors, process the submission
    if (empty($errors)) {
        try {
            // Start transaction
            $scdb->query("START TRANSACTION");

            // Create submission record
            $submissionData = [
                'eoi_id' => $eoiId,
                'source_id' => $leadSourceId,
                'submission_date' => date('Y-m-d H:i:s'),
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'user_agent' => $_SERVER['HTTP_USER_AGENT'],
                'status' => 'new' // Default status for new submissions
            ];

            $submissionId = $scdb->insert('eoi_submissions', $submissionData);

            // Save form responses
            foreach ($formData as $questionId => $response) {
                // Skip submit button and other non-field values
                if ($questionId === 'submit_eoi') continue;

                // Handle arrays (checkboxes, multi-selects)
                if (is_array($response)) {
                    $response = implode(', ', $response);
                }

                $responseData = [
                    'submission_id' => $submissionId,
                    'question_id' => $questionId,
                    'response' => $response
                ];

                $scdb->insert('eoi_responses', $responseData);
            }

            // Commit transaction
            $scdb->query("COMMIT");
            $success = true;
        } catch (Exception $e) {
            // Rollback transaction on error
            $scdb->query("ROLLBACK");
            $errors[] = "An error occurred: " . $e->getMessage();
        }
    }
}

// If form was successfully submitted, show thank you page
if ($success) {
    include 'eoi-thank-you.php';
    exit;
}

// Get form styling from JSON
$formStyling = json_decode($eoiForm->form_styling, true) ?: [];
$formTheme = isset($formStyling['theme']) ? $formStyling['theme'] : 'default';

// Set up page title
$pageTitle = $eoiForm->name;

// Prepare form fields data
$formFieldsData = [];

// Try to get fields from custom_eoi_questions table first
foreach ($sections as $section) {
    $sectionId = $section->ID;

    $fields = $scdb->get_results("
        SELECT * FROM custom_eoi_questions 
        WHERE eoi_id = '$eoiId' AND section_id = '$sectionId'
        ORDER BY display_order ASC
    ");

    if ($fields) {
        $formFieldsData[$sectionId] = $fields;
    }
}

// If no fields found in the database table, try to extract from form_data JSON
if (empty($formFieldsData) && !empty($eoiForm->form_data)) {
    $formDataObj = json_decode($eoiForm->form_data, true);
    if (isset($formDataObj['sections']) && is_array($formDataObj['sections'])) {
        foreach ($formDataObj['sections'] as $section) {
            if (isset($section['id']) && isset($section['fields']) && is_array($section['fields'])) {
                $sectionFields = [];
                foreach ($section['fields'] as $fieldIndex => $field) {
                    $fieldObj = new stdClass();
                    $fieldObj->ID = $fieldIndex + 1; // Generate an ID for the field
                    $fieldObj->eoi_id = $eoiId;
                    $fieldObj->section_id = $section['id'];
                    $fieldObj->question_id = $field['id'];
                    $fieldObj->question_text = $field['label'];
                    $fieldObj->question_type = $field['type'];
                    $fieldObj->is_required = isset($field['required']) ? ($field['required'] ? 1 : 0) : 0;
                    $fieldObj->placeholder_text = $field['placeholder'] ?? '';
                    $fieldObj->help_text = $field['helpText'] ?? '';
                    $fieldObj->html_content = $field['htmlContent'] ?? '';
                    $fieldObj->is_full_width = isset($field['fullWidth']) ? ($field['fullWidth'] ? 1 : 0) : 0;
                    $fieldObj->display_order = $fieldIndex;
                    $fieldObj->options = isset($field['options']) ? $field['options'] : [];

                    $sectionFields[] = $fieldObj;
                }

                $formFieldsData[$section['id']] = $sectionFields;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&family=Georgia&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Base form styles */
        .eoi-form {
            font-family: 'Nunito', sans-serif;
            padding: 28px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .eoi-form h2,
        .eoi-form h3 {
            margin-bottom: 24px;
            padding-bottom: 12px;
            font-weight: 600;
            position: relative;
        }

        .eoi-form h2 {
            font-size: 1.8rem;
            margin-top: 0;
        }

        .eoi-form h3 {
            font-size: 1.4rem;
            margin-top: 1.5rem;
        }

        .eoi-form .form-group {
            margin-bottom: 24px;
        }

        .eoi-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 0.95rem;
            letter-spacing: 0.01em;
        }

        .eoi-form .form-control,
        .eoi-form select,
        .eoi-form textarea {
            width: 100%;
            padding: 12px 16px;
            font-size: 1rem;
            border-radius: 6px;
            transition: all 0.2s ease-in-out;
            line-height: 1.5;
        }

        .eoi-form .form-control:focus,
        .eoi-form select:focus,
        .eoi-form textarea:focus {
            outline: 0;
        }

        .eoi-form .form-text {
            display: block;
            margin-top: 6px;
            font-size: 0.875rem;
        }

        .eoi-form .form-check {
            padding-left: 0;
            margin-bottom: 12px;
        }

        .eoi-form .form-check-input {
            margin-right: 10px;
            margin-top: 0.3rem;
        }

        .eoi-form .form-check-label {
            font-weight: 400;
            margin-bottom: 0;
        }

        .eoi-form .radio-group,
        .eoi-form .checkbox-group {
            margin-top: 8px;
        }

        .eoi-form .radio-group .form-check,
        .eoi-form .checkbox-group .form-check {
            margin-bottom: 10px;
        }

        .eoi-form .btn-primary {
            padding: 12px 28px;
            font-size: 1rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-weight: 500;
            letter-spacing: 0.01em;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
        }

        .eoi-form .required-indicator {
            color: #dc3545;
            font-weight: bold;
            margin-left: 2px;
        }

        /* Alert styles */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        /* Container styles */
        .container {
            max-width: 1000px;
            padding: 30px 15px;
        }


        /* Fix for radio buttons and checkboxes positioning */
        .eoi-form .radio-group,
        .eoi-form .checkbox-group {
            margin-top: 8px;
        }

        .eoi-form .form-check {
            position: relative;
            display: flex;
            align-items: flex-start;
            padding-left: 0;
            margin-bottom: 12px;
        }

        .eoi-form .form-check-input {
            position: relative;
            margin-top: 0.25rem;
            margin-right: 12px;
            margin-left: 0;
            flex-shrink: 0;
        }

        .eoi-form .form-check-label {
            margin-bottom: 0;
            font-weight: 400;
            cursor: pointer;
        }

        /* Improved checkbox and radio button styling with custom appearance */
        .eoi-form .form-check-input {
            width: 18px;
            height: 18px;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            border: 1px solid #ced4da;
            background-color: white;
            cursor: pointer;
        }

        .eoi-form input[type="radio"].form-check-input {
            border-radius: 50%;
        }

        .eoi-form input[type="checkbox"].form-check-input {
            border-radius: 4px;
        }

        .eoi-form .form-check-input:checked {
            background-color: var(--form-primary, #007bff);
            border-color: var(--form-primary, #007bff);
        }

        .eoi-form input[type="radio"].form-check-input:checked {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='2' fill='%23fff'/%3e%3c/svg%3e");
            background-position: center;
            background-repeat: no-repeat;
        }

        .eoi-form input[type="checkbox"].form-check-input:checked {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='M4 8l3 3 5-6'/%3e%3c/svg%3e");
            background-position: center;
            background-repeat: no-repeat;
        }


        <?php
        // Include theme-specific CSS based on the selected theme
        switch ($formTheme) {
            case 'default':
                echo '.eoi-form {
                    background-color: #ffffff;
                    border: 1px solid #e9ecef;
                    color: #343a40;
                }
                
                .eoi-form h2,
                .eoi-form h3 {
                    color: #343a40;
                    border-bottom: 1px solid #e9ecef;
                }
                
                .eoi-form label {
                    color: #495057;
                }
                
                .eoi-form .form-control,
                .eoi-form select,
                .eoi-form textarea {
                    border: 1px solid #ced4da;
                    background-color: #ffffff;
                    color: #495057;
                }
                
                .eoi-form .form-control:focus,
                .eoi-form select:focus,
                .eoi-form textarea:focus {
                    border-color: #80bdff;
                    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
                }
                
                .eoi-form .form-control::placeholder {
                    color: #adb5bd;
                }
                
                .eoi-form .form-text {
                    color: #6c757d;
                }
                
                .eoi-form .btn-primary {
                    background-color: #007bff;
                    border-color: #007bff;
                    color: white;
                }
                
                .eoi-form .btn-primary:hover {
                    background-color: #0069d9;
                    border-color: #0062cc;
                }';
                break;

            case 'modern':
                echo '.eoi-form {
                    font-family: "Nunito", sans-serif;
                    background-color: #ffffff;
                    border-radius: 12px;
                    padding: 32px;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
                    border: none;
                    color: #333333;
                }
                
                .eoi-form h2,
                .eoi-form h3 {
                    color: #333333;
                    font-weight: 600;
                    border-bottom: none;
                    padding-bottom: 0;
                    position: relative;
                }
                
                .eoi-form h2 {
                    font-size: 2rem;
                    margin-bottom: 8px;
                }
                
                .eoi-form h3 {
                    font-size: 1.3rem;
                    color: #555555;
                    margin-top: 2rem;
                    margin-bottom: 1.25rem;
                }
                
                .eoi-form label {
                    font-weight: 600;
                    color: #555555;
                    font-size: 0.9rem;
                    margin-bottom: 10px;
                }
                
                .eoi-form .form-control,
                .eoi-form select,
                .eoi-form textarea {
                    border: 1px solid #e0e0e0;
                    border-radius: 8px;
                    background-color: #f8f9fa;
                    padding: 14px 18px;
                    transition: all 0.3s ease;
                    color: #333333;
                }
                
                .eoi-form .form-control:focus,
                .eoi-form select:focus,
                .eoi-form textarea:focus {
                    background-color: #ffffff;
                    border-color: #007bff;
                    box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.15);
                    transform: translateY(-1px);
                }
                
                .eoi-form .form-control::placeholder {
                    color: #9e9e9e;
                    font-weight: 300;
                }
                
                .eoi-form .form-text {
                    color: #757575;
                    font-size: 0.85rem;
                    margin-top: 8px;
                }
                
                .eoi-form .btn-primary {
                    background: linear-gradient(135deg, #0070e0, #005bb5);
                    border: none;
                    color: white;
                    border-radius: 8px;
                    padding: 14px 30px;
                    font-weight: 600;
                    letter-spacing: 0.02em;
                    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
                }
                
                .eoi-form .btn-primary:hover {
                    background: linear-gradient(135deg, #0062cc, #004c99);
                    box-shadow: 0 6px 15px rgba(0, 123, 255, 0.4);
                    transform: translateY(-2px);
                }';
                break;

            case 'classic':
                echo '.eoi-form {
                    font-family: "Georgia", serif;
                    background-color: #fffef9;
                    border: 1px solid #e0d9c5;
                    padding: 30px;
                    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
                    border-radius: 4px;
                    color: #3a3a3a;
                }
                
                .eoi-form h2,
                .eoi-form h3 {
                    font-family: "Georgia", serif;
                    color: #3a3a3a;
                    text-align: center;
                    border-bottom: 2px solid #e0d9c5;
                    padding-bottom: 12px;
                    font-weight: normal;
                }
                
                .eoi-form h2 {
                    font-size: 2rem;
                    margin-bottom: 1.5rem;
                }
                
                .eoi-form h3 {
                    font-size: 1.5rem;
                    margin-top: 2rem;
                    margin-bottom: 1.5rem;
                }
                
                .eoi-form label {
                    font-weight: normal;
                    color: #3a3a3a;
                    font-size: 1rem;
                }
                
                .eoi-form .form-control,
                .eoi-form select,
                .eoi-form textarea {
                    border: 1px solid #c9c2b0;
                    border-radius: 3px;
                    background-color: #fffef9;
                    color: #3a3a3a;
                    padding: 10px 14px;
                    box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.05);
                }
                
                .eoi-form .form-control:focus,
                .eoi-form select:focus,
                .eoi-form textarea:focus {
                    border-color: #a99d7c;
                    box-shadow: 0 0 0 2px rgba(169, 157, 124, 0.25);
                }
                
                .eoi-form .form-control::placeholder {
                    color: #a99d7c;
                    font-style: italic;
                }
                
                .eoi-form .form-text {
                    color: #6c6756;
                    font-style: italic;
                }
                
                .eoi-form .btn-primary {
                    background-color: #6c6756;
                    border-color: #5a5646;
                    color: white;
                    font-family: "Georgia", serif;
                    font-style: normal;
                    border-radius: 3px;
                    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
                }
                
                .eoi-form .btn-primary:hover {
                    background-color: #5a5646;
                    border-color: #4a4636;
                }';
                break;

            case 'minimal':
                echo '.eoi-form {
                    font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
                    background-color: #fff;
                    padding: 40px;
                    border: none;
                    box-shadow: none;
                    color: #333;
                    max-width: 700px;
                    margin: 0 auto;
                }
                
                .eoi-form h2,
                .eoi-form h3 {
                    color: #333;
                    border: none;
                    font-weight: 300;
                    text-align: center;
                    padding-bottom: 0;
                }
                
                .eoi-form h2 {
                    font-size: 1.8rem;
                    margin-bottom: 2rem;
                }
                
                .eoi-form h3 {
                    font-size: 1.2rem;
                    margin-top: 2rem;
                    margin-bottom: 1.5rem;
                    color: #555;
                }
                
                .eoi-form label {
                    font-size: 0.9rem;
                    color: #555;
                    font-weight: 400;
                    margin-bottom: 6px;
                }
                
                .eoi-form .form-control,
                .eoi-form select,
                .eoi-form textarea {
                    border: none;
                    border-bottom: 1px solid #ddd;
                    border-radius: 0;
                    padding: 10px 2px;
                    background: transparent;
                    color: #333;
                }
                
                .eoi-form .form-control:focus,
                .eoi-form select:focus,
                .eoi-form textarea:focus {
                    border-bottom-color: #333;
                    box-shadow: none;
                }
                
                .eoi-form .form-control::placeholder {
                    color: #bbb;
                }
                
                .eoi-form .form-text {
                    color: #999;
                    font-size: 0.8rem;
                }
                
                .eoi-form .btn-primary {
                    background-color: #333;
                    border: none;
                    color: white;
                    border-radius: 0;
                    padding: 12px 30px;
                    text-transform: uppercase;
                    letter-spacing: 2px;
                    font-size: 0.9rem;
                    font-weight: 400;
                    box-shadow: none;
                }
                
                .eoi-form .btn-primary:hover {
                    background-color: #000;
                    transform: none;
                    box-shadow: none;
                }';
                break;

            case 'dark':
                echo '.eoi-form {
                    background-color: #1e2024;
                    color: #ffffff;
                    border: 1px solid #32363a;
                    border-radius: 8px;
                    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
                }
                
                .eoi-form h2,
                .eoi-form h3 {
                    color: #ffffff;
                    border-bottom-color: #32363a;
                }
                
                .eoi-form h2 {
                    font-weight: 600;
                }
                
                .eoi-form h3 {
                    color: #ffffff;
                }
                
                .eoi-form label {
                    color: #ffffff;
                    font-weight: 500;
                }
                
                .eoi-form .form-control,
                .eoi-form select,
                .eoi-form textarea {
                    background-color: #32363a;
                    border: 1px solid #474b50;
                    color: #ffffff;
                }
                
                .eoi-form .form-control::placeholder {
                    color: #d1d5db;
                    opacity: 0.8;
                }
                
                .eoi-form .form-control:focus,
                .eoi-form select:focus,
                .eoi-form textarea:focus {
                    background-color: #3a3f44;
                    border-color: #15aabf;
                    box-shadow: 0 0 0 3px rgba(21, 170, 191, 0.25);
                }
                
                .eoi-form .form-text {
                    color: #d1d5db;
                }
                
                .eoi-form .form-check-label {
                    color: #ffffff;
                }
                
                .eoi-form .btn-primary {
                    background-color: #15aabf;
                    border-color: #15aabf;
                    color: #ffffff;
                    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
                }
                
                .eoi-form .btn-primary:hover {
                    background-color: #1098ac;
                    border-color: #1098ac;
                    box-shadow: 0 6px 14px rgba(0, 0, 0, 0.4);
                }
                
                .eoi-form .required-indicator {
                    color: #f5c245;
                }
                
                body {
                    background-color: #121416;
                    color: #e4e6eb;
                }';
                break;

            case 'corporate':
                echo '.eoi-form {
                    font-family: "Segoe UI", "Arial", sans-serif;
                    background-color: #ffffff;
                    border: 1px solid #e6e6e6;
                    padding: 30px;
                    border-radius: 6px;
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
                    color: #333333;
                }
                
                .eoi-form h2,
                .eoi-form h3 {
                    color: #2c3e50;
                    border-bottom: 1px solid #e6e6e6;
                    padding-bottom: 15px;
                    font-weight: 600;
                }
                
                .eoi-form h2 {
                    font-size: 1.8rem;
                }
                
                .eoi-form h3 {
                    font-size: 1.4rem;
                    margin-top: 2rem;
                }
                
                .eoi-form label {
                    color: #4a5568;
                    font-weight: 600;
                    font-size: 0.9rem;
                }
                
                .eoi-form .form-control,
                .eoi-form select,
                .eoi-form textarea {
                    border: 1px solid #cbd5e0;
                    border-radius: 4px;
                    background-color: #f8fafc;
                    color: #2d3748;
                    padding: 12px 16px;
                    box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.05);
                }
                
                .eoi-form .form-control:focus,
                .eoi-form select:focus,
                .eoi-form textarea:focus {
                    border-color: #4299e1;
                    background-color: #ffffff;
                    box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.15);
                }
                
                .eoi-form .form-control::placeholder {
                    color: #a0aec0;
                }
                
                .eoi-form .form-text {
                    color: #718096;
                    font-size: 0.85rem;
                }
                
                .eoi-form .btn-primary {
                    background-color: #3182ce;
                    border-color: #3182ce;
                    color: white;
                    font-weight: 600;
                    padding: 12px 24px;
                    border-radius: 4px;
                    box-shadow: 0 3px 6px rgba(49, 130, 206, 0.15);
                }
                
                .eoi-form .btn-primary:hover {
                    background-color: #2b6cb0;
                    border-color: #2b6cb0;
                    box-shadow: 0 4px 8px rgba(49, 130, 206, 0.2);
                }';
                break;

            case 'vibrant':
                echo '.eoi-form {
                    font-family: "Poppins", sans-serif;
                    background: linear-gradient(145deg, #f0f4fd 0%, #e8f0fc 100%);
                    border: none;
                    padding: 35px;
                    border-radius: 12px;
                    box-shadow: 0 10px 30px rgba(0, 82, 174, 0.08);
                    color: #333333;
                }
                
                .eoi-form h2,
                .eoi-form h3 {
                    color: #1a56db;
                    border: none;
                    position: relative;
                    padding-bottom: 5px;
                }
                
                .eoi-form h2 {
                    font-size: 2rem;
                    font-weight: 700;
                    margin-bottom: 10px;
                }
                
                .eoi-form h3 {
                    font-size: 1.3rem;
                    font-weight: 600;
                    color: #3672eb;
                    margin-top: 30px;
                }
                
                .eoi-form h2::after {
                    content: "";
                    position: absolute;
                    bottom: -5px;
                    left: 0;
                    width: 100px;
                    height: 4px;
                    background: linear-gradient(90deg, #4776E6, #8E54E9);
                    border-radius: 2px;
                }
                
                .eoi-form label {
                    color: #4b5563;
                    font-weight: 500;
                    margin-bottom: 10px;
                    font-size: 0.95rem;
                }
                
                .eoi-form .form-control,
                .eoi-form select,
                .eoi-form textarea {
                    border: 1px solid #d1d5db;
                    border-radius: 10px;
                    background-color: rgba(255, 255, 255, 0.95);
                    padding: 13px 18px;
                    color: #374151;
                    transition: all 0.3s ease;
                    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.03);
                }
                
                .eoi-form .form-control:focus,
                .eoi-form select:focus,
                .eoi-form textarea:focus {
                    border-color: #4776E6;
                    background-color: #ffffff;
                    box-shadow: 0 0 0 4px rgba(71, 118, 230, 0.15);
                    transform: translateY(-2px);
                }
                
                .eoi-form .form-control::placeholder {
                    color: #9ca3af;
                }
                
                .eoi-form .form-text {
                    color: #6b7280;
                    font-size: 0.85rem;
                    margin-top: 8px;
                }
                
                .eoi-form .btn-primary {
                    background: linear-gradient(135deg, #4776E6, #8E54E9);
                    border: none;
                    color: white;
                    border-radius: 10px;
                    padding: 14px 30px;
                    font-weight: 600;
                    box-shadow: 0 8px 15px rgba(71, 118, 230, 0.3);
                    transform: translateY(0);
                    transition: all 0.3s ease;
                }
                
                .eoi-form .btn-primary:hover {
                    box-shadow: 0 10px 20px rgba(71, 118, 230, 0.4);
                    transform: translateY(-3px);
                }
                
                .eoi-form .btn-primary:active {
                    box-shadow: 0 5px 10px rgba(71, 118, 230, 0.2);
                    transform: translateY(-1px);
                }
                
                .eoi-form .required-indicator {
                    color: #ef4444;
                }
                
                body {
                    background: linear-gradient(135deg, #f5f7fa 0%, #e4e7eb 100%);
                }';
                break;
        }
        ?>
    </style>
</head>


<body>
    <div class="container">
        <?php if ($formSubmitted && !empty($errors)): ?>
            <div class="alert alert-danger">
                <strong>Error:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="eoi-form <?php echo htmlspecialchars($formTheme); ?>-theme">
            <form id="eoiForm" method="post" action="" class="needs-validation" novalidate>
                <h2 class="form-title"><?php echo htmlspecialchars($eoiForm->name); ?></h2>
                <?php if (!empty($eoiForm->details)): ?>
                    <p class="form-description mb-4"><?php echo htmlspecialchars($eoiForm->details); ?></p>
                <?php endif; ?>

                <?php foreach ($sections as $section): ?>
                    <!-- Form Section -->
                    <div class="form-section-container" id="section_<?php echo $section->section_id; ?>">
                        <h3 class="section-title"><?php echo htmlspecialchars($section->title); ?></h3>
                        <?php if (!empty($section->description)): ?>
                            <p class="section-description mb-3"><?php echo htmlspecialchars($section->description); ?></p>
                        <?php endif; ?>

                        <div class="row">
                            <?php
                            // Get fields for this section
                            $sectionFields = isset($formFieldsData[$section->section_id]) ? $formFieldsData[$section->section_id] : (isset($formFieldsData[$section->ID]) ? $formFieldsData[$section->ID] : []);

                            if (!empty($sectionFields)):
                                foreach ($sectionFields as $field):
                                    // Get field data - support both object and array structures
                                    $fieldId = is_object($field) ? $field->question_id : $field['id'];
                                    $fieldType = is_object($field) ? $field->question_type : $field['type'];
                                    $fieldText = is_object($field) ? $field->question_text : $field['label'];
                                    $isRequired = is_object($field) ? $field->is_required : ($field['required'] ?? false);
                                    $isFullWidth = is_object($field) ? $field->is_full_width : ($field['fullWidth'] ?? false);
                                    $placeholder = is_object($field) ? $field->placeholder_text : ($field['placeholder'] ?? '');
                                    $helpText = is_object($field) ? $field->help_text : ($field['helpText'] ?? '');
                                    $htmlContent = is_object($field) ? $field->html_content : ($field['htmlContent'] ?? '');

                                    // Get options for select, radio, checkbox fields
                                    $options = [];
                                    if (in_array($fieldType, ['select', 'radio', 'checkbox'])) {
                                        if (is_object($field)) {
                                            if (isset($field->options) && is_array($field->options)) {
                                                $options = $field->options;
                                            } else {
                                                // Try to get options from question_options table
                                                $options = $scdb->get_results("
                                                    SELECT * FROM question_options 
                                                    WHERE question_id = '{$field->ID}' 
                                                    ORDER BY display_order ASC
                                                ");
                                            }
                                        } else if (isset($field['options']) && is_array($field['options'])) {
                                            $options = $field['options'];
                                        }
                                    }

                                    // Determine if this field is full width or half width
                                    $colClass = $isFullWidth ? 'col-12' : 'col-md-6';
                            ?>
                                    <div class="<?php echo $colClass; ?>">
                                        <?php if ($fieldType === 'section'): ?>
                                            <!-- Section Heading -->
                                            <h4 class="sub-section-title"><?php echo htmlspecialchars($fieldText); ?></h4>
                                            <?php if (!empty($htmlContent)): ?>
                                                <div class="html-content mb-3"><?php echo $htmlContent; ?></div>
                                            <?php endif; ?>

                                        <?php elseif ($fieldType === 'html'): ?>
                                            <!-- HTML Content -->
                                            <div class="html-content mb-3"><?php echo $htmlContent; ?></div>

                                        <?php else: ?>
                                            <!-- Regular Form Field -->
                                            <div class="form-group">
                                                <label for="<?php echo $fieldId; ?>">
                                                    <?php echo htmlspecialchars($fieldText); ?>
                                                    <?php if ($isRequired): ?>
                                                        <span class="required-indicator">*</span>
                                                    <?php endif; ?>
                                                </label>

                                                <?php switch ($fieldType):
                                                    case 'text':
                                                    case 'email':
                                                    case 'tel':
                                                    case 'number':
                                                    case 'date': ?>
                                                        <input
                                                            type="<?php echo $fieldType; ?>"
                                                            class="form-control"
                                                            id="<?php echo $fieldId; ?>"
                                                            name="<?php echo $fieldId; ?>"
                                                            placeholder="<?php echo htmlspecialchars($placeholder); ?>"
                                                            <?php echo $isRequired ? 'required' : ''; ?>
                                                            value="<?php echo isset($_POST[$fieldId]) ? htmlspecialchars($_POST[$fieldId]) : ''; ?>">
                                                        <?php if ($isRequired): ?>
                                                            <div class="invalid-feedback">
                                                                Please provide a valid <?php echo strtolower($fieldText); ?>.
                                                            </div>
                                                        <?php endif; ?>
                                                        <?php break; ?>

                                                    <?php
                                                    case 'textarea': ?>
                                                        <textarea
                                                            class="form-control"
                                                            id="<?php echo $fieldId; ?>"
                                                            name="<?php echo $fieldId; ?>"
                                                            rows="3"
                                                            placeholder="<?php echo htmlspecialchars($placeholder); ?>"
                                                            <?php echo $isRequired ? 'required' : ''; ?>><?php echo isset($_POST[$fieldId]) ? htmlspecialchars($_POST[$fieldId]) : ''; ?></textarea>
                                                        <?php if ($isRequired): ?>
                                                            <div class="invalid-feedback">
                                                                Please provide a valid <?php echo strtolower($fieldText); ?>.
                                                            </div>
                                                        <?php endif; ?>
                                                        <?php break; ?>

                                                    <?php
                                                    case 'select': ?>
                                                        <select
                                                            class="form-control"
                                                            id="<?php echo $fieldId; ?>"
                                                            name="<?php echo $fieldId; ?>"
                                                            <?php echo $isRequired ? 'required' : ''; ?>>
                                                            <option value=""><?php echo htmlspecialchars($placeholder) ?: 'Select an option'; ?></option>
                                                            <?php foreach ($options as $option):
                                                                $optionText = is_object($option) ? $option->option_text : $option['text'];
                                                                $optionValue = is_object($option) ? $option->option_value : $option['value'];
                                                            ?>
                                                                <option
                                                                    value="<?php echo htmlspecialchars($optionValue); ?>"
                                                                    <?php echo (isset($_POST[$fieldId]) && $_POST[$fieldId] == $optionValue) ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($optionText); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <?php if ($isRequired): ?>
                                                            <div class="invalid-feedback">
                                                                Please select a <?php echo strtolower($fieldText); ?>.
                                                            </div>
                                                        <?php endif; ?>
                                                        <?php break; ?>

                                                    <?php
                                                    case 'radio': ?>
                                                        <div class="radio-group">
                                                            <?php foreach ($options as $option):
                                                                $optionText = is_object($option) ? $option->option_text : $option['text'];
                                                                $optionValue = is_object($option) ? $option->option_value : $option['value'];
                                                            ?>
                                                                <div class="form-check">
                                                                    <input
                                                                        class="form-check-input"
                                                                        type="radio"
                                                                        name="<?php echo $fieldId; ?>"
                                                                        id="<?php echo $fieldId . '_' . $optionValue; ?>"
                                                                        value="<?php echo htmlspecialchars($optionValue); ?>"
                                                                        <?php echo $isRequired ? 'required' : ''; ?>
                                                                        <?php echo (isset($_POST[$fieldId]) && $_POST[$fieldId] == $optionValue) ? 'checked' : ''; ?>>
                                                                    <label class="form-check-label" for="<?php echo $fieldId . '_' . $optionValue; ?>">
                                                                        <?php echo htmlspecialchars($optionText); ?>
                                                                    </label>
                                                                </div>
                                                            <?php endforeach; ?>
                                                            <?php if ($isRequired): ?>
                                                                <div class="invalid-feedback">
                                                                    Please select a <?php echo strtolower($fieldText); ?>.
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php break; ?>

                                                    <?php
                                                    case 'checkbox': ?>
                                                        <div class="checkbox-group">
                                                            <?php foreach ($options as $option):
                                                                $optionText = is_object($option) ? $option->option_text : $option['text'];
                                                                $optionValue = is_object($option) ? $option->option_value : $option['value'];
                                                            ?>
                                                                <div class="form-check">
                                                                    <input
                                                                        class="form-check-input"
                                                                        type="checkbox"
                                                                        name="<?php echo $fieldId; ?>[]"
                                                                        id="<?php echo $fieldId . '_' . $optionValue; ?>"
                                                                        value="<?php echo htmlspecialchars($optionValue); ?>"
                                                                        <?php echo (isset($_POST[$fieldId]) && is_array($_POST[$fieldId]) && in_array($optionValue, $_POST[$fieldId])) ? 'checked' : ''; ?>
                                                                        <?php echo $isRequired ? 'required' : ''; ?>>
                                                                    <label class="form-check-label" for="<?php echo $fieldId . '_' . $optionValue; ?>">
                                                                        <?php echo htmlspecialchars($optionText); ?>
                                                                    </label>
                                                                </div>
                                                            <?php endforeach; ?>
                                                            <?php if ($isRequired): ?>
                                                                <div class="invalid-feedback">
                                                                    Please select at least one option.
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php break; ?>
                                                <?php endswitch; ?>

                                                <?php if (!empty($helpText)): ?>
                                                    <small class="form-text text-muted"><?php echo htmlspecialchars($helpText); ?></small>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php
                                endforeach;
                            else:
                                ?>
                                <div class="col-12">
                                    <p class="text-muted">No fields available in this section.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="form-submit-container text-center mt-4">
                    <button type="submit" name="submit_eoi" value="1" class="btn btn-primary">
                        <i class="fas fa-paper-plane mr-2"></i> Submit Form
                    </button>
                </div>
            </form>
        </div>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation script
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                // Fetch all the forms we want to apply custom Bootstrap validation styles to
                var forms = document.getElementsByClassName('needs-validation');

                // Loop over them and prevent submission
                Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });

                // Fix for checkbox group validation
                document.querySelectorAll('.checkbox-group').forEach(function(group) {
                    const checkboxes = group.querySelectorAll('input[type="checkbox"]');
                    const isRequired = checkboxes.length > 0 && checkboxes[0].required;

                    if (isRequired) {
                        checkboxes.forEach(function(checkbox) {
                            checkbox.addEventListener('change', function() {
                                const checked = Array.from(checkboxes).some(cb => cb.checked);
                                checkboxes.forEach(function(cb) {
                                    cb.required = !checked;
                                });
                            });
                        });
                    }
                });
            }, false);
        })();
    </script>
</body>

</html>