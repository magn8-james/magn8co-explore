<?php
include 'load.php';

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Form ID is required");
}

$eoiId = intval($_GET['id']);

// Get EOI details
$eoi = $scdb->get_row("SELECT * FROM eoi WHERE ID = $eoiId");

if (!$eoi) {
    die("Form not found");
}

// Get custom questions
$customQuestions = $scdb->get_results("SELECT * FROM custom_eoi_questions WHERE eoi_id = $eoiId ORDER BY display_order");

// Process questions and get their options
$processedQuestions = [];
if ($customQuestions) {
    foreach ($customQuestions as $question) {
        $questionData = [
            'id' => $question->ID,
            'label' => $question->question_text,
            'type' => $question->question_type,
            'required' => (bool) $question->is_required,
            'placeholder' => $question->placeholder_text,
            'helpText' => $question->help_text,
            'options' => []
        ];

        // Get options for select, radio, checkbox if applicable
        if ($question->question_type === 'select' || $question->question_type === 'radio' || $question->question_type === 'checkbox') {
            $options = $scdb->get_results("SELECT * FROM question_options WHERE question_id = {$question->ID} ORDER BY display_order");

            if ($options) {
                foreach ($options as $option) {
                    $questionData['options'][] = [
                        'text' => $option->option_text,
                        'value' => $option->option_value
                    ];
                }
            }
        }

        $processedQuestions[] = $questionData;
    }
}

