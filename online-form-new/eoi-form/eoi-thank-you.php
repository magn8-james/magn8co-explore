<?php
/*
 * EOI Form Thank You Page
 * This file is included after successful form submission
 */

// If accessed directly, redirect to the main page
if (!defined('BASEPATH')) {
    define('BASEPATH', true);
}

if (!isset($eoiForm) || !isset($leadSource)) {
    header('Location: ../index.php');
    exit;
}

// This page should only be accessible after successful form submission
if (!isset($success) || $success !== true) {
    header('Location: ../index.php');
    exit;
}

// Get form styling from JSON
$formStyling = json_decode($eoiForm->form_styling, true) ?: [];
$formTheme = isset($formStyling['theme']) ? $formStyling['theme'] : 'default';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - <?php echo htmlspecialchars($eoiForm->name); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&family=Georgia&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Base thank you page styles */
        .thank-you-container {
            padding: 60px 30px;
            border-radius: 10px;
            max-width: 800px;
            margin: 40px auto;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .thank-you-icon {
            font-size: 60px;
            margin-bottom: 25px;
        }

        .thank-you-title {
            font-size: 2.2rem;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .thank-you-message {
            font-size: 1.1rem;
            margin-bottom: 30px;
            line-height: 1.6;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .back-btn {
            padding: 12px 30px;
            font-size: 1rem;
            border-radius: 6px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-weight: 500;
        }

        .container {
            padding: 30px 15px;
        }

        /* Theme-specific styles */
        <?php if ($formTheme === 'default'): ?>.thank-you-container {
            background-color: #ffffff;
            border: 1px solid #e9ecef;
            color: #343a40;
        }

        .thank-you-icon {
            color: #28a745;
        }

        .back-btn {
            background-color: #007bff;
            color: white;
            border: none;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .back-btn:hover {
            background-color: #0069d9;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        <?php elseif ($formTheme === 'modern'): ?>body {
            font-family: 'Nunito', sans-serif;
        }

        .thank-you-container {
            background-color: #ffffff;
            border: none;
            color: #333333;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            padding: 70px 30px;
        }

        .thank-you-icon {
            color: #0070e0;
        }

        .thank-you-title {
            font-weight: 700;
            color: #333333;
        }

        .thank-you-message {
            color: #555555;
        }

        .back-btn {
            background: linear-gradient(135deg, #0070e0, #005bb5);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 14px 35px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
        }

        .back-btn:hover {
            box-shadow: 0 6px 15px rgba(0, 123, 255, 0.4);
            transform: translateY(-3px);
            color: white;
        }

        <?php elseif ($formTheme === 'classic'): ?>body {
            font-family: 'Georgia', serif;
        }

        .thank-you-container {
            background-color: #fffef9;
            border: 1px solid #e0d9c5;
            color: #3a3a3a;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }

        .thank-you-icon {
            color: #6c6756;
        }

        .thank-you-title {
            font-weight: normal;
            border-bottom: 2px solid #e0d9c5;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .thank-you-message {
            font-style: italic;
            color: #5a5646;
        }

        .back-btn {
            background-color: #6c6756;
            color: white;
            border: none;
            font-family: 'Georgia', serif;
            border-radius: 3px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .back-btn:hover {
            background-color: #5a5646;
            color: white;
        }

        <?php elseif ($formTheme === 'minimal'): ?>body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        .thank-you-container {
            background-color: #fff;
            border: none;
            box-shadow: none;
            color: #333;
            padding: 50px 30px;
        }

        .thank-you-icon {
            color: #333;
        }

        .thank-you-title {
            font-weight: 300;
            font-size: 2rem;
        }

        .thank-you-message {
            color: #555;
            font-weight: 300;
        }

        .back-btn {
            background-color: #333;
            border: none;
            color: white;
            border-radius: 0;
            padding: 12px 30px;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.9rem;
            font-weight: 400;
            box-shadow: none;
        }

        .back-btn:hover {
            background-color: #000;
            color: white;
        }

        <?php elseif ($formTheme === 'dark'): ?>body {
            background-color: #121416;
            color: #e4e6eb;
            font-family: 'Nunito', sans-serif;
        }

        .thank-you-container {
            background-color: #1e2024;
            color: #ffffff;
            border: 1px solid #32363a;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .thank-you-icon {
            color: #15aabf;
        }

        .thank-you-title {
            color: #ffffff;
        }

        .thank-you-message {
            color: #d1d5db;
        }

        .back-btn {
            background-color: #15aabf;
            border: none;
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .back-btn:hover {
            background-color: #1098ac;
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.4);
            transform: translateY(-2px);
        }

        <?php elseif ($formTheme === 'corporate'): ?>body {
            font-family: 'Segoe UI', 'Arial', sans-serif;
        }

        .thank-you-container {
            background-color: #ffffff;
            border: 1px solid #e6e6e6;
            color: #333333;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .thank-you-icon {
            color: #3182ce;
        }

        .thank-you-title {
            color: #2c3e50;
            border-bottom: 1px solid #e6e6e6;
            padding-bottom: 15px;
        }

        .thank-you-message {
            color: #4a5568;
        }

        .back-btn {
            background-color: #3182ce;
            border: none;
            color: white;
            font-weight: 600;
            box-shadow: 0 3px 6px rgba(49, 130, 206, 0.15);
        }

        .back-btn:hover {
            background-color: #2b6cb0;
            color: white;
            box-shadow: 0 4px 8px rgba(49, 130, 206, 0.2);
            transform: translateY(-2px);
        }

        <?php elseif ($formTheme === 'vibrant'): ?>body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e7eb 100%);
        }

        .thank-you-container {
            background: linear-gradient(145deg, #f0f4fd 0%, #e8f0fc 100%);
            border: none;
            color: #333333;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 82, 174, 0.08);
        }

        .thank-you-icon {
            color: #4776E6;
            background: linear-gradient(90deg, #4776E6, #8E54E9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 80px;
        }

        .thank-you-title {
            color: #1a56db;
            position: relative;
        }

        .thank-you-title::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #4776E6, #8E54E9);
            border-radius: 2px;
        }

        .thank-you-message {
            color: #4b5563;
            margin-top: 30px;
        }

        .back-btn {
            background: linear-gradient(135deg, #4776E6, #8E54E9);
            border: none;
            color: white;
            border-radius: 10px;
            padding: 14px 35px;
            font-weight: 600;
            box-shadow: 0 8px 15px rgba(71, 118, 230, 0.3);
        }

        .back-btn:hover {
            box-shadow: 0 10px 20px rgba(71, 118, 230, 0.4);
            transform: translateY(-3px);
            color: white;
        }

        <?php endif; ?>
    </style>
</head>

<body>
    <div class="container">
        <div class="thank-you-container">
            <div class="thank-you-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1 class="thank-you-title">Thank You!</h1>
            <p class="thank-you-message">
                Your expression of interest has been successfully submitted. We appreciate your time and will review your information shortly.
                <?php if (!empty($leadSource->campaignID)): ?>
                    <br><br>Our team will be in touch with you soon regarding the next steps.
                <?php endif; ?>
            </p>
            <a href="<?php echo isset($_SERVER['HTTP_REFERER']) ? htmlspecialchars($_SERVER['HTTP_REFERER']) : '../index.php'; ?>" class="back-btn">Return to Form</a>
        </div>
    </div>
</body>

</html>