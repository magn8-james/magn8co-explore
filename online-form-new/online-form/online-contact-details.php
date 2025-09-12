<?php
// --- Start PHP Logic ---
session_start();
ob_start();

include '../../load_api.php';

// --- Function to generate secure link ---


// --- Secure Link Validation ---
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $secureLink = $_GET['id'];
    // Validate the secure link
    $lead = $scdb->get_row("SELECT ID FROM leads WHERE secureLink = '$secureLink'");
    if ($lead) {
        // Valid secure link, set the lead ID in the session
        $_SESSION['lead_id'] = $lead->ID;

        // If we also have a source parameter, save it
        if (isset($_GET['ls']) && !empty($_GET['ls'])) {
            $_SESSION['source_id'] = intval($_GET['ls']);
        }
    } else {
        // Invalid secure link
        header('Location: error.php?message=Invalid+secure+link');
        ob_end_flush(); // Flush buffer before exit
        exit();
    }
}

// --- Source ID Handling ---
if (isset($_GET['ls']) && !empty($_GET['ls']) && !isset($_SESSION['lead_id'])) {
    $sourceID = intval($_GET['ls']);
    // Basic validation - check if it's a positive integer
    if ($sourceID > 0) {
        // Verify this ID against your database
        $source = $scdb->get_row("SELECT ID FROM lead_sources WHERE ID = '$sourceID' AND active = 1");
        if ($source) {
            $_SESSION['source_id'] = $sourceID;
        } else {
            // First redirect - we can do this safely now
            header('Location: error.php?message=Invalid+source+link');
            ob_end_flush(); // Flush buffer before exit
            exit();
        }
    } else {
        // Second redirect
        header('Location: error.php?message=Invalid+source+format');
        ob_end_flush(); // Flush buffer before exit
        exit();
    }
}

// Redirect if no source ID is found in GET or SESSION
if (!isset($_SESSION['source_id'])) {
    // Third redirect
    header('Location: error.php?message=Missing+source+information');
    ob_end_flush(); // Flush buffer before exit
    exit();
}

include 'theme-header.php';


function logDebug($message, $data = null)
{
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] $message";

    if ($data !== null) {
        $logMessage .= " - Data: " . print_r($data, true);
    }

    // Log to the default PHP error log
    error_log($logMessage);
}

// --- Initialize Form Variables ---
$firstName = '';
$lastName = '';
$email = '';
$mobile = '';
$homeTel = '';
$dob = '';
$niNumber = '';
$gender = '';
$title = '';
$titleOther = '';
$leadID = $_SESSION['lead_id'] ?? null; // Get leadID from session if exists
$error = null; // Error message variable

// --- Pre-fill Form if leadID exists ---
if ($leadID) {
    // Get lead data from database
    $lead = $scdb->get_row("SELECT * FROM leads WHERE ID = '$leadID'");
    $onboardingContact = $scdb->get_row("SELECT * FROM onboarding_contact_details WHERE leadID = '$leadID'");

    if ($lead) {
        $firstName = htmlspecialchars($lead->firstName ?? '');
        $lastName = htmlspecialchars($lead->lastName ?? '');
        $email = htmlspecialchars($lead->emailAddress ?? '');
        $mobile = htmlspecialchars($lead->tel ?? '');
        $dob = htmlspecialchars($lead->dob ?? ''); // Keep date format YYYY-MM-DD

        if ($onboardingContact) {
            $homeTel = htmlspecialchars($onboardingContact->homeTel ?? '');
            $niNumber = htmlspecialchars($onboardingContact->niNumber ?? '');
            $gender = htmlspecialchars($onboardingContact->gender ?? '');
            $title = htmlspecialchars($onboardingContact->titleID ?? ''); // Should be the ID
            $titleOther = htmlspecialchars($onboardingContact->titleOther ?? '');
        }
    }
}

