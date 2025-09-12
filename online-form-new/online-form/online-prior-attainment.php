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

// Load existing prior attainment data if available
$attainments = $scdb->get_row("SELECT * FROM onboarding_prior_attainments WHERE leadID = '$leadID'", ARRAY_A);

// Initialize error variable
$error = null;

// Form submission handling
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate required fields
    $errors = [];

    $name = isset($_POST['hloa']) && $_POST['hloa'] != 99 ? filter_input(INPUT_POST, 'hloaName', FILTER_SANITIZE_SPECIAL_CHARS) : "";
    $qualInput = isset($_POST['additionalQuals']) ? serialize($_POST['additionalQuals']) : "";
    $hloa = isset($_POST['hloa']) ? filter_input(INPUT_POST, 'hloa', FILTER_SANITIZE_SPECIAL_CHARS) : "";
    $englishPass = isset($_POST['englishPass']) ? filter_input(INPUT_POST, 'englishPass', FILTER_SANITIZE_SPECIAL_CHARS) : "";
    $mathsPass = isset($_POST['mathsPass']) ? filter_input(INPUT_POST, 'mathsPass', FILTER_SANITIZE_SPECIAL_CHARS) : "";

    // Check if required fields are filled out
    if (empty($hloa)) {
        $errors[] = "Please select your highest level of achievement.";
    }

    if (($hloa == 9 || $hloa == 10) && empty($name)) {
        $errors[] = "Please enter your qualification subject.";
    }

    if (empty($englishPass)) {
        $errors[] = "Please indicate if you have a GCSE in English.";
    }

    if (empty($mathsPass)) {
        $errors[] = "Please indicate if you have a GCSE in Maths.";
    }

    // Process if no errors
    if (empty($errors)) {
        // Update onlineAppStep if necessary
        $currentStep = $scdb->get_var("SELECT onlineAppStep FROM leads WHERE ID = '$leadID'");
        if ($currentStep < 5) {
            $stepData = ['onlineAppStep' => '5'];
            simpleUpdate("leads", $stepData, ['ID' => $leadID]);
        }

        // Check if data has changed
        $isDifferent = !$attainments ||
            $attainments['maxLevel'] != $hloa ||
            $attainments['maxLevelName'] != $name ||
            $attainments['englishPass'] != $englishPass ||
            $attainments['mathsPass'] != $mathsPass ||
            $attainments['additionalQuals'] != $qualInput;

        if ($isDifferent) {
            // Record in history
            $historyData = [
                'leadID' => $leadID,
                'action' => "Prior Attainments " . ($attainments ? "Updated" : "Added"),
                'dateCreated' => time()
            ];
            simpleInsert('learner_history', $historyData);
        }

        // Update or insert into onboarding_prior_attainments
        $attainmentData = [
            'maxLevel' => $hloa,
            'maxLevelName' => $name,
            'englishPass' => $englishPass,
            'mathsPass' => $mathsPass,
            'additionalQuals' => $qualInput
        ];

        if ($attainments) {
            simpleUpdate('onboarding_prior_attainments', $attainmentData, ['leadID' => $leadID]);
        } else {
            $attainmentData['leadID'] = $leadID;
            simpleInsert('onboarding_prior_attainments', $attainmentData);
        }

        // Redirect to next step
        header('Location: online-equality.php');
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
            <h2>Prior Qualifications</h2>
            <p>Please provide information about your previous qualifications. This helps us understand your educational background and ensure you're placed on appropriate courses.</p>

            <div class="info-bullets">
                <div class="info-bullet">
                    <i class="fas fa-graduation-cap"></i> <span>Your qualification level affects funding eligibility</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-certificate"></i> <span>We need to know your highest level qualification</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-book"></i> <span>GCSE English and Maths are important for many courses</span>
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
                    <div class="step active"><span>Education</span></div>
                    <div class="step"><span>Equality</span></div>
                    <div class="step"><span>Health</span></div>
                    <div class="step"><span>Declaration</span></div>
                    <div class="step"><span>Complete</span></div>
                </div>
            </div>

            <div class="mobile-steps d-lg-none">
                <div class="mobile-step">
                    <div class="mobile-step-number">4</div>
                    <div>Employment</div>
                </div>
                <div class="mobile-step active">
                    <div class="mobile-step-number">5</div>
                    <div>Education</div>
                </div>
                <div class="mobile-step">
                    <div class="mobile-step-number">6</div>
                    <div>Next: Equality</div>
                </div>
            </div>

            <div class="progress-container">
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: 55%" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>

            <h2 class="form-title">Prior Qualifications</h2>

            <?php if ($error) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Please correct the following errors:</strong><br>
                    <?php echo $error; ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <form id="attainmentForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>
                <div class="form-group">
                    <label class="required mb-3">Please indicate your highest level of achievement prior to starting this programme</label>

                    <div class="qualification-option" id="option-99">
                        <input type="radio" id="hla1" name="hloa" value="99" <?php echo ($attainments && $attainments['maxLevel'] == '99') ? 'checked' : ''; ?> required>
                        <label for="hla1">
                            <span class="qual-title">No Prior Qualifications</span>
                        </label>
                    </div>

                    <div class="qualification-option" id="option-1">
                        <input type="radio" id="hla2" name="hloa" value="1" <?php echo ($attainments && $attainments['maxLevel'] == '1') ? 'checked' : ''; ?> required>
                        <label for="hla2">
                            <span class="qual-title">Entry level</span>
                        </label>
                    </div>

                    <div class="qualification-option" id="option-2">
                        <input type="radio" id="hla3" name="hloa" value="2" <?php echo ($attainments && $attainments['maxLevel'] == '2') ? 'checked' : ''; ?> required>
                        <label for="hla3">
                            <span class="qual-title">Level 1</span>
                            <span class="qual-desc">GCSE/O Level (at grades D-G or fewer than 5 at grades A-C) CSE grade 2 and 3.</span>
                        </label>
                    </div>

                    <div class="qualification-option" id="option-3">
                        <input type="radio" id="hla4" name="hloa" value="3" <?php echo ($attainments && $attainments['maxLevel'] == '3') ? 'checked' : ''; ?> required>
                        <label for="hla4">
                            <span class="qual-title">Level 2</span>
                            <span class="qual-desc">Vocational and technical qualifications at level 2 (not on the level 2 and level 3 legal entitlement list) Functional skills at level 2.</span>
                        </label>
                    </div>

                    <div class="qualification-option" id="option-4">
                        <input type="radio" id="hla5" name="hloa" value="4" <?php echo ($attainments && $attainments['maxLevel'] == '4') ? 'checked' : ''; ?> required>
                        <label for="hla5">
                            <span class="qual-title">Full Level 2</span>
                            <span class="qual-desc">GCSE/O Level (5 or more GCSEs grades A*-C or grade 4-9). 2 or 3 AS Levels, CSE Grade 1 (5 or more), 1 A Level.</span>
                        </label>
                    </div>

                    <div class="qualification-option" id="option-5">
                        <input type="radio" id="hla6" name="hloa" value="5" <?php echo ($attainments && $attainments['maxLevel'] == '5') ? 'checked' : ''; ?> required>
                        <label for="hla6">
                            <span class="qual-title">Level 3</span>
                            <span class="qual-desc">Vocational and technical qualifications at level 3 (not on the level 2 and level 3 legal entitlement list)</span>
                        </label>
                    </div>

                    <div class="qualification-option" id="option-6">
                        <input type="radio" id="hla7" name="hloa" value="6" <?php echo ($attainments && $attainments['maxLevel'] == '6') ? 'checked' : ''; ?> required>
                        <label for="hla7">
                            <span class="qual-title">Full Level 3</span>
                            <span class="qual-desc">A Levels (2 or more advanced level passes), 4 or more AS Levels (for AS qualifications regulated before 1 September 2015), QCF Diploma Level 3, NVQ level 3.</span>
                        </label>
                    </div>

                    <div class="qualification-option" id="option-7">
                        <input type="radio" id="hla8" name="hloa" value="7" <?php echo ($attainments && $attainments['maxLevel'] == '7') ? 'checked' : ''; ?> required>
                        <label for="hla8">
                            <span class="qual-title">Level 4</span>
                            <span class="qual-desc">Certificates of higher education, QCF Award / Certificate / Diploma Level 4, HNC, RQF</span>
                        </label>
                    </div>

                    <div class="qualification-option" id="option-8">
                        <input type="radio" id="hla9" name="hloa" value="8" <?php echo ($attainments && $attainments['maxLevel'] == '8') ? 'checked' : ''; ?> required>
                        <label for="hla9">
                            <span class="qual-title">Level 5</span>
                            <span class="qual-desc">Foundation degrees, QCF Award / Certificate / Diploma Level 5, HND, RQF.</span>
                        </label>
                    </div>

                    <div class="qualification-option" id="option-9">
                        <input type="radio" id="hla10" name="hloa" value="9" <?php echo ($attainments && $attainments['maxLevel'] == '9') ? 'checked' : ''; ?> required>
                        <label for="hla10">
                            <span class="qual-title">Level 6</span>
                            <span class="qual-desc">Bachelor's degrees, graduate certificates and diplomas, QCF Award / Certificate / Diploma Level 6, RQF</span>
                        </label>
                    </div>

                    <div class="qualification-option" id="option-10">
                        <input type="radio" id="hla11" name="hloa" value="10" <?php echo ($attainments && $attainments['maxLevel'] == '10') ? 'checked' : ''; ?> required>
                        <label for="hla11">
                            <span class="qual-title">Level 7+</span>
                            <span class="qual-desc">Doctorates, Masters degrees, postgraduate certificates and diplomas, QCF Award / Certificate / Diploma Level 7 or 8, RQF.</span>
                        </label>
                    </div>
                </div>

                <div class="form-group" id="qualificationNameSection" style="<?php echo ($attainments && ($attainments['maxLevel'] == '9' || $attainments['maxLevel'] == '10')) ? '' : 'display: none;'; ?>">
                    <label for="hloaName" class="required">Qualification Subject</label>
                    <input type="text" class="form-control" id="hloaName" name="hloaName" value="<?php echo ($attainments) ? htmlspecialchars($attainments['maxLevelName']) : ''; ?>" placeholder="Enter qualification subject">
                </div>

                <hr>

                <div class="form-group">
                    <label class="required">Do you have a GCSE Grade A* - C or Grade 4 or above in English?</label>
                    <div class="custom-control custom-radio">
                        <input type="radio" id="englishYes" name="englishPass" value="1" class="custom-control-input" <?php echo ($attainments && $attainments['englishPass'] == '1') ? 'checked' : ''; ?> required>
                        <label class="custom-control-label" for="englishYes">Yes</label>
                    </div>
                    <div class="custom-control custom-radio">
                        <input type="radio" id="englishNo" name="englishPass" value="0" class="custom-control-input" <?php echo ($attainments && $attainments['englishPass'] == '0') ? 'checked' : ''; ?> required>
                        <label class="custom-control-label" for="englishNo">No</label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="required">Do you have a GCSE Grade A* - C or Grade 4 or above in Maths?</label>
                    <div class="custom-control custom-radio">
                        <input type="radio" id="mathsYes" name="mathsPass" value="1" class="custom-control-input" <?php echo ($attainments && $attainments['mathsPass'] == '1') ? 'checked' : ''; ?> required>
                        <label class="custom-control-label" for="mathsYes">Yes</label>
                    </div>
                    <div class="custom-control custom-radio">
                        <input type="radio" id="mathsNo" name="mathsPass" value="0" class="custom-control-input" <?php echo ($attainments && $attainments['mathsPass'] == '0') ? 'checked' : ''; ?> required>
                        <label class="custom-control-label" for="mathsNo">No</label>
                    </div>
                </div>

                <div class="form-notice mt-4">
                    <p><i class="fas fa-info-circle"></i> Your prior qualifications help us determine your eligibility for funded courses.</p>
                    <p><i class="fas fa-exclamation-triangle"></i> If you're unsure about your qualification level, please contact us for assistance.</p>
                </div>

                <div class="button-container mt-4">
                    <a href="online-employment.php" class="btn btn-secondary mr-3">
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

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<style>
    /* Additional styles for prior attainment page */
    .radio-option {
        margin-bottom: 15px;
        padding: 10px;
        border-radius: var(--border-radius);
        transition: background-color 0.2s;
    }

    .radio-option:hover {
        background-color: rgba(38, 180, 215, 0.05);
    }

    .radio-option .custom-control-label {
        font-weight: 500;
        padding-top: 0;
    }

    .radio-option small {
        font-weight: normal;
        padding-left: 28px;
        line-height: 1.4;
        display: block;
        color: #6c757d;
    }

    .custom-control-input:checked~.custom-control-label::before {
        border-color: var(--accentColour);
        background-color: var(--accentColour);
    }

    @media (max-width: 767.98px) {
        .radio-option {
            padding: 8px 5px;
        }

        .radio-option small {
            font-size: 0.85rem;
        }
    }
</style>

<script>
    $(document).ready(function() {
        // Highlight selected option
        function highlightSelected() {
            // Remove selected class from all options
            $('.qualification-option').removeClass('selected');

            // Add selected class to the chosen option
            var selectedValue = $('input[name="hloa"]:checked').val();
            if (selectedValue) {
                $('#option-' + selectedValue).addClass('selected');
            }
        }

        // Run on page load
        highlightSelected();

        // Add click handler to the whole option div
        $('.qualification-option').on('click', function() {
            // Find the radio button inside this option and check it
            $(this).find('input[type="radio"]').prop('checked', true).trigger('change');

            // Update highlighting
            highlightSelected();

            // Handle qualification name section visibility
            handleQualificationNameVisibility();
        });

        // Also listen for changes directly to the radio buttons
        $('input[name="hloa"]').on('change', function() {
            highlightSelected();
            handleQualificationNameVisibility();
        });

        // Function to handle Qualification Name field visibility
        function handleQualificationNameVisibility() {
            var selectedValue = $('input[name="hloa"]:checked').val();

            if (selectedValue === '9' || selectedValue === '10') {
                $('#qualificationNameSection').slideDown(300);
                $('#hloaName').prop('required', true);
            } else {
                $('#qualificationNameSection').slideUp(300);
                $('#hloaName').prop('required', false);
            }
        }

        // Initialize qualification name visibility
        handleQualificationNameVisibility();

        // Form validation
        $('#attainmentForm').on('submit', function(e) {
            let isValid = true;

            // Reset validation
            $('.is-invalid').removeClass('is-invalid');

            // Validate highest level selection
            if (!$('input[name="hloa"]:checked').val()) {
                $('.qualification-option').first().addClass('is-invalid');
                isValid = false;
            }

            // Validate qualification name if required
            var selectedValue = $('input[name="hloa"]:checked').val();
            if ((selectedValue === '9' || selectedValue === '10') && $('#hloaName').val().trim() === '') {
                $('#hloaName').addClass('is-invalid');
                isValid = false;
            }

            // Validate English GCSE
            if (!$('input[name="englishPass"]:checked').val()) {
                $('input[name="englishPass"]').first().closest('.form-group').addClass('is-invalid');
                isValid = false;
            }

            // Validate Maths GCSE
            if (!$('input[name="mathsPass"]:checked').val()) {
                $('input[name="mathsPass"]').first().closest('.form-group').addClass('is-invalid');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();

                // Show alert if not already present
                if ($('.alert-danger').length === 0) {
                    $('<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                        '<strong>Please correct the errors below:</strong><br>' +
                        'All required fields must be completed.' +
                        '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                        '<span aria-hidden="true">&times;</span></button></div>').insertBefore('#attainmentForm');
                }

                // Scroll to first error
                $('html, body').animate({
                    scrollTop: $('.is-invalid').first().offset().top - 100
                }, 300);
            }
        });
    });
</script>