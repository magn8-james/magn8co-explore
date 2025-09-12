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

// Load existing equality data if available
$contact = $scdb->get_row("SELECT * FROM onboarding_equal_opportunities WHERE leadID = '$leadID'", ARRAY_A);

// Initialize error variable
$error = null;

// Form submission handling
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate required fields
    $errors = [];

    $ethnicity = isset($_POST['ethnicity']) ? filter_input(INPUT_POST, 'ethnicity', FILTER_SANITIZE_SPECIAL_CHARS) : "";

    // Check if required fields are filled out
    if (empty($ethnicity)) {
        $errors[] = "Please select your ethnicity.";
    }

    // Process if no errors
    if (empty($errors)) {
        // Update onlineAppStep if necessary
        $currentStep = $scdb->get_var("SELECT onlineAppStep FROM leads WHERE ID = '$leadID'");
        if ($currentStep < 6) {
            $stepData = ['onlineAppStep' => '6'];
            simpleUpdate("leads", $stepData, ['ID' => $leadID]);
        }

        // Check if data has changed
        $isDifferent = !$contact || $contact['ethnicity'] != $ethnicity;

        if ($isDifferent) {
            // Record in history
            $historyData = [
                'leadID' => $leadID,
                'action' => "Equal Opportunities " . ($contact ? "Updated" : "Added"),
                'dateCreated' => time()
            ];
            simpleInsert('learner_history', $historyData);
        }

        // Update or insert into onboarding_equal_opportunities
        $equalityData = [
            'ethnicity' => $ethnicity
        ];

        if ($contact) {
            simpleUpdate('onboarding_equal_opportunities', $equalityData, ['leadID' => $leadID]);
        } else {
            $equalityData['leadID'] = $leadID;
            simpleInsert('onboarding_equal_opportunities', $equalityData);
        }

        // Redirect to next step
        header('Location: online-health.php');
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
            <h2>Equal Opportunities</h2>
            <p>We're committed to equality of opportunity for all learners and staff. The information you provide helps us monitor our effectiveness and take steps to ensure everyone is treated fairly.</p>

            <div class="info-bullets">
                <div class="info-bullet">
                    <i class="fas fa-balance-scale"></i> <span>This information helps us ensure equal treatment</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-chart-pie"></i> <span>Allows us to monitor diversity in our programs</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-users"></i> <span>Helps us provide appropriate support to all learners</span>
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
                    <div class="step active"><span>Equality</span></div>
                    <div class="step"><span>Health</span></div>
                    <div class="step"><span>Declaration</span></div>
                    <div class="step"><span>Complete</span></div>
                </div>
            </div>

            <div class="mobile-steps d-lg-none">
                <div class="mobile-step">
                    <div class="mobile-step-number">5</div>
                    <div>Education</div>
                </div>
                <div class="mobile-step active">
                    <div class="mobile-step-number">6</div>
                    <div>Equality</div>
                </div>
                <div class="mobile-step">
                    <div class="mobile-step-number">7</div>
                    <div>Next: Health</div>
                </div>
            </div>

            <div class="progress-container">
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: 66%" aria-valuenow="66" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>

            <h2 class="form-title">Equal Opportunities</h2>

            <?php if ($error) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Please correct the following errors:</strong><br>
                    <?php echo $error; ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <form id="equalityForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>
                <div class="form-group">
                    <label for="ethnicity" class="required">Select your ethnicity</label>
                    <p class="text-muted small mb-3">This information helps us ensure we're providing equal opportunities to all learners</p>

                    <select class="form-control" id="ethnicity" name="ethnicity" required>
                        <option value="" selected disabled>-- Please select --</option>
                        <?php
                        $statuses = $scdb->get_results("SELECT * FROM ilr_ethnicity ORDER BY code ASC");
                        foreach ($statuses as $stat) {
                        ?>
                            <option value="<?php echo $stat->code; ?>" <?php echo ($contact && $contact['ethnicity'] == $stat->code) ? 'selected' : ''; ?>><?php echo $stat->be_display; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-notice mt-4">
                    <p><i class="fas fa-info-circle"></i> We collect this information for equality monitoring purposes only.</p>
                    <p><i class="fas fa-shield-alt"></i> Your answers are confidential and used only for equality of opportunity monitoring.</p>
                </div>

                <div class="button-container mt-4">
                    <a href="online-prior-attainment.php" class="btn btn-secondary mr-3">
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
    /* Enhance select dropdown styling */
    .form-control {
        padding: 0.75rem 1rem;
        height: auto;
        border-radius: var(--border-radius);
        border: 1px solid var(--input-border-color);
        transition: all 0.2s ease;
    }

    .form-control:focus {
        border-color: var(--accentColour);
        box-shadow: 0 0 0 3px rgba(38, 180, 215, 0.25);
    }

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

    /* Enhance hover effect on select */
    select.form-control:hover {
        border-color: var(--accentColour);
    }
</style>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
    $(document).ready(function() {
        // Form validation
        $('#equalityForm').on('submit', function(e) {
            let isValid = true;

            // Reset validation
            $('.is-invalid').removeClass('is-invalid');

            // Validate ethnicity selection
            if (!$('#ethnicity').val()) {
                $('#ethnicity').addClass('is-invalid');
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
                        '<span aria-hidden="true">&times;</span></button></div>').insertBefore('#equalityForm');
                }

                // Scroll to first error
                $('html, body').animate({
                    scrollTop: $('.is-invalid').first().offset().top - 100
                }, 300);
            }
        });

        // Add visual feedback when select changes
        $('#ethnicity').on('change', function() {
            if ($(this).val()) {
                $(this).addClass('is-valid').removeClass('is-invalid');
            }
        });
    });
</script>