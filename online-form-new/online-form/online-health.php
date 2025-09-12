<?php
// --- Start PHP Logic ---
session_start();
ob_start();

include '../../load_api.php';

// --- Session Validation ---
// Check if leadID exists in session
if (!isset($_SESSION['lead_id'])) {
    header('Location: online-contact-details.php');
    ob_end_flush();
    exit();
}

// Fetch lead information
$leadID = $_SESSION['lead_id'];
$lead = $scdb->get_row("SELECT secureLink FROM leads WHERE ID = '$leadID'");

// Verify we have a secureLink for security
if (!$lead || empty($lead->secureLink)) {
    // Something's wrong, redirect back to contact form
    header('Location: online-contact-details.php');
    ob_end_flush();
    exit();
}

include 'theme-header.php';

// Load existing health data if available
$lldd = $scdb->get_row("SELECT * FROM onboarding_lldd_health WHERE leadID = '$leadID'", ARRAY_A);
$llddTypes = [];

if ($lldd && $lldd['lldd'] == '1') {
    $llddTypes = $scdb->get_results("SELECT * FROM onboarding_health_problems WHERE leadID = '$leadID'", ARRAY_A);
    $llddTypes = array_column($llddTypes, 'healthProblemID');
}

$useTypes = false;

// Initialize error variable
$error = null;

// Form submission handling
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate required fields
    $errors = [];

    $newLLDD = isset($_POST['lldd']) ? filter_input(INPUT_POST, 'lldd', FILTER_SANITIZE_SPECIAL_CHARS) : "";

    if (empty($newLLDD)) {
        $errors[] = "Please indicate if you have any disabilities, health problems or learning difficulties.";
    }

    // Process additional fields if LLDD is 1
    if ($newLLDD == '1') {
        $useTypes = true;
        $support = isset($_POST['support']) ? filter_input(INPUT_POST, 'support', FILTER_SANITIZE_SPECIAL_CHARS) : '';
        $allergies = isset($_POST['allergies']) ? filter_input(INPUT_POST, 'allergies', FILTER_SANITIZE_SPECIAL_CHARS) : '';
        $medication = isset($_POST['medication']) ? filter_input(INPUT_POST, 'medication', FILTER_SANITIZE_SPECIAL_CHARS) : '';
        $medicationText = isset($_POST['medication_text']) ? filter_input(INPUT_POST, 'medication_text', FILTER_SANITIZE_SPECIAL_CHARS) : '';
        $allergiesText = isset($_POST['allergies_text']) ? filter_input(INPUT_POST, 'allergies_text', FILTER_SANITIZE_SPECIAL_CHARS) : '';

        // Check if at least one health problem type is selected
        if (!isset($_POST['lldd_type']) || empty($_POST['lldd_type'])) {
            $errors[] = "Please select at least one type of disability or health problem.";
        }

        // Check if a primary type is selected when multiple are chosen
        if (isset($_POST['lldd_type']) && count($_POST['lldd_type']) > 1 && empty($_POST['lldd_primary'])) {
            $errors[] = "Please select your primary disability or health problem.";
        }
    } else {
        // Set all fields to empty if LLDD is not 1
        $support = '';
        $allergies = '';
        $medication = '';
        $medicationText = '';
        $allergiesText = '';
    }

    // Process if no errors
    if (empty($errors)) {
        // Update onlineAppStep if necessary
        $currentStep = $scdb->get_var("SELECT onlineAppStep FROM leads WHERE ID = '$leadID'");
        if ($currentStep < 7) {
            $stepData = ['onlineAppStep' => '7'];
            simpleUpdate("leads", $stepData, ['ID' => $leadID]);
        }

        // Check if data has changed
        $isDifferent = !$lldd ||
            $lldd['lldd'] != $newLLDD ||
            $lldd['support'] != $support ||
            $lldd['allergies'] != $allergies ||
            $lldd['medication'] != $medication ||
            $lldd['medicationText'] != $medicationText ||
            $lldd['allergiesText'] != $allergiesText;

        if ($isDifferent) {
            // Record in history
            $historyData = [
                'leadID' => $leadID,
                'action' => "LLDD and Health Concerns " . ($lldd ? "Updated" : "Added"),
                'dateCreated' => time()
            ];
            simpleInsert('learner_history', $historyData);
        }

        // Update or insert into onboarding_lldd_health
        if ($lldd) {
            if ($newLLDD == '1') {
                $healthData = [
                    'lldd' => 1,
                    'allergies' => $allergies,
                    'medication' => $medication,
                    'support' => $support,
                    'medicationText' => $medicationText,
                    'allergiesText' => $allergiesText
                ];
            } else {
                $healthData = [
                    'lldd' => $newLLDD,
                    'allergies' => '',
                    'medication' => '',
                    'support' => '',
                    'medicationText' => '',
                    'allergiesText' => ''
                ];
            }
            simpleUpdate('onboarding_lldd_health', $healthData, ['leadID' => $leadID]);
        } else {
            $healthData = [
                'leadID' => $leadID,
                'lldd' => $newLLDD,
                'support' => $support,
                'allergies' => $allergies,
                'medication' => $medication,
                'allergiesText' => $allergiesText,
                'medicationText' => $medicationText
            ];
            simpleInsert('onboarding_lldd_health', $healthData);
        }

        // Handle health problem types if necessary
        if ($useTypes) {
            // Delete existing entries and insert new ones
            $scdb->query("DELETE FROM onboarding_health_problems WHERE leadID = $leadID");
            $lldd_type = isset($_POST['lldd_type']) ? $_POST['lldd_type'] : [];
            $lldd_primary = isset($_POST['lldd_primary']) ? $_POST['lldd_primary'] : "";

            foreach ($lldd_type as $type) {
                $typeData = [
                    'leadID' => $leadID,
                    'healthProblemID' => (int)$type,
                    'isPrimary' => $type == $lldd_primary ? 1 : 0
                ];
                simpleInsert('onboarding_health_problems', $typeData);
            }
        }

        // Redirect to next step
        header('Location: online-declaration.php');
        exit();
    } else {
        $error = implode("<br>", $errors);
    }
}

