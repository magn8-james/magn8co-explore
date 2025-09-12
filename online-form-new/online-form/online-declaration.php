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

// Load existing declaration data if available
$declaration = $scdb->get_row("SELECT * FROM onboarding_declaration WHERE leadID = '$leadID'", ARRAY_A);

// Get company name from settings or use placeholder
$companyName = isset($company) ? $company : "Magn8 Training";

// Initialize error variable
$error = null;

// Form submission handling
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate required fields
    $errors = [];

    // Process contact preferences
    $contact_by = isset($_POST['contact_by']) ? $_POST['contact_by'] : [];
    $contactByPost = (int)in_array('post', $contact_by);
    $contactByPhone = (int)in_array('phone', $contact_by);
    $contactByText = (int)in_array('text', $contact_by);
    $contactByEmail = (int)in_array('email', $contact_by);

    // Process consent options
    $consentVideo = (int)isset($_POST['consentVideo']);
    $consentWebcam = (int)isset($_POST['consentWebcam']);
    $privacyAgreement = (int)isset($_POST['privacyAgreement']);
    $sharePLR = isset($_POST['sharePLR']) ? filter_input(INPUT_POST, 'sharePLR', FILTER_SANITIZE_SPECIAL_CHARS) : "";

    // Check required fields
    if (empty($sharePLR)) {
        $errors[] = "Please select your preference for sharing your Personal Learning Record.";
    }

    if (!isset($_POST['consentWebcam']) || $_POST['consentWebcam'] != 1) {
        $errors[] = "You must consent to webcam recording for classes.";
    }

    if (!isset($_POST['privacyAgreement']) || $_POST['privacyAgreement'] != 1) {
        $errors[] = "You must agree to the Privacy Policy to continue.";
    }

    // Process if no errors
    if (empty($errors)) {
        // Update onlineAppStep if necessary
        $currentStep = $scdb->get_var("SELECT onlineAppStep FROM leads WHERE ID = '$leadID'");
        if ($currentStep < 8) {
            $stepData = ['onlineAppStep' => '8'];
            simpleUpdate("leads", $stepData, ['ID' => $leadID]);
        }

        // Update or insert declaration data
        $declarationData = [
            'post' => $contactByPost,
            'phone' => $contactByPhone,
            'email' => $contactByEmail,
            'text' => $contactByText,
            'consentVideo' => $consentVideo,
            'consentWebcam' => $consentWebcam,
            'sharePLR' => $sharePLR,
            'privacyAgreement' => $privacyAgreement
        ];

        if ($declaration) {
            simpleUpdate('onboarding_declaration', $declarationData, ['leadID' => $leadID]);
        } else {
            $declarationData['leadID'] = $leadID;
            simpleInsert('onboarding_declaration', $declarationData);
        }

        // Record completion in history
        $historyData = [
            'leadID' => $leadID,
            'action' => "Onboarding Completed",
            'dateCreated' => time()
        ];
        simpleInsert('learner_history', $historyData);

        // Redirect to thank you page
        header('Location: online-thank-you.php');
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
            <h2>Learner Declaration</h2>
            <p>This is the final step in your application process. Please review and confirm your consent for how your information will be used.</p>

            <div class="info-bullets">
                <div class="info-bullet">
                    <i class="fas fa-envelope"></i> <span>Choose how you'd like to receive communications</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-user-shield"></i> <span>Understand how your data will be protected</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-video"></i> <span>Confirm consent for audio/video recording</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-file-signature"></i> <span>Complete your application process</span>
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
                    <div class="step"><span>Health</span></div>
                    <div class="step active"><span>Declaration</span></div>
                    <div class="step"><span>Complete</span></div>
                </div>
            </div>

            <div class="mobile-steps d-lg-none">
                <div class="mobile-step">
                    <div class="mobile-step-number">7</div>
                    <div>Health</div>
                </div>
                <div class="mobile-step active">
                    <div class="mobile-step-number">8</div>
                    <div>Declaration</div>
                </div>
                <div class="mobile-step">
                    <div class="mobile-step-number">9</div>
                    <div>Next: Complete</div>
                </div>
            </div>

            <div class="progress-container">
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: 88%" aria-valuenow="88" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>

            <h2 class="form-title">Learner Declaration</h2>

            <?php if ($error) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Please correct the following errors:</strong><br>
                    <?php echo $error; ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <form id="declarationForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="section-title">Marketing Policy</h5>
                        <p>From time to time, we would like to contact you with course information, news and offers which we think you might find useful. Please tick any of the following boxes if you want to be contacted:</p>

                        <div class="contact-options row mt-3">
                            <div class="col-md-6 col-lg-3 mb-2">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="contact_post" name="contact_by[]" value="post" <?php echo ($declaration && $declaration['post'] == '1') ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="contact_post">By post</label>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-3 mb-2">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="contact_phone" name="contact_by[]" value="phone" <?php echo ($declaration && $declaration['phone'] == '1') ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="contact_phone">By phone</label>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-3 mb-2">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="contact_email" name="contact_by[]" value="email" <?php echo ($declaration && $declaration['email'] == '1') ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="contact_email">By e-mail</label>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-3 mb-2">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="contact_text" name="contact_by[]" value="text" <?php echo ($declaration && $declaration['text'] == '1') ? 'checked' : ''; ?>>
                                    <label class="custom-control-label" for="contact_text">By SMS/text</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="section-title">Data Protection Act</h5>
                        <p><?php echo $companyName; ?> will need to share your details, like your CV, with potential employers, qualification bodies and other associations that deliver training on our behalf. As a provider we have a duty to ensure that your health & safety requirements are addressed. In order for this to happen it may be necessary for some or all of the content of this document to be passed to authorised agencies. We will not pass your personal information or disclosures onto external agencies, without your permission, unless we believe you or someone else is at risk.</p>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="section-title">Audio/Video Consent</h5>
                        <p><?php echo $companyName; ?> is registered under the Data Protection Act. <?php echo $companyName; ?> processes and retains data in accordance with its registration and the current legislation. We need your consent to appear in audio/video recorded assessments, support visits and Progress Reviews carried out by <?php echo $companyName; ?> for the purposes of assessment and training. Occasionally we may take photos of learners for promotional reasons, company communications or our website. We may also make videos or take photos to help train learners. At no point do we want learner safety or privacy to be compromised so we will not take or use photographs or video of learners if we do not have prior consent.</p>

                        <div class="custom-control custom-checkbox mt-3">
                            <input type="checkbox" class="custom-control-input" id="consentVideo" name="consentVideo" value="1" <?php echo ($declaration && $declaration['consentVideo'] == '1') ? 'checked' : ''; ?>>
                            <label class="custom-control-label" for="consentVideo">I agree to photos/videos being taken of me for company use</label>
                        </div>

                        <div class="custom-control custom-checkbox mt-2 required-consent">
                            <input type="checkbox" class="custom-control-input" id="consentWebcam" name="consentWebcam" value="1" <?php echo ($declaration && $declaration['consentWebcam'] == '1') ? 'checked' : ''; ?> required>
                            <label class="custom-control-label" for="consentWebcam">I agree to be on webcam for the duration of my class and for it to be recorded for the purposes of safeguarding, quality, training and review <span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="section-title">Personal Learner Record</h5>
                        <p>The information you supply will be used by the Greater London Authority, an executive agency of the Department for Education (DfE), to issue you with a Unique Learner Number (ULN), and to create your Personal Learning Record. For more information about how your information is processed and shared refer to the Extended Privacy Notice available <a href="#" target="_blank">&lt;link here for Extended Privacy Notice&gt;</a>.</p>

                        <div class="custom-control custom-radio mt-3 required-consent">
                            <input type="radio" class="custom-control-input" id="sharePLR_yes" name="sharePLR" value="1" <?php echo ($declaration && $declaration['sharePLR'] == '1') ? 'checked' : ''; ?> required>
                            <label class="custom-control-label" for="sharePLR_yes">I wish for my PLR to be shared <span class="text-danger">*</span></label>
                        </div>

                        <div class="custom-control custom-radio mt-2 required-consent">
                            <input type="radio" class="custom-control-input" id="sharePLR_no" name="sharePLR" value="0" <?php echo ($declaration && $declaration['sharePLR'] == '0') ? 'checked' : ''; ?> required>
                            <label class="custom-control-label" for="sharePLR_no">I wish for my PLR not to be shared <span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="section-title">Privacy Policy</h5>
                        <p>At <?php echo $companyName; ?>, we take your privacy seriously. Our privacy policy explains how we collect, use, and protect your personal information. Please read our privacy policy carefully to understand our practices regarding your personal data and how we will treat it.</p>

                        <div class="custom-control custom-checkbox mt-3 required-consent">
                            <input type="checkbox" class="custom-control-input" id="privacyAgreement" name="privacyAgreement" value="1" <?php echo ($declaration && $declaration['privacyAgreement'] == '1') ? 'checked' : ''; ?> required>
                            <label class="custom-control-label" for="privacyAgreement">I have read and agree to the <a href="#" target="_blank">&lt;link here for Privacy Policy&gt;</a> <span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>

                <div class="form-notice mt-4">
                    <p><i class="fas fa-info-circle"></i> Required fields are marked with an asterisk (<span class="text-danger">*</span>).</p>
                    <p><i class="fas fa-exclamation-triangle"></i> Please ensure you have read and understood all sections before submitting.</p>
                </div>

                <div class="button-container mt-4">
                    <a href="online-health.php" class="btn btn-secondary mr-3">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg">
                        Complete Application <i class="fas fa-check ml-2"></i>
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

    /* Declaration form specific styles */
    .card {
        border-radius: var(--border-radius);
        border: 1px solid #e9ecef;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        margin-bottom: 1.5rem;
    }

    .card:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .section-title {
        color: var(--primaryColour);
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .card-body {
        padding: 1.5rem;
    }

    .card-body p {
        font-size: 0.95rem;
        line-height: 1.6;
        color: #555;
    }

    .custom-control {
        margin-bottom: 0.5rem;
    }

    .custom-control-input:checked~.custom-control-label::before {
        border-color: var(--accentColour);
        background-color: var(--accentColour);
    }

    .required-consent .custom-control-label::after {
        content: "";
    }

    .custom-control-label {
        padding-top: 2px;
        font-weight: normal;
    }

    /* Improve button styling */
    .btn-primary {
        background-color: var(--accentColour);
        border-color: var(--accentColour);
    }

    .btn-primary:hover {
        background-color: #1f9cb8;
        border-color: #1f9cb8;
    }

    /* Responsive adjustments */
    @media (max-width: 767.98px) {
        .card-body {
            padding: 1.25rem;
        }

        .section-title {
            font-size: 1.1rem;
        }

        .contact-options {
            margin-top: 0.5rem;
        }

        .contact-options .col-md-6 {
            margin-bottom: 0.5rem;
        }
    }
</style>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
    $(document).ready(function() {
        // Form validation
        $('#declarationForm').on('submit', function(e) {
            let isValid = true;

            // Reset validation
            $('.is-invalid').removeClass('is-invalid');

            // Validate webcam consent
            if (!$('#consentWebcam').is(':checked')) {
                $('#consentWebcam').closest('.custom-control').addClass('is-invalid');
                isValid = false;
            }

            // Validate PLR sharing choice
            if (!$('input[name="sharePLR"]:checked').val()) {
                $('input[name="sharePLR"]').first().closest('.custom-control').addClass('is-invalid');
                isValid = false;
            }

            // Validate privacy policy agreement
            if (!$('#privacyAgreement').is(':checked')) {
                $('#privacyAgreement').closest('.custom-control').addClass('is-invalid');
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
                        '<span aria-hidden="true">&times;</span></button></div>').insertBefore('#declarationForm');
                }

                // Scroll to first error
                $('html, body').animate({
                    scrollTop: $('.is-invalid').first().offset().top - 100
                }, 300);
            }
        });

        // Highlight required consents
        $('.required-consent').each(function() {
            let label = $(this).find('.custom-control-label');
            if (!label.find('.text-danger').length) {
                label.append(' <span class="text-danger">*</span>');
            }
        });
    });
</script>