<?php
// Basic security check
session_start();
include '../load_api.php';

// Get secure link from URL (optional for this page)
$secureLink = isset($_GET['id']) ? $_GET['id'] : '';

$shortTitle = img_prefix();
$companyName = company_name();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Application Submitted - <?php echo $companyName; ?></title>
    <meta name="description" content="Your apprenticeship application has been submitted successfully">
    <link rel="icon" type="image/png" href="../assets/images/launch-favicon.png">
</head>

<body class="thank-you-body">
    <script>
        function setCSSVariables() {
            var r = document.querySelector(':root');
            r.style.setProperty('--primaryColour', '<?php echo header_colour(); ?>');
            r.style.setProperty('--secondaryColour', '<?php echo secondary_colour(); ?>');
            r.style.setProperty('--topbarColour', '<?php echo topbar_colour(); ?>');
            r.style.setProperty('--textColour', '<?php echo text_colour(); ?>');
            r.style.setProperty('--sectionColour', '<?php echo section_colour(); ?>');
        }
        setCSSVariables();
    </script>

    <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            height: 100%;
            background: #f8fafc;
        }

        body,
        body.thank-you-body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f8fafc;
            color: #2d3748;
            min-height: 100vh;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }

        /* Header */
        .thank-you-header {
            background: linear-gradient(135deg, var(--primaryColour), var(--secondaryColour));
            color: white;
            padding: 3rem 0;
            position: relative;
            overflow: hidden;
        }

        .thank-you-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="white" opacity="0.1"><polygon points="0,100 1000,0 1000,100"/></svg>') no-repeat center bottom;
            background-size: cover;
        }

        .header-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 2rem;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: #10b981;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
        }

        .success-icon i {
            font-size: 2.5rem;
            color: white;
        }

        .header-content h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            letter-spacing: -0.025em;
        }

        .header-content p {
            font-size: 1.2rem;
            opacity: 0.95;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Main Content */
        .thank-you-container {
            max-width: 800px;
            margin: 2rem auto 4rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: relative;
            z-index: 2;
        }

        .content-section {
            padding: 3rem;
        }

        .section-header {
            margin-bottom: 2rem;
            text-align: center;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 600;
            color: #1a202c;
            margin-bottom: 1rem;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: #6b7280;
            line-height: 1.6;
        }

        /* Portal Features List */
        .portal-features {
            background: #f8fafc;
            border-radius: 16px;
            padding: 2rem;
            margin: 2rem 0;
        }

        .portal-features h3 {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--primaryColour);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .features-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .features-list li {
            display: flex;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 1rem;
            color: #374151;
        }

        .features-list li:last-child {
            border-bottom: none;
        }

        .features-list li i {
            color: var(--primaryColour);
            margin-right: 1rem;
            font-size: 1.2rem;
            width: 20px;
            text-align: center;
        }

        /* Next Steps */
        .next-steps {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(139, 92, 246, 0.05));
            border: 2px solid var(--primaryColour);
            border-radius: 16px;
            padding: 2rem;
            margin: 2rem 0;
            text-align: center;
        }

        .next-steps h3 {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--primaryColour);
            margin-bottom: 1rem;
        }

        .next-steps p {
            font-size: 1rem;
            color: #374151;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .close-window {
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 2rem;
            text-align: center;
        }

        .close-window p {
            font-size: 0.95rem;
            color: #6b7280;
            margin: 0;
            font-style: italic;
        }

        /* Mobile responsive */
        @media (max-width: 767px) {
            .thank-you-header {
                padding: 2rem 0;
            }

            .header-content {
                padding: 0 1rem;
            }

            .header-content h1 {
                font-size: 1.8rem;
                margin-bottom: 0.5rem;
            }

            .header-content p {
                font-size: 1rem;
            }

            .success-icon {
                width: 60px;
                height: 60px;
                margin-bottom: 1rem;
            }

            .success-icon i {
                font-size: 2rem;
            }

            .thank-you-container {
                margin: 1rem auto 2rem;
                border-radius: 15px;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            }

            .content-section {
                padding: 1.5rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .section-subtitle {
                font-size: 1rem;
            }

            .portal-features,
            .next-steps {
                padding: 1.5rem;
                margin: 1.5rem 0;
            }

            .features-list li {
                padding: 0.5rem 0;
                font-size: 0.95rem;
            }

            .features-list li i {
                margin-right: 0.75rem;
                font-size: 1.1rem;
            }
        }

        /* Print styles */
        @media print {

            .thank-you-header,
            .close-window {
                display: none !important;
            }

            .thank-you-container {
                box-shadow: none;
                margin: 0;
            }
        }
    </style>

    <!-- Header -->
    <div class="thank-you-header">
        <div class="header-content">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            <h1>Thank You!</h1>
            <p>Your apprenticeship application has been submitted successfully</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="thank-you-container">
        <div class="content-section">
            <div class="section-header">
                <h2 class="section-title">Application Received</h2>
                <p class="section-subtitle">
                    A member of the Launch Training Solutions team will review your application and be in touch shortly to discuss the next steps in your apprenticeship journey.
                </p>
            </div>

            <div class="portal-features">
                <h3>Once your learner portal is set up, you'll have access to:</h3>
                <ul class="features-list">
                    <li>
                        <i class="fas fa-chart-line"></i>
                        Track your progress throughout your apprenticeship
                    </li>
                    <li>
                        <i class="fas fa-upload"></i>
                        Submit coursework and assignments
                    </li>
                    <li>
                        <i class="fas fa-comments"></i>
                        Communicate directly with your tutors and assessors
                    </li>
                    <li>
                        <i class="fas fa-file-alt"></i>
                        Upload documents and evidence
                    </li>
                    <li>
                        <i class="fas fa-pen-fancy"></i>
                        Complete and sign progress reviews
                    </li>
                    <li>
                        <i class="fas fa-calendar-alt"></i>
                        View upcoming sessions and deadlines
                    </li>
                    <li>
                        <i class="fas fa-certificate"></i>
                        Access learning resources and materials
                    </li>
                    <li>
                        <i class="fas fa-graduation-cap"></i>
                        Monitor your qualification milestones
                    </li>
                </ul>
            </div>

            <div class="next-steps">
                <h3>What happens next?</h3>
                <p>
                    Our team will process your application and contact you within the next few working days to confirm your details and arrange any necessary interviews or assessments. We'll keep you informed every step of the way.
                </p>
                <p>
                    <strong>Keep an eye on your email</strong> (including your spam folder) for important updates about your application.
                </p>
            </div>

            <div class="close-window">
                <p>You are now free to close this window.</p>
            </div>
        </div>
    </div>

    <!-- Include required libraries -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</body>

</html>