ob_end_flush();
?>

<div class="main-row">
    <div class="col-lg-5 info-section">
        <div class="info-content">
            <h2>Health & Support Needs</h2>
            <p>Please provide information about any disabilities, health conditions, or learning difficulties you may have. This helps us ensure you receive appropriate support during your learning journey.</p>

            <div class="info-bullets">
                <div class="info-bullet">
                    <i class="fas fa-heart"></i> <span>Your health information helps us provide appropriate support</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-hands-helping"></i> <span>Additional support may be available for specific needs</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-user-check"></i> <span>We aim to make learning accessible for everyone</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-shield-alt"></i> <span>Your information is kept secure and confidential</span>
                </div>
            </div>

            <div class="info-contact">
                <p class="font-weight-bold mb-2">Questions?</p>
                <p><i class="fas fa-envelope"></i>&lt;Insert Contact Email&gt;</p>
                <p><i class="fas fa-phone-alt"></i>&lt;Insert Contact Phone&gt;</p>
            </div>
        </div>
    </div>

    <div class="col-lg-7 form-section">
        <div class="logo-container">
            <img src="../../assets/images/<?php echo img_prefix(); ?>-logo.png" alt="Magn8 Logo" class="img-fluid">
        </div>

        <div class="form-container">
            <div class="steps-container d-none d-lg-block">
                <div class="steps-line"></div>
                <div class="step-indicators">
                    <div class="step"><span>Contact</span></div>
                    <div class="step"><span>Address</span></div>
                    <div class="step"><span>Eligibility</span></div>
                    <div class="step"><span>Employment</span></div>
                    <div class="step"><span>Education</span></div>
                    <div class="step"><span>Equality</span></div>
                    <div class="step active"><span>Health</span></div>
                    <div class="step"><span>Declaration</span></div>
                    <div class="step"><span>Complete</span></div>
                </div>
            </div>

            <div class="mobile-steps d-lg-none">
                <div class="mobile-step">
                    <div class="mobile-step-number">6</div>
                    <div>Equality</div>
                </div>
                <div class="mobile-step active">
                    <div class="mobile-step-number">7</div>
                    <div>Health & Support</div>
                </div>
                <div class="mobile-step">
                    <div class="mobile-step-number">8</div>
                    <div>Next: Declaration</div>
                </div>
            </div>

            <div class="progress-container">
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: 77%" aria-valuenow="77" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>

            <h2 class="form-title">Health & Support Needs</h2>

            <?php if ($error) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Please correct the following errors:</strong><br>
                    <?php echo $error; ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <form id="healthForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>
                <div class="form-group">
                    <label for="lldd" class="required">Do you consider yourself to have any disabilities, health problems or learning difficulties?</label>
                    <select class="form-control" id="lldd" name="lldd" required>
                        <option value="" selected disabled>-- Please select --</option>
                        <option value="1" <?php echo ($lldd && $lldd['lldd'] == '1') ? 'selected' : ''; ?>>1 - I have a learning difficulty and/or disability and/or health problem</option>
                        <option value="2" <?php echo ($lldd && $lldd['lldd'] == '2') ? 'selected' : ''; ?>>2 - I do not consider myself to have a learning difficulty and/or disability and/or health problem</option>
                        <option value="9" <?php echo ($lldd && $lldd['lldd'] == '9') ? 'selected' : ''; ?>>9 - I do not wish to disclose this information</option>
                    </select>
                </div>

                <!-- Conditional section for disabilities, health problems or learning difficulties -->
                <div id="has_lldd" class="conditional-section" <?php echo ($lldd && $lldd['lldd'] == '1') ? '' : 'style="display:none;"'; ?>>
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Type of Disability or Health Problem</h5>
                            <p class="text-muted small mb-3">Please select all that apply to you</p>

                            <div class="row health-options">
                                <?php
                                $statuses = $scdb->get_results("SELECT * FROM ilr_LDDCat ORDER BY code ASC");
                                foreach ($statuses as $stat) {
                                ?>
                                    <div class="col-md-6">
                                        <div class="custom-control custom-checkbox mb-2">
                                            <input type="checkbox" class="custom-control-input lldd_type" id="lldd_type_<?php echo $stat->code; ?>" name="lldd_type[]" value="<?php echo $stat->code; ?>" <?php echo in_array($stat->code, $llddTypes) ? 'checked' : ''; ?>>
                                            <label class="custom-control-label" for="lldd_type_<?php echo $stat->code; ?>"><?php echo $stat->be_display; ?></label>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>

                            <div class="form-group mt-3">
                                <label for="lldd_primary">If you have selected more than one, please indicate which is your primary one:</label>
                                <select class="form-control" id="lldd_primary" name="lldd_primary">
                                    <option value="" selected id="default">-- Please select --</option>
                                    <!-- Options will be populated by JavaScript based on selected checkboxes -->
                                </select>
                            </div>

                            <div class="form-group mt-3">
                                <label for="support">If you have selected any of the above, please provide details, including any support you may need:</label>
                                <textarea class="form-control" id="support" name="support" rows="3"><?php echo ($lldd) ? htmlspecialchars($lldd['support']) : ''; ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Additional Health Information</h5>

                            <div class="form-group">
                                <label for="medication" class="required">Are you taking any medication at the moment?</label>
                                <select class="form-control" id="medication" name="medication" required>
                                    <option value="" selected disabled>-- Please select --</option>
                                    <option value="1" <?php echo ($lldd && $lldd['medication'] == '1') ? 'selected' : ''; ?>>Yes</option>
                                    <option value="0" <?php echo ($lldd && $lldd['medication'] == '0') ? 'selected' : ''; ?>>No</option>
                                </select>
                            </div>

                            <div id="medication_details" class="form-group" <?php echo ($lldd && $lldd['medication'] == '1') ? '' : 'style="display:none;"'; ?>>
                                <label for="medication_text">Please provide details of your medication:</label>
                                <textarea class="form-control" id="medication_text" name="medication_text" rows="2"><?php echo ($lldd) ? htmlspecialchars($lldd['medicationText']) : ''; ?></textarea>
                            </div>

                            <div class="form-group mt-3">
                                <label for="allergies" class="required">Do you have any allergies?</label>
                                <select class="form-control" id="allergies" name="allergies" required>
                                    <option value="" selected disabled>-- Please select --</option>
                                    <option value="1" <?php echo ($lldd && $lldd['allergies'] == '1') ? 'selected' : ''; ?>>Yes</option>
                                    <option value="0" <?php echo ($lldd && $lldd['allergies'] == '0') ? 'selected' : ''; ?>>No</option>
                                </select>
                            </div>

                            <div id="allergies_details" class="form-group" <?php echo ($lldd && $lldd['allergies'] == '1') ? '' : 'style="display:none;"'; ?>>
                                <label for="allergies_text">Please provide details of your allergies:</label>
                                <textarea class="form-control" id="allergies_text" name="allergies_text" rows="2"><?php echo ($lldd) ? htmlspecialchars($lldd['allergiesText']) : ''; ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-notice mt-4">
                    <p><i class="fas fa-info-circle"></i> The information you provide helps us ensure you receive appropriate support.</p>
                    <p><i class="fas fa-shield-alt"></i> Your health information is kept confidential and only shared with staff who need to know to support you.</p>
                </div>

                <div class="button-container mt-4">
                    <a href="online-equality.php" class="btn btn-secondary mr-3">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg">
                        Continue <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Hide info section on mobile/smaller screens */
    @media (max-width: 991.98px) {
        .info-section {
            display: none !important;
        }

        .form-section {
            flex: 0 0 100%;
            max-width: 100%;
        }

        .form-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 1rem 1.5rem;
        }
    }

    /* Health form specific styles */
    .health-options {
        max-height: 300px;
        overflow-y: auto;
        padding-right: 10px;
        margin-bottom: 15px;
        border: 1px solid #e9ecef;
        border-radius: var(--border-radius);
        padding: 15px 5px;
    }

    .card {
        border-radius: var(--border-radius);
        border: 1px solid #e9ecef;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .card-title {
        color: var(--primaryColour);
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .custom-checkbox .custom-control-label {
        padding-top: 2px;
    }

    .custom-control-input:checked~.custom-control-label::before {
        border-color: var(--accentColour);
        background-color: var(--accentColour);
    }

    /* Improve form controls */
    .form-control {
        border-radius: var(--border-radius);
        padding: 0.65rem 1rem;
        height: auto;
        border: 1px solid var(--input-border-color);
    }

    .form-control:focus {
        border-color: var(--accentColour);
        box-shadow: 0 0 0 3px rgba(38, 180, 215, 0.25);
    }

    textarea.form-control {
        min-height: 80px;
    }

    /* Responsive adjustments for health options */
    @media (max-width: 767.98px) {
        .health-options {
            max-height: 250px;
        }

        .col-md-6 {
            padding-right: 5px;
            padding-left: 5px;
        }

        .card-body {
            padding: 1rem;
        }
    }

    /* Enhance select dropdown styling */
    select.form-control {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236c757d' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 12px 12px;
        padding-right: 2.5rem;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }

    /* Transition for conditional sections */
    .conditional-section {
        transition: all 0.3s ease;
    }
</style>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
    $(document).ready(function() {
        // Handle LLDD selection
        $('#lldd').on('change', function() {
            var selectedValue = $(this).val();

            if (selectedValue === '1') {
                $('#has_lldd').slideDown(300);

                // Make checkboxes required if none are checked
                if (!$('.lldd_type:checked').length) {
                    $('.lldd_type').prop('required', true);
                }

                // Make medication and allergies selects required
                $('#medication, #allergies').prop('required', true);
            } else {
                $('#has_lldd').slideUp(300);

                // Remove required when LLDD is not 1
                $('.lldd_type').prop('required', false);
                $('#medication, #allergies').prop('required', false);
            }
        });

        // Handle medication selection
        $('#medication').on('change', function() {
            if ($(this).val() === '1') {
                $('#medication_details').slideDown(300);
            } else {
                $('#medication_details').slideUp(300);
                $('#medication_text').val('');
            }
        });

        // Handle allergies selection
        $('#allergies').on('change', function() {
            if ($(this).val() === '1') {
                $('#allergies_details').slideDown(300);
            } else {
                $('#allergies_details').slideUp(300);
                $('#allergies_text').val('');
            }
        });

        // Create an object to store all health problem types
        let healthProblemTypes = {};

        <?php
        $statuses = $scdb->get_results("SELECT * FROM ilr_LDDCat ORDER BY code ASC");
        foreach ($statuses as $stat) {
            echo "healthProblemTypes['" . $stat->code . "'] = '" . addslashes($stat->be_display) . "';\n";
        }
        ?>

        // Function to update primary disability dropdown
        function updatePrimaryOptions() {
            let $primary = $('#lldd_primary');
            $primary.children(':not(:first)').remove();

            // Get all checked checkboxes
            let $checked = $('.lldd_type:checked');

            // Update required state
            if ($checked.length > 1) {
                $primary.prop('required', true);
            } else {
                $primary.prop('required', false);
            }

            // Add options for each checked checkbox
            $checked.each(function() {
                let value = $(this).val();
                $primary.append("<option value='" + value + "'>" + healthProblemTypes[value] + "</option>");
            });
        }

        // Update primary options when checkboxes change
        $('.lldd_type').on('change', function() {
            updatePrimaryOptions();

            // Update required state for checkboxes
            if ($('.lldd_type:checked').length > 0) {
                $('.lldd_type').prop('required', false);
            } else {
                $('.lldd_type').prop('required', true);
            }
        });

        // Initialize the form state
        updatePrimaryOptions();

        // Set initial selected primary value if one exists
        <?php
        if (!empty($llddTypes)) {
            $primary = $scdb->get_var("SELECT healthProblemID FROM onboarding_health_problems WHERE leadID = '$leadID' AND isPrimary = 1");
            if ($primary) {
                echo "$('#lldd_primary').val('" . $primary . "');";
            }
        }
        ?>

        // Form validation
        $('#healthForm').on('submit', function(e) {
            let isValid = true;

            // Reset validation
            $('.is-invalid').removeClass('is-invalid');

            // Validate LLDD selection
            if (!$('#lldd').val()) {
                $('#lldd').addClass('is-invalid');
                isValid = false;
            }

            // Validate health problems if LLDD is 1
            if ($('#lldd').val() === '1') {
                // Check if at least one health problem is selected
                if (!$('.lldd_type:checked').length) {
                    $('.health-options').addClass('is-invalid');
                    isValid = false;
                }

                // Check if primary is selected when multiple problems are checked
                if ($('.lldd_type:checked').length > 1 && !$('#lldd_primary').val()) {
                    $('#lldd_primary').addClass('is-invalid');
                    isValid = false;
                }

                // Check medication selection
                if (!$('#medication').val()) {
                    $('#medication').addClass('is-invalid');
                    isValid = false;
                }

                // Check allergies selection
                if (!$('#allergies').val()) {
                    $('#allergies').addClass('is-invalid');
                    isValid = false;
                }
            }

            if (!isValid) {
                e.preventDefault();

                // Show alert if not already present
                if ($('.alert-danger').length === 0) {
                    $('<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                        '<strong>Please correct the errors below:</strong><br>' +
                        'All required fields must be completed.' +
                        '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                        '<span aria-hidden="true">&times;</span></button></div>').insertBefore('#healthForm');
                }

                // Scroll to first error
                $('html, body').animate({
                    scrollTop: $('.is-invalid').first().offset().top - 100
                }, 300);
            }
        });
    });
</script>