// --- Form Submission Handling ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and retrieve form data
    $firstName = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_SPECIAL_CHARS);
    $lastName = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $mobile = filter_input(INPUT_POST, 'mobile', FILTER_SANITIZE_SPECIAL_CHARS); // Basic sanitize, more specific validation below/JS
    $homeTel = filter_input(INPUT_POST, 'home_tel', FILTER_SANITIZE_SPECIAL_CHARS); // Basic sanitize
    $dob = filter_input(INPUT_POST, 'dob', FILTER_SANITIZE_SPECIAL_CHARS); // Validate format YYYY-MM-DD
    $niNumber = filter_input(INPUT_POST, 'ni', FILTER_SANITIZE_SPECIAL_CHARS); // Validate format below/JS
    $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_SPECIAL_CHARS);
    $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_NUMBER_INT); // Expecting an ID
    $titleOther = ($title == '5') ? filter_input(INPUT_POST, 'other_title', FILTER_SANITIZE_SPECIAL_CHARS) : ''; // Assuming 5 is 'Other' ID

    // --- Server-Side Validation ---
    $errors = [];
    if (empty($firstName)) $errors[] = "First Name is required.";
    if (empty($lastName)) $errors[] = "Last Name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid Email Address is required.";
    if (empty($mobile)) $errors[] = "Mobile Number is required.";
    // Basic UK phone number check (allows 0 or +44 start, 10 or 11 digits after prefix)
    if (!empty($mobile) && !preg_match('/^(\+44|0)[0-9]{10}$/', preg_replace('/\s+/', '', $mobile)) && !preg_match('/^(\+44|0)[0-9]{9}$/', preg_replace('/\s+/', '', $mobile))) {
        $errors[] = "Invalid Mobile Number format.";
    }
    if (!empty($homeTel) && !preg_match('/^(\+44|0)[0-9]{10}$/', preg_replace('/\s+/', '', $homeTel)) && !preg_match('/^(\+44|0)[0-9]{9}$/', preg_replace('/\s+/', '', $homeTel))) {
        $errors[] = "Invalid Home Telephone format.";
    }
    if (empty($dob) || !DateTime::createFromFormat('Y-m-d', $dob)) $errors[] = "Date of Birth is required in YYYY-MM-DD format.";
    // Basic NI Number check (allows spaces, checks pattern after removing them)
    $niFormatted = strtoupper(preg_replace('/\s+/', '', $niNumber));
    if (empty($niNumber) || !preg_match('/^[A-CEGHJ-PR-TW-Z]{1}[A-CEGHJ-NPR-TW-Z]{1}[0-9]{6}[A-D]{1}$/', $niFormatted)) {
        $errors[] = "A valid National Insurance Number is required (e.g., AB123456C).";
    }
    if (empty($gender)) $errors[] = "Gender assigned at birth is required.";
    if (empty($title)) $errors[] = "Title is required.";
    if ($title == '5' && empty($titleOther)) $errors[] = "Please specify 'Other' title."; // Assuming 5 is Other

    // Age Check (must be 19 or older)
    $isOver19 = false;
    if (empty($errors) && $dob) { // Only check age if DOB is valid
        try {
            $dobDate = new DateTime($dob);
            $now = new DateTime();
            $interval = $now->diff($dobDate);
            if ($interval->y >= 19) {
                $isOver19 = true;
            } else {
                // Redirect immediately if under 19
                header('Location: sorry.php'); // Redirect to a page explaining ineligibility
                exit();
            }
        } catch (Exception $e) {
            $errors[] = "Invalid Date of Birth provided."; // Catch potential DateTime errors
        }
    }

    // --- Process Data if No Errors ---
    if (empty($errors)) {
        $dbTimestamp = date('Y-m-d H:i:s');
        $unixTimestamp = time();
        $isOver19DbValue = $isOver19 ? "Yes" : "No"; // Value for DB

        // Prepare data arrays for database operations
        $leadData = [
            'firstName' => $firstName,
            'lastName' => $lastName,
            'emailAddress' => $email,
            'tel' => $mobile,
            'dob' => $dob,
            'older19' => $isOver19DbValue,
            'statusUpdate' => $dbTimestamp
        ];

        $onboardingData = [
            'titleID' => $title,
            'titleOther' => ($title == '5') ? $titleOther : null,
            'mobileTel' => $mobile,
            'homeTel' => $homeTel,
            'firstName' => $firstName,
            'lastName' => $lastName,
            'email' => $email,
            'dob' => $dob,
            'niNumber' => $niFormatted,
            'gender' => $gender
        ];

        // --- Database Operations ---
        try {
            //if existing lead exists
            if ($leadID) {

                $leadData['statusUpdate'] = $dbTimestamp; //update timestamp
                $leadWhere = ['ID' => $leadID];
                $updateResponse = simpleUpdate("leads", $leadData, $leadWhere);
                logDebug("Updated lead data", $updateResponse);

                // Update step if necessary
                $currentStep = $scdb->get_var("SELECT onlineAppStep FROM leads WHERE ID = '$leadID'");
                if ($currentStep <= 1 || !$currentStep) {
                    $stepData = ['onlineAppStep' => '1'];
                    $stepWhere = ['ID' => $leadID];
                    simpleUpdate("leads", $stepData, $stepWhere);
                }

                // Check if onboarding record exists and update/insert
                $existingOnboarding = $scdb->get_row("SELECT ID FROM onboarding_contact_details WHERE leadID = '$leadID'");

                // Ensure no NULL values in onboarding data
                foreach ($onboardingData as $key => &$value) {
                    if ($value === null) {
                        $value = '';
                    }
                }

                if ($existingOnboarding) {
                    $onboardingWhere = ['leadID' => $leadID];
                    $updateOnboarding = simpleUpdate("onboarding_contact_details", $onboardingData, $onboardingWhere);
                    logDebug("Updated onboarding details", $updateOnboarding);
                } else {
                    $onboardingData['leadID'] = $leadID;
                    $insertResponse = simpleInsert("onboarding_contact_details", $onboardingData);
                    logDebug("Inserted onboarding details", $insertResponse);
                }

                // Record history
                $historyAction = "Contact Details Updated";
            } else { // --- CREATE NEW LEAD ---
                $leadData['sourceID'] = $_SESSION['source_id'];
                $leadData['dateCreated'] = $unixTimestamp;
                $leadData['onlineAppStep'] = 1;

                logDebug("Inserting new lead", $leadData);
                $insertResponse = simpleInsert("leads", $leadData);
                logDebug("Lead insert response", $insertResponse);

                $leadID = $insertResponse->ID;
                logDebug("New lead ID", $leadID);

                if ($leadID) {
                    $_SESSION['lead_id'] = $leadID; // Store new ID in session

                    // Generate secure link and store it
                    $secureLink = GenerateSecureLink($leadID);
                    logDebug("Generated secure link", $secureLink);
                    $secureData = ['secureLink' => $secureLink];
                    $secureWhere = ['ID' => $leadID];
                    simpleUpdate("leads", $secureData, $secureWhere);

                    // Ensure no NULL values in onboarding data
                    foreach ($onboardingData as $key => &$value) {
                        if ($value === null) {
                            $value = '';
                            logDebug("Converted NULL to empty string for", $key);
                        }
                    }

                    // Make sure genderOther exists and isn't NULL
                    if (!isset($onboardingData['genderOther'])) {
                        $onboardingData['genderOther'] = '';
                    }

                    // Add leadID to onboarding data
                    $onboardingData['leadID'] = $leadID;

                    logDebug("onboardingData before insert", $onboardingData);

                    // Try the insert
                    try {
                        $insertedOnboarding = simpleInsert("onboarding_contact_details", $onboardingData);
                        logDebug("Inserted onboarding details", $insertedOnboarding);
                    } catch (Exception $innerEx) {
                        logDebug("Error inserting onboarding_contact_details", $innerEx->getMessage());
                        throw $innerEx; // Re-throw to be caught by outer catch
                    }

                    // If successful, record history
                    $historyAction = "Contact Details Added";
                    logDebug("History action set", $historyAction);

                    // Send email
                    try {
                        include '../../send-email.php'; // Include email functions
                        $sourceID = $_SESSION['source_id'];
                        logDebug("Sending email", ["leadID" => $leadID, "secureLink" => $secureLink, "sourceID" => $sourceID]);
                        SendOnlineFormEmailGlobal($leadID, $secureLink, $sourceID);
                        logDebug("Email sent successfully");
                    } catch (Exception $emailEx) {
                        logDebug("Error sending email", $emailEx->getMessage());
                        // Don't re-throw - we still want to continue even if email fails
                    }
                } else {
                    logDebug("Failed to create lead - no ID returned");
                    throw new Exception("Failed to create new lead record.");
                }
            }

            // --- Record History (Common to Update/Insert) ---
            if ($leadID && isset($historyAction)) {
                $historyData = [
                    'leadID' => $leadID,
                    'action' => $historyAction
                ];
                simpleInsert('learner_history', $historyData);
            }

            // --- Redirect on Success ---
            header('Location: online-address.php'); // Redirect to the next step
            exit();
        } catch (Exception $e) {
            //database error occurred
            logDebug("Exception caught", $e->getMessage());
            $error = "An error occurred while saving your details. Please try again. Error: " . $e->getMessage();
        }
    } else {
        //validation errors occurred
        $error = implode("<br>", $errors); //combine errors for display to the learner
    }
} // End POST handling

