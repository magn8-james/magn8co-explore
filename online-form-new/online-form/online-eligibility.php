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

//fetch lead information
$leadID = $_SESSION['lead_id'];
$lead = $scdb->get_row("SELECT secureLink FROM leads WHERE ID = '$leadID'");

//verify we have a secureLink for security
if (!$lead || empty($lead->secureLink)) {
    //something's wrong, redirect back to contact form
    header('Location: online-contact-details.php');
    ob_end_flush();
    exit();
}

include 'theme-header.php';

//initialize error variable
$error = null;

//load existing eligibility data if available
$eligibility = $scdb->get_row("SELECT * FROM onboarding_residence_eligibility WHERE leadID = '$leadID'");
if ($eligibility) {
    $ukNational = $eligibility->ukNational ?? 1;
    $londonResident = $eligibility->londonResident ?? 0;
    $nationality = $eligibility->nationality ?? '';
    $ukResidentLength = $eligibility->residentLength ?? '';
    $sinceBirth = $eligibility->sinceBirth ?? 0;
} else {
    $ukNational = 1;
    $londonResident = 0;
    $nationality = '';
    $ukResidentLength = '';
    $sinceBirth = 0;
}

// Form submission handling
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate required fields
    $errors = [];

    $ukNational = isset($_POST['ukNational']) ? (int)$_POST['ukNational'] : 0;
    $sinceBirth = isset($_POST['sinceBirth']) ? 1 : 0;
    $londonResident = isset($_POST['londonResident']) ? (int)$_POST['londonResident'] : 0;
    $nationality = isset($_POST['nationality']) ? $scdb->escape($_POST['nationality']) : '';
    $ukResidentLength = isset($_POST['ukResidentLength']) ? $scdb->escape($_POST['ukResidentLength']) : '';

    // Validate required fields
    if (empty($nationality)) {
        $errors[] = "Nationality is required.";
    }

    if (empty($ukResidentLength)) {
        $errors[] = "Residency length is required.";
    }

    // Process if no errors
    if (empty($errors)) {
        // Check if the current step against the learner is greater than the current page step (3)
        $storedStep = $scdb->get_var("SELECT onlineAppStep FROM leads WHERE ID = '$leadID'");
        if ($storedStep < 3) {
            $leadData = ['onlineAppStep' => 3];
            $leadWhere = ['ID' => $leadID];
            simpleUpdate('leads', $leadData, $leadWhere);
        }

        // Create or update eligibility data
        $eligibilityData = [
            'ukNational' => $ukNational,
            'londonResident' => $londonResident,
            'nationality' => $nationality,
            'residentLength' => $ukResidentLength,
            'sinceBirth' => $sinceBirth
        ];

        $existingEligibility = $scdb->get_row("SELECT ID FROM onboarding_residence_eligibility WHERE leadID = '$leadID'");
        if ($existingEligibility) {
            $eligibilityWhere = ['leadID' => $leadID];
            simpleUpdate('onboarding_residence_eligibility', $eligibilityData, $eligibilityWhere);
        } else {
            $eligibilityData['leadID'] = $leadID;
            simpleInsert('onboarding_residence_eligibility', $eligibilityData);
        }

        // Record history
        $historyData = [
            'leadID' => $leadID,
            'action' => "Residence Eligibility " . ($existingEligibility ? "Updated" : "Added"),
            'dateCreated' => time()
        ];
        simpleInsert('learner_history', $historyData);

        // Redirect to next step
        header('Location: online-employment.php');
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
            <h2>Residence Eligibility</h2>
            <p>Please provide information about your residency status. This information is needed to verify your eligibility for funded learning opportunities.</p>

            <div class="info-bullets">
                <div class="info-bullet">
                    <i class="fas fa-map-marker-alt"></i> <span>Your residency status affects your eligibility for funding</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-passport"></i> <span>We need to confirm your nationality and right to study</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-calendar-alt"></i> <span>The length of your UK residency may impact available funding</span>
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
                    <div class="step active"><span>Eligibility</span></div>
                    <div class="step"><span>Employment</span></div>
                    <div class="step"><span>Education</span></div>
                    <div class="step"><span>Equality</span></div>
                    <div class="step"><span>Health</span></div>
                    <div class="step"><span>Declaration</span></div>
                    <div class="step"><span>Complete</span></div>
                </div>
            </div>

            <div class="mobile-steps d-lg-none">
                <div class="mobile-step">
                    <div class="mobile-step-number">2</div>
                    <div>Address Details</div>
                </div>
                <div class="mobile-step active">
                    <div class="mobile-step-number">3</div>
                    <div>Eligibility Information</div>
                </div>
                <div class="mobile-step">
                    <div class="mobile-step-number">4</div>
                    <div>Next: Employment</div>
                </div>
            </div>

            <div class="progress-container">
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: 33%" aria-valuenow="33" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>

            <h2 class="form-title">Residence Eligibility</h2>

            <?php if ($error) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Please correct the following errors:</strong><br>
                    <?php echo $error; ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <form id="eligibilityForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>
                <div class="form-group">
                    <label for="ukNational" class="required">Are you currently living in England?</label>
                    <div class="custom-control custom-radio">
                        <input type="radio" id="ukNationalYes" name="ukNational" class="custom-control-input uk_res" value="1" <?php echo $ukNational ? 'checked' : ''; ?> required>
                        <label class="custom-control-label" for="ukNationalYes">Yes</label>
                    </div>
                    <div class="custom-control custom-radio">
                        <input type="radio" id="ukNationalNo" name="ukNational" class="custom-control-input uk_res" value="0" <?php echo !$ukNational ? 'checked' : ''; ?> required>
                        <label class="custom-control-label" for="ukNationalNo">No</label>
                    </div>
                </div>

                <div class="form-group" id="london" <?php echo !$ukNational ? 'style="display:none;"' : ''; ?>>
                    <label for="londonResident" class="required">Are you a resident in London?</label>
                    <div class="custom-control custom-radio">
                        <input type="radio" id="londonResidentYes" name="londonResident" class="custom-control-input" value="1" <?php echo $londonResident ? 'checked' : ''; ?> required>
                        <label class="custom-control-label" for="londonResidentYes">Yes</label>
                    </div>
                    <div class="custom-control custom-radio">
                        <input type="radio" id="londonResidentNo" name="londonResident" class="custom-control-input" value="0" <?php echo !$londonResident ? 'checked' : ''; ?> required>
                        <label class="custom-control-label" for="londonResidentNo">No</label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="nationality" class="required">What is your nationality?</label>
                    <select class="form-control" id="nationality" name="nationality" required>
                        <option value="">-- Please select --</option>
                        <?php
                        //if the nationality_select function exists, use it
                        if (function_exists('nationality_select')) {
                            nationality_select($nationality);
                        } else {
                            //fallback list of some common nationalities
                            $nationalities = [
                                'British',
                                'Irish',
                                'French',
                                'German',
                                'Italian',
                                'Spanish',
                                'Polish',
                                'Romanian',
                                'Bulgarian',
                                'Greek',
                                'Portuguese',
                                'American',
                                'Canadian',
                                'Australian',
                                'Indian',
                                'Pakistani',
                                'Chinese',
                                'Nigerian',
                                'South African',
                                'Brazilian',
                                'Other'
                            ];
                            foreach ($nationalities as $nat) {
                                echo '<option value="' . $nat . '"' . ($nationality == $nat ? ' selected' : '') . '>' . $nat . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <div class="d-flex align-items-center flex-wrap">
                        <label for="ukResidentLength" class="required mr-3">How long have you lived in the UK/EU/EAA? (Years)</label>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="sinceBirth" name="sinceBirth" value="1" <?php echo $sinceBirth ? 'checked' : ''; ?>>
                            <label class="custom-control-label" for="sinceBirth">Since Birth</label>
                        </div>
                    </div>
                    <input type="text" class="form-control" id="ukResidentLength" name="ukResidentLength"
                        value="<?php echo $ukResidentLength; ?>"
                        required <?php echo $sinceBirth ? 'readonly' : ''; ?>>
                </div>

                <div class="form-notice mt-4">
                    <p><i class="fas fa-info-circle"></i> Eligibility information is required for funding verification.</p>
                    <p><i class="fas fa-exclamation-triangle"></i> Your eligibility for funded learning depends on your residency status.</p>
                </div>

                <div class="button-container mt-4">
                    <a href="online-address.php" class="btn btn-secondary mr-3">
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

<script>
    $(document).ready(function() {
        // UK Resident functionality
        $('.uk_res').on('change', function() {
            if (parseInt($('input[name="ukNational"]:checked').val())) {
                $('#london').slideDown(300);
                $('input[name="londonResident"]').prop('required', true);
            } else {
                $('#london').slideUp(300);
                $('input[name="londonResident"]').prop('required', false);
            }
        });

        // Since Birth functionality
        $('#sinceBirth').on('change', function() {
            if ($(this).is(':checked')) {
                //make an AJAX call to get the user's age from DOB
                $.ajax({
                    url: '../ajax/get-age-from-dob.php', // You'll need to create this endpoint
                    type: 'POST',
                    data: {
                        leadID: '<?php echo $leadID; ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#ukResidentLength')
                                .val(response.age)
                                .prop('readonly', true)
                                .css('background-color', '#e9ecef');
                        } else {
                            alert('Could not determine your age. Please uncheck "Since Birth" and enter your residency length manually.');
                            $('#sinceBirth').prop('checked', false);
                            $('#ukResidentLength')
                                .val('')
                                .prop('readonly', false)
                                .css('background-color', '');
                        }
                    },
                    error: function() {
                        alert('An error occurred. Please uncheck "Since Birth" and enter your residency length manually.');
                        $('#sinceBirth').prop('checked', false);
                    }
                });
            } else {
                $('#ukResidentLength')
                    .val('')
                    .prop('readonly', false)
                    .css('background-color', '');
            }
        });

        // Initialize sinceBirth state if checked
        if ($('#sinceBirth').is(':checked')) {
            $('#ukResidentLength').css('background-color', '#e9ecef');
        }

        // Form validation
        $('#eligibilityForm').on('submit', function(e) {
            let isValid = true;

            // Reset validation
            $('.is-invalid').removeClass('is-invalid');

            // Check if nationality is selected
            if ($('#nationality').val() === '') {
                $('#nationality').addClass('is-invalid');
                isValid = false;
            }

            // Check if residency length is provided
            if ($('#ukResidentLength').val().trim() === '') {
                $('#ukResidentLength').addClass('is-invalid');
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
                        '<span aria-hidden="true">&times;</span></button></div>').insertBefore('#eligibilityForm');
                }

                // Scroll to first error
                $('html, body').animate({
                    scrollTop: $('.is-invalid').first().offset().top - 100
                }, 300);
            }
        });
    });
</script>