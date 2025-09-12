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

//verify we have a secureLink for security
if (!$lead || empty($lead->secureLink)) {
    //something's wrong, redirect back to contact form
    header('Location: online-contact-details.php');
    ob_end_flush();
    exit();
}

include 'theme-header.php';

// Initialize form variables
$line1 = '';
$line2 = '';
$line3 = '';
$postcode = '';
$lengthMonths = '';
$lengthYears = '';
$homeless = 0;
$sinceBirth = 0;
$error = null;

// Load existing address data if available
$addressData = $scdb->get_row("SELECT * FROM onboarding_address WHERE leadID = '$leadID'");
if ($addressData) {
    $line1 = htmlspecialchars($addressData->line1 ?? '');
    $line2 = htmlspecialchars($addressData->line2 ?? '');
    $line3 = htmlspecialchars($addressData->line3 ?? '');
    $postcode = htmlspecialchars($addressData->postcode ?? '');
    $lengthMonths = htmlspecialchars($addressData->month ?? '');
    $lengthYears = htmlspecialchars($addressData->year ?? '');
    $homeless = htmlspecialchars($addressData->homeless ?? 0);
    $sinceBirth = htmlspecialchars($addressData->sinceBirth ?? 0);
}


//form submission handling
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate required fields
    $errors = [];

    $homeless = isset($_POST['homeless']) ? intval($_POST['homeless']) : 0;
    $sinceBirth = isset($_POST['since_birth']) ? 1 : 0;

    // Only validate address fields if not homeless
    if (!$homeless) {
        $line1 = filter_input(INPUT_POST, 'address1', FILTER_SANITIZE_SPECIAL_CHARS);
        $line2 = filter_input(INPUT_POST, 'address2', FILTER_SANITIZE_SPECIAL_CHARS);
        $line3 = filter_input(INPUT_POST, 'address3', FILTER_SANITIZE_SPECIAL_CHARS);
        $postcode = filter_input(INPUT_POST, 'postcode', FILTER_SANITIZE_SPECIAL_CHARS);

        if (empty($line1)) $errors[] = "Address Line 1 is required.";
        if (empty($postcode)) $errors[] = "Postcode is required.";
    } else {
        $line1 = '';
        $line2 = '';
        $line3 = '';
        $postcode = '';
    }

    // Handle date fields
    if ($sinceBirth) {
        // Get DOB and calculate from there
        $lead = $scdb->get_row("SELECT dob FROM leads WHERE ID = '$leadID'");
        if ($lead && !empty($lead->dob)) {
            $dob = new DateTime($lead->dob);
            $lengthMonths = $dob->format('n'); // Month (1-12)
            $lengthYears = $dob->format('Y'); // Year (full)
        } else {
            $errors[] = "Could not determine your date of birth. Please go back and update your contact details.";
        }
    } else {
        $lengthMonths = filter_input(INPUT_POST, 'lengthMonths', FILTER_SANITIZE_NUMBER_INT);
        $lengthYears = filter_input(INPUT_POST, 'lengthYears', FILTER_SANITIZE_NUMBER_INT);

        if (empty($lengthMonths)) $errors[] = "Month is required.";
        if (empty($lengthYears)) $errors[] = "Year is required.";
    }

    // Process if no errors
    if (empty($errors)) {
        // Update leads table with address info
        $leadData = [
            'address1' => $line1,
            'postcode' => $postcode
        ];
        $leadWhere = ['ID' => $leadID];
        simpleUpdate("leads", $leadData, $leadWhere);

        // Update onlineAppStep if necessary
        $currentStep = $scdb->get_var("SELECT onlineAppStep FROM leads WHERE ID = '$leadID'");
        if ($currentStep < 2) {
            $stepData = ['onlineAppStep' => '2'];
            simpleUpdate("leads", $stepData, ['ID' => $leadID]);
        }

        // Create or update onboarding_address
        $addressData = [
            'line1' => $line1,
            'line2' => $line2,
            'line3' => $line3,
            'postcode' => $postcode,
            'month' => $lengthMonths,
            'year' => $lengthYears,
            'homeless' => $homeless,
            'sinceBirth' => $sinceBirth
        ];

        $existingAddress = $scdb->get_row("SELECT ID FROM onboarding_address WHERE leadID = '$leadID'");
        if ($existingAddress) {
            $addressWhere = ['leadID' => $leadID];
            simpleUpdate("onboarding_address", $addressData, $addressWhere);
        } else {
            $addressData['leadID'] = $leadID;
            simpleInsert("onboarding_address", $addressData);
        }

        // Record history
        $historyData = [
            'leadID' => $leadID,
            'action' => "Address Details " . ($existingAddress ? "Updated" : "Added"),
            'dateCreated' => time()
        ];
        simpleInsert('learner_history', $historyData);

        // Redirect to next step
        header('Location: online-eligibility.php');
        exit();
    } else {
        $error = implode("<br>", $errors);
    }
}