ob_end_flush();

// ---get data for Dropdowns from DB ---
$titles_options = $scdb->get_results("SELECT ID, title FROM titles ");
$genders_options = $scdb->get_results("SELECT code, be_display FROM ilr_sex ");

?>

<?php
//this section should only appear on desktop and on medium sized screens but not on mobile
//can easily be changed to whatever the client needs displaying
?>
<div class="main-row">
    <div class="col-lg-5 info-section">
        <div class="info-content">
            <h2>Welcome to Your Learning Journey</h2>
            <p>Please complete your details accurately to begin your enrollment process. This information helps us ensure you receive the appropriate support and funding.</p>

            <div class="info-bullets">
                <div class="info-bullet">
                    <i class="fas fa-check"></i> <span>Fully funded qualifications available</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-user-tie"></i> <span>Expert tutor support</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-clock"></i> <span>Flexible learning options</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-certificate"></i> <span>Recognized certifications</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-headset"></i> <span>Dedicated student support</span>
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
                    <div class="step active"><span>Contact</span></div>
                    <div class="step"><span>Address</span></div>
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
                <div class="mobile-step active">
                    <div class="mobile-step-number">1</div>
                    <div>Contact Details</div>
                </div>
                <div class="mobile-step">
                    <div class="mobile-step-number">2</div>
                    <div>Next: Address Information</div>
                </div>
            </div>

            <div class="progress-container">
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: 11%" aria-valuenow="11" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>

            <h2 class="form-title">Your Details</h2>

            <?php if ($error) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Please correct the following errors:</strong><br>
                    <?php echo $error; // Display combined errors 
                    ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <div id="phone-alert-placeholder"></div>

            <form id="contactForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="title">Title</label>
                            <select class="form-control" name="title" id="title" required>
                                <option value="" disabled <?php echo empty($title) ? 'selected' : ''; ?>>Please select...</option>
                                <?php foreach ($titles_options as $titleOption) : ?>
                                    <option value="<?php echo $titleOption->ID; ?>" <?php echo ($title == $titleOption->ID) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($titleOption->title); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div id="otherTitleContainer" class="form-group <?php echo ($title == '5') ? '' : 'd-none'; ?>">
                            <label for="other_title">Other Title</label>
                            <input type="text" class="form-control" name="other_title" id="other_title"
                                value="<?php echo htmlspecialchars($titleOther); ?>" placeholder="Please specify"
                                <?php echo ($title == '5') ? 'required' : ''; ?>>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="first_name" class="required">First Name</label>
                            <input type="text" class="form-control" name="first_name" id="first_name"
                                value="<?php echo htmlspecialchars($firstName); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="last_name" class="required">Last Name</label>
                            <input type="text" class="form-control" name="last_name" id="last_name"
                                value="<?php echo htmlspecialchars($lastName); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email" class="required">Email Address</label>
                    <input type="email" class="form-control" name="email" id="email"
                        value="<?php echo htmlspecialchars($email); ?>" required placeholder="e.g., your.email@example.com">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="mobile" class="required">Mobile Number</label>
                            <input type="tel" class="form-control" name="mobile" id="mobile"
                                value="<?php echo htmlspecialchars($mobile); ?>"
                                pattern="^(\+44|0)[0-9\s]{9,10}$"
                                title="Please enter a valid UK mobile number"
                                placeholder="e.g., 07123 456789" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="home_tel">Home Telephone</label>
                            <input type="tel" class="form-control" name="home_tel" id="home_tel"
                                value="<?php echo htmlspecialchars($homeTel); ?>"
                                pattern="^(\+44|0)[0-9\s]{9,10}$" /* Looser pattern for JS formatting */
                                title="Please enter a valid UK landline number"
                                placeholder="e.g., 01274 123456">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="dob" class="required">Date of Birth</label>
                            <input type="date" class="form-control" name="dob" id="dob"
                                value="<?php echo $dob; // Already htmlspecialchar'd if pre-filled 
                                        ?>" required
                                max="<?php echo date('Y-m-d', strtotime('-19 years')); ?>" /* Set max date for age validation */
                                title="You must be at least 19 years old">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="ni" class="required">National Insurance Number</label>
                            <input type="text" class="form-control text-uppercase" name="ni" id="ni"
                                value="<?php echo htmlspecialchars($niNumber); ?>"
                                placeholder="e.g., AB123456C" required
                                pattern="^[A-CEGHJ-PR-TW-Z]{1}[A-CEGHJ-NPR-TW-Z]{1}[0-9]{6}[A-D]{1}$" /* HTML5 pattern */
                                title="Enter a valid NI number (e.g., AB123456C)">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="gender" class="required">Gender assigned at birth</label>
                            <select class="form-control" name="gender" id="gender" required>
                                <option value="" disabled <?php echo empty($gender) ? 'selected' : ''; ?>>Please select...</option>
                                <?php foreach ($genders_options as $genderOption) : ?>
                                    <option value="<?php echo $genderOption->code; ?>" <?php echo ($gender == $genderOption->code) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($genderOption->be_display); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-notice">
                    <p><i class="fas fa-info-circle"></i> Mobile Number is required.</p>
                    <p><i class="fas fa-exclamation-triangle"></i> You must be 19 or older to be eligible for funded learning.</p>
                </div>

                <div class="button-container">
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

        // --- Conditional Field Visibility ---
        function toggleConditionalField(selectElement, targetContainerId, triggerValue, requiredInputId) {
            const $select = $(selectElement);
            const $targetContainer = $('#' + targetContainerId);
            const $requiredInput = $('#' + requiredInputId);

            if ($select.val() == triggerValue) {
                $targetContainer.removeClass('d-none');
                $requiredInput.prop('required', true);
            } else {
                $targetContainer.addClass('d-none');
                $requiredInput.prop('required', false).val(''); // Clear value when hidden
            }
        }

        // Title -> Other Title
        $('#title').on('change', function() {
            toggleConditionalField(this, 'otherTitleContainer', '5', 'other_title'); // Assuming '5' is the value for 'Other'
        }).trigger('change'); // Trigger on page load to set initial state

        // --- Client-Side Form Validation ---
        $('#contactForm').on('submit', function(e) {
            let isValid = true;
            let errors = [];
            const $form = $(this);

            // Remove previous phone alert
            $('#phone-alert').remove();

            // 1. Check built-in HTML5 validation
            if (this.checkValidity() === false) {
                isValid = false;
                // Bootstrap's way to show validation feedback
                $form.addClass('was-validated');
                // Find first invalid field and focus it (optional)
                const firstInvalid = $form.find(':invalid').first();
                if (firstInvalid.length) {
                    firstInvalid.focus();
                }
            } else {
                $form.removeClass('was-validated'); // Remove classes if valid so far
            }

            //2. Mobile validation 
            const mobile = $('#mobile').val().trim();

            if (!mobile) {
                isValid = false;
                errors.push('Please provide a mobile number.');

                // Add visual indication
                $('#mobile').addClass('is-invalid');

                // Display error message near the mobile field
                if ($('#phone-alert').length === 0) {
                    $('#phone-alert-placeholder').html(
                        '<div id="phone-alert" class="alert alert-danger alert-dismissible fade show mt-3" role="alert">' +
                        'Please provide a mobile number.' +
                        '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                        '<span aria-hidden="true">&times;</span></button></div>'
                    );
                }
            } else {
                // Remove invalid state when valid
                $('#mobile').removeClass('is-invalid');
            }

            // 3. Custom Validation: NI Number Pattern (more robust than basic HTML pattern sometimes)
            const niInput = $('#ni');
            const niValue = niInput.val().toUpperCase().replace(/\s+/g, ''); // Format before check
            const niPattern = /^[A-CEGHJ-PR-TW-Z]{1}[A-CEGHJ-NPR-TW-Z]{1}[0-9]{6}[A-D]{1}$/;
            if (niValue && !niPattern.test(niValue)) {
                isValid = false;
                errors.push('Invalid National Insurance Number format.');
                niInput.addClass('is-invalid'); // Add Bootstrap invalid class
                // Add specific feedback message if needed
                if (niInput.next('.invalid-feedback').length === 0) {
                    niInput.after('<div class="invalid-feedback">Please enter a valid NI number (e.g., AB123456C).</div>');
                }
            } else if (niValue) {
                niInput.removeClass('is-invalid');
                niInput.next('.invalid-feedback').remove();
            }

            // Prevent submission if any validation fails
            if (!isValid) {
                e.preventDefault();
                e.stopPropagation();

                // Scroll to the first error message or field (optional)
                const firstError = $('.alert-danger, .is-invalid').first();
                if (firstError.length) {
                    $('html, body').animate({
                        scrollTop: firstError.offset().top - 100 // Offset for fixed headers
                    }, 300);
                }
            }
            // If valid, the form will submit naturally
        });

        // --- Input Formatting ---

        // Format National Insurance number as user types (basic formatting)
        $('#ni').on('input', function() {
            let ni = $(this).val().toUpperCase().replace(/[^A-Z0-9]/g, ''); // Keep letters and numbers
            $(this).val(ni.substring(0, 9)); // Limit length based on pattern AA123456C
        });

        // Remove validation classes on input change
        $('#contactForm input, #contactForm select').on('input change', function() {
            $(this).removeClass('is-invalid');
            // Also remove general phone error if a phone number is entered
            if (($(this).is('#mobile') || $(this).is('#home_tel')) && ($('#mobile').val().trim() || $('#home_tel').val().trim())) {
                $('#phone-alert').remove();
                $('#mobile, #home_tel').removeClass('is-invalid');
            }
            // Remove NI specific error
            if ($(this).is('#ni')) {
                $(this).next('.invalid-feedback').remove();
            }
        });

    });
</script>

</body>

</html>