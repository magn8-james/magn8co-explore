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
$lead = $scdb->get_row("SELECT * FROM leads WHERE ID = '$leadID'");

// Verify we have a secureLink for security
if (!$lead || empty($lead->secureLink)) {
    // Something's wrong, redirect back to contact form
    header('Location: online-contact-details.php');
    ob_end_flush();
    exit();
}

include 'theme-header.php';

// Get company name from settings or use placeholder
$companyName = isset($company) ? $company : "Magn8 Training";

// Get user's first name
$firstName = $lead->firstName ?? 'there';

ob_end_flush();
?>

<div class="main-row">
    <div class="col-lg-5 info-section">
        <div class="info-content">
            <h2>Application Complete</h2>
            <p>Thank you for completing your application. We're excited to have you join our learning community.</p>

            <div class="info-bullets">
                <div class="info-bullet">
                    <i class="fas fa-check-circle"></i> <span>Your application has been submitted successfully</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-clock"></i> <span>Our team will review your information</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-envelope"></i> <span>You'll receive confirmation by email</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-phone-alt"></i> <span>We may contact you for additional information</span>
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
                    <div class="step"><span>Declaration</span></div>
                    <div class="step active"><span>Complete</span></div>
                </div>
            </div>

            <div class="mobile-steps d-lg-none">
                <div class="mobile-step">
                    <div class="mobile-step-number">8</div>
                    <div>Declaration</div>
                </div>
                <div class="mobile-step active">
                    <div class="mobile-step-number">9</div>
                    <div>Complete</div>
                </div>
            </div>

            <div class="progress-container">
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>

            <div class="thank-you-container text-center">
                <div class="success-icon mb-4">
                    <i class="fas fa-check-circle"></i>
                </div>

                <h2 class="thank-you-title">Thank You, <?php echo htmlspecialchars($firstName); ?>!</h2>

                <p class="lead mb-4">Your application has been submitted successfully.</p>

                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="section-title text-left">What happens next?</h5>
                        <ul class="next-steps text-left">
                            <li>Our team will review your application</li>
                            <li>You'll receive a confirmation email shortly</li>
                            <li>A member of our team may contact you to discuss your application</li>
                            <li>We'll provide information about your course start date and any preparations needed</li>
                        </ul>
                    </div>
                </div>



                <div class="contact-info mb-4">
                    <p>If you have any questions, please contact us:</p>
                    <p><i class="fas fa-envelope mr-2"></i>&lt;Insert Contact Email&gt;</p>
                    <p><i class="fas fa-phone-alt mr-2"></i>&lt;Insert Contact Phone&gt;</p>
                </div>

                <div class="buttons mt-5">
                    <button type="button" class="btn btn-primary btn-lg" id="closeWindowBtn">
                        Close Window <i class="fas fa-times-circle ml-2"></i>
                    </button>
                </div>
            </div>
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

    /* Thank you page specific styles */
    .thank-you-container {
        padding: 2rem 1rem;
    }

    .success-icon {
        font-size: 5rem;
        color: #28a745;
        margin-bottom: 1.5rem;
        animation: pulse 2s ease-in-out;
    }

    @keyframes pulse {
        0% {
            transform: scale(0.95);
            opacity: 0.5;
        }

        50% {
            transform: scale(1.05);
            opacity: 1;
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .thank-you-title {
        color: var(--primaryColour);
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
    }

    .card {
        border-radius: var(--border-radius);
        border: 1px solid #e9ecef;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        margin-bottom: 1.5rem;
        text-align: left;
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

    .next-steps {
        list-style-type: none;
        padding-left: 0;
        margin-bottom: 0;
    }

    .next-steps li {
        position: relative;
        padding-left: 1.75rem;
        margin-bottom: 0.75rem;
        color: #555;
    }

    .next-steps li:before {
        content: '\f00c';
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        position: absolute;
        left: 0;
        top: 2px;
        color: var(--accentColour);
    }


    .contact-info {
        color: #6c757d;
    }

    .contact-info p {
        margin-bottom: 0.5rem;
    }

    .contact-info i {
        color: var(--accentColour);
    }

    .btn-primary {
        background-color: var(--accentColour);
        border-color: var(--accentColour);
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #1f9cb8;
        border-color: #1f9cb8;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    /* Print styles */
    @media print {

        .btn,
        .mobile-steps,
        .progress-container {
            display: none !important;
        }

        .card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }

        .thank-you-container {
            padding: 0 !important;
        }

        .reference-number {
            border: 1px dashed #999 !important;
        }
    }

    /* Responsive adjustments */
    @media (max-width: 767.98px) {
        .thank-you-title {
            font-size: 2rem;
        }

        .success-icon {
            font-size: 4rem;
        }

        .next-steps li {
            font-size: 0.95rem;
        }

        .card-body {
            padding: 1.25rem;
        }
    }
</style>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
    $(document).ready(function() {

        // Close window button functionality
        $('#closeWindowBtn').on('click', function() {
            window.close();

            // Fallback message if window.close() doesn't work due to browser security
            setTimeout(function() {
                alert("If the window doesn't close automatically, you can safely close this tab or window now.");
            }, 300);
        });




        // Confetti animation (optional)
        function createConfetti() {
            const confettiCount = 100;
            const container = document.querySelector('.thank-you-container');

            for (let i = 0; i < confettiCount; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';

                // Random position, color, and animation delay
                const size = Math.random() * 10 + 5;
                const left = Math.random() * 100;
                const colors = ['#ff9999', '#99ff99', '#9999ff', '#ffff99', '#ff99ff', '#99ffff'];
                const color = colors[Math.floor(Math.random() * colors.length)];
                const delay = Math.random() * 3;

                confetti.style.cssText = `
                position: absolute;
                top: -20px;
                left: ${left}%;
                width: ${size}px;
                height: ${size}px;
                background-color: ${color};
                opacity: 0;
                border-radius: 50%;
                animation: fall 3s ease-in forwards;
                animation-delay: ${delay}s;
            `;

                container.appendChild(confetti);

                // Remove confetti after animation
                setTimeout(() => {
                    confetti.remove();
                }, (delay + 3) * 1000);
            }
        }

        // Add animation keyframes to the document
        const style = document.createElement('style');
        style.textContent = `
        @keyframes fall {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(500px) rotate(360deg); opacity: 0; }
        }
    `;
        document.head.appendChild(style);

        // Run confetti animation once on page load
        // Uncomment the line below if you want to enable the confetti animation
        createConfetti();

        // Add print functionality
        $('#printButton').on('click', function() {
            window.print();
        });
    });
</script>