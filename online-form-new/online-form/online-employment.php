<?php
// --- Function to get form options from the database ---
function getFormOptions($categoryName)
{
    global $scdb;

    $options = $scdb->get_results("
        SELECT o.option_text, o.option_value 
        FROM employment_options o
        JOIN employment_option_categories c ON o.category_id = c.id
        WHERE c.field_name = '$categoryName'
        AND o.active = 1
        ORDER BY o.order ASC
    ");

    return $options;
}

// --- Start PHP Logic ---
session_start();
ob_start();

include '../../load_api.php';

// --- Session Validation ---
if (!isset($_SESSION['lead_id'])) {
    header('Location: online-contact-details.php');
    ob_end_flush();
    exit();
}

// Fetch lead information
$leadID = $_SESSION['lead_id'];
$lead = $scdb->get_row("SELECT secureLink FROM leads WHERE ID = '$leadID'");

// Verify security link
if (!$lead || empty($lead->secureLink)) {
    header('Location: online-contact-details.php');
    ob_end_flush();
    exit();
}

include 'theme-header.php';

// Load existing employment data
$employment = $scdb->get_row("SELECT * FROM onboarding_employment WHERE leadID = '$leadID'");
$employed = $scdb->get_row("SELECT * FROM onboarding_employed WHERE leadID = '$leadID'");
$unemployment = $scdb->get_row("SELECT * FROM onboarding_unemployed WHERE leadID = '$leadID'");
$benefits = $employment->benefits ?? $employed->benefits ?? $unemployment->benefits ?? 0;

// Initialize error variable
$error = null;

// Form submission handling
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate required fields
    $errors = [];

    $empStat = isset($_POST['employmentStatus']) ? $_POST['employmentStatus'] : 0;
    $selfEmployed = isset($_POST['selfEmployed']) ? 1 : 0;
    $hoursWorked = isset($_POST['workHours']) ? $_POST['workHours'] : 0;
    $benefits = isset($_POST['benefit']) ? $_POST['benefit'] : 0;
    $lengthUnemployed = isset($_POST['unemploymentDuration']) ? $_POST['unemploymentDuration'] : 0;
    $redundant = isset($_POST['redundant']) ? 1 : 0;

    // Validate required selections
    if (empty($empStat)) {
        $errors[] = "Please select your employment status.";
    }

    if ($empStat == 10 && empty($hoursWorked)) {
        $errors[] = "Please select how many hours you work per week.";
    }

    if ($empStat == 11 && empty($lengthUnemployed)) {
        $errors[] = "Please select how long you have been unemployed.";
    }

    // Process if no errors
    if (empty($errors)) {
        // Update onlineAppStep if necessary
        $currentStep = $scdb->get_var("SELECT onlineAppStep FROM leads WHERE ID = '$leadID'");
        if ($currentStep < 4) {
            $stepData = ['onlineAppStep' => '4'];
            simpleUpdate("leads", $stepData, ['ID' => $leadID]);
        }

        // Update or insert employment data
        $check = $scdb->get_var("SELECT COUNT(*) FROM onboarding_employment WHERE leadID = '$leadID'");
        if (!$check) {
            simpleInsert('onboarding_employment', [
                'leadID' => $leadID,
                'employmentCode' => $empStat,
                'selfEmployed' => $selfEmployed
            ]);
        } else {
            simpleUpdate(
                'onboarding_employment',
                [
                    'employmentCode' => $empStat,
                    'selfEmployed' => $selfEmployed
                ],
                ['leadID' => $leadID]
            );
        }

        if ($empStat == 10) {
            // Update or insert employed data
            $check = $scdb->get_var("SELECT COUNT(*) FROM onboarding_employed WHERE leadID = '$leadID'");
            if (!$check) {
                simpleInsert('onboarding_employed', [
                    'leadID' => $leadID,
                    'hoursWorked' => $hoursWorked,
                    'benefits' => $benefits
                ]);
            } else {
                simpleUpdate(
                    'onboarding_employed',
                    [
                        'hoursWorked' => $hoursWorked,
                        'benefits' => $benefits
                    ],
                    ['leadID' => $leadID]
                );
            }

            // Remove from onboarding_unemployed if exists
            $scdb->query("DELETE FROM onboarding_unemployed WHERE leadID = '$leadID'");
        } else {
            // Update or insert unemployed data
            $check = $scdb->get_var("SELECT COUNT(*) FROM onboarding_unemployed WHERE leadID = '$leadID'");
            if (!$check) {
                simpleInsert('onboarding_unemployed', [
                    'leadID' => $leadID,
                    'unemploymentLength' => $lengthUnemployed,
                    'benefits' => $benefits,
                    'redundancy' => $redundant
                ]);
            } else {
                simpleUpdate(
                    'onboarding_unemployed',
                    [
                        'unemploymentLength' => $lengthUnemployed,
                        'benefits' => $benefits,
                        'redundancy' => $redundant
                    ],
                    ['leadID' => $leadID]
                );
            }

            // Remove from onboarding_employed if exists
            $scdb->query("DELETE FROM onboarding_employed WHERE leadID = '$leadID'");
        }

        // Record in history
        $historyData = [
            'leadID' => $leadID,
            'action' => "Employment Details Updated",
            'dateCreated' => time()
        ];
        simpleInsert('learner_history', $historyData);

        // Redirect to next step
        header('Location: online-prior-attainment.php');
        exit();
    } else {
        $error = implode("<br>", $errors);
    }
}