ob_end_flush();
?>

<!-- Fixed styles for getaddress.io autocomplete dropdown -->
<style>
    /* Fix for getaddress.io dropdown text color */
    .getaddress-autocomplete {
        width: 100% !important;
        border-radius: 8px !important;
        border: 1px solid #ced4da !important;
        max-height: 200px !important;
        overflow-y: auto !important;
        z-index: 1000 !important;
        background-color: white !important;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1) !important;
        position: absolute !important;
    }

    .getaddress-autocomplete div {
        padding: 8px 12px !important;
        cursor: pointer !important;
        border-bottom: 1px solid #f0f0f0 !important;
        color: #333333 !important;
        /* This fixes the white text issue */
        font-size: 1rem !important;
    }

    .getaddress-autocomplete div:hover,
    .getaddress-autocomplete div.active {
        background-color: #e7f7fb !important;
        color: #000000 !important;
    }

    /* Form validation style improvements */
    .form-control.is-invalid {
        border-color: #dc3545;
        padding-right: calc(1.5em + 0.75rem);
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }

    .invalid-feedback {
        display: none;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 80%;
        color: #dc3545;
    }

    .form-control.is-invalid~.invalid-feedback {
        display: block;
    }

    /* Fix address success alert */
    .address-found-alert {
        display: none;
        /* Will be shown via JS */
        background-color: #d4edda;
        border-color: #c3e6cb;
        color: #155724;
        padding: 0.75rem 1.25rem;
        margin-bottom: 1rem;
        border-radius: 0.25rem;
    }


    /* High-specificity selectors to override any other styles */
    .getaddress-autocomplete,
    div.getaddress-autocomplete,
    [class*="getaddress-autocomplete"] {
        width: 100% !important;
        max-height: 300px !important;
        overflow-y: auto !important;
        z-index: 10000 !important;
        background-color: white !important;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2) !important;
        border: 1px solid #ced4da !important;
        border-radius: 8px !important;
        position: absolute !important;
        top: 100% !important;
        left: 0 !important;
    }

    .getaddress-autocomplete div,
    div.getaddress-autocomplete div,
    [class*="getaddress-autocomplete"] div {
        color: #333333 !important;
        background-color: white !important;
        font-size: 14px !important;
        padding: 10px 15px !important;
        cursor: pointer !important;
        border-bottom: 1px solid #f0f0f0 !important;
        font-family: 'Inter', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif !important;
        text-align: left !important;
        display: block !important;
    }

    .getaddress-autocomplete div:hover,
    div.getaddress-autocomplete div:hover,
    [class*="getaddress-autocomplete"] div:hover,
    .getaddress-autocomplete div.active,
    div.getaddress-autocomplete div.active,
    [class*="getaddress-autocomplete"] div.active {
        background-color: #e7f7fb !important;
        color: #000000 !important;
        font-weight: bold !important;
    }
</style>

