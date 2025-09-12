<?php

/**
 * Theme Header - Includes branding colors and styling for the onboarding process
 * Include this file at the top of all onboarding pages
 */

// Default colors in case the functions aren't available
// --- Helper functions to provide default color values ---
function default_header_colour()
{
    return "#1b0b41";
}
function default_secondary_colour()
{
    return "#4a3d7c";
}
function default_topbar_colour()
{
    return "#ffffff";
}
function default_text_colour()
{
    return "#333333";
}
function default_section_colour()
{
    return "#f5f7fa";
} // Light grey background

// --- Determine color values ---
// Use the site's color functions if available, otherwise use defaults
$header_color = function_exists('header_colour') ? header_colour() : default_header_colour();
$secondary_color = function_exists('secondary_colour') ? secondary_colour() : default_secondary_colour();
$topbar_color = function_exists('topbar_colour') ? topbar_colour() : default_topbar_colour();
$text_color = function_exists('text_colour') ? text_colour() : default_text_colour();
$section_color = function_exists('section_colour') ? section_colour() : default_section_colour();

// Set a cyan accent color for form elements and highlights
$accent_color = "#26b4d7"; // Cyan accent

// --- Start HTML Document ---
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Learner Onboarding - Contact Details</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        function setCSSVariables() {
            var r = document.querySelector(':root');
            r.style.setProperty('--primaryColour', '<?php echo $header_color; ?>');
            r.style.setProperty('--secondaryColour', '<?php echo $secondary_color; ?>');
            r.style.setProperty('--topbarColour', '<?php echo $topbar_color; ?>');
            r.style.setProperty('--textColour', '<?php echo $text_color; ?>');
            r.style.setProperty('--sectionColour', '<?php echo $section_color; ?>');
            r.style.setProperty('--accentColour', '<?php echo $accent_color; ?>');
        }

        document.addEventListener('DOMContentLoaded', function() {
            setCSSVariables();
        });
    </script>

    <style>
        /* --- CSS Variables for Theming --- */
        :root {
            --primaryColour: <?php echo $header_color; ?>;
            /* Dark Purple */
            --secondaryColour: <?php echo $secondary_color; ?>;
            /* Medium Purple */
            --topbarColour: <?php echo $topbar_color; ?>;
            /* White */
            --textColour: <?php echo $text_color; ?>;
            /* Dark Grey/Black */
            --sectionColour: <?php echo $section_color; ?>;
            /* Light Grey Background */
            --accentColour: <?php echo $accent_color; ?>;
            /* Cyan Accent */
            --white: #ffffff;
            --black: #333333;
            --light-gray: #f8f9fa;
            /* Bootstrap light gray */
            --medium-gray: #e9ecef;
            /* Bootstrap medium gray */
            --dark-gray: #6c757d;
            /* Bootstrap dark gray */
            --success: #28a745;
            /* Bootstrap success green */
            --danger: #dc3545;
            /* Bootstrap danger red */
            --border-radius: 8px;
            /* Standard border radius */
            --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            /* Subtle box shadow */
            --input-border-color: #ced4da;
            /* Standard input border */
            --input-focus-border-color: var(--accentColour);
            --input-focus-shadow: 0 0 0 3px rgba(38, 180, 215, 0.25);
            /* Cyan focus glow */
        }

        /* --- Base Body Styles --- */
        body {
            font-family: 'Inter', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            /* Nicer font stack */
            line-height: 1.6;
            color: var(--textColour);
            background-color: var(--sectionColour);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            /* Smoother fonts */
            -moz-osx-font-smoothing: grayscale;
        }

        /* --- Layout Structure --- */
        .container-fluid {
            padding: 0;
            min-height: 100vh;
            display: flex;
            /* Use flexbox for layout */
            flex-direction: column;
            /* Stack children vertically */
        }

        .main-row {
            flex-grow: 1;
            /* Allow row to fill available space */
            display: flex;
            flex-wrap: wrap;
            /* Allow columns to wrap on smaller screens */
        }

        /* --- Form Section (Left Side) --- */
        .form-section {
            background-color: var(--white);
            padding: 2rem 1.5rem;
            /* Default padding */
            display: flex;
            flex-direction: column;
            color: var(--textColour);
            box-shadow: var(--box-shadow);
            /* Add shadow for depth */
            z-index: 10;
            /* Ensure form is above info section potentially */
            width: 100%;
            /* Full width on small screens */
        }

        .form-container {
            width: 100%;
            max-width: 700px;
            /* Slightly narrower for better readability */
            margin: auto;
            /* Center the form container */
            padding: 1rem 0;
            /* Padding top/bottom */
        }

        .logo-container {
            margin-bottom: 2rem;
            text-align: center;
        }

        .logo-container img {
            max-width: 160px;
            /* Slightly smaller logo */
        }

        .form-title {
            color: var(--primaryColour);
            font-weight: 700;
            /* Bolder title */
            margin-bottom: 2rem;
            /* More space below title */
            font-size: 1.75rem;
            /* Slightly larger title */
            text-align: center;
        }

        /* --- Information Section (Right Side) --- */
        .info-section {
            background: linear-gradient(135deg, var(--primaryColour), var(--secondaryColour));
            /* Gradient background */
            color: var(--white);
            padding: 3rem 2rem;
            /* More padding */
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            width: 100%;
            /* Full width on small screens */
            min-height: 300px;
            /* Minimum height on mobile */
        }

        .info-section::before {
            /* Subtle pattern overlay */
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><path d="M11 10 L10 11 L90 91 L91 90 Z M10 89 L11 90 L91 10 L90 9 Z" fill="rgba(255,255,255,0.05)"/></svg>');
            opacity: 0.5;
            z-index: 1;
        }

        .info-content {
            max-width: 550px;
            padding: 1.5rem;
            position: relative;
            z-index: 2;
            text-align: center;
            /* Center text content */
        }

        .info-content h2 {
            font-size: 2rem;
            /* Adjust size */
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .info-content p {
            font-size: 1.05rem;
            /* Adjust size */
            margin-bottom: 1.5rem;
            opacity: 0.95;
            /* Slightly less transparent */
        }

        .info-bullets {
            margin-top: 2rem;
            text-align: left;
            /* Align bullets left */
            display: inline-block;
            /* Center the block */
        }

        .info-bullet {
            display: flex;
            align-items: center;
            margin-bottom: 0.8rem;
            /* Slightly less space */
        }

        .info-bullet i {
            color: var(--white);
            font-size: 1rem;
            /* Smaller icon */
            margin-right: 0.8rem;
            background-color: rgba(255, 255, 255, 0.15);
            /* More subtle background */
            width: 28px;
            /* Smaller circle */
            height: 28px;
            border-radius: 50%;
            display: inline-flex;
            /* Use inline-flex */
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            /* Prevent shrinking */
        }

        .info-bullet span {
            font-size: 1rem;
            /* Adjust size */
        }

        .info-contact {
            margin-top: 2.5rem;
        }

        .info-contact p {
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }

        .info-contact i {
            margin-right: 0.5rem;
            width: 1.2em;
            /* Align icons better */
            text-align: center;
        }


        /* --- Progress Bar --- */
        .progress-container {
            margin-bottom: 2rem;
            /* Space below progress bar */
        }

        .progress {
            height: 10px;
            /* Slightly thicker bar */
            border-radius: 5px;
            background-color: var(--medium-gray);
            overflow: hidden;
            /* Ensure bar stays within bounds */
        }

        .progress-bar {
            background-color: var(--primaryColour);
            transition: width 0.4s ease;
            /* Smooth transition */
        }

        /* --- Desktop Step Indicators --- */
        .steps-container {
            position: relative;
            margin-bottom: 3rem;
            /* More space below steps */
        }

        .steps-line {
            position: absolute;
            top: 12px;
            /* Align with center of circle */
            left: 0;
            right: 0;
            /* Span full width */
            height: 4px;
            /* Thicker line */
            background-color: var(--medium-gray);
            z-index: 1;
            margin: 0 auto;
            /* Center the line */
            width: calc(100% - 40px);
            /* Adjust width to not overlap first/last */
            left: 20px;
            /* Offset start */
        }

        .step-indicators {
            display: flex;
            justify-content: space-between;
            position: relative;
            z-index: 2;
        }

        .step {
            text-align: center;
            flex: 1;
            /* Distribute space evenly */
            font-size: 0.8rem;
            /* Smaller text */
            color: var(--dark-gray);
            position: relative;
            padding-top: 35px;
            /* Space for circle */
            padding-left: 5px;
            /* Add horizontal padding */
            padding-right: 5px;
            word-break: keep-all;
            /* Prevent breaking mid-word */
            white-space: normal;
            /* Allow wrapping */
        }

        .step::before {
            /* Step circle */
            content: '';
            width: 28px;
            /* Smaller circle */
            height: 28px;
            background-color: var(--medium-gray);
            border-radius: 50%;
            display: block;
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            border: 3px solid var(--white);
            /* White border to lift off line */
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            z-index: 3;
            /* Above line */
        }

        .step.active {
            color: var(--primaryColour);
            font-weight: 600;
            /* Bold active step */
        }

        .step.active::before {
            background-color: var(--primaryColour);
            /* Accent color for active circle */
            border-color: var(--white);
        }

        /* --- Mobile Step Indicators --- */
        .mobile-steps {
            margin-bottom: 1.5rem;
            /* Less margin */
            border: 1px solid var(--medium-gray);
            /* Add border */
            border-radius: var(--border-radius);
            overflow: hidden;
            /* Clip children */
        }

        .mobile-step {
            background-color: var(--white);
            padding: 0.8rem 1rem;
            /* Adjust padding */
            display: flex;
            align-items: center;
            font-size: 0.95rem;
            /* Adjust font size */
            color: var(--dark-gray);
            border-bottom: 1px solid var(--medium-gray);
            /* Separator line */
        }

        .mobile-step:last-child {
            border-bottom: none;
            /* No border on last item */
        }

        .mobile-step.active {
            background-color: var(--primaryColour);
            color: white;
            font-weight: 500;
        }

        .mobile-step-number {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background-color: var(--medium-gray);
            /* Grey background */
            color: var(--dark-gray);
            /* Dark text */
            display: inline-flex;
            /* Use inline-flex */
            align-items: center;
            justify-content: center;
            font-weight: 600;
            /* Bold number */
            font-size: 0.8rem;
            margin-right: 0.8rem;
            /* Space after number */
            flex-shrink: 0;
            /* Prevent shrinking */
        }

        .mobile-step.active .mobile-step-number {
            background-color: var(--white);
            /* White background on active */
            color: var(--accentColour);
            /* Accent color text */
        }

        /* --- Form Controls Styling --- */
        .form-group {
            margin-bottom: 1.25rem;
            /* Consistent spacing */
        }

        label {
            font-weight: 500;
            /* Medium weight */
            margin-bottom: 0.4rem;
            /* Space below label */
            color: black;
            display: block;
            font-size: 0.9rem;
            /* Slightly smaller label */
        }

        label[for$="*"]::after,
        /* Add asterisk for required fields visually */
        label.required::after {
            content: " *";
            color: var(--danger);
            font-weight: bold;
            margin-left: 2px;
        }

        .form-control {
            border-radius: var(--border-radius);
            border: 1px solid var(--input-border-color);
            padding: 0.65rem 1rem;
            /* Adjusted padding for better text visibility */
            transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            background-color: var(--white);
            color: var(--black);
            height: auto;
            /* Let height be determined by padding and content */
            line-height: 1.5;
            /* Ensure text isn't cut off */
            font-size: 1rem;
            /* Standard font size */
            width: 100%;
            /* Ensure full width */
        }

        /* Ensure select text is visible */
        select.form-control {
            height: calc(1.5em + 1.3rem + 2px);
            /* Bootstrap's default height calculation */
        }

        .form-control:focus {
            border-color: var(--input-focus-border-color);
            box-shadow: var(--input-focus-shadow);
            outline: none;
        }

        .form-control::placeholder {
            /* Style placeholder text */
            color: #999;
            opacity: 1;
        }

        /* Custom select arrow */
        select.form-control {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236c757d' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 12px 12px;
            /* Smaller arrow */
            padding-right: 2.5rem;
            /* Space for arrow */
        }

        /* --- Form Notice Box --- */
        .form-notice {
            background-color: color-mix(in srgb, var(--primaryColour) 10%, transparent);
            /* Lighter cyan background */
            border-left: 5px solid var(--primaryColour);
            /* Thicker accent border */
            padding: 1rem 1.25rem;
            /* More padding */
            margin-top: 1.5rem;
            margin-bottom: 1.5rem;
            /* Add bottom margin */
            border-radius: 0 var(--border-radius) var(--border-radius) 0;
            color: #0c5464;
            /* Darker cyan text for better contrast */
        }

        .form-notice p {
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            display: flex;
            /* Align icon and text */
            align-items: center;
            color: white;
        }

        .form-notice p:last-child {
            margin-bottom: 0;
        }

        .form-notice i {
            margin-right: 0.6rem;
            /* Space after icon */
            font-size: 1.1em;
            /* Slightly larger icon */
            color: white;
            /* Icon color */
        }

        /* --- Buttons --- */
        .btn {
            border-radius: var(--border-radius);
            padding: 0.75rem 1.5rem;
            /* Standard padding */
            font-weight: 500;
            transition: all 0.2s ease;
            font-size: 1rem;
            cursor: pointer;
        }

        .btn-primary {
            background-color: var(--primaryColour);
            border-color: var(--primaryColour);
            color: var(--white);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-primary:hover {
            background-color: #1f9cb8;
            /* Darker cyan on hover */
            border-color: #1f9cb8;
            color: var(--white);
            transform: translateY(-2px);
            /* Slight lift effect */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .btn-primary:focus,
        .btn-primary.focus {
            background-color: #1f9cb8;
            border-color: #1f9cb8;
            color: var(--white);
            box-shadow: var(--input-focus-shadow), 0 4px 8px rgba(0, 0, 0, 0.15);
            /* Keep glow and shadow */
        }

        .btn-primary:active,
        .btn-primary.active {
            background-color: #1a839c !important;
            /* Even darker when active */
            border-color: #1a839c !important;
        }

        .btn-lg {
            /* Larger button style */
            padding: 0.85rem 2rem;
            font-size: 1.1rem;
        }

        .button-container {
            /* Container for buttons */
            text-align: right;
            /* Align button right by default */
            margin-top: 2rem;
            /* Space above button */
        }

        /* --- Utility Classes --- */
        .d-none {
            display: none !important;
        }

        .d-block {
            display: block !important;
        }

        /* --- Responsive Adjustments --- */

        /* Large screens (Desktops) */
        @media (min-width: 992px) {
            .form-section {
                padding: 3rem 2rem;
                /* More padding on larger screens */
                /* Adjust column width - e.g., 7 for form, 5 for info */
                flex: 0 0 60%;
                /* Approx 7/12 */
                max-width: 60%;
            }

            .info-section {
                min-height: 100vh;
                /* Full height */
                /* Adjust column width */
                flex: 0 0 40%;
                /* Approx 5/12 */
                max-width: 40%;
            }

            .d-lg-block {
                display: block !important;
            }

            .d-lg-none {
                display: none !important;
            }

            .mobile-steps {
                display: none !important;
            }

            /* Hide mobile steps */
        }

        /* Medium screens (Tablets, smaller desktops) */
        @media (min-width: 768px) and (max-width: 1199.98px) {

            /* Adjust step text size or padding if needed for medium range */
            .step {
                font-size: 0.75rem;
                /* Slightly smaller text */
                padding-left: 3px;
                padding-right: 3px;
            }

            .step::before {
                width: 24px;
                height: 24px;
            }

            .steps-line {
                top: 10px;
            }

            .step {
                padding-top: 30px;
            }
        }

        /* Medium screens (Tablets) */
        @media (max-width: 991.98px) {
            .main-row {
                flex-direction: column;
                /* Stack columns vertically */
            }

            .form-section,
            .info-section {
                min-height: auto;
                /* Remove min-height */
                flex: 1 1 auto;
                /* Allow sections to take natural height */
                max-width: 100%;
                /* Ensure full width */
            }

            .info-section {
                order: -1;
                /* Show info section first on mobile */
                padding: 2rem 1.5rem;
            }

            .form-section {
                padding: 1.5rem 1rem;
                /* Reduce padding */
            }

            .steps-container {
                display: none !important;
            }

            /* Hide desktop steps */
            .mobile-steps {
                display: block !important;
            }

            /* Show mobile steps */
            .form-container {
                max-width: 100%;
                /* Allow form to use full width */
                padding: 1rem;
            }

            .form-title {
                font-size: 1.5rem;
                margin-bottom: 1.5rem;
            }
        }

        /* Small screens (Mobiles) */
        @media (max-width: 575.98px) {
            .form-section {
                padding: 1rem;
            }

            .form-container {
                padding: 0.5rem;
            }

            .form-title {
                font-size: 1.4rem;
            }

            .button-container {
                text-align: center;
            }

            /* Center button */
            .btn-lg {
                width: 100%;
                /* Full width button */
                padding: 0.8rem 1.5rem;
            }

            label {
                font-size: 0.85rem;
            }

            .form-control,
            select.form-control {
                font-size: 0.95rem;
                padding: 0.6rem 0.8rem;
            }

            select.form-control {
                height: calc(1.5em + 1.2rem + 2px);
                /* Adjust height for smaller padding */
                background-position: right 0.8rem center;
            }

            .info-content h2 {
                font-size: 1.8rem;
            }

            .info-content p {
                font-size: 1rem;
            }

            .info-bullet span,
            .info-contact p {
                font-size: 0.95rem;
            }
        }


        .custom-control-input {
            width: 1.25rem;
            height: 1.25rem;
        }

        .custom-control {
            padding-left: 2rem;
            /* More space for the checkboxes */
            margin-bottom: 1rem;
            /* Add space between stacked checkboxes */
        }

        .custom-control-label {
            line-height: 1.5;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            color: var(--black);
            /* Consistent text color */
        }

        .custom-control-label::before,
        .custom-control-label::after {
            width: 1.5rem;
            height: 1.5rem;
            left: -2rem;
            top: 0.15rem;
            /* Align with text */
        }

        /* Improve checkbox visibility when checked */
        .custom-control-input:checked~.custom-control-label::before {
            border-color: var(--accentColour);
            background-color: var(--accentColour);
        }

        /* Better focus indicator */
        .custom-control-input:focus~.custom-control-label::before {
            box-shadow: 0 0 0 3px rgba(38, 180, 215, 0.3);
        }

        /* Improved button container to prevent stacking */
        .button-container {
            display: flex;
            justify-content: space-between;
            /* Space between back and continue */
            align-items: center;
            flex-wrap: nowrap;
            /* Prevent wrapping */
            margin-top: 2rem;
        }

        .button-container .btn {
            margin: 0 0.5rem;
            /* Add some horizontal spacing */
        }

        .button-container .btn:first-child {
            margin-left: 0;
        }

        .button-container .btn:last-child {
            margin-right: 0;
        }

        /* Make sure buttons have proper sizing */
        .button-container .btn-secondary {
            min-width: 100px;
            flex: 0 0 auto;
            /* Don't grow or shrink */
        }

        .button-container .btn-primary {
            min-width: 140px;
            flex: 0 0 auto;
            /* Don't grow or shrink */
        }

        /* Responsive adjustments */
        @media (max-width: 575.98px) {
            .button-container {
                flex-direction: row;
                /* Keep horizontal even on mobile */
                justify-content: space-between;
            }

            .button-container .btn {
                padding: 0.65rem 1rem;
                font-size: 0.95rem;
                min-width: 0;
                /* Reset min-width */
                flex: 1;
                /* Allow some growing */
                white-space: nowrap;
                /* Prevent text wrap */
            }

            .button-container .btn-secondary {
                margin-right: 0.75rem;
            }

            /* Improve checkbox visibility on mobile */
            .custom-control {
                padding-left: 2.25rem;
            }

            .custom-control-label {
                font-size: 0.95rem;
            }

            .custom-control-label::before,
            .custom-control-label::after {
                width: 1.35rem;
                height: 1.35rem;
                left: -2.25rem;
            }
        }


        /* Better spacing for form sections on mobile */
        @media (max-width: 767.98px) {

            /* Increase touch targets for mobile */
            .form-control {
                min-height: 46px;
                font-size: 16px;
                /* Prevents iOS zoom on focus */
            }

            /* Better spacing for checkbox areas */
            .form-group.mt-4 {
                margin-top: 2rem !important;
            }

            /* Make the residence date fields more readable */
            .residence-date-fields .form-group {
                margin-bottom: 1.5rem;
            }

            /* Better checkbox layout for homeless and since birth options */
            .custom-control {
                display: flex;
                align-items: flex-start;
            }

            .custom-control-label {
                display: flex;
                flex-wrap: wrap;
                line-height: 1.4;
            }

            /* Improve form notice readability */
            .form-notice {
                padding: 1.25rem;
                margin-top: 2rem;
            }

            .form-notice p {
                font-size: 1rem;
                margin-bottom: 0.75rem;
            }

            /* Make address search more prominent */
            #findAddress {
                min-height: 50px;
                font-size: 16px;
                padding-left: 1rem;
            }

            /* Make required field indicator more noticeable */
            label.required::after {
                font-size: 1.2em;
            }
        }

        /* Better styling for error states */
        .form-control.is-invalid {
            border-color: var(--danger);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23dc3545' viewBox='0 0 16 16'%3E%3Cpath d='M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8 4a.905.905 0 0 0-.9.995l.35 3.507a.552.552 0 0 0 1.1 0l.35-3.507A.905.905 0 0 0 8 4zm.002 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.5rem) center;
            background-size: calc(0.75em + 0.5rem) calc(0.75em + 0.5rem);
            padding-right: calc(1.5em + 0.75rem);
        }

        .is-invalid~.invalid-feedback,
        .is-invalid~.invalid-tooltip {
            display: block;
            font-size: 0.875rem;
            color: var(--danger);
            margin-top: 0.25rem;
        }

        /* Add ripple effect to buttons for better mobile feedback */
        .btn {
            position: relative;
            overflow: hidden;
        }

        .btn:after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 10px;
            height: 10px;
            background: rgba(255, 255, 255, 0.3);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%, -50%);
            transform-origin: 50% 50%;
        }

        .btn:focus:not(:active)::after {
            animation: ripple 0.6s ease-out;
        }

        @keyframes ripple {
            0% {
                transform: scale(0, 0);
                opacity: 0.5;
            }

            100% {
                transform: scale(20, 20);
                opacity: 0;
            }
        }


        /* Improved checkbox container layout */
        .homeless-container {
            display: flex;
            flex-direction: column;
            margin-bottom: 1.5rem;
            width: 100%;
        }

        /* Style for the checkbox and label */
        .homeless-option {
            display: flex;
            align-items: flex-start;
            margin-bottom: 0.5rem;
        }

        .homeless-option input[type="checkbox"] {
            margin-right: 10px;
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .homeless-option label {
            margin-bottom: 0;
            font-weight: 500;
            line-height: 1.4;
            cursor: pointer;
        }

        /* Style for the info message */
        .homeless-info {
            background-color: #e7f7fb;
            border-left: 4px solid var(--accentColour);
            padding: 1rem;
            margin-top: 0.5rem;
            margin-left: 30px;
            /* Indent to align with checkbox label */
            border-radius: 4px;
            font-size: 0.95rem;
        }

        .homeless-info i {
            color: var(--accentColour);
            margin-right: 8px;
        }

        /* Ensure "When did you move into this address" section is properly spaced */
        .move-date-section {
            margin-top: 2rem;
            clear: both;
        }

        /* Update the original form CSS to use the new structure */
        @media (max-width: 767.98px) {
            .homeless-option input[type="checkbox"] {
                width: 24px;
                height: 24px;
            }

            .homeless-info {
                padding: 0.75rem;
                font-size: 0.9rem;
            }
        }


        .homeless-info {
            background-color: #e7f7fb;
            /* Match form-notice */
            border-left: 5px solid var(--accentColour);
            padding: 1rem 1.25rem;
            margin-top: 0.5rem;
            margin-bottom: 0.5rem;
            border-radius: 0 var(--border-radius) var(--border-radius) 0;
            color: #0c5464;
            /* Darker cyan text for better contrast */
            width: 100%;
            margin-left: 0;
            /* Don't indent on single row layout */
        }

        /* Ensure only one homeless-info is visible */
        .homeless-info:not(:first-of-type) {
            display: none !important;
        }

        /* Improve custom checkbox alignment */
        .custom-control {
            position: relative;
            margin-bottom: 1rem;
        }

        .custom-checkbox .custom-control-label {
            padding-top: 0.1rem;
        }

        /* Separate row for homeless checkbox */
        .homeless-row {
            margin-top: 1rem;
            margin-bottom: 1rem;
        }


        .qualification-option {
            margin-bottom: 12px;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            background-color: #f8f9fa;
            transition: all 0.2s ease;
            display: flex;
            align-items: flex-start;
        }

        .qualification-option:hover {
            background-color: #e7f7fb;
            border-color: #26b4d7;
        }

        .qualification-option input[type="radio"] {
            margin-top: 5px;
            margin-right: 10px;
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .qualification-option label {
            display: flex;
            flex-direction: column;
            margin-bottom: 0;
            cursor: pointer;
            width: 100%;
        }

        .qualification-option .qual-title {
            font-weight: 500;
            font-size: 1rem;
            color: #333;
            margin-bottom: 5px;
        }

        .qualification-option .qual-desc {
            font-size: 0.85rem;
            color: #6c757d;
            line-height: 1.4;
        }

        .qualification-option.selected {
            background-color: #e7f7fb;
            border-color: #26b4d7;
            box-shadow: 0 0 0 2px rgba(38, 180, 215, 0.25);
        }

        /* Responsive adjustments */
        @media (max-width: 767.98px) {
            .qualification-option {
                padding: 8px;
            }

            .qualification-option .qual-title {
                font-size: 0.95rem;
            }

            .qualification-option .qual-desc {
                font-size: 0.8rem;
            }
        }


        /* Hide info section on mobile/smaller screens */
        @media (max-width: 991.98px) {
            .info-section {
                display: none !important;
                /* Use !important to override any existing display properties */
            }

            /* Since info section is hidden, make form section take full width */
            .form-section {
                flex: 0 0 100%;
                max-width: 100%;
            }

            /* Adjust padding for better appearance when info section is hidden */
            .form-container {
                max-width: 800px;
                margin: 0 auto;
                padding: 1rem 1.5rem;
            }


            /* Fix error alert styling */
            .alert-danger {
                border-radius: var(--border-radius);
                padding: 1rem 1.25rem;
                margin-bottom: 1.5rem;
                border-left: 5px solid #dc3545;
            }

            /* Improve form field styling */
            .form-control {
                display: block;
                width: 100%;
                margin-bottom: 1rem;
            }

            /* Fix address search autocomplete styling */
            .getaddress-autocomplete {
                width: 100% !important;
                border-radius: var(--border-radius) !important;
                border: 1px solid var(--input-border-color) !important;
                max-height: 200px !important;
                overflow-y: auto !important;
                z-index: 1000 !important;
                background-color: white !important;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1) !important;
            }

            .getaddress-autocomplete div {
                padding: 8px 12px !important;
                cursor: pointer !important;
                border-bottom: 1px solid #f0f0f0 !important;
            }

            .getaddress-autocomplete div:hover,
            .getaddress-autocomplete div.active {
                background-color: #e7f7fb !important;
            }

            /* Improve required field indicators */
            label.required::after {
                content: " *";
                color: var(--danger);
                font-weight: bold;
                margin-left: 2px;
                display: inline-block;
            }

            .getAddress_autocomplete_suggestion {
                color: black !important;
            }

            /* Better form notice styling */
            .form-notice {
                background-color: color-mix(in srgb, var(--primaryColour) 10%, transparent);
                border-left: 5px solid var(--primaryColour);
                padding: 1rem 1.25rem;
                margin: 1.5rem 0;
                border-radius: 0 var(--border-radius) var(--border-radius) 0;
            }

            .form-notice i {
                margin-right: 0.75rem;
                color: white;
            }

            /* Fix radio and checkbox alignment */
            .custom-control-input {
                position: absolute;
                left: 0;
                z-index: -1;
                width: 1.5rem;
                height: 1.5rem;
                opacity: 0;
            }

            .custom-control-label {
                position: relative;
                margin-bottom: 0;
                vertical-align: top;
            }

            .custom-control-label::before {
                position: absolute;
                top: 0.25rem;
                left: -2rem;
                display: block;
                width: 1.5rem;
                height: 1.5rem;
                content: "";
                background-color: #fff;
                border: 1px solid #adb5bd;
                border-radius: 0.25rem;
            }

            .custom-control-label::after {
                position: absolute;
                top: 0.25rem;
                left: -2rem;
                display: block;
                width: 1.5rem;
                height: 1.5rem;
                content: "";
                background: no-repeat 50%/50%;
            }

            .custom-checkbox .custom-control-input:checked~.custom-control-label::after {
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8' viewBox='0 0 8 8'%3E%3Cpath fill='%23fff' d='M6.564.75l-3.59 3.612-1.538-1.55L0 4.26l2.974 2.99L8 2.193z'/%3E%3C/svg%3E");
                background-color: var(--accentColour);
                border-color: var(--accentColour);
            }

            /* Fix address success message styling */
            .address-found-alert {
                display: none;
                background-color: #d4edda;
                color: #155724;
                padding: 0.75rem 1.25rem;
                margin: 0.5rem 0 1rem;
                border-radius: var(--border-radius);
                border-left: 5px solid #28a745;
            }

            /* Fix date selection fields */
            .residence-date-fields select.form-control {
                padding-right: 2.5rem;
            }

            /* Fix invalid feedback styling */
            .invalid-feedback {
                display: none;
                width: 100%;
                margin-top: -0.75rem;
                margin-bottom: 0.75rem;
                font-size: 0.875rem;
                color: var(--danger);
            }

            .is-invalid~.invalid-feedback {
                display: block;
            }
    </style>
</head>

<body>