// Get all the options from the database
$employmentStatusOptions = getFormOptions('employmentStatus');
$workHoursOptions = getFormOptions('workHours');
$unemploymentDurationOptions = getFormOptions('unemploymentDuration');
$benefitOptions = getFormOptions('benefit');

ob_end_flush();
?>

<div class="main-row">
    <div class="col-lg-5 info-section">
        <div class="info-content">
            <h2>Employment Information</h2>
            <p>Please provide details about your current employment status. This information helps us understand your circumstances and determine eligibility for funded courses.</p>

            <div class="info-bullets">
                <div class="info-bullet">
                    <i class="fas fa-briefcase"></i> <span>Your employment status affects funding eligibility</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-clock"></i> <span>Tell us about your working hours if you're employed</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-file-invoice-dollar"></i> <span>Benefit information helps determine additional support</span>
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
                    <div class="step active"><span>Employment</span></div>
                    <div class="step"><span>Education</span></div>
                    <div class="step"><span>Equality</span></div>
                    <div class="step"><span>Health</span></div>
                    <div class="step"><span>Declaration</span></div>
                    <div class="step"><span>Complete</span></div>
                </div>
            </div>

            <div class="mobile-steps d-lg-none">
                <div class="mobile-step">
                    <div class="mobile-step-number">3</div>
                    <div>Eligibility</div>
                </div>
                <div class="mobile-step active">
                    <div class="mobile-step-number">4</div>
                    <div>Employment Status</div>
                </div>
                <div class="mobile-step">
                    <div class="mobile-step-number">5</div>
                    <div>Next: Education</div>
                </div>
            </div>

            <div class="progress-container">
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: 44%" aria-valuenow="44" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>

            <h2 class="form-title">Employment Status</h2>

            <?php if ($error) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Please correct the following errors:</strong><br>
                    <?php echo $error; ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <form id="employmentForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>
                <div class="form-group">
                    <label for="employmentStatus" class="required">What is your employment status?</label>
                    <select class="form-control" id="employmentStatus" name="employmentStatus" required>
                        <option value="" selected disabled>-- Please select --</option>
                        <?php foreach ($employmentStatusOptions as $option) : ?>
                            <option value="<?php echo $option->option_value; ?>" <?php echo ($employment && $employment->employmentCode == $option->option_value) ? 'selected' : ''; ?>>
                                <?php echo $option->option_text; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Paid Employment Section -->
                <div id="paidEmploymentSection" class="collapse">
                    <div class="form-group">
                        <label class="required">How many hours per week?</label>
                        <?php foreach ($workHoursOptions as $option) : ?>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="work<?php echo $option->option_value; ?>" name="workHours" value="<?php echo $option->option_value; ?>" class="custom-control-input" <?php echo ($employed && $employed->hoursWorked == $option->option_value) ? 'checked' : ''; ?> required>
                                <label class="custom-control-label" for="work<?php echo $option->option_value; ?>"><?php echo $option->option_text; ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="selfEmployed" name="selfEmployed" value="1" <?php echo ($employment && $employment->selfEmployed == '1') ? 'checked' : ''; ?>>
                            <label class="custom-control-label" for="selfEmployed">I am self-employed</label>
                        </div>
                    </div>
                </div>

                <!-- Unemployed Section -->
                <div id="unemployedSection" class="collapse">
                    <div class="form-group">
                        <label class="required">I have been unemployed for:</label>
                        <?php foreach ($unemploymentDurationOptions as $option) : ?>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="unemployed<?php echo $option->option_value; ?>" name="unemploymentDuration" value="<?php echo $option->option_value; ?>" class="custom-control-input" <?php echo ($unemployment && $unemployment->unemploymentLength == $option->option_value) ? 'checked' : ''; ?> required>
                                <label class="custom-control-label" for="unemployed<?php echo $option->option_value; ?>"><?php echo $option->option_text; ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="redundant" name="redundant" value="1" <?php echo ($unemployment && $unemployment->redundancy == '1') ? 'checked' : ''; ?>>
                            <label class="custom-control-label" for="redundant">I have been made redundant</label>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Benefits Section - Always Shown -->
                <div class="form-group">
                    <label>Please indicate if you are currently in receipt of one of the following benefits:</label>
                    <?php foreach ($benefitOptions as $option) : ?>
                        <div class="custom-control custom-radio">
                            <input type="radio" id="benefit<?php echo $option->option_value; ?>" name="benefit" value="<?php echo $option->option_value; ?>" class="custom-control-input" <?php echo ($benefits == $option->option_value) ? 'checked' : ''; ?>>
                            <label class="custom-control-label" for="benefit<?php echo $option->option_value; ?>"><?php echo $option->option_text; ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="form-notice mt-4">
                    <p><i class="fas fa-info-circle"></i> Employment status information is required to determine your eligibility for funded courses.</p>
                    <p><i class="fas fa-exclamation-triangle"></i> If your employment status changes during your course, please notify us immediately.</p>
                </div>

                <div class="button-container mt-4">
                    <a href="online-eligibility.php" class="btn btn-secondary mr-3">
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
        // Function to handle employment section visibility
        function handleEmploymentSectionVisibility() {
            var selectedValue = $('#employmentStatus').val();

            // Hide both sections initially
            $('#paidEmploymentSection').collapse('hide');
            $('#unemployedSection').collapse('hide');

            // Disable all required fields in both sections
            $('#paidEmploymentSection input[required]').prop('required', false);
            $('#unemployedSection input[required]').prop('required', false);

            // Show appropriate section based on selection
            if (selectedValue == '10') {
                $('#paidEmploymentSection').collapse('show');
                $('#paidEmploymentSection input[name="workHours"]').prop('required', true);
            } else if (selectedValue == '11') {
                $('#unemployedSection').collapse('show');
                $('#unemployedSection input[name="unemploymentDuration"]').prop('required', true);
            }
        }

        // Listen for changes to employment status
        $('#employmentStatus').on('change', handleEmploymentSectionVisibility);

        // Initialize on page load
        handleEmploymentSectionVisibility();

        // Form validation
        $('#employmentForm').on('submit', function(e) {
            let isValid = true;
            const employmentStatus = $('#employmentStatus').val();

            // Reset validation
            $('.is-invalid').removeClass('is-invalid');

            // Validate employment status
            if (!employmentStatus) {
                $('#employmentStatus').addClass('is-invalid');
                isValid = false;
            }

            // Validate employed section if shown
            if (employmentStatus == '10') {
                const workHours = $('input[name="workHours"]:checked').val();
                if (!workHours) {
                    $('input[name="workHours"]').first().closest('.form-group').addClass('is-invalid');
                    isValid = false;
                }
            }

            // Validate unemployed section if shown
            if (employmentStatus == '11') {
                const unemploymentDuration = $('input[name="unemploymentDuration"]:checked').val();
                if (!unemploymentDuration) {
                    $('input[name="unemploymentDuration"]').first().closest('.form-group').addClass('is-invalid');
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
                        '<span aria-hidden="true">&times;</span></button></div>').insertBefore('#employmentForm');
                }

                // Scroll to first error
                $('html, body').animate({
                    scrollTop: $('.is-invalid').first().offset().top - 100
                }, 300);
            }
        });
    });
</script>