<div class="main-row">
    <div class="col-lg-5 info-section">
        <div class="info-content">
            <h2>Your Address Information</h2>
            <p>Please provide your current address details. This information is needed to verify your eligibility for funded learning opportunities.</p>

            <div class="info-bullets">
                <div class="info-bullet">
                    <i class="fas fa-home"></i> <span>Your address helps us determine funding eligibility</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-map-marker-alt"></i> <span>Use the address search to find your address quickly</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-calendar-alt"></i> <span>Include how long you've lived at this address</span>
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
                    <div class="step active"><span>Address</span></div>
                    <div class="step"><span>Eligibility</span></div>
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
                    <div class="mobile-step-number">1</div>
                    <div>Contact Details</div>
                </div>
                <div class="mobile-step active">
                    <div class="mobile-step-number">2</div>
                    <div>Address Information</div>
                </div>
                <div class="mobile-step">
                    <div class="mobile-step-number">3</div>
                    <div>Next: Eligibility</div>
                </div>
            </div>

            <div class="progress-container">
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: 22%" aria-valuenow="22" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>

            <h2 class="form-title">Your Address</h2>

            <?php if ($error) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Please correct the following errors:</strong><br>
                    <?php echo $error; ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <form id="addressForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>
                <div class="form-group">
                    <label for="findAddress" class="required">Address Search</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="findAddress" placeholder="Start typing your address or postcode..." autocomplete="off">
                    </div>
                    <small class="form-text text-muted">Type your address or postcode to search for your address</small>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="address1" class="required">Address Line 1</label>
                            <input type="text" class="form-control" name="address1" id="formatted_address_0"
                                value="<?php echo $line1; ?>" required placeholder="House number and street"
                                <?php echo $homeless ? 'disabled' : ''; ?>>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="address2">Address Line 2</label>
                            <input type="text" class="form-control" name="address2" id="formatted_address_1"
                                value="<?php echo $line2; ?>" placeholder="Apartment, suite, etc. (optional)"
                                <?php echo $homeless ? 'disabled' : ''; ?>>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="address3">City/Town</label>
                            <input type="text" class="form-control" name="address3" id="formatted_address_2"
                                value="<?php echo $line3; ?>" placeholder="City or town"
                                <?php echo $homeless ? 'disabled' : ''; ?>>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="postcode" class="required">Postcode</label>
                            <input type="text" class="form-control" name="postcode" id="postcode"
                                value="<?php echo $postcode; ?>" required placeholder="Postcode"
                                <?php echo $homeless ? 'disabled' : ''; ?>>
                        </div>
                    </div>
                </div>



                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="homeless" name="homeless" value="1"
                                    <?php echo $homeless ? 'checked' : ''; ?>>
                                <label class="custom-control-label" for="homeless">
                                    I am currently homeless or affected by housing exclusion
                                </label>
                            </div>
                            <?php if ($homeless) : ?>
                                <div class="form-notice mt-2">
                                    <p><i class="fas fa-info-circle"></i> Address fields have been disabled. We'll still need to know how long you've been in your current situation.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="form-group mt-4 move-date-section">
                    <label class="required">When did you move into this address?</label>
                    <div class="custom-control custom-checkbox mb-3">
                        <input type="checkbox" class="custom-control-input" id="since_birth" name="since_birth" value="1"
                            <?php echo $sinceBirth ? 'checked' : ''; ?>>
                        <label class="custom-control-label" for="since_birth">
                            I have lived at this address since birth
                        </label>
                    </div>
                </div>

                <div class="row residence-date-fields" <?php echo $sinceBirth ? 'style="display:none;"' : ''; ?>>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="lengthMonths" class="required">Month</label>
                            <select class="form-control" name="lengthMonths" id="lengthMonths" <?php echo $sinceBirth ? 'disabled' : 'required'; ?>>
                                <option value="" selected disabled>Select month</option>
                                <?php for ($i = 1; $i <= 12; $i++) : ?>
                                    <option value="<?php echo $i; ?>" <?php echo ($lengthMonths == $i) ? 'selected' : ''; ?>>
                                        <?php echo date("F", mktime(0, 0, 0, $i, 1, date("Y"))); ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="lengthYears" class="required">Year</label>
                            <select class="form-control" name="lengthYears" id="lengthYears" <?php echo $sinceBirth ? 'disabled' : 'required'; ?>>
                                <option value="" selected disabled>Select year</option>
                                <?php
                                $currentYear = date("Y");
                                for ($i = $currentYear; $i >= ($currentYear - 80); $i--) :
                                ?>
                                    <option value="<?php echo $i; ?>" <?php echo ($lengthYears == $i) ? 'selected' : ''; ?>>
                                        <?php echo $i; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-notice mt-4">
                    <p><i class="fas fa-info-circle"></i> Address information is required for eligibility verification.</p>
                    <p><i class="fas fa-exclamation-triangle"></i> If you are homeless, please check the homeless option.</p>
                </div>

                <div class="button-container mt-4">
                    <a href="online-contact-details.php" class="btn btn-secondary mr-3">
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
<script src="https://cdn.getaddress.io/scripts/getaddress-autocomplete-1.1.3.min.js"></script>