// Process form submission
$formSubmitted = false;
$formErrors = [];
$formSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_eoi'])) {
    // Validate required fields
    if (empty($_POST['first_name'])) {
        $formErrors['first_name'] = 'First name is required';
    }

    if (empty($_POST['last_name'])) {
        $formErrors['last_name'] = 'Last name is required';
    }

    if (empty($_POST['address1'])) {
        $formErrors['address1'] = 'Address is required';
    }

    if (empty($_POST['postcode'])) {
        $formErrors['postcode'] = 'Postcode is required';
    }

    // Validate email format if provided
    if (!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $formErrors['email'] = 'Please enter a valid email address';
    }

    // Validate custom required fields
    if ($processedQuestions) {
        foreach ($processedQuestions as $question) {
            $fieldName = 'question_' . $question['id'];

            if ($question['required'] && empty($_POST[$fieldName])) {
                $formErrors[$fieldName] = $question['label'] . ' is required';
            }
        }
    }

    $formSubmitted = true;

    // If no errors, save the submission
    if (empty($formErrors)) {
        // Save to eoi_submissions table
        $submissionId = $scdb->insert('eoi_submissions', [
            'eoi_id' => $eoiId,
            'first_name' => $_POST['first_name'] ?? '',
            'last_name' => $_POST['last_name'] ?? '',
            'email' => $_POST['email'] ?? '',
            'phone' => $_POST['tel'] ?? '',
            'dob' => !empty($_POST['dob']) ? date('Y-m-d', strtotime($_POST['dob'])) : null,
            'address1' => $_POST['address1'] ?? '',
            'postcode' => $_POST['postcode'] ?? '',
            'status' => 'New'
        ]);

        // Save custom field responses
        if ($submissionId && $processedQuestions) {
            foreach ($processedQuestions as $question) {
                $fieldName = 'question_' . $question['id'];
                $responseValue = '';

                // Handle different types of fields
                if ($question['type'] === 'checkbox' && isset($_POST[$fieldName]) && is_array($_POST[$fieldName])) {
                    $responseValue = implode(', ', $_POST[$fieldName]);
                } else {
                    $responseValue = $_POST[$fieldName] ?? '';
                }

                if (!empty($responseValue)) {
                    $scdb->insert('submission_responses', [
                        'submission_id' => $submissionId,
                        'question_id' => $question['id'],
                        'response_text' => $responseValue
                    ]);
                }
            }
        }

        $formSuccess = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($eoi->name); ?> - Expression of Interest</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">


    <script>
        function setCSSVariables2() {
            //NOTE USE THIS TO SET VARIABLES FOR ALL THEMED ELEMENTS IE BUTTONS, TEXT, SIDEBAR ETC
            var r = document.querySelector(':root');
            r.style.setProperty('--primaryColour', '<?php echo header_colour(); ?>');
            r.style.setProperty('--secondaryColour', '<?php echo secondary_colour(); ?>');
            r.style.setProperty('--topbarColour', '<?php echo topbar_colour(); ?>');
            r.style.setProperty('--textColour', '<?php echo text_colour(); ?>');
            r.style.setProperty('--sectionColour', '<?php echo section_colour(); ?>');
        }
        setCSSVariables2();
    </script>


</head>

<body>
    <div class="container">
        <?php if ($formSuccess): ?>
            <!-- Success Message -->
            <div class="form-container success-message">
                <div class="success-icon"></div>
                <h2>Thank You!</h2>
                <p>Your expression of interest has been submitted successfully.</p>
                <p>We have received your information and will be in touch soon.</p>
                <a href="<?php echo $_SERVER['PHP_SELF'] . '?id=' . $eoiId; ?>" class="btn btn-primary">Submit Another Response</a>
            </div>
        <?php else: ?>
            <!-- Form Container -->
            <div class="form-container">
                <!-- Form Header -->
                <div class="form-header">
                    <h1><?php echo htmlspecialchars($eoi->name); ?></h1>
                    <?php if (!empty($eoi->details)): ?>
                        <p><?php echo nl2br(htmlspecialchars($eoi->details)); ?></p>
                    <?php endif; ?>
                </div>

                <?php if ($formSubmitted && !empty($formErrors)): ?>
                    <div class="alert alert-danger">
                        <strong>Please correct the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach ($formErrors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- EOI Form -->
                <form method="post" action="<?php echo $_SERVER['PHP_SELF'] . '?id=' . $eoiId; ?>">
                    <!-- Contact Information Section -->
                    <div class="form-section">
                        <h3><strong>Contact</strong> Information</h3>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="first_name" class="required">First Name</label>
                                <div class="input-group">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" class="form-control <?php echo isset($formErrors['first_name']) ? 'is-invalid' : ''; ?>"
                                        id="first_name" name="first_name" placeholder="Enter your first name"
                                        value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>" required>
                                </div>
                                <?php if (isset($formErrors['first_name'])): ?>
                                    <div class="invalid-feedback"><?php echo htmlspecialchars($formErrors['first_name']); ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="last_name" class="required">Last Name</label>
                                <div class="input-group">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" class="form-control <?php echo isset($formErrors['last_name']) ? 'is-invalid' : ''; ?>"
                                        id="last_name" name="last_name" placeholder="Enter your last name"
                                        value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" required>
                                </div>
                                <?php if (isset($formErrors['last_name'])): ?>
                                    <div class="invalid-feedback"><?php echo htmlspecialchars($formErrors['last_name']); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="tel">Mobile</label>
                                <div class="input-group">
                                    <i class="fas fa-phone input-icon"></i>
                                    <input type="tel" class="form-control" id="tel" name="tel"
                                        placeholder="Enter your phone number" value="<?php echo htmlspecialchars($_POST['tel'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="email">Email</label>
                                <div class="input-group">
                                    <i class="fas fa-envelope input-icon"></i>
                                    <input type="email" class="form-control <?php echo isset($formErrors['email']) ? 'is-invalid' : ''; ?>"
                                        id="email" name="email" placeholder="Enter your email address"
                                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                                </div>
                                <?php if (isset($formErrors['email'])): ?>
                                    <div class="invalid-feedback"><?php echo htmlspecialchars($formErrors['email']); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="dob">Date of Birth</label>
                                <div class="date-field">
                                    <i class="fas fa-calendar-alt input-icon"></i>
                                    <input type="date" class="form-control" id="dob" name="dob"
                                        value="<?php echo htmlspecialchars($_POST['dob'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Address Details Section -->
                    <div class="form-section">
                        <h3><strong>Address</strong> Details</h3>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="address1" class="required">Address Line 1</label>
                                <div class="input-group">
                                    <i class="fas fa-map-marker-alt input-icon"></i>
                                    <input type="text" class="form-control <?php echo isset($formErrors['address1']) ? 'is-invalid' : ''; ?>"
                                        id="address1" name="address1" placeholder="Enter your address"
                                        value="<?php echo htmlspecialchars($_POST['address1'] ?? ''); ?>" required>
                                </div>
                                <?php if (isset($formErrors['address1'])): ?>
                                    <div class="invalid-feedback"><?php echo htmlspecialchars($formErrors['address1']); ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="postcode" class="required">Postcode</label>
                                <div class="input-group">
                                    <i class="fas fa-map-pin input-icon"></i>
                                    <input type="text" class="form-control <?php echo isset($formErrors['postcode']) ? 'is-invalid' : ''; ?>"
                                        id="postcode" name="postcode" placeholder="Enter your postcode"
                                        value="<?php echo htmlspecialchars($_POST['postcode'] ?? ''); ?>" required>
                                </div>
                                <?php if (isset($formErrors['postcode'])): ?>
                                    <div class="invalid-feedback"><?php echo htmlspecialchars($formErrors['postcode']); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Custom Fields Section -->
                    <?php if (count($processedQuestions) > 0): ?>
                        <div class="form-section">
                            <h3><strong>Additional</strong> Information</h3>

                            <?php
                            // Group fields into rows of 2
                            for ($i = 0; $i < count($processedQuestions); $i += 2):
                                $question1 = $processedQuestions[$i];
                                $question2 = isset($processedQuestions[$i + 1]) ? $processedQuestions[$i + 1] : null;
                            ?>
                                <div class="form-row">
                                    <!-- First question in row -->
                                    <div class="form-group <?php echo $question2 ? 'col-md-6' : 'col-md-12'; ?>">
                                        <?php renderPublicFormField($question1, $formErrors, $_POST); ?>
                                    </div>

                                    <!-- Second question in row, if exists -->
                                    <?php if ($question2): ?>
                                        <div class="form-group col-md-6">
                                            <?php renderPublicFormField($question2, $formErrors, $_POST); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>

                    <div class="text-center mt-4 mb-3">
                        <button type="submit" name="submit_eoi" class="btn btn-submit">
                            <i class="fas fa-paper-plane mr-2"></i> Submit Form
                        </button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <style>
        /* Modern form styling */
        body {
            background-color: #f8fafc;
            font-family: 'Nunito', 'Segoe UI', Roboto, sans-serif;
            padding: 20px 0;
            color: #2c3e50;
        }

        .form-container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            padding: 40px;
            margin-bottom: 40px;
        }

        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .form-header h1 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: #64748b;
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto;
        }

        .form-section {
            margin-bottom: 40px;
        }

        .form-section h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            position: relative;
            text-align: center;
        }

        .form-section h3:after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 0;
            width: 80px;
            height: 3px;
            background: linear-gradient(to right, #3498db, #2ecc71);
            transform: translateX(-50%);
        }

        .form-section h3 strong {
            color: #3498db;
        }

        .form-group label {
            font-weight: 500;
            color: #34495e;
            margin-bottom: 0.5rem;
        }

        .form-group label.required:after {
            content: '*';
            color: #e74c3c;
            margin-left: 4px;
        }

        .form-control {
            border: 1px solid #dfe6e9;
            border-radius: 6px;
            padding: 0.6rem 1rem;
            height: auto;
            font-size: 0.95rem;
            box-shadow: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.15);
            outline: none;
        }

        .form-control::placeholder {
            color: #b2bec3;
            font-weight: 300;
        }

        .input-group {
            position: relative;
        }

        .input-group .form-control {
            padding-left: 2.5rem;
            width: 100%;
        }

        .input-icon {
            position: absolute;
            left: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            color: #7f8c8d;
            z-index: 5;
            pointer-events: none;
        }

        /* Date field specific */
        .date-field {
            position: relative;
        }

        .date-field .form-control {
            padding-left: 2.5rem;
        }

        .date-field .input-icon {
            position: absolute;
            left: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            color: #7f8c8d;
            z-index: 1;
        }

        /* Select styling */
        select.form-control {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%237f8c8d' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: calc(100% - 0.75rem) center;
            padding-right: 2.5rem;
        }

        .form-check {
            display: block;
            margin-bottom: 0.75rem;
            padding-left: 1.75rem;
        }

        .form-check-input {
            margin-left: -1.75rem;
            margin-top: 0.25rem;
            width: 1.1rem;
            height: 1.1rem;
        }

        .form-check-label {
            margin-bottom: 0;
            font-weight: 400;
        }

        .help-text {
            font-size: 0.8rem;
            color: #7f8c8d;
            margin-top: 0.25rem;
        }

        .btn-submit {
            background: linear-gradient(to right, #3498db, #2ecc71);
            border: none;
            border-radius: 6px;
            color: white;
            font-weight: 600;
            padding: 0.8rem 2rem;
            font-size: 1rem;
            transition: all 0.2s ease;
            box-shadow: 0 4px 6px rgba(52, 152, 219, 0.2);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(52, 152, 219, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(52, 152, 219, 0.2);
        }

        .form-row {
            margin-bottom: 1.5rem;
        }

        .is-invalid {
            border-color: #e74c3c !important;
        }

        .invalid-feedback {
            color: #e74c3c;
            font-size: 0.85rem;
            display: block;
            margin-top: 0.25rem;
        }

        .success-message {
            text-align: center;
            padding: 60px 20px;
        }

        .success-icon {
            display: inline-block;
            width: 80px;
            height: 80px;
            background-color: #2ecc71;
            border-radius: 50%;
            margin-bottom: 20px;
            position: relative;
        }

        .success-icon:after {
            content: '';
            position: absolute;
            width: 40px;
            height: 20px;
            border-left: 4px solid white;
            border-bottom: 4px solid white;
            transform: rotate(-45deg);
            top: 25px;
            left: 20px;
        }

        .success-message h2 {
            color: #2ecc71;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .success-message p {
            color: #64748b;
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto 30px;
        }

        /* Media queries */
        @media (max-width: 768px) {
            .form-container {
                padding: 30px 20px;
            }

            .form-row>div {
                margin-bottom: 1rem;
            }
        }
    </style>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>

<?php
/**
 * Helper function to render form fields for public form
 */
function renderPublicFormField($question, $formErrors, $postData)
{
    $fieldName = 'question_' . $question['id'];
    $isRequired = $question['required'];
    $errorClass = isset($formErrors[$fieldName]) ? 'is-invalid' : '';
    $value = $postData[$fieldName] ?? '';

    // Label with required indicator if needed
    echo '<label for="' . $fieldName . '" class="' . ($isRequired ? 'required' : '') . '">' .
        htmlspecialchars($question['label']) . '</label>';

    // Field
    switch ($question['type']) {
        case 'text':
        case 'number':
            echo '
                <div class="input-group">
                    <i class="fas fa-keyboard input-icon"></i>
                    <input type="' . $question['type'] . '" class="form-control ' . $errorClass . '" id="' . $fieldName . '" 
                        name="' . $fieldName . '" placeholder="' . htmlspecialchars($question['placeholder'] ?? '') . '" 
                        value="' . htmlspecialchars($value) . '" ' . ($isRequired ? 'required' : '') . '>
                </div>';
            break;

        case 'email':
            echo '
                <div class="input-group">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" class="form-control ' . $errorClass . '" id="' . $fieldName . '" 
                        name="' . $fieldName . '" placeholder="' . htmlspecialchars($question['placeholder'] ?? '') . '" 
                        value="' . htmlspecialchars($value) . '" ' . ($isRequired ? 'required' : '') . '>
                </div>';
            break;

        case 'tel':
            echo '
                <div class="input-group">
                    <i class="fas fa-phone input-icon"></i>
                    <input type="tel" class="form-control ' . $errorClass . '" id="' . $fieldName . '" 
                        name="' . $fieldName . '" placeholder="' . htmlspecialchars($question['placeholder'] ?? '') . '" 
                        value="' . htmlspecialchars($value) . '" ' . ($isRequired ? 'required' : '') . '>
                </div>';
            break;

        case 'textarea':
            echo '
                <div class="input-group">
                    <i class="fas fa-paragraph input-icon"></i>
                    <textarea class="form-control ' . $errorClass . '" id="' . $fieldName . '" name="' . $fieldName . '" 
                        placeholder="' . htmlspecialchars($question['placeholder'] ?? '') . '" 
                        ' . ($isRequired ? 'required' : '') . ' rows="3">' . htmlspecialchars($value) . '</textarea>
                </div>';
            break;

        case 'date':
            echo '
                <div class="date-field">
                    <i class="fas fa-calendar-alt input-icon"></i>
                    <input type="date" class="form-control ' . $errorClass . '" id="' . $fieldName . '" 
                        name="' . $fieldName . '" value="' . htmlspecialchars($value) . '" ' . ($isRequired ? 'required' : '') . '>
                </div>';
            break;

        case 'select':
            echo '<div class="input-group">
                <i class="fas fa-list input-icon"></i>
                <select class="form-control ' . $errorClass . '" id="' . $fieldName . '" 
                    name="' . $fieldName . '" ' . ($isRequired ? 'required' : '') . '>
                    <option value="">' . htmlspecialchars($question['placeholder'] ?? 'Select an option') . '</option>';

            if (!empty($question['options'])) {
                foreach ($question['options'] as $option) {
                    $selected = ($value == $option['value']) ? 'selected' : '';
                    echo '<option value="' . htmlspecialchars($option['value']) . '" ' . $selected . '>' .
                        htmlspecialchars($option['text']) . '</option>';
                }
            }

            echo '</select></div>';
            break;

        case 'radio':
            if (!empty($question['options'])) {
                echo '<div class="mt-2">';
                foreach ($question['options'] as $option) {
                    $checked = ($value == $option['value']) ? 'checked' : '';
                    $optionId = $fieldName . '_' . md5($option['value']);

                    echo '
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="' . $optionId . '" 
                                name="' . $fieldName . '" value="' . htmlspecialchars($option['value']) . '" ' . $checked . ' 
                                ' . ($isRequired ? 'required' : '') . '>
                            <label class="form-check-label" for="' . $optionId . '">' .
                        htmlspecialchars($option['text']) . '</label>
                        </div>';
                }
                echo '</div>';
            }
            break;

        case 'checkbox':
            if (!empty($question['options'])) {
                echo '<div class="mt-2">';
                foreach ($question['options'] as $option) {
                    $optionId = $fieldName . '_' . md5($option['value']);
                    $checked = '';

                    if (is_array($value) && in_array($option['value'], $value)) {
                        $checked = 'checked';
                    }

                    echo '
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="' . $optionId . '" 
                                name="' . $fieldName . '[]" value="' . htmlspecialchars($option['value']) . '" ' . $checked . '>
                            <label class="form-check-label" for="' . $optionId . '">' .
                        htmlspecialchars($option['text']) . '</label>
                        </div>';
                }
                echo '</div>';
            }
            break;
    }

    // Error message
    if (isset($formErrors[$fieldName])) {
        echo '<div class="invalid-feedback">' . htmlspecialchars($formErrors[$fieldName]) . '</div>';
    }

    // Help text
    if (!empty($question['helpText'])) {
        echo '<div class="help-text">' . htmlspecialchars($question['helpText']) . '</div>';
    }
}
?>