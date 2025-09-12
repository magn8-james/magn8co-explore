<?php
session_start();
ob_start(); // Start output buffering to prevent header issues

// Uncomment for debugging 
// error_reporting(E_ALL);  
// ini_set("display_errors", 1);

include '../../load_api.php';
include 'theme-header.php';

// Get error message from URL parameter 
$errorMessage = "There was an error processing your request. Please try again or contact support.";
if (isset($_GET['message'])) {
    $errorMessage = htmlspecialchars($_GET['message']);
}
?>

<div class="main-row">
    <div class="col-lg-5 info-section">
        <div class="info-content">
            <h2>Something Went Wrong</h2>
            <p>We apologize for the inconvenience. Our team has been notified of this issue.</p>

            <div class="info-bullets">
                <div class="info-bullet">
                    <i class="fas fa-undo"></i> <span>Try refreshing the page</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-link"></i> <span>Check if you followed a valid link</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-user-tie"></i> <span>Contact our support team for assistance</span>
                </div>
                <div class="info-bullet">
                    <i class="fas fa-home"></i> <span>Return to the homepage</span>
                </div>
            </div>

            <div class="info-contact">
                <p class="font-weight-bold mb-2">Need Help?</p>
                <p><i class="fas fa-envelope"></i>&lt;Insert Contact Email&gt;</p>
                <p><i class="fas fa-phone-alt"></i>&lt;Insert Contact Phone&gt;</p>
            </div>
        </div>
    </div>

    <div class="col-lg-7 form-section">

        <div class="form-container">
            <div class="error-container text-center">
                <div class="error-icon mb-4">
                    <i class="fas fa-exclamation-circle" style="font-size: 80px; color: #E74C3C;"></i>
                </div>

                <h2 class="form-error-title">Error Occurred</h2>

                <div class="error-message my-4">
                    <?php echo $errorMessage; ?>
                </div>

                <div class="error-details mt-4 mb-5">
                    <h5>Possible reasons for this error:</h5>
                    <ul class="text-left my-3">
                        <li>The source link or ID you followed might be invalid</li>
                        <li>Your session may have expired</li>
                        <li>Required information might be missing</li>
                        <li>There might be a temporary system issue</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Updated styles for the error page */
    .main-row {
        display: flex;
        min-height: 100vh;
    }

    .info-section {
        background: linear-gradient(135deg, #26c6da, #0097a7);
        color: white;
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .form-error-tile {
        color: red !important;
        font-weight: 700;
        /* Bolder title */
        margin-bottom: 2rem;
        /* More space below title */
        font-size: 1.75rem;
        /* Slightly larger title */
        text-align: center;
    }

    .form-section {
        background-color: #ffffff;
        padding: 2rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .logo-container {
        margin-bottom: 2rem;
        max-width: 150px;
    }

    .form-container {
        width: 100%;
        max-width: 500px;
        padding: 2rem;
    }

    .info-bullets {
        margin: 2rem 0;
    }

    .info-bullet {
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
    }

    .info-bullet i {
        margin-right: 10px;
        width: 20px;
    }

    .error-icon i {
        color: #E74C3C;
    }

    /* New error message style - replacing the alert */
    .error-message {
        padding: 15px 20px;
        border-radius: 8px;
        background-color: #fbeae9;
        border-left: 4px solid #E74C3C;
        color: #333;
        text-align: left;
        font-size: 16px;
        line-height: 1.5;
    }

    .error-details {
        background-color: #f8f9fa;
        padding: 1.5rem;
        border-radius: 8px;
    }

    .error-details h5 {
        color: #333;
        margin-bottom: 1rem;
    }

    .error-details ul {
        padding-left: 1.5rem;
    }

    .error-details li {
        margin-bottom: 0.5rem;
        color: #555;
    }

    @media (max-width: 992px) {
        .main-row {
            flex-direction: column;
        }

        .info-section {
            padding: 2rem;
        }
    }
</style>

<?php
//flush the output buffer and turn off buffering 
ob_end_flush();
?>