<script>
    // Replace your current JavaScript code with this version
    $(document).ready(function() {
        // Initialize the getaddress autocomplete
        getAddress.autocomplete(
            'findAddress',
            'dtoken_hEDzcyiWMr10upUnneq6u8TdVbjhcjXFa6eqNECF0mWMiIVFSCaxbY1eyhADhPZyhn4J_DUwC8p3E0Sa4ZEGn4ra2ZWtLwk9sL_kAdBlERCcAcOwLh9HdJC7lXMr-kmwuNDmScS5mnoKJwAUGooTCfT63avurJC5FVsgwiLCQawp4jaJ3AUCUPRHIFReWcJoAS7rcQ61dgIvMetEJarCYg', {
                output_fields: {
                    line_1: 'formatted_address_0',
                    line_2: 'formatted_address_1',
                    town_or_city: 'formatted_address_2',
                    postcode: 'postcode'
                },
                minimum_characters: 4
            }
        );

        // DIRECT FIX: Force dropdown styling each time input changes
        $('#findAddress').on('input', function() {
            // Short delay to allow dropdown to appear
            setTimeout(function() {
                // Force black text color on ALL getaddress divs
                $('.getaddress-autocomplete div').attr('style', 'color: #000000 !important; background-color: white !important; display: block !important');

                // Extra insurance: Add a class that we can style
                $('.getaddress-autocomplete div').addClass('getaddress-item-fixed');
            }, 100);
        });

        // Add a style tag to the head with maximum specificity
        $('head').append(`
        <style>
            .getaddress-item-fixed,
            .getaddress-item-fixed * {
                color: #000000 !important;
                background-color: white !important;
                display: block !important;
                font-size: 14px !important;
                padding: 8px 12px !important;
                border-bottom: 1px solid #f0f0f0 !important;
                text-align: left !important;
            }
            
            .getaddress-autocomplete {
                background-color: white !important;
                border: 1px solid #ced4da !important;
                border-radius: 8px !important;
                max-height: 300px !important;
                overflow-y: auto !important;
                z-index: 10000 !important;
                position: absolute !important;
                top: 100% !important;
                width: 100% !important;
            }
            
            /* Force hover styles as well */
            .getaddress-autocomplete div:hover {
                background-color: #e7f7fb !important;
                font-weight: bold !important;
            }
        </style>
    `);

        // Rest of your existing code
        $('#homeless').on('change', function() {
            var isHomeless = $(this).prop('checked');

            // Handle address fields
            $('#formatted_address_0, #formatted_address_1, #formatted_address_2, #postcode, #findAddress')
                .prop('disabled', isHomeless)
                .css('opacity', isHomeless ? '0.5' : '1');

            if (isHomeless) {
                // Clear address fields
                $('#formatted_address_0, #formatted_address_1, #formatted_address_2, #postcode, #findAddress').val('');

                // Show the info message if not already present
                if ($(this).closest('.form-group').find('.form-notice').length === 0) {
                    $('<div class="form-notice mt-2">' +
                        '<p><i class="fas fa-info-circle"></i> Address fields have been disabled. We\'ll still need to know how long you\'ve been in your current situation.</p>' +
                        '</div>').insertAfter($(this).closest('.custom-control')).hide().fadeIn(300);
                } else {
                    // If it exists but is hidden, show it
                    $(this).closest('.form-group').find('.form-notice').fadeIn(300);
                }
            } else {
                // Hide the info message
                $(this).closest('.form-group').find('.form-notice').fadeOut(300, function() {
                    $(this).remove();
                });
            }
        });

        // Ensure proper initialization of homeless status on page load
        if ($('#homeless').prop('checked')) {
            // Make sure fields are disabled
            $('#formatted_address_0, #formatted_address_1, #formatted_address_2, #postcode, #findAddress')
                .prop('disabled', true)
                .css('opacity', '0.5');

            // If message doesn't exist, add it
            if ($('#homeless').closest('.form-group').find('.form-notice').length === 0) {
                $('<div class="form-notice mt-2">' +
                    '<p><i class="fas fa-info-circle"></i> Address fields have been disabled. We\'ll still need to know how long you\'ve been in your current situation.</p>' +
                    '</div>').insertAfter($('#homeless').closest('.custom-control'));
            }
        }

        // Enhanced since birth checkbox functionality
        $('#since_birth').on('change', function() {
            var sinceBirth = $(this).prop('checked');

            if (sinceBirth) {
                // Hide and disable date fields with animation
                $('.residence-date-fields').slideUp(300, function() {
                    $('#lengthMonths, #lengthYears').prop('disabled', true);
                });
            } else {
                // Show and enable date fields with animation
                $('#lengthMonths, #lengthYears').prop('disabled', false);
                $('.residence-date-fields').slideDown(300);
            }
        });

        // Enhanced form validation with better user feedback
        $('#addressForm').on('submit', function(e) {
            let isValid = true;
            const isHomeless = $('#homeless').prop('checked');
            const sinceBirth = $('#since_birth').prop('checked');

            // Remove all existing validation messages
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();

            // Validate address fields if not homeless
            if (!isHomeless) {
                if ($('#formatted_address_0').val().trim() === '') {
                    $('#formatted_address_0').addClass('is-invalid');
                    $('<div class="invalid-feedback">Address Line 1 is required.</div>')
                        .insertAfter('#formatted_address_0');
                    isValid = false;
                }

                if ($('#postcode').val().trim() === '') {
                    $('#postcode').addClass('is-invalid');
                    $('<div class="invalid-feedback">Postcode is required.</div>')
                        .insertAfter('#postcode');
                    isValid = false;
                }
            }

            // Validate date fields if not since birth
            if (!sinceBirth) {
                if ($('#lengthMonths').val() === null || $('#lengthMonths').val() === '') {
                    $('#lengthMonths').addClass('is-invalid');
                    $('<div class="invalid-feedback">Please select a month.</div>')
                        .insertAfter('#lengthMonths');
                    isValid = false;
                }

                if ($('#lengthYears').val() === null || $('#lengthYears').val() === '') {
                    $('#lengthYears').addClass('is-invalid');
                    $('<div class="invalid-feedback">Please select a year.</div>')
                        .insertAfter('#lengthYears');
                    isValid = false;
                }
            }

            if (!isValid) {
                e.preventDefault();

                // Show alert if not already present, with smooth animation
                if ($('.alert-danger').length === 0) {
                    $('<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                            '<strong>Please correct the errors below:</strong><br>' +
                            'All required fields must be completed.' +
                            '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                            '<span aria-hidden="true">&times;</span></button></div>')
                        .insertBefore('#addressForm')
                        .hide()
                        .slideDown(300);
                }

                // Scroll to first error with smooth animation
                $('html, body').animate({
                    scrollTop: $('.is-invalid').first().offset().top - 100
                }, 500);
            }
        });

        // Add visual feedback when address is found
        $(document).on('addressSelected', function(e) {
            // Flash effect on fields when address is selected
            $('#formatted_address_0, #formatted_address_1, #formatted_address_2, #postcode')
                .css('background-color', '#e7f7fb')
                .delay(500)
                .animate({
                    backgroundColor: '#ffffff'
                }, 500);

            // Show success message
            $('<div class="alert alert-success address-found-alert">' +
                    '<i class="fas fa-check-circle mr-2"></i>' +
                    'Address found and populated!' +
                    '</div>')
                .insertAfter('#findAddress')
                .fadeIn(300)
                .delay(3000)
                .fadeOut(300, function() {
                    $(this).remove();
                });
        });
    });
</script>


<script>
    // Direct fix for getAddress dropdown styling
    $(document).ready(function() {
        // First, let's implement a MutationObserver to catch when the dropdown is added to the DOM
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.addedNodes && mutation.addedNodes.length > 0) {
                    // Look for the dropdown elements
                    if (document.querySelector('.getAddress_autocomplete_list')) {
                        fixDropdownStyles();
                    }
                }
            });
        });

        // Start observing the document body for DOM changes
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });

        // Also attach to input events
        $('#findAddress').on('input focus click', function() {
            // Short delay to ensure dropdown has been rendered
            setTimeout(fixDropdownStyles, 100);
        });

        // Function to fix the dropdown styles
        function fixDropdownStyles() {
            // Target the container
            $('.getAddress_autocomplete_container').attr('style',
                'position: relative !important; width: 100% !important;');

            // Target the dropdown list
            $('.getAddress_autocomplete_list').attr('style',
                'display: block !important; width: 100% !important; ' +
                'max-height: 300px !important; overflow-y: auto !important; ' +
                'z-index: 10000 !important; background-color: white !important; ' +
                'border: 1px solid #ced4da !important; border-radius: 8px !important; ' +
                'position: absolute !important; top: 100% !important; left: 0 !important; ' +
                'margin-top: 2px !important; padding: 0 !important; list-style: none !important;');

            // Target each suggestion item
            $('.getAddress_autocomplete_suggestion').attr('style',
                'color: black !important; background-color: white !important; ' +
                'font-size: 14px !important; padding: 10px 15px !important; cursor: pointer !important; ' +
                'border-bottom: 1px solid #f0f0f0 !important; font-family: "Inter", sans-serif !important; ' +
                'text-align: left !important; display: block !important; margin: 0 !important;');

            // Apply different style for hover and active items
            $('.getAddress_autocomplete_suggestion:hover, .getAddress_autocomplete_suggestion.active').attr('style',
                'color: #000000 !important; background-color: #e7f7fb !important; font-weight: bold !important; ' +
                'font-size: 14px !important; padding: 10px 15px !important; cursor: pointer !important; ' +
                'border-bottom: 1px solid #f0f0f0 !important; font-family: "Inter", sans-serif !important; ' +
                'text-align: left !important; display: block !important; margin: 0 !important;');
        }

        // Initial call in case the dropdown is already present
        setTimeout(fixDropdownStyles, 500);
    });
</script>

</body>

</html>