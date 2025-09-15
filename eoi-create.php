<?php
include 'load.php';
get_header_top();

// Get the form type from query parameter
$formType = isset($_GET['type']) ? $_GET['type'] : 'standard';
$isCustom = ($formType === 'custom');
$pageTitle = $isCustom ? "Custom EOI Form Builder" : "Standard EOI Form Builder";
?>
<!-- Required CSS -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/jqueryui/jquery-ui.min.css">
<link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">





</head>

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">EOI Builder</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>



        <style>
            :root {
                --form-bg: #f8f9fa;
                --form-header-bg: #343a40;
                --form-header-text: #ffffff;
                --form-section-bg: #ffffff;
                --form-border: #e9ecef;
                --form-input-bg: #ffffff;
                --form-input-border: #ced4da;
                --form-primary: #007bff;
                --form-secondary: #6c757d;
                --form-success: #28a745;
                --form-danger: #dc3545;
                --form-warning: #ffc107;
                --form-info: #17a2b8;
                --form-shadow: rgba(0, 0, 0, 0.1);
            }

            /* Form Builder Main Container */
            .form-builder-container {
                display: flex;
                flex-direction: column;
                min-height: 80vh;
                background-color: var(--primaryColour);
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 4px 6px var(--form-shadow);
            }

            /* Form Builder Header */
            .form-builder-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 15px 20px;
                background-color: var(--primaryColour);
                color: var(--form-header-text);
            }

            .form-builder-header h4 {
                margin: 0;
                font-weight: 600;
            }

            /* Form Builder Content */
            .form-builder-content {
                display: flex;
                flex: 1;
                overflow: hidden;
                /* Prevent content overflow */
            }

            /* Form Builder Sidebar */
            .form-builder-sidebar {
                width: 300px;
                background-color: var(--form-section-bg);
                border-right: 1px solid var(--form-border);
                display: flex;
                flex-direction: column;
                overflow-y: auto;
                /* Allow sidebar scrolling */
                padding: 15px;
                /* Add some padding */
                flex-shrink: 0;
                /* Prevent sidebar from shrinking */
            }

            /* Form Builder Main Area */
            .form-builder-main {
                flex: 1;
                display: flex;
                flex-direction: column;
                overflow-y: auto;
                /* Allow main area scrolling */
                background-color: var(--form-bg);
                padding: 20px;
            }

            /* Form Settings Section (within sidebar) */
            .form-settings {
                background-color: var(--form-section-bg);
                border-radius: 6px;
                padding: 20px;
                margin-bottom: 20px;
                box-shadow: 0 1px 3px var(--form-shadow);
            }

            .form-settings .form-group {
                /* Ensure spacing in settings */
                margin-bottom: 1rem;
            }

            /* Field Type Helper (within sidebar) */
            .field-type-helper {
                background-color: white;
                border-left: 3px solid var(--form-primary);
                padding: 15px;
                margin-bottom: 20px;
                border-radius: 4px;
            }

            .field-type-helper h5 {
                color: #343a40;
                margin-top: 0;
                margin-bottom: 15px;
                font-weight: 600;
            }

            .field-type-list {
                list-style: none;
                padding: 0;
                margin: 0;
            }

            /* Styles for field-type-item, name, desc, etc. remain the same */
            .field-type-item {
                margin-bottom: 12px;
                padding-bottom: 12px;
                border-bottom: 1px solid #e9ecef;
            }

            .field-type-item:last-child {
                border-bottom: none;
                margin-bottom: 0;
                padding-bottom: 0;
            }

            .field-type-name {
                font-weight: 600;
                color: #495057;
                display: flex;
                align-items: center;
            }

            .field-type-name i {
                margin-right: 8px;
                width: 20px;
                text-align: center;
                color: var(--form-primary);
            }

            .field-type-desc {
                font-size: 0.85rem;
                color: #6c757d;
                margin-top: 5px;
                margin-left: 28px;
                /* Align with text after icon */
            }


            /* Form Structure Section (within main area) */
            .form-structure {
                background-color: var(--form-section-bg);
                border-radius: 6px;
                padding: 20px;
                margin-bottom: 20px;
                box-shadow: 0 2px 4px var(--form-shadow);
                /* Removed flex: 1 and overflow-y as .form-builder-main handles scrolling */
            }

            /* Individual Form Section Styling (within structure) */
            .form-section {
                background-color: var(--form-bg);
                border: 1px solid var(--form-border);
                border-radius: 6px;
                padding: 15px;
                margin-bottom: 20px;
                transition: box-shadow 0.3s ease;
            }

            .form-section:hover {
                box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.3);
                /* Highlight on hover */
            }

            .form-section-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding-bottom: 10px;
                border-bottom: 1px solid var(--form-border);
                margin-bottom: 15px;
                cursor: grab;
                /* Indicate draggable header */
            }

            .form-section-title {
                font-weight: 600;
                font-size: 1rem;
                /* Slightly smaller */
                margin: 0;
            }

            .form-section-actions {
                display: flex;
                gap: 5px;
            }

            .form-section-actions button {
                padding: 5px;
                background-color: transparent;
                border: none;
                cursor: pointer;
                font-size: 0.85rem;
                /* Smaller icons */
                color: #6c757d;
                transition: color 0.2s ease;
            }

            .form-section-actions button:hover {
                color: var(--form-primary);
            }

            /* Form Fields List (within section) */
            .form-fields-list {
                list-style-type: none;
                padding: 0;
                margin: 0;
                min-height: 40px;
                /* Ensure drop target area */
            }

            /* Individual Field Item Styling (within list) */
            .field-item {
                background-color: #fff;
                /* Slightly different from section bg */
                border: 1px solid #e0e0e0;
                border-radius: 4px;
                padding: 10px 15px;
                margin-bottom: 10px;
                position: relative;
                transition: box-shadow 0.2s ease, border-color 0.2s ease;
                display: flex;
                /* Use flex for better alignment */
                align-items: center;
                justify-content: space-between;
            }

            .field-item:hover {
                border-color: var(--form-primary);
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
            }

            .field-item.required::after {
                /* Keep required indicator */
                content: "*";
                color: var(--form-danger);
                position: absolute;
                top: 12px;
                right: 10px;
                font-size: 1rem;
                font-weight: bold;
            }

            .field-item-header {
                /* Adjusted for flex layout */
                display: flex;
                align-items: center;
                flex-grow: 1;
                /* Allow title to take space */
                margin-right: 10px;
                /* Space before actions */
            }

            .field-item-title {
                font-weight: 500;
                margin: 0;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                flex-grow: 1;
                font-size: 0.9rem;
            }

            .field-item-type {
                font-size: 0.75rem;
                /* Smaller type label */
                color: var(--form-secondary);
                margin-left: 10px;
                /* Space after title */
                flex-shrink: 0;
                /* Prevent shrinking */
                background-color: #f8f9fa;
                padding: 2px 6px;
                border-radius: 3px;
            }

            .field-item-actions {
                /* Keep actions */
                display: flex;
                gap: 5px;
                flex-shrink: 0;
                /* Prevent shrinking */
                visibility: hidden;
                opacity: 0;
                transition: visibility 0s, opacity 0.2s linear;
            }

            .field-item:hover .field-item-actions {
                visibility: visible;
                opacity: 1;
            }

            .field-item-actions button {
                padding: 3px 5px;
                background-color: transparent;
                border: none;
                cursor: pointer;
                font-size: 0.8rem;
                /* Smaller icons */
                color: #6c757d;
                transition: color 0.2s ease;
            }

            .field-item-actions button:hover {
                color: var(--form-primary);
            }

            .drag-handle {
                /* Keep drag handle */
                cursor: grab;
                color: #aaa;
                margin-right: 10px;
                padding: 5px;
                flex-shrink: 0;
            }

            .drag-handle:hover {
                color: #333;
            }

            /* Enhanced Theme Styles for EOI Form Builder
 * This updates the existing theme styles with improved:
 * - Color contrast and accessibility
 * - Visual hierarchy
 * - Modern aesthetics
 * - Consistent spacing and alignment
 */

            /* -- START: THEME-SPECIFIC PREVIEW STYLES -- */

            /* Base styles for the preview form itself - applied regardless of theme */
            .preview-form {
                padding: 28px;
                border-radius: 8px;
                transition: all 0.3s ease;
                font-family: 'Nunito', sans-serif;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            }

            .preview-form h2,
            .preview-form h3 {
                margin-bottom: 24px;
                padding-bottom: 12px;
                font-weight: 600;
                position: relative;
            }

            .preview-form h2 {
                font-size: 1.8rem;
                margin-top: 0;
            }

            .preview-form h3 {
                font-size: 1.4rem;
                margin-top: 1.5rem;
            }

            .preview-form .form-group {
                margin-bottom: 24px;
            }

            .preview-form label {
                display: block;
                margin-bottom: 8px;
                font-weight: 500;
                font-size: 0.95rem;
                letter-spacing: 0.01em;
            }

            .preview-form .form-control,
            .preview-form select,
            .preview-form textarea {
                width: 100%;
                padding: 12px 16px;
                font-size: 1rem;
                border-radius: 6px;
                transition: all 0.2s ease-in-out;
                line-height: 1.5;
            }

            .preview-form .form-control:focus,
            .preview-form select:focus,
            .preview-form textarea:focus {
                outline: 0;
                box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
            }

            .preview-form .form-text {
                display: block;
                margin-top: 6px;
                font-size: 0.875rem;
            }

            .preview-form .form-check {
                padding-left: 0;
                margin-bottom: 12px;
            }

            .preview-form .form-check-input {
                margin-right: 10px;
                margin-top: 0.3rem;
            }

            .preview-form .form-check-label {
                font-weight: 400;
                margin-bottom: 0;
            }

            .preview-form .radio-group,
            .preview-form .checkbox-group {
                margin-top: 8px;
            }

            .preview-form .radio-group .form-check,
            .preview-form .checkbox-group .form-check {
                margin-bottom: 10px;
            }

            .preview-form .btn-primary {
                padding: 12px 28px;
                font-size: 1rem;
                border-radius: 6px;
                cursor: pointer;
                transition: all 0.2s ease;
                font-weight: 500;
                text-transform: none;
                letter-spacing: 0.01em;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
            }

            .preview-form .btn-primary:hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            }

            .preview-form .btn-primary:active {
                transform: translateY(1px);
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            }

            .preview-form .required-indicator {
                color: #dc3545;
                font-weight: bold;
                margin-left: 2px;
            }

            /* -- Default Theme -- */
            .preview-form.theme-default {
                background-color: #ffffff;
                border: 1px solid #e9ecef;
                color: #343a40;
            }

            .preview-form.theme-default h2,
            .preview-form.theme-default h3 {
                color: #343a40;
                border-bottom: 1px solid #e9ecef;
                /* Removed the ::after pseudo-element and using border-bottom instead */
                border-bottom: 1px solid #e9ecef;
            }

            .preview-form.theme-default label {
                color: #495057;
            }

            .preview-form.theme-default .form-control,
            .preview-form.theme-default select,
            .preview-form.theme-default textarea {
                border: 1px solid #ced4da;
                background-color: #ffffff;
                color: #495057;
            }

            .preview-form.theme-default .form-control:focus,
            .preview-form.theme-default select:focus,
            .preview-form.theme-default textarea:focus {
                border-color: #80bdff;
            }

            .preview-form.theme-default .form-control::placeholder {
                color: #adb5bd;
            }

            .preview-form.theme-default .form-text {
                color: #6c757d;
            }

            .preview-form.theme-default .btn-primary {
                background-color: #007bff;
                border-color: #007bff;
                color: white;
            }

            .preview-form.theme-default .btn-primary:hover {
                background-color: #0069d9;
                border-color: #0062cc;
            }

            /* -- Modern Theme -- */
            .preview-form.theme-modern {
                font-family: 'Nunito', sans-serif;
                background-color: #ffffff;
                border-radius: 12px;
                padding: 32px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
                border: none;
                color: #333333;
            }

            .preview-form.theme-modern h2,
            .preview-form.theme-modern h3 {
                color: #333333;
                font-weight: 600;
                border-bottom: none;
                padding-bottom: 0;
                position: relative;
            }

            .preview-form.theme-modern h2 {
                font-size: 2rem;
                margin-bottom: 8px;
            }

            .preview-form.theme-modern h3 {
                font-size: 1.3rem;
                color: #555555;
                margin-top: 2rem;
                margin-bottom: 1.25rem;
            }



            .preview-form.theme-modern label {
                font-weight: 600;
                color: #555555;
                font-size: 0.9rem;
                margin-bottom: 10px;
            }

            .preview-form.theme-modern .form-control,
            .preview-form.theme-modern select,
            .preview-form.theme-modern textarea {
                border: 1px solid #e0e0e0;
                border-radius: 8px;
                background-color: #f8f9fa;
                padding: 14px 18px;
                transition: all 0.3s ease;
                color: #333333;
            }

            .preview-form.theme-modern .form-control:focus,
            .preview-form.theme-modern select:focus,
            .preview-form.theme-modern textarea:focus {
                background-color: #ffffff;
                border-color: #007bff;
                box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.15);
                transform: translateY(-1px);
            }

            .preview-form.theme-modern .form-control::placeholder {
                color: #9e9e9e;
                font-weight: 300;
            }

            .preview-form.theme-modern .form-text {
                color: #757575;
                font-size: 0.85rem;
                margin-top: 8px;
            }

            .preview-form.theme-modern .btn-primary {
                background: linear-gradient(135deg, #0070e0, #005bb5);
                border: none;
                color: white;
                border-radius: 8px;
                padding: 14px 30px;
                font-weight: 600;
                letter-spacing: 0.02em;
                box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
            }

            .preview-form.theme-modern .btn-primary:hover {
                background: linear-gradient(135deg, #0062cc, #004c99);
                box-shadow: 0 6px 15px rgba(0, 123, 255, 0.4);
                transform: translateY(-2px);
            }

            .preview-form.theme-modern .btn-primary:active {
                box-shadow: 0 2px 6px rgba(0, 123, 255, 0.2);
                transform: translateY(0);
            }

            /* -- Classic Theme -- */
            .preview-form.theme-classic {
                font-family: 'Georgia', serif;
                background-color: #fffef9;
                border: 1px solid #e0d9c5;
                padding: 30px;
                box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
                border-radius: 4px;
                color: #3a3a3a;
            }

            .preview-form.theme-classic h2,
            .preview-form.theme-classic h3 {
                font-family: 'Georgia', serif;
                color: #3a3a3a;
                text-align: center;
                border-bottom: 2px solid #e0d9c5;
                padding-bottom: 12px;
                font-weight: normal;
            }

            .preview-form.theme-classic h2 {
                font-size: 2rem;
                margin-bottom: 1.5rem;
            }

            .preview-form.theme-classic h3 {
                font-size: 1.5rem;
                margin-top: 2rem;
                margin-bottom: 1.5rem;
            }

            .preview-form.theme-classic label {
                font-weight: normal;
                color: #3a3a3a;
                font-size: 1rem;
            }

            .preview-form.theme-classic .form-control,
            .preview-form.theme-classic select,
            .preview-form.theme-classic textarea {
                border: 1px solid #c9c2b0;
                border-radius: 3px;
                background-color: #fffef9;
                color: #3a3a3a;
                padding: 10px 14px;
                box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.05);
            }

            .preview-form.theme-classic .form-control:focus,
            .preview-form.theme-classic select:focus,
            .preview-form.theme-classic textarea:focus {
                border-color: #a99d7c;
                box-shadow: 0 0 0 2px rgba(169, 157, 124, 0.25);
            }

            .preview-form.theme-classic .form-control::placeholder {
                color: #a99d7c;
                font-style: italic;
            }

            .preview-form.theme-classic .form-text {
                color: #6c6756;
                font-style: italic;
            }

            .preview-form.theme-classic .btn-primary {
                background-color: #6c6756;
                border-color: #5a5646;
                color: white;
                font-family: 'Georgia', serif;
                font-style: normal;
                border-radius: 3px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
                transition: all 0.2s ease;
            }

            .preview-form.theme-classic .btn-primary:hover {
                background-color: #5a5646;
                border-color: #4a4636;
            }

            /* -- Minimal Theme -- */
            .preview-form.theme-minimal {
                font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
                background-color: #fff;
                padding: 40px;
                border: none;
                box-shadow: none;
                color: #333;
                max-width: 700px;
                margin: 0 auto;
            }

            .preview-form.theme-minimal h2,
            .preview-form.theme-minimal h3 {
                color: #333;
                border: none;
                font-weight: 300;
                text-align: center;
                padding-bottom: 0;
            }

            .preview-form.theme-minimal h2 {
                font-size: 1.8rem;
                margin-bottom: 2rem;
            }

            .preview-form.theme-minimal h3 {
                font-size: 1.2rem;
                margin-top: 2rem;
                margin-bottom: 1.5rem;
                color: #555;
            }

            .preview-form.theme-minimal label {
                font-size: 0.9rem;
                color: #555;
                font-weight: 400;
                margin-bottom: 6px;
            }

            .preview-form.theme-minimal .form-control,
            .preview-form.theme-minimal select,
            .preview-form.theme-minimal textarea {
                border: none;
                border-bottom: 1px solid #ddd;
                border-radius: 0;
                padding: 10px 2px;
                background: transparent;
                color: #333;
                transition: all 0.2s ease;
            }

            .preview-form.theme-minimal .form-control:focus,
            .preview-form.theme-minimal select:focus,
            .preview-form.theme-minimal textarea:focus {
                border-bottom-color: #333;
                box-shadow: none;
            }

            .preview-form.theme-minimal .form-control::placeholder {
                color: #bbb;
            }

            .preview-form.theme-minimal .form-text {
                color: #999;
                font-size: 0.8rem;
            }

            .preview-form.theme-minimal .btn-primary {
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

            .preview-form.theme-minimal .btn-primary:hover {
                background-color: #000;
                transform: none;
                box-shadow: none;
            }

            /* -- Dark Theme -- */
            .preview-form.theme-dark {
                background-color: #1e2024;
                color: #ffffff;
                /* Brighter text color for better contrast */
                border: 1px solid #32363a;
                border-radius: 8px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            }

            .preview-form.theme-dark h2,
            .preview-form.theme-dark h3 {
                color: #ffffff;
                border-bottom-color: #32363a;
            }

            .preview-form.theme-dark h2 {
                font-weight: 600;
            }

            .preview-form.theme-dark h3 {
                color: #ffffff;
                /* Brighter heading color */
            }

            /* Removed the ::after pseudo-elements for headings */

            .preview-form.theme-dark label {
                color: #ffffff;
                /* Brighter label color */
                font-weight: 500;
            }

            .preview-form.theme-dark .form-control,
            .preview-form.theme-dark select,
            .preview-form.theme-dark textarea {
                background-color: #32363a;
                border: 1px solid #474b50;
                color: #ffffff;
                /* Brighter text in inputs */
            }

            .preview-form.theme-dark .form-control::placeholder {
                color: #d1d5db;
                /* Much brighter placeholder text */
                opacity: 0.8;
                /* Higher opacity for better visibility */
            }

            .preview-form.theme-dark .form-control:focus,
            .preview-form.theme-dark select:focus,
            .preview-form.theme-dark textarea:focus {
                background-color: #3a3f44;
                border-color: #15aabf;
                box-shadow: 0 0 0 3px rgba(21, 170, 191, 0.25);
            }

            .preview-form.theme-dark .form-text {
                color: #d1d5db;
                /* Brighter help text */
            }

            .preview-form.theme-dark .form-check-label {
                color: #ffffff;
                /* Brighter checkbox/radio labels */
            }

            .preview-form.theme-dark .btn-primary {
                background-color: #15aabf;
                border-color: #15aabf;
                color: #ffffff;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            }

            .preview-form.theme-dark .btn-primary:hover {
                background-color: #1098ac;
                border-color: #1098ac;
                box-shadow: 0 6px 14px rgba(0, 0, 0, 0.4);
            }

            .preview-form.theme-dark .required-indicator {
                color: #f5c245;
            }

            /* -- Corporate Theme -- */
            .preview-form.theme-corporate {
                font-family: 'Segoe UI', 'Arial', sans-serif;
                background-color: #ffffff;
                border: 1px solid #e6e6e6;
                padding: 30px;
                border-radius: 6px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
                color: #333333;
            }

            .preview-form.theme-corporate h2,
            .preview-form.theme-corporate h3 {
                color: #2c3e50;
                border-bottom: 1px solid #e6e6e6;
                padding-bottom: 15px;
                font-weight: 600;
            }

            .preview-form.theme-corporate h2 {
                font-size: 1.8rem;
            }

            .preview-form.theme-corporate h3 {
                font-size: 1.4rem;
                margin-top: 2rem;
            }

            .preview-form.theme-corporate label {
                color: #4a5568;
                font-weight: 600;
                font-size: 0.9rem;
            }

            .preview-form.theme-corporate .form-control,
            .preview-form.theme-corporate select,
            .preview-form.theme-corporate textarea {
                border: 1px solid #cbd5e0;
                border-radius: 4px;
                background-color: #f8fafc;
                color: #2d3748;
                padding: 12px 16px;
                box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.05);
            }

            .preview-form.theme-corporate .form-control:focus,
            .preview-form.theme-corporate select:focus,
            .preview-form.theme-corporate textarea:focus {
                border-color: #4299e1;
                background-color: #ffffff;
                box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.15);
            }

            .preview-form.theme-corporate .form-control::placeholder {
                color: #a0aec0;
            }

            .preview-form.theme-corporate .form-text {
                color: #718096;
                font-size: 0.85rem;
            }

            .preview-form.theme-corporate .btn-primary {
                background-color: #3182ce;
                border-color: #3182ce;
                color: white;
                font-weight: 600;
                padding: 12px 24px;
                border-radius: 4px;
                box-shadow: 0 3px 6px rgba(49, 130, 206, 0.15);
            }

            .preview-form.theme-corporate .btn-primary:hover {
                background-color: #2b6cb0;
                border-color: #2b6cb0;
                box-shadow: 0 4px 8px rgba(49, 130, 206, 0.2);
            }

            /* -- Vibrant Theme -- */
            .preview-form.theme-vibrant {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(145deg, #f0f4fd 0%, #e8f0fc 100%);
                border: none;
                padding: 35px;
                border-radius: 12px;
                box-shadow: 0 10px 30px rgba(0, 82, 174, 0.08);
                color: #333333;
            }

            .preview-form.theme-vibrant h2,
            .preview-form.theme-vibrant h3 {
                color: #1a56db;
                border: none;
                position: relative;
                padding-bottom: 5px;
            }

            .preview-form.theme-vibrant h2 {
                font-size: 2rem;
                font-weight: 700;
                margin-bottom: 10px;
            }

            .preview-form.theme-vibrant h3 {
                font-size: 1.3rem;
                font-weight: 600;
                color: #3672eb;
                margin-top: 30px;
            }

            .preview-form.theme-vibrant h2::after {
                content: '';
                position: absolute;
                bottom: -5px;
                left: 0;
                width: 100px;
                height: 4px;
                background: linear-gradient(90deg, #4776E6, #8E54E9);
                border-radius: 2px;
            }

            .preview-form.theme-vibrant label {
                color: #4b5563;
                font-weight: 500;
                margin-bottom: 10px;
                font-size: 0.95rem;
            }

            .preview-form.theme-vibrant .form-control,
            .preview-form.theme-vibrant select,
            .preview-form.theme-vibrant textarea {
                border: 1px solid #d1d5db;
                border-radius: 10px;
                background-color: rgba(255, 255, 255, 0.95);
                padding: 13px 18px;
                color: #374151;
                transition: all 0.3s ease;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.03);
            }

            .preview-form.theme-vibrant .form-control:focus,
            .preview-form.theme-vibrant select:focus,
            .preview-form.theme-vibrant textarea:focus {
                border-color: #4776E6;
                background-color: #ffffff;
                box-shadow: 0 0 0 4px rgba(71, 118, 230, 0.15);
                transform: translateY(-2px);
            }

            .preview-form.theme-vibrant .form-control::placeholder {
                color: #9ca3af;
            }

            .preview-form.theme-vibrant .form-text {
                color: #6b7280;
                font-size: 0.85rem;
                margin-top: 8px;
            }

            .preview-form.theme-vibrant .btn-primary {
                background: linear-gradient(135deg, #4776E6, #8E54E9);
                border: none;
                color: white;
                border-radius: 10px;
                padding: 14px 30px;
                font-weight: 600;
                box-shadow: 0 8px 15px rgba(71, 118, 230, 0.3);
                transform: translateY(0);
                transition: all 0.3s ease;
            }

            .preview-form.theme-vibrant .btn-primary:hover {
                box-shadow: 0 10px 20px rgba(71, 118, 230, 0.4);
                transform: translateY(-3px);
            }

            .preview-form.theme-vibrant .btn-primary:active {
                box-shadow: 0 5px 10px rgba(71, 118, 230, 0.2);
                transform: translateY(-1px);
            }

            .preview-form.theme-vibrant .required-indicator {
                color: #ef4444;
            }

            /* -- END: THEME-SPECIFIC PREVIEW STYLES -- */

            /* Form Builder Styling Improvements */
            .form-builder-container {
                border-radius: 12px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }

            .form-builder-header {
                background-color: var(--primaryColour, #343a40);
                padding: 18px 24px;
            }

            .form-builder-sidebar {
                background-color: #f8f9fa;
                border-right: 1px solid #e9ecef;
            }

            .form-settings,
            .field-type-helper {
                border-radius: 8px;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
                overflow: hidden;
            }

            .field-type-name i {
                width: 24px;
                height: 24px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background-color: rgba(0, 123, 255, 0.1);
                border-radius: 4px;
                margin-right: 10px;
            }

            .form-section {
                transition: all 0.2s ease;
                border-radius: 8px;
            }

            .form-section:hover {
                box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.2);
            }

            .field-item {
                transition: all 0.15s ease;
                border-radius: 6px;
            }

            .field-item:hover {
                transform: translateX(2px);
                border-color: var(--form-primary);
            }

            .add-field-btn,
            .add-section-btn {
                transition: all 0.2s ease;
            }

            .add-field-btn:hover,
            .add-section-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
            }

            .btn-save {
                transition: all 0.2s ease;
                box-shadow: 0 3px 6px rgba(40, 167, 69, 0.2);
            }

            .btn-save:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 10px rgba(40, 167, 69, 0.3);
            }

            .btn-cancel {
                transition: all 0.2s ease;
            }

            .btn-cancel:hover {
                transform: translateY(-2px);
            }

            /* Improve context menu styling */
            .context-menu {
                border-radius: 8px;
                box-shadow: 0 6px 16px rgba(0, 0, 0, 0.16);
                border: 1px solid #eaeaea;
                animation: menuFadeIn 0.2s ease-out;
            }

            .context-menu-title {
                background-color: #f8f9fa;
                padding: 10px 15px;
                font-weight: 600;
                color: #495057;
                border-bottom: 1px solid #e9ecef;
            }

            .context-menu-item {
                padding: 10px 15px;
                transition: all 0.15s ease;
            }

            .context-menu-item:hover {
                background-color: rgba(0, 123, 255, 0.08);
            }

            .context-menu-item i {
                width: 20px;
                text-align: center;
            }

            /* SweetAlert custom styling */
            .custom-swal-modal .swal2-title {
                font-size: 1.5rem;
                color: #343a40;
                font-weight: 600;
            }

            .custom-swal-form label {
                font-weight: 500;
                color: #495057;
                margin-bottom: 8px;
            }

            .custom-swal-form .form-control {
                border-radius: 6px;
                padding: 10px 15px;
                border: 1px solid #ced4da;
                transition: all 0.2s ease;
            }

            .custom-swal-form .form-control:focus {
                border-color: #80bdff;
                box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
            }

            /* Responsive Improvements */
            @media (max-width: 992px) {
                .form-builder-content {
                    flex-direction: column;
                }

                .form-builder-sidebar {
                    width: 100%;
                    max-height: 300px;
                    border-right: none;
                    border-bottom: 1px solid var(--form-border);
                }
            }

            @media (max-width: 767px) {
                .preview-form {
                    padding: 20px;
                }

                .preview-form h2 {
                    font-size: 1.5rem;
                }

                .preview-form h3 {
                    font-size: 1.2rem;
                }

                .preview-form .btn-primary {
                    width: 100%;
                }

                .context-menu {
                    position: absolute;
                    background-color: white;
                    border: 1px solid #ccc;
                    border-radius: 6px;
                    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.5);
                    width: 240px;
                    z-index: 9999;
                    /* Ensure it appears on top of other elements */
                    animation: menuFadeIn 0.2s ease-out;
                    overflow: hidden;
                    /* Keep border-radius on inner elements */
                }

                @keyframes menuFadeIn {
                    from {
                        opacity: 0;
                        transform: translateY(8px);
                    }

                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }

                .context-menu-title {
                    padding: 10px 14px;
                    background-color: #f8f9fa;
                    border-bottom: 1px solid #e9ecef;
                    font-weight: 600;
                    font-size: 0.95rem;
                    color: #495057;
                }

                .context-menu-items {
                    list-style: none;
                    padding: 6px 0;
                    margin: 0;
                    max-height: 400px;
                    overflow-y: auto;
                }

                .context-menu-item {
                    padding: 10px 15px;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    transition: background-color 0.15s ease, color 0.15s ease;
                    font-size: 0.9rem;
                }

                .context-menu-item:hover {
                    background-color: rgba(0, 123, 255, 0.1);
                    color: var(--form-primary, #007bff);
                }

                .context-menu-item i {
                    width: 24px;
                    text-align: center;
                    margin-right: 10px;
                    color: var(--form-primary, #007bff);
                    opacity: 0.8;
                }

                .context-menu-item:hover i {
                    opacity: 1;
                }


            }


            .context-menu {
                position: absolute;
                /* Needed for z-index and positioning */
                background-color: #ffffff;
                /* Solid white background */
                border: 1px solid #cccccc;
                /* A slightly darker border */
                border-radius: 6px;
                /* Keep rounded corners */
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
                /* More prominent shadow */
                width: 240px;
                /* Or your desired width */
                z-index: 1050;
                /* High z-index to ensure it's on top (adjust if needed based on other elements like modals) */
                opacity: 1;
                /* Ensure full opacity */
                padding: 6px 0;
                /* Add some padding around the items */
                animation: menuFadeIn 0.15s ease-out;
                /* Optional: keep or adjust fade-in */
                overflow: hidden;
                /* Keep border-radius on inner elements */
            }

            /* Optional: Adjust fade-in animation if desired */
            @keyframes menuFadeIn {
                from {
                    opacity: 0;
                    transform: translateY(5px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* Style for the title section (optional adjustment) */
            .context-menu-title {
                padding: 10px 15px;
                background-color: #f8f9fa;
                /* Light background for the title */
                border-bottom: 1px solid #e9ecef;
                /* Separator line */
                font-weight: 600;
                font-size: 0.95rem;
                color: #343a40;
                /* Darker text for title */
                margin: -6px 0 6px 0;
                /* Adjust margins to align with padding */
            }

            /* Style for the list of items */
            .context-menu-items {
                list-style: none;
                padding: 0;
                margin: 0;
                max-height: 400px;
                /* Control max height if needed */
                overflow-y: auto;
                /* Allow scrolling for long menus */
            }

            /* Style for individual menu items */
            .context-menu-item {
                padding: 10px 18px;
                /* Slightly more padding */
                cursor: pointer;
                display: flex;
                align-items: center;
                transition: background-color 0.15s ease, color 0.15s ease;
                font-size: 0.9rem;
                color: #212529;
                /* Default text color */
            }

            /* Hover effect for menu items */
            .context-menu-item:hover {
                background-color: #007bff;
                /* Primary color background on hover */
                color: #ffffff;
                /* White text on hover */
            }

            /* Style for icons within menu items */
            .context-menu-item i {
                width: 20px;
                text-align: center;
                margin-right: 12px;
                /* More space after icon */
                color: #007bff;
                /* Icon color */
                opacity: 0.9;
                transition: color 0.15s ease;
            }

            /* Change icon color on hover */
            .context-menu-item:hover i {
                color: #ffffff;
                /* White icon on hover */
            }

            /* Enhanced Form Builder Footer */
            .form-builder-footer {
                display: flex;
                justify-content: flex-end;
                /* Align buttons to the right */
                align-items: center;
                padding: 20px 25px;
                /* Adjusted padding */
                background-color: var(--primaryColour, #343a40);
                /* Match the header color */
                border-top: 1px solid rgba(255, 255, 255, 0.15);
                /* Slightly more visible border */
                border-radius: 0 0 12px 12px;
                /* Match container's potentially larger radius */
                margin-top: 20px;
                /* Space above the footer */
                box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
                /* Add a subtle shadow */
            }

            /* Button base styling - More modern feel */
            .form-builder-footer .btn {
                padding: 10px 25px !important;
                /* Adjusted padding */
                font-size: 0.95rem !important;
                font-weight: 600 !important;
                border-radius: 6px !important;
                /* Slightly more rounded */
                border: none !important;
                box-shadow: 0 3px 6px rgba(0, 0, 0, 0.15) !important;
                /* Softer shadow */
                margin-left: 15px !important;
                min-width: 120px !important;
                /* Slightly smaller min-width */
                transition: all 0.25s ease-in-out !important;
                /* Smoother transition */
                cursor: pointer !important;
                display: inline-flex;
                /* Align icon and text */
                align-items: center;
                justify-content: center;
                text-transform: uppercase;
                /* Optional: Uppercase text */
                letter-spacing: 0.5px;
                /* Optional: Add letter spacing */
            }

            /* Button icons */
            .form-builder-footer .btn i {
                margin-right: 8px !important;
                font-size: 1em;
                /* Match button font size */
                line-height: 1;
                /* Ensure icon aligns vertically */
            }

            /* Cancel button styling - Clear visual distinction */
            .form-builder-footer .btn-cancel {
                background-color: #6c757d !important;
                /* Bootstrap secondary color */
                color: white !important;
                box-shadow: 0 3px 6px rgba(108, 117, 125, 0.3) !important;
                /* Color-matched shadow */
            }

            .form-builder-footer .btn-cancel:hover,
            .form-builder-footer .btn-cancel:focus {
                background-color: #5a6268 !important;
                /* Darken */
                color: white !important;
                transform: translateY(-2px) !important;
                /* Lift effect */
                box-shadow: 0 5px 10px rgba(108, 117, 125, 0.4) !important;
                /* Enhanced shadow */
            }

            .form-builder-footer .btn-cancel:active {
                background-color: #545b62 !important;
                /* Even darker */
                transform: translateY(0) !important;
                /* Push down effect */
                box-shadow: 0 2px 4px rgba(108, 117, 125, 0.3) !important;
                /* Smaller shadow */
            }

            /* Save button styling - Clear visual distinction */
            .form-builder-footer .btn-save {
                background-color: #28a745 !important;
                /* Bootstrap success color */
                color: white !important;
                box-shadow: 0 3px 6px rgba(40, 167, 69, 0.3) !important;
                /* Color-matched shadow */
            }

            .form-builder-footer .btn-save:hover,
            .form-builder-footer .btn-save:focus {
                background-color: #218838 !important;
                /* Darken */
                color: white !important;
                transform: translateY(-2px) !important;
                /* Lift effect */
                box-shadow: 0 5px 10px rgba(40, 167, 69, 0.4) !important;
                /* Enhanced shadow */
            }

            .form-builder-footer .btn-save:active {
                background-color: #1e7e34 !important;
                /* Even darker */
                transform: translateY(0) !important;
                /* Push down effect */
                box-shadow: 0 2px 4px rgba(40, 167, 69, 0.3) !important;
                /* Smaller shadow */
            }



            /* Add space between form builder and page footer (Keep this rule) */
            .form-builder-container {
                margin-bottom: 40px !important;
            }

            /* Add a subtle animation to the icon on hover */
            .form-builder-footer .btn:hover i {
                transform: scale(1.1);
                transition: transform 0.2s ease-in-out;
            }
        </style>



        <div class="page-wrapper">
            <div class="container-fluid">

                <?php
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $pageTitle);
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-md-12">
                        <!-- Form Builder Container -->
                        <div class="form-builder-container">
                            <!-- Form Builder Header -->
                            <div class="form-builder-header">
                                <h4><?php echo $pageTitle; ?></h4>
                                <div>
                                    <button type="button" class="btn btn-light btn-sm mr-2" id="previewToggle" title="Toggle Preview">
                                        <i class="fas fa-eye"></i> Toggle Preview
                                    </button>
                                </div>
                            </div>

                            <!-- Form Builder Content -->
                            <div class="form-builder-content">
                                <!-- Form Builder Sidebar -->
                                <div class="form-builder-sidebar">
                                    <!-- Form Settings -->
                                    <div class="form-settings">
                                        <h5 class="section-title">Form Details</h5>
                                        <p class="section-description">Configure the basic settings for your form.</p>

                                        <div class="form-group">
                                            <label for="formName">Form Name <span class="required-indicator">*</span></label>
                                            <input type="text" class="form-control" id="formName" placeholder="Enter form name" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="formDescription">Description</label>
                                            <textarea class="form-control" id="formDescription" rows="3" placeholder="Enter form description"></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="formTheme">Form Theme</label>
                                            <select class="form-control" id="formTheme">
                                                <option value="default">Default</option>
                                                <option value="modern">Modern</option>
                                                <option value="classic">Classic</option>
                                                <option value="minimal">Minimal</option>
                                                <option value="dark">Dark Mode</option>
                                                <option value="corporate">Corporate</option>
                                                <option value="vibrant">Vibrant</option>
                                            </select>
                                        </div>
                                    </div>



                                    <div class="field-type-helper">
                                        <h5>Field Types Guide</h5>
                                        <div class="field-type-list">
                                            <div class="field-type-item">
                                                <div class="field-type-name">
                                                    <i class="fas fa-font"></i> Text Input
                                                </div>
                                                <div class="field-type-desc">
                                                    For short text answers like names, titles, or brief responses.
                                                </div>
                                            </div>

                                            <div class="field-type-item">
                                                <div class="field-type-name">
                                                    <i class="fas fa-paragraph"></i> Text Area
                                                </div>
                                                <div class="field-type-desc">
                                                    For longer text responses like comments, feedback or descriptions.
                                                </div>
                                            </div>

                                            <div class="field-type-item">
                                                <div class="field-type-name">
                                                    <i class="fas fa-hashtag"></i> Number
                                                </div>
                                                <div class="field-type-desc">
                                                    For numeric values only like age, quantity, or ratings.
                                                </div>
                                            </div>

                                            <div class="field-type-item">
                                                <div class="field-type-name">
                                                    <i class="fas fa-envelope"></i> Email
                                                </div>
                                                <div class="field-type-desc">
                                                    For collecting email addresses with validation.
                                                </div>
                                            </div>

                                            <div class="field-type-item">
                                                <div class="field-type-name">
                                                    <i class="fas fa-phone"></i> Phone Number
                                                </div>
                                                <div class="field-type-desc">
                                                    For collecting phone numbers in various formats.
                                                </div>
                                            </div>

                                            <div class="field-type-item">
                                                <div class="field-type-name">
                                                    <i class="fas fa-calendar-alt"></i> Date
                                                </div>
                                                <div class="field-type-desc">
                                                    For selecting dates using a calendar picker.
                                                </div>
                                            </div>

                                            <div class="field-type-item">
                                                <div class="field-type-name">
                                                    <i class="fas fa-list"></i> Dropdown
                                                </div>
                                                <div class="field-type-desc">
                                                    A menu where users select one option from a list.
                                                </div>
                                            </div>

                                            <div class="field-type-item">
                                                <div class="field-type-name">
                                                    <i class="fas fa-dot-circle"></i> Radio Buttons
                                                </div>
                                                <div class="field-type-desc">
                                                    A group of options where only one can be selected.
                                                </div>
                                            </div>

                                            <div class="field-type-item">
                                                <div class="field-type-name">
                                                    <i class="fas fa-check-square"></i> Checkboxes
                                                </div>
                                                <div class="field-type-desc">
                                                    A group of options where multiple can be selected.
                                                </div>
                                            </div>

                                            <div class="field-type-item">
                                                <div class="field-type-name">
                                                    <i class="fas fa-heading"></i> Section Heading
                                                </div>
                                                <div class="field-type-desc">
                                                    A title to organize your form into logical sections.
                                                </div>
                                            </div>

                                            <div class="field-type-item">
                                                <div class="field-type-name">
                                                    <i class="fas fa-code"></i> HTML Content
                                                </div>
                                                <div class="field-type-desc">
                                                    Custom text formatting, instructions, or other content.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Form Builder Main Area -->
                                <div class="form-builder-main">
                                    <!-- Form Structure -->
                                    <div class="form-structure" id="formStructure">
                                        <h5 class="section-title">Form Structure</h5>
                                        <p class="section-description">Organize your form by sections. Right-click on a section to add fields.</p>

                                        <button type="button" class="add-section-btn" id="addSectionBtn">
                                            <i class="fas fa-plus-circle"></i> Add New Section
                                        </button>

                                        <div id="formSections">
                                            <?php if (!$isCustom): ?>
                                                <!-- Standard Template - Contact Information Section -->
                                                <div class="form-section" data-section-id="contact_info">
                                                    <div class="form-section-header">
                                                        <h6 class="form-section-title">Contact Information</h6>
                                                        <div class="form-section-actions">
                                                            <button type="button" class="edit-section" title="Edit Section"><i class="fas fa-edit"></i></button>
                                                            <button type="button" class="delete-section" title="Delete Section"><i class="fas fa-trash"></i></button>
                                                        </div>
                                                    </div>

                                                    <ul class="form-fields-list sortable-fields">
                                                        <li class="field-item required" data-field-id="first_name" data-field-type="text">
                                                            <div class="field-item-header">
                                                                <h6 class="field-item-title">
                                                                    <i class="drag-handle fas fa-grip-lines"></i>
                                                                    First Name
                                                                </h6>
                                                                <div class="field-item-actions">
                                                                    <button type="button" class="edit-field" title="Edit Field"><i class="fas fa-edit"></i></button>
                                                                    <button type="button" class="delete-field" title="Delete Field"><i class="fas fa-trash"></i></button>
                                                                </div>
                                                            </div>
                                                            <div class="field-item-type">Text Input</div>
                                                        </li>

                                                        <li class="field-item required" data-field-id="last_name" data-field-type="text">
                                                            <div class="field-item-header">
                                                                <h6 class="field-item-title">
                                                                    <i class="drag-handle fas fa-grip-lines"></i>
                                                                    Last Name
                                                                </h6>
                                                                <div class="field-item-actions">
                                                                    <button type="button" class="edit-field" title="Edit Field"><i class="fas fa-edit"></i></button>
                                                                    <button type="button" class="delete-field" title="Delete Field"><i class="fas fa-trash"></i></button>
                                                                </div>
                                                            </div>
                                                            <div class="field-item-type">Text Input</div>
                                                        </li>

                                                        <li class="field-item required" data-field-id="email" data-field-type="email">
                                                            <div class="field-item-header">
                                                                <h6 class="field-item-title">
                                                                    <i class="drag-handle fas fa-grip-lines"></i>
                                                                    Email Address
                                                                </h6>
                                                                <div class="field-item-actions">
                                                                    <button type="button" class="edit-field" title="Edit Field"><i class="fas fa-edit"></i></button>
                                                                    <button type="button" class="delete-field" title="Delete Field"><i class="fas fa-trash"></i></button>
                                                                </div>
                                                            </div>
                                                            <div class="field-item-type">Email</div>
                                                        </li>

                                                        <li class="field-item" data-field-id="phone" data-field-type="tel">
                                                            <div class="field-item-header">
                                                                <h6 class="field-item-title">
                                                                    <i class="drag-handle fas fa-grip-lines"></i>
                                                                    Phone Number
                                                                </h6>
                                                                <div class="field-item-actions">
                                                                    <button type="button" class="edit-field" title="Edit Field"><i class="fas fa-edit"></i></button>
                                                                    <button type="button" class="delete-field" title="Delete Field"><i class="fas fa-trash"></i></button>
                                                                </div>
                                                            </div>
                                                            <div class="field-item-type">Phone Number</div>
                                                        </li>
                                                    </ul>

                                                    <button type="button" class="add-field-btn mt-3" data-section-id="contact_info">
                                                        <i class="fas fa-plus"></i> Add Field
                                                    </button>
                                                </div>

                                                <!-- Standard Template - Address Section -->
                                                <div class="form-section" data-section-id="address_info">
                                                    <div class="form-section-header">
                                                        <h6 class="form-section-title">Address Information</h6>
                                                        <div class="form-section-actions">
                                                            <button type="button" class="edit-section" title="Edit Section"><i class="fas fa-edit"></i></button>
                                                            <button type="button" class="delete-section" title="Delete Section"><i class="fas fa-trash"></i></button>
                                                        </div>
                                                    </div>

                                                    <ul class="form-fields-list sortable-fields">
                                                        <li class="field-item required" data-field-id="address_line1" data-field-type="text">
                                                            <div class="field-item-header">
                                                                <h6 class="field-item-title">
                                                                    <i class="drag-handle fas fa-grip-lines"></i>
                                                                    Address Line 1
                                                                </h6>
                                                                <div class="field-item-actions">
                                                                    <button type="button" class="edit-field" title="Edit Field"><i class="fas fa-edit"></i></button>
                                                                    <button type="button" class="delete-field" title="Delete Field"><i class="fas fa-trash"></i></button>
                                                                </div>
                                                            </div>
                                                            <div class="field-item-type">Text Input</div>
                                                        </li>

                                                        <li class="field-item" data-field-id="address_line2" data-field-type="text">
                                                            <div class="field-item-header">
                                                                <h6 class="field-item-title">
                                                                    <i class="drag-handle fas fa-grip-lines"></i>
                                                                    Address Line 2
                                                                </h6>
                                                                <div class="field-item-actions">
                                                                    <button type="button" class="edit-field" title="Edit Field"><i class="fas fa-edit"></i></button>
                                                                    <button type="button" class="delete-field" title="Delete Field"><i class="fas fa-trash"></i></button>
                                                                </div>
                                                            </div>
                                                            <div class="field-item-type">Text Input</div>
                                                        </li>

                                                        <li class="field-item required" data-field-id="city" data-field-type="text">
                                                            <div class="field-item-header">
                                                                <h6 class="field-item-title">
                                                                    <i class="drag-handle fas fa-grip-lines"></i>
                                                                    City
                                                                </h6>
                                                                <div class="field-item-actions">
                                                                    <button type="button" class="edit-field" title="Edit Field"><i class="fas fa-edit"></i></button>
                                                                    <button type="button" class="delete-field" title="Delete Field"><i class="fas fa-trash"></i></button>
                                                                </div>
                                                            </div>
                                                            <div class="field-item-type">Text Input</div>
                                                        </li>

                                                        <li class="field-item required" data-field-id="postcode" data-field-type="text">
                                                            <div class="field-item-header">
                                                                <h6 class="field-item-title">
                                                                    <i class="drag-handle fas fa-grip-lines"></i>
                                                                    Postcode
                                                                </h6>
                                                                <div class="field-item-actions">
                                                                    <button type="button" class="edit-field" title="Edit Field"><i class="fas fa-edit"></i></button>
                                                                    <button type="button" class="delete-field" title="Delete Field"><i class="fas fa-trash"></i></button>
                                                                </div>
                                                            </div>
                                                            <div class="field-item-type">Text Input</div>
                                                        </li>
                                                    </ul>

                                                    <button type="button" class="add-field-btn mt-3" data-section-id="address_info">
                                                        <i class="fas fa-plus"></i> Add Field
                                                    </button>
                                                </div>
                                            <?php else: ?>
                                                <!-- Custom Template - Empty starting point -->
                                                <div class="empty-placeholder">
                                                    <i class="fas fa-arrow-up fa-2x mb-3"></i>
                                                    <p>Start by adding a section to your form</p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <!-- Form Preview -->
                                    <div class="form-preview" id="formPreview">
                                        <div class="form-preview-header">
                                            <h5 class="form-preview-title">Form Preview</h5>
                                            <div>
                                                <button type="button" class="btn btn-sm btn-outline-secondary" id="refreshPreview" title="Refresh Preview">
                                                    <i class="fas fa-sync-alt"></i> Refresh
                                                </button>
                                            </div>
                                        </div>

                                        <div class="form-preview-content">
                                            <div class="preview-form">
                                                <h2 id="previewFormName">Expression of Interest Form</h2>
                                                <p id="previewFormDescription" class="text-muted mb-4">Please fill out the form below to express your interest.</p>

                                                <div id="previewFormContent">
                                                    <?php if (!$isCustom): ?>
                                                        <!-- Standard Template Preview - with clean inputs (no icons) -->
                                                        <h3>Contact Information</h3>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="preview_first_name">First Name <span class="required-indicator">*</span></label>
                                                                    <input type="text" class="form-control" id="preview_first_name" placeholder="Enter your first name" required disabled>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="preview_last_name">Last Name <span class="required-indicator">*</span></label>
                                                                    <input type="text" class="form-control" id="preview_last_name" placeholder="Enter your last name" required disabled>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="preview_email">Email Address <span class="required-indicator">*</span></label>
                                                                    <input type="email" class="form-control" id="preview_email" placeholder="Enter your email address" required disabled>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="preview_phone">Phone Number</label>
                                                                    <input type="tel" class="form-control" id="preview_phone" placeholder="Enter your phone number" disabled>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <h3>Address Information</h3>
                                                        <div class="form-group">
                                                            <label for="preview_address_line1">Address Line 1 <span class="required-indicator">*</span></label>
                                                            <input type="text" class="form-control" id="preview_address_line1" placeholder="Enter your street address" required disabled>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="preview_address_line2">Address Line 2</label>
                                                            <input type="text" class="form-control" id="preview_address_line2" placeholder="Apartment, suite, unit, building, floor, etc." disabled>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="preview_city">City <span class="required-indicator">*</span></label>
                                                                    <input type="text" class="form-control" id="preview_city" placeholder="Enter your city" required disabled>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="preview_postcode">Postcode <span class="required-indicator">*</span></label>
                                                                    <input type="text" class="form-control" id="preview_postcode" placeholder="Enter your postcode" required disabled>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php else: ?>
                                                        <!-- Custom Template Preview - Empty starting point -->
                                                        <div class="empty-placeholder">
                                                            <i class="fas fa-eye fa-2x mb-3"></i>
                                                            <p>Form preview will appear here as you build your form</p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>

                                                <div class="text-center mt-4">
                                                    <button type="button" class="btn btn-primary" disabled>
                                                        <i class="fas fa-paper-plane mr-2"></i> Submit Form
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Form Builder Footer -->
                            <div class="form-builder-footer">
                                <button type="button" class="btn btn-cancel btn-new" id="cancelBtn">
                                    <i class="fas fa-times mr-2"></i> Cancel
                                </button>
                                <button type="button" class="btn btn-save btn-new" id="saveFormBtn">
                                    <i class="fas fa-save mr-2"></i> Save Form
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>





    <!-- Scripts -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="assets/node_modules/jqueryui/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <script src="dist/js/custom.min.js"></script>

    <script>
        // Make sure these are defined globally for SweetAlert modals
        window.removeOption = function(optionId) {
            // Don't remove if this is the last option
            if ($('#optionsListSA .option-row').length > 1) {
                $(`#${optionId}`).remove();
            } else {
                Swal.fire({
                    title: 'Cannot Remove',
                    text: 'You need at least one option',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
            }
        };



        window.handleFieldTypeChange = function() {
            const fieldType = $('#fieldTypeSA').val();

            // Show/hide options container
            if (['select', 'radio', 'checkbox'].includes(fieldType)) {
                $('#optionsContainerSA').show();

                // Add default options if none exist
                if ($('#optionsListSA .option-row').length === 0) {
                    $('#optionsListSA').html(`
                    <div class="option-row form-row mb-2 align-items-center" id="option_0">
                        <div class="col-5">
                            <input type="text" class="form-control option-text" placeholder="Option Text" value="Option 1">
                        </div>
                        <div class="col-5">
                            <input type="text" class="form-control option-value" placeholder="Option Value" value="option1">
                        </div>
                        <div class="col-2">
                            <button type="button" class="btn btn-sm btn-danger remove-option" onclick="removeOption('option_0')">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="option-row form-row mb-2 align-items-center" id="option_1">
                        <div class="col-5">
                            <input type="text" class="form-control option-text" placeholder="Option Text" value="Option 2">
                        </div>
                        <div class="col-5">
                            <input type="text" class="form-control option-value" placeholder="Option Value" value="option2">
                        </div>
                        <div class="col-2">
                            <button type="button" class="btn btn-sm btn-danger remove-option" onclick="removeOption('option_1')">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                `);
                }
            } else {
                $('#optionsContainerSA').hide();
            }

            // Show/hide HTML container
            if (['section', 'html'].includes(fieldType)) {
                $('#htmlContainerSA').show();
                $('.placeholderContainer').hide();
            } else {
                $('#htmlContainerSA').hide();
                $('.placeholderContainer').show();
            }
        };


        // Update the window.addNewOption function to handle the simplified option interface
        window.addNewOption = function() {
            const optionIndex = $('#optionsListSA .option-row').length;
            const defaultText = `Option ${optionIndex + 1}`;
            const defaultValue = defaultText.toLowerCase().replace(/\s+/g, '_');

            $('#optionsListSA').append(`
            <div class="option-row form-row mb-2 align-items-center" id="option_${optionIndex}">
                <div class="col-10">
                    <input type="text" class="form-control option-text" placeholder="Option Text" value="${defaultText}" oninput="updateOptionValue(this)">
                    <input type="hidden" class="option-value" value="${defaultValue}">
                </div>
                <div class="col-2">
                    <button type="button" class="btn btn-sm btn-danger remove-option" onclick="removeOption('option_${optionIndex}')">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `);
        };


        // Add the updateOptionValue function to automatically update the hidden value field
        window.updateOptionValue = function(textInput) {
            const optionText = $(textInput).val().trim();
            const optionValue = optionText.toLowerCase().replace(/\s+/g, '_');
            $(textInput).siblings('.option-value').val(optionValue);
        };



        $(document).ready(function() {


            // Initialize variables - THIS MUST COME FIRST
            let formData = {
                id: null,
                name: "",
                description: "",
                theme: "default",
                type: "custom", // Default to custom type
                sections: []
            };

            // Generate unique IDs
            let sectionCounter = 0;
            let fieldCounter = 0;

            // Context menu for field types
            let contextMenu = null;
            let contextMenuTarget = null;

            // Get the form type from PHP
            let formType = '<?php echo $formType; ?>';
            formData.type = formType;

            // Initialize pre-defined sections for standard template
            if (formType === 'standard') {
                formData.sections = [{
                        id: "contact_info",
                        title: "Contact Information",
                        description: "",
                        fields: [{
                                id: "first_name",
                                label: "First Name",
                                type: "text",
                                placeholder: "Enter your first name",
                                helpText: "",
                                required: true,
                                options: [],
                                fullWidth: false
                            },
                            {
                                id: "last_name",
                                label: "Last Name",
                                type: "text",
                                placeholder: "Enter your last name",
                                helpText: "",
                                required: true,
                                options: [],
                                fullWidth: false
                            },
                            {
                                id: "email",
                                label: "Email Address",
                                type: "email",
                                placeholder: "Enter your email address",
                                helpText: "",
                                required: true,
                                options: [],
                                fullWidth: false
                            },
                            {
                                id: "phone",
                                label: "Phone Number",
                                type: "tel",
                                placeholder: "Enter your phone number",
                                helpText: "",
                                required: false,
                                options: [],
                                fullWidth: false
                            }
                        ]
                    },
                    {
                        id: "address_info",
                        title: "Address Information",
                        description: "",
                        fields: [{
                                id: "address_line1",
                                label: "Address Line 1",
                                type: "text",
                                placeholder: "Enter your street address",
                                helpText: "",
                                required: true,
                                options: [],
                                fullWidth: true
                            },
                            {
                                id: "address_line2",
                                label: "Address Line 2",
                                type: "text",
                                placeholder: "Apartment, suite, unit, building, floor, etc.",
                                helpText: "",
                                required: false,
                                options: [],
                                fullWidth: true
                            },
                            {
                                id: "city",
                                label: "City",
                                type: "text",
                                placeholder: "Enter your city",
                                helpText: "",
                                required: true,
                                options: [],
                                fullWidth: false
                            },
                            {
                                id: "postcode",
                                label: "Postcode",
                                type: "text",
                                placeholder: "Enter your postcode",
                                helpText: "",
                                required: true,
                                options: [],
                                fullWidth: false
                            }
                        ]
                    }
                ];
            }

            // Initialize sortable sections and fields
            makeSectionsSortable();
            makeFieldsSortable();

            // Initial update of preview
            updatePreview();

            // Initialize preview toggle
            $("#previewToggle").click(function() {
                $("#formPreview").toggleClass("d-none");
                $(this).find("i").toggleClass("fa-eye fa-eye-slash");
                if ($(this).find("i").hasClass("fa-eye")) {
                    $(this).attr("title", "Show Preview");
                } else {
                    $(this).attr("title", "Hide Preview");
                }
            });

            // Form name and description change events
            $("#formName").on("input", function() {
                formData.name = $(this).val();
                $("#previewFormName").text(formData.name || "Expression of Interest Form");
            });

            $("#formDescription").on("input", function() {
                formData.description = $(this).val();
                $("#previewFormDescription").text(formData.description || "Please fill out the form below to express your interest.");
            });

            // Form theme change event
            $("#formTheme").change(function() {
                formData.theme = $(this).val();
                applyFormTheme(formData.theme);
                updatePreview();
            });

            // Add section button click event
            $("#addSectionBtn").click(function() {
                openSectionModal();
            });

            // Edit section button click event
            $(document).on("click", ".edit-section", function() {
                const sectionId = $(this).closest(".form-section").data("section-id");
                const section = getSectionById(sectionId);

                if (section) {
                    openSectionModal(section);
                }
            });

            // Delete section button click event
            $(document).on("click", ".delete-section", function() {
                const sectionId = $(this).closest(".form-section").data("section-id");

                // Confirmation dialog
                Swal.fire({
                    title: 'Delete Section',
                    text: "Are you sure you want to delete this section? All fields in this section will also be deleted.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        deleteSection(sectionId);
                        updatePreview();
                    }
                });
            });

            // Add field button click event
            $(document).on("click", ".add-field-btn", function() {
                const sectionId = $(this).data("section-id");
                showFieldTypeContextMenu($(this), sectionId);
            });

            // Context menu for adding fields
            // Function to show field type context menu - FIXED VERSION
            function showFieldTypeContextMenu(target, sectionId) {
                // Remove any existing context menu
                removeContextMenu();

                // Create context menu with proper z-index and positioning
                contextMenu = $('<div class="context-menu" style="position: absolute; z-index: 9999;"></div>');

                // Add title
                contextMenu.append('<div class="context-menu-title">Add Field Type</div>');

                // Add menu items
                const menuItems = $('<ul class="context-menu-items"></ul>');

                // Define field types (excluding file upload)
                const fieldTypes = [{
                        type: 'text',
                        icon: 'fas fa-font',
                        label: 'Text Input'
                    },
                    {
                        type: 'textarea',
                        icon: 'fas fa-paragraph',
                        label: 'Text Area'
                    },
                    {
                        type: 'email',
                        icon: 'fas fa-envelope',
                        label: 'Email'
                    },
                    {
                        type: 'tel',
                        icon: 'fas fa-phone',
                        label: 'Phone Number'
                    },
                    {
                        type: 'number',
                        icon: 'fas fa-hashtag',
                        label: 'Number'
                    },
                    {
                        type: 'date',
                        icon: 'fas fa-calendar-alt',
                        label: 'Date'
                    },
                    {
                        type: 'select',
                        icon: 'fas fa-list',
                        label: 'Dropdown'
                    },
                    {
                        type: 'radio',
                        icon: 'fas fa-dot-circle',
                        label: 'Radio Buttons'
                    },
                    {
                        type: 'checkbox',
                        icon: 'fas fa-check-square',
                        label: 'Checkboxes'
                    },
                    {
                        type: 'section',
                        icon: 'fas fa-heading',
                        label: 'Section Heading'
                    },
                    {
                        type: 'html',
                        icon: 'fas fa-code',
                        label: 'HTML Content'
                    }
                ];

                // Add field types to context menu
                fieldTypes.forEach(fieldType => {
                    const menuItem = $(`
            <li class="context-menu-item" data-type="${fieldType.type}">
                <i class="${fieldType.icon}"></i> ${fieldType.label}
            </li>
        `);

                    menuItem.click(function() {
                        openFieldModal(null, fieldType.type, sectionId);
                        removeContextMenu();
                    });

                    menuItems.append(menuItem);
                });

                contextMenu.append(menuItems);

                // First add the menu to the body so we can calculate its size
                $('body').append(contextMenu);

                // Get position of the target element
                const targetPos = target.offset();
                const targetHeight = target.outerHeight();

                // Calculate dimensions
                const menuWidth = contextMenu.outerWidth();
                const menuHeight = contextMenu.outerHeight();
                const windowWidth = $(window).width();
                const windowHeight = $(window).height();
                const scrollTop = $(window).scrollTop();

                // Calculate initial position (below the target element)
                let top = targetPos.top + targetHeight + 5;
                let left = targetPos.left;

                // Adjust horizontal position if it would go off-screen
                if (left + menuWidth > windowWidth) {
                    left = windowWidth - menuWidth - 10;
                }

                // Make sure left is never negative
                if (left < 10) {
                    left = 10;
                }

                // Adjust vertical position if it would go off-screen
                if (top + menuHeight > windowHeight + scrollTop) {
                    // Position menu above the target instead
                    top = targetPos.top - menuHeight - 5;
                }

                // Make sure top is never above the visible area
                if (top < scrollTop + 10) {
                    top = scrollTop + 10;
                }

                // Position the menu
                contextMenu.css({
                    top: top + 'px',
                    left: left + 'px'
                });

                // Store the current context menu target
                contextMenuTarget = target;

                // Add click event to document to close menu when clicking outside
                setTimeout(() => {
                    $(document).one('click', function(e) {
                        if (!$(e.target).closest('.context-menu').length) {
                            removeContextMenu();
                        }
                    });
                }, 0);

                // Add console logging to help debug
                console.log("Context menu created", {
                    targetPos: targetPos,
                    menuPosition: {
                        top: top,
                        left: left
                    },
                    menuSize: {
                        width: menuWidth,
                        height: menuHeight
                    },
                    sectionId: sectionId
                });
            }

            // Function to handle right-click on section - FIXED VERSION
            $(document).on("contextmenu", ".form-section", function(e) {
                console.log("Right-click detected on section");
                e.preventDefault();
                const sectionId = $(this).data("section-id");

                // Create a temporary target at the mouse position
                const tempTarget = $('<div></div>').css({
                    position: 'absolute',
                    top: e.pageY - 10,
                    left: e.pageX - 10,
                    width: 20,
                    height: 20
                }).appendTo('body');

                // Show context menu at click position
                showFieldTypeContextMenu(tempTarget, sectionId);

                // Remove the temporary target after showing the menu
                setTimeout(() => {
                    tempTarget.remove();
                }, 100);
            });

            // Function to remove context menu
            function removeContextMenu() {
                if (contextMenu) {
                    contextMenu.remove();
                    contextMenu = null;
                    contextMenuTarget = null;
                }
            }

            // Right-click on section to add field
            $(document).on("contextmenu", ".form-section", function(e) {
                e.preventDefault();
                const sectionId = $(this).data("section-id");

                // Create a temporary target at the mouse position
                const tempTarget = $('<div></div>').css({
                    position: 'absolute',
                    top: e.pageY - 10,
                    left: e.pageX - 10,
                    width: 20,
                    height: 20
                }).appendTo('body');

                showFieldTypeContextMenu(tempTarget, sectionId);

                // Remove the temporary target after showing the menu
                setTimeout(() => {
                    tempTarget.remove();
                }, 100);
            });

            // Edit field button click event
            $(document).on("click", ".edit-field", function() {
                const fieldId = $(this).closest(".field-item").data("field-id");
                const sectionId = $(this).closest(".form-section").data("section-id");
                const field = getFieldById(sectionId, fieldId);

                if (field) {
                    openFieldModal(field, field.type, sectionId);
                }
            });

            // Delete field button click event
            $(document).on("click", ".delete-field", function() {
                const fieldId = $(this).closest(".field-item").data("field-id");
                const sectionId = $(this).closest(".form-section").data("section-id");

                // Confirmation dialog
                Swal.fire({
                    title: 'Delete Field',
                    text: "Are you sure you want to delete this field?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        deleteField(sectionId, fieldId);
                        updatePreview();
                    }
                });
            });

            // Cancel button click event
            $("#cancelBtn").click(function() {
                // Confirmation dialog
                Swal.fire({
                    title: 'Discard Changes',
                    text: "Are you sure you want to discard your changes?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, discard changes'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'eoi-builder.php';
                    }
                });
            });


            // Update saveFormBtn click event handler to include styling information
            $("#saveFormBtn").click(function() {
                // Validate form name
                if (!formData.name) {
                    // Show validation error
                    Swal.fire({
                        title: 'Validation Error',
                        text: 'Please enter a form name',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                // Validate sections
                if (formData.sections.length === 0) {
                    // Show validation error
                    Swal.fire({
                        title: 'Validation Error',
                        text: 'Please add at least one section to your form',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                // Show loading state
                const saveBtn = $(this);
                const originalText = saveBtn.html();
                saveBtn.html('<i class="fa fa-spinner fa-spin"></i> Saving...');
                saveBtn.prop('disabled', true);

                // Generate the form HTML
                const formHtml = generateFormHtml();

                // Generate CSS for the selected theme
                const formCss = generateThemeCSS(formData.theme);

                // Generate styling object for configuration
                const formStyling = generateStylingObject(formData.theme);

                // Save the form data
                $.ajax({
                    url: 'ajax/EOI-Builder/save-eoi.php',
                    type: 'POST',
                    data: JSON.stringify({
                        name: formData.name,
                        details: formData.description,
                        form_type: formData.type,
                        form_theme: formData.theme,
                        form_data: JSON.stringify(formData),
                        form_html: formHtml,
                        form_css: formCss,
                        form_styling: JSON.stringify(formStyling)
                    }),
                    contentType: 'application/json',
                    dataType: 'json',
                    success: function(response) {
                        saveBtn.html(originalText);
                        saveBtn.prop('disabled', false);

                        if (response.success) {
                            Swal.fire({
                                title: 'Success!',
                                text: 'Form has been saved successfully.',
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                window.location.href = 'eoi-builder.php';
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: response.message || 'Failed to save form.',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        saveBtn.html(originalText);
                        saveBtn.prop('disabled', false);

                        Swal.fire({
                            title: 'Error',
                            text: 'An error occurred while saving the form: ' + error,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });



            // Refresh preview button click event
            $("#refreshPreview").click(function() {
                updatePreview();
            });

            // Function to make sections sortable
            function makeSectionsSortable() {
                $("#formSections").sortable({
                    handle: '.form-section-header',
                    placeholder: 'ui-sortable-placeholder',
                    animation: 150,
                    delay: 150,
                    start: function(event, ui) {
                        ui.item.addClass('section-dragging');
                    },
                    stop: function(event, ui) {
                        ui.item.removeClass('section-dragging');
                        // Update section order in formData
                        $("#formSections .form-section").each(function(index) {
                            const sectionId = $(this).data("section-id");
                            const section = getSectionById(sectionId);
                            if (section) {
                                section.order = index;
                            }
                        });
                        updatePreview();
                    }
                });
            }

            // Function to make fields sortable
            function makeFieldsSortable() {
                $(".sortable-fields").sortable({
                    handle: '.drag-handle',
                    placeholder: 'ui-sortable-placeholder',
                    connectWith: '.sortable-fields',
                    tolerance: "pointer",
                    cursor: "move",
                    opacity: 0.7,
                    delay: 150,
                    helper: function(e, item) {
                        // Create a custom helper that maintains width
                        var helper = $(item).clone();
                        helper.width($(item).width());
                        return helper;
                    },
                    start: function(event, ui) {
                        $(ui.item).addClass('being-dragged');
                        // Store original section
                        ui.item.data("original-section", ui.item.closest(".form-section").data("section-id"));
                    },
                    stop: function(event, ui) {
                        $(ui.item).removeClass('being-dragged');

                        // Get the field and section IDs
                        const fieldId = ui.item.data("field-id");
                        const originalSectionId = ui.item.data("original-section");
                        const newSectionId = ui.item.closest(".form-section").data("section-id");

                        // Update data structure
                        if (originalSectionId !== newSectionId) {
                            moveFieldBetweenSections(fieldId, originalSectionId, newSectionId);
                            ui.item.data("original-section", newSectionId);
                        }

                        updateFieldOrder();
                        updatePreview();
                    }
                });
            }

            // Function to update field order
            function updateFieldOrder() {
                // Update field order for all sections
                $(".form-section").each(function() {
                    const sectionId = $(this).data("section-id");
                    const section = getSectionById(sectionId);

                    if (section) {
                        const newFieldsOrder = [];

                        $(this).find(".field-item").each(function() {
                            const fieldId = $(this).data("field-id");
                            const field = section.fields.find(f => f.id === fieldId);

                            if (field) {
                                newFieldsOrder.push(field);
                            }
                        });

                        // Update section fields with new order
                        if (newFieldsOrder.length > 0) {
                            section.fields = newFieldsOrder;
                        }
                    }
                });
            }

            // Function to move fields between sections
            function moveFieldBetweenSections(fieldId, originalSectionId, newSectionId) {
                // Get the sections
                const originalSection = getSectionById(originalSectionId);
                const newSection = getSectionById(newSectionId);

                if (!originalSection || !newSection) return;

                // Find the field in the original section
                const fieldIndex = originalSection.fields.findIndex(f => f.id === fieldId);

                if (fieldIndex === -1) return;

                // Get the field data
                const fieldData = originalSection.fields[fieldIndex];

                // Remove from original section
                originalSection.fields.splice(fieldIndex, 1);

                // Add to new section
                newSection.fields.push(fieldData);
            }

            // Function to apply form theme
            function applyFormTheme(theme) {
                const previewForm = $('.preview-form'); // Target the preview container

                // List all possible theme classes (including new ones)
                const themeClasses = [
                    'theme-default',
                    'theme-modern',
                    'theme-classic',
                    'theme-minimal',
                    'theme-dark',
                    'theme-corporate',
                    'theme-vibrant'
                    // Add any future theme classes here
                ];

                // Remove all existing theme classes from the preview container
                previewForm.removeClass(themeClasses.join(' '));

                // Add the selected theme class
                if (theme && theme !== 'default') {
                    previewForm.addClass('theme-' + theme);
                } else {
                    // Apply default theme class if 'default' or no theme is selected
                    previewForm.addClass('theme-default');
                }

                // No more inline styling needed here - CSS classes handle it.
                console.log("Applied theme class:", theme ? 'theme-' + theme : 'theme-default');
            }


            // Function to open section modal with SweetAlert - improved styling
            function openSectionModal(section = null) {
                const isEditMode = section !== null;
                const modalTitle = isEditMode ? "Edit Section" : "Add New Section";

                Swal.fire({
                    title: modalTitle,
                    html: `
                <form id="sectionFormSA" class="custom-swal-form">
                    <input type="hidden" id="sectionIdSA" value="${section ? section.id : ''}">
                    <input type="hidden" id="editModeSA" value="${isEditMode ? '1' : '0'}">
                    
                    <div class="form-group">
                        <label for="sectionTitleSA">Section Title <span class="required-indicator">*</span></label>
                        <input type="text" class="form-control" id="sectionTitleSA" placeholder="Enter section title" value="${section ? section.title : ''}" required>
                    </div>
                    
                    <div class="form-group mt-3">
                        <label for="sectionDescriptionSA">Section Description</label>
                        <textarea class="form-control" id="sectionDescriptionSA" rows="3" placeholder="Enter section description">${section ? section.description || '' : ''}</textarea>
                        <small class="form-text text-muted">Optional description to provide additional context for this section.</small>
                    </div>
                </form>
            `,
                    showCancelButton: true,
                    confirmButtonText: "Save Section",
                    cancelButtonText: "Cancel",
                    buttonsStyling: true,
                    customClass: {
                        popup: 'custom-swal-modal',
                        confirmButton: 'btn btn-primary',
                        cancelButton: 'btn btn-secondary'
                    },
                    preConfirm: () => {
                        // Validate title
                        const sectionTitle = $('#sectionTitleSA').val();
                        if (!sectionTitle) {
                            Swal.showValidationMessage('Please enter a section title');
                            return false;
                        }
                        return {
                            id: $('#sectionIdSA').val() || "section_" + (++sectionCounter),
                            title: sectionTitle,
                            description: $('#sectionDescriptionSA').val(),
                            isEdit: $('#editModeSA').val() === '1'
                        };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const {
                            id,
                            title,
                            description,
                            isEdit
                        } = result.value;

                        if (isEdit) {
                            updateSection(id, title, description);
                        } else {
                            addSection(id, title, description);
                        }

                        updatePreview();
                    }
                });
            }

            function openFieldModal(field = null, fieldType = "text", sectionId = "") {
                const isEditMode = field !== null;
                const modalTitle = isEditMode ? "Edit Field" : "Add New Field";

                // Make sure to increment fieldCounter for new fields
                if (!field) {
                    fieldCounter++; // Increment counter for new fields
                }

                // Field type help text
                const fieldTypeHelp = {
                    "text": "A basic single-line text input for collecting short text responses like names or short answers.",
                    "textarea": "A multi-line text area for longer responses like comments, feedback, or descriptions.",
                    "number": "A field that only accepts numeric values, useful for quantities, ages, or other numeric data.",
                    "email": "A field specifically formatted for email addresses with built-in validation.",
                    "tel": "A field for phone numbers that displays the appropriate keyboard on mobile devices.",
                    "date": "A date picker that allows users to select a date from a calendar interface.",
                    "select": "A dropdown menu that allows users to select a single option from a list.",
                    "radio": "A set of options where users can select only one choice from the group.",
                    "checkbox": "A set of options where users can select multiple choices from the group.",
                    "section": "Adds a heading or title to visually separate sections of your form.",
                    "html": "For adding custom HTML content, instructions, or formatting to your form."
                };

                // Create options HTML if applicable, BUT with simplified interface (text only, values auto-generated)
                let optionsHTML = '';
                if (field && ['select', 'radio', 'checkbox'].includes(field.type) && field.options) {
                    field.options.forEach((option, index) => {
                        optionsHTML += `
                <div class="option-row form-row mb-2 align-items-center" id="option_${index}">
                    <div class="col-10">
                        <input type="text" class="form-control option-text" placeholder="Option Text" value="${option.text}">
                        <input type="hidden" class="option-value" value="${option.value}">
                    </div>
                    <div class="col-2">
                        <button type="button" class="btn btn-sm btn-danger remove-option" onclick="removeOption('option_${index}')">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `;
                    });
                } else if (['select', 'radio', 'checkbox'].includes(fieldType)) {
                    // Add default options with simplified interface
                    optionsHTML = `
            <div class="option-row form-row mb-2 align-items-center" id="option_0">
                <div class="col-10">
                    <input type="text" class="form-control option-text" placeholder="Option Text" value="Option 1">
                    <input type="hidden" class="option-value" value="option1">
                </div>
                <div class="col-2">
                    <button type="button" class="btn btn-sm btn-danger remove-option" onclick="removeOption('option_0')">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="option-row form-row mb-2 align-items-center" id="option_1">
                <div class="col-10">
                    <input type="text" class="form-control option-text" placeholder="Option Text" value="Option 2">
                    <input type="hidden" class="option-value" value="option2">
                </div>
                <div class="col-2">
                    <button type="button" class="btn btn-sm btn-danger remove-option" onclick="removeOption('option_1')">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
                }

                // Main form HTML - improved styling and added help text
                const formHTML = `
        <form id="fieldFormSA" class="custom-swal-form">
            <input type="hidden" id="fieldIdSA" value="${field ? field.id : ''}">
            <input type="hidden" id="fieldEditModeSA" value="${isEditMode ? '1' : '0'}">
            <input type="hidden" id="fieldSectionSA" value="${sectionId}">

            <div class="form-group">
                <label for="fieldLabelSA">Field Label/Question <span class="required-indicator">*</span></label>
                <input type="text" class="form-control" id="fieldLabelSA" placeholder="Enter field label or question" value="${field ? field.label : ''}" required>
                <small class="form-text text-muted">This is the text that appears above the field (e.g., "First Name", "Comments", "Select Your Options")</small>
            </div>

            <div class="form-group mt-3">
                <label for="fieldTypeSA">Field Type <span class="required-indicator">*</span></label>
                <select class="form-control" id="fieldTypeSA" required onchange="handleFieldTypeChange()">
                    <option value="">Select field type</option>
                    <option value="text" ${fieldType === 'text' ? 'selected' : ''}>Text Input</option>
                    <option value="textarea" ${fieldType === 'textarea' ? 'selected' : ''}>Text Area</option>
                    <option value="number" ${fieldType === 'number' ? 'selected' : ''}>Number</option>
                    <option value="email" ${fieldType === 'email' ? 'selected' : ''}>Email</option>
                    <option value="tel" ${fieldType === 'tel' ? 'selected' : ''}>Telephone</option>
                    <option value="date" ${fieldType === 'date' ? 'selected' : ''}>Date Picker</option>
                    <option value="select" ${fieldType === 'select' ? 'selected' : ''}>Dropdown Select</option>
                    <option value="radio" ${fieldType === 'radio' ? 'selected' : ''}>Radio Buttons</option>
                    <option value="checkbox" ${fieldType === 'checkbox' ? 'selected' : ''}>Checkboxes</option>
                    <option value="section" ${fieldType === 'section' ? 'selected' : ''}>Section Heading</option>
                    <option value="html" ${fieldType === 'html' ? 'selected' : ''}>HTML Content</option>
                </select>
                <small class="form-text text-muted" id="fieldTypeHelp">${fieldTypeHelp[fieldType] || 'Please select a field type'}</small>
            </div>

            <div class="form-group mt-3 placeholderContainer" ${['section', 'html'].includes(fieldType) ? 'style="display:none"' : ''}>
                <label for="fieldPlaceholderSA">Placeholder Text</label>
                <input type="text" class="form-control" id="fieldPlaceholderSA" placeholder="Enter placeholder text" value="${field ? field.placeholder || '' : ''}">
                <small class="form-text text-muted">Text that appears inside the field before the user enters a value (e.g., "Enter your email")</small>
            </div>

            <div class="form-group mt-3">
                <label for="fieldHelpSA">Help Text</label>
                <textarea class="form-control" id="fieldHelpSA" rows="2" placeholder="Enter help text or instructions">${field ? field.helpText || '' : ''}</textarea>
                <small class="form-text text-muted">Additional information shown below the field to help users fill it out correctly</small>
            </div>

            <div class="form-check mt-3">
                <input type="checkbox" class="form-check-input" id="fieldRequiredSA" ${field && field.required ? 'checked' : ''}>
                <label class="form-check-label" for="fieldRequiredSA">Required Field</label>
                <small class="form-text text-muted d-block">Check this box if the user must fill out this field to submit the form</small>
            </div>

            <!-- Options for select, radio, and checkbox types - SIMPLIFIED: text only, values auto-generated -->
            <div id="optionsContainerSA" class="field-options-container" ${['select', 'radio', 'checkbox'].includes(fieldType) ? '' : 'style="display: none;"'}>
                <h5 class="mt-3">Options</h5>
                <p class="text-muted mb-3">
                    ${fieldType === 'select' ? 'Add dropdown options for users to choose from. Values will be automatically generated.' : ''}
                    ${fieldType === 'radio' ? 'Add radio button options where users can select only one choice. Values will be automatically generated.' : ''}
                    ${fieldType === 'checkbox' ? 'Add checkbox options where users can select multiple choices. Values will be automatically generated.' : ''}
                </p>

                <div id="optionsListSA">
                    ${optionsHTML}
                </div>

                <button type="button" class="add-option-btn" onclick="addNewOption()">
                    <i class="fas fa-plus-circle"></i> Add Option
                </button>
            </div>

            <!-- HTML Content for section and html types -->
            <div id="htmlContainerSA" class="mt-4" ${['section', 'html'].includes(fieldType) ? '' : 'style="display: none;"'}>
                <div class="form-group">
                    <label for="htmlContentSA">HTML Content</label>
                    <textarea class="form-control" id="htmlContentSA" rows="5" placeholder="Enter HTML content">${field && field.htmlContent ? field.htmlContent : ''}</textarea>
                    <small class="form-text text-muted">
                        ${fieldType === 'section' ? 'Additional content to display under the section heading (optional)' : ''}
                        ${fieldType === 'html' ? 'Custom HTML content to display in the form, like instructions or formatting' : ''}
                    </small>
                </div>
            </div>

            <!-- Additional Field Options -->
            <div class="form-group mt-4">
                <label>Additional Options</label>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="fieldFullWidthSA" ${field && field.fullWidth ? 'checked' : ''}>
                    <label class="form-check-label" for="fieldFullWidthSA">Full Width (spans entire row)</label>
                    <small class="form-text text-muted d-block">Check this to make the field take up the full width of the form</small>
                </div>
            </div>
        </form>
    `;



                // Create and show the SweetAlert modal
                Swal.fire({
                    title: modalTitle,
                    html: formHTML,
                    width: '800px',
                    showCancelButton: true,
                    confirmButtonText: "Save Field",
                    cancelButtonText: "Cancel",
                    buttonsStyling: true,
                    customClass: {
                        popup: 'custom-swal-modal',
                        confirmButton: 'btn btn-primary',
                        cancelButton: 'btn btn-secondary'
                    },
                    didOpen: () => {
                        // Initialize any event handlers needed for the form
                        handleFieldTypeChange();

                        // Add event handler to update field type help text when changing field type
                        $('#fieldTypeSA').on('change', function() {
                            const selectedType = $(this).val();
                            $('#fieldTypeHelp').text(fieldTypeHelp[selectedType] || 'Please select a field type');
                        });

                        // Add event handlers to auto-update option values when text changes
                        $('#optionsListSA').on('input', '.option-text', function() {
                            updateOptionValue(this);
                        });
                    },
                    preConfirm: () => {
                        // Validate required fields
                        const fieldLabel = $('#fieldLabelSA').val();
                        const fieldType = $('#fieldTypeSA').val();

                        if (!fieldLabel || !fieldType) {
                            Swal.showValidationMessage('Please fill in all required fields');
                            return false;
                        }

                        // Get options if applicable - use the simpler approach where values are derived from text
                        let options = [];
                        if (['select', 'radio', 'checkbox'].includes(fieldType)) {
                            let optionsValid = true;

                            $('#optionsListSA .option-row').each(function() {
                                const optionText = $(this).find('.option-text').val().trim();
                                const optionValue = $(this).find('.option-value').val().trim();

                                if (!optionText) {
                                    optionsValid = false;
                                    return false; // break the loop
                                }

                                options.push({
                                    text: optionText,
                                    value: optionValue // Using the value from hidden input
                                });
                            });

                            if (!optionsValid) {
                                Swal.showValidationMessage('Please fill in all option text fields');
                                return false;
                            }
                        }

                        return {
                            id: $('#fieldIdSA').val() || "field_" + fieldCounter,
                            label: fieldLabel,
                            type: fieldType,
                            placeholder: $('#fieldPlaceholderSA').val(),
                            helpText: $('#fieldHelpSA').val(),
                            required: $('#fieldRequiredSA').is(':checked'),
                            fullWidth: $('#fieldFullWidthSA').is(':checked'),
                            options: options,
                            htmlContent: $('#htmlContentSA').val(),
                            sectionId: $('#fieldSectionSA').val(),
                            isEdit: $('#fieldEditModeSA').val() === '1'
                        };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const fieldData = result.value;

                        // Create field object
                        const field = {
                            id: fieldData.id,
                            label: fieldData.label,
                            type: fieldData.type,
                            placeholder: fieldData.placeholder,
                            helpText: fieldData.helpText,
                            required: fieldData.required,
                            fullWidth: fieldData.fullWidth,
                            options: fieldData.options,
                            htmlContent: fieldData.htmlContent
                        };

                        // Handle adding/editing fields
                        if (fieldData.isEdit) {
                            updateField(fieldData.sectionId, fieldData.id, field);
                        } else {
                            addField(fieldData.sectionId, field);
                        }

                        updatePreview();

                        // Show success message with animation
                        Swal.fire({
                            title: 'Success!',
                            text: fieldData.isEdit ? 'Field updated successfully.' : 'Field added successfully.',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false,
                            customClass: {
                                popup: 'animated fadeInUp faster'
                            }
                        });
                    }
                });
            }



            // Helper function to add a field to a section
            function addField(sectionId, field) {
                const section = getSectionById(sectionId);

                if (section) {
                    // Add to section data
                    section.fields.push(field);

                    // Add field to DOM with animation
                    renderField(field, sectionId);

                    // Re-initialize sortable for the fields
                    makeFieldsSortable();
                }
            }

            // Helper function to update a field
            function updateField(sectionId, fieldId, updatedField) {
                const section = getSectionById(sectionId);

                if (section) {
                    const fieldIndex = section.fields.findIndex(f => f.id === fieldId);

                    if (fieldIndex !== -1) {
                        // Update in section data
                        section.fields[fieldIndex] = updatedField;

                        // Update in DOM
                        const $field = $(`#formSections .form-section[data-section-id='${sectionId}'] .field-item[data-field-id='${fieldId}']`);

                        $field.find(".field-item-title").html(`
                <i class="drag-handle fas fa-grip-lines"></i>
                ${updatedField.label}
            `);

                        $field.find(".field-item-type").text(getFieldTypeLabel(updatedField.type));

                        if (updatedField.required) {
                            $field.addClass("required");
                        } else {
                            $field.removeClass("required");
                        }

                        // Re-initialize data attributes if the field type changed
                        $field.attr("data-field-type", updatedField.type);

                        // Add animation class for visual feedback and remove after animation completes
                        $field.addClass("field-item-new");
                        setTimeout(() => {
                            $field.removeClass("field-item-new");
                        }, 500);
                    }
                }
            }

            // Helper function to delete a field
            function deleteField(sectionId, fieldId) {
                const section = getSectionById(sectionId);

                if (section) {
                    const fieldIndex = section.fields.findIndex(f => f.id === fieldId);

                    if (fieldIndex !== -1) {
                        // Remove from section data
                        section.fields.splice(fieldIndex, 1);

                        // Fade out and remove from DOM
                        const $field = $(`#formSections .form-section[data-section-id='${sectionId}'] .field-item[data-field-id='${fieldId}']`);
                        $field.fadeOut(300, function() {
                            $(this).remove();
                        });
                    }
                }
            }

            // Helper function to get a section by ID
            function getSectionById(sectionId) {
                return formData.sections.find(s => s.id === sectionId);
            }

            // Helper function to get a field by ID
            function getFieldById(sectionId, fieldId) {
                const section = getSectionById(sectionId);

                if (section) {
                    return section.fields.find(f => f.id === fieldId);
                }

                return null;
            }

            // Helper function to get field type label
            function getFieldTypeLabel(type) {
                const types = {
                    "text": "Text Input",
                    "textarea": "Text Area",
                    "number": "Number",
                    "email": "Email",
                    "tel": "Phone Number",
                    "date": "Date",
                    "select": "Dropdown",
                    "radio": "Radio Buttons",
                    "checkbox": "Checkboxes",
                    "section": "Section Heading",
                    "html": "HTML Content"
                };

                return types[type] || type;
            }

            // Helper function to get field type icon
            function getFieldTypeIcon(type) {
                const icons = {
                    "text": "fas fa-font",
                    "textarea": "fas fa-paragraph",
                    "number": "fas fa-hashtag",
                    "email": "fas fa-envelope",
                    "tel": "fas fa-phone",
                    "date": "fas fa-calendar-alt",
                    "select": "fas fa-list",
                    "radio": "fas fa-dot-circle",
                    "checkbox": "fas fa-check-square",
                    "section": "fas fa-heading",
                    "html": "fas fa-code"
                };

                return icons[type] || "fas fa-keyboard";
            }

            // Helper function to render a section
            function renderSection(section) {
                // Create section HTML with improved layout
                const sectionHtml = `
        <div class="form-section" data-section-id="${section.id}">
            <div class="form-section-header">
                <h6 class="form-section-title">${section.title}</h6>
                <div class="form-section-actions">
                    <button type="button" class="edit-section" title="Edit Section"><i class="fas fa-edit"></i></button>
                    <button type="button" class="delete-section" title="Delete Section"><i class="fas fa-trash"></i></button>
                </div>
            </div>
            
            <ul class="form-fields-list sortable-fields">
                <!-- Fields will be added here -->
            </ul>
            
            <button type="button" class="add-field-btn mt-3" data-section-id="${section.id}">
                <i class="fas fa-plus"></i> Add Field
            </button>
        </div>
    `;

                // Remove empty placeholder if it exists
                if ($("#formSections .empty-placeholder").length) {
                    $("#formSections .empty-placeholder").remove();
                }

                // Add to DOM with fade-in animation
                const $section = $(sectionHtml).hide();
                $("#formSections").append($section);
                $section.fadeIn(300);

                // Render fields
                section.fields.forEach(field => {
                    renderField(field, section.id);
                });

                // Initialize droppable for the new section
                $(".form-section[data-section-id='" + section.id + "']").droppable({
                    accept: ".field-type-item",
                    hoverClass: "drop-hover",
                    tolerance: "pointer",
                    drop: function(event, ui) {
                        const fieldType = $(ui.draggable).data("type");
                        const sectionId = $(this).data("section-id");

                        // Open field modal for the section
                        openFieldModal(null, fieldType, sectionId);
                    }
                });
            }

            // Helper function to render a field
            function renderField(field, sectionId) {
                // Create field HTML with improved layout
                const fieldHtml = `
        <li class="field-item field-item-new ${field.required ? 'required' : ''}" data-field-id="${field.id}" data-field-type="${field.type}" data-original-section="${sectionId}">
            <div class="field-item-header">
                <h6 class="field-item-title">
                    <i class="drag-handle fas fa-grip-lines"></i>
                    ${field.label}
                </h6>
                <div class="field-item-actions">
                    <button type="button" class="edit-field" title="Edit Field"><i class="fas fa-edit"></i></button>
                    <button type="button" class="delete-field" title="Delete Field"><i class="fas fa-trash"></i></button>
                </div>
            </div>
            <div class="field-item-type">${getFieldTypeLabel(field.type)}</div>
        </li>
    `;

                // Add to DOM
                $(`#formSections .form-section[data-section-id='${sectionId}'] .form-fields-list`).append(fieldHtml);

                // Remove animation class after animation completes
                setTimeout(() => {
                    $(".field-item-new").removeClass("field-item-new");
                }, 500);
            }

            // Helper function to add a section
            function addSection(sectionId, title, description = "") {
                // Create section object
                const section = {
                    id: sectionId,
                    title: title,
                    description: description,
                    fields: [],
                    order: formData.sections.length // Set order based on current number of sections
                };

                // Add to form data
                formData.sections.push(section);

                // Remove empty placeholder if it exists
                if ($("#formSections .empty-placeholder").length) {
                    $("#formSections .empty-placeholder").remove();
                }

                // Render in DOM
                renderSection(section);

                // Make new sections sortable
                makeSectionsSortable();
                makeFieldsSortable();
            }

            // Helper function to update a section
            function updateSection(sectionId, title, description = "") {
                const section = getSectionById(sectionId);

                if (section) {
                    // Update in form data
                    section.title = title;
                    section.description = description;

                    // Update in DOM with animation for visual feedback
                    const $section = $(`#formSections .form-section[data-section-id='${sectionId}']`);

                    $section.addClass('highlight-update');
                    $section.find(".form-section-title").text(title);

                    setTimeout(() => {
                        $section.removeClass('highlight-update');
                    }, 1000);
                }
            }

            // Helper function to delete a section
            function deleteSection(sectionId) {
                const sectionIndex = formData.sections.findIndex(s => s.id === sectionId);

                if (sectionIndex !== -1) {
                    // Remove from form data
                    formData.sections.splice(sectionIndex, 1);

                    // Remove from DOM with animation
                    const $section = $(`#formSections .form-section[data-section-id='${sectionId}']`);
                    $section.fadeOut(300, function() {
                        $(this).remove();

                        // If no sections left, show empty placeholder
                        if (formData.sections.length === 0) {
                            $("#formSections").html(`
                    <div class="empty-placeholder">
                        <i class="fas fa-arrow-up fa-2x mb-3"></i>
                        <p>Start by adding a section to your form</p>
                    </div>
                `);
                        }
                    });
                }
            }

            // Helper function to generate form HTML
            function generateFormHtml() {
                let html = `
        <div class="eoi-form ${formData.theme}-theme">
            <form id="eoiForm" class="needs-validation" novalidate>
                <h2 class="form-title">${formData.name}</h2>
                ${formData.description ? `<p class="form-description">${formData.description}</p>` : ''}
    `;

                // Add sections and fields
                formData.sections.forEach(section => {
                    html += `
            <div class="form-section-container" id="section_${section.id}">
                <h3 class="section-title">${section.title}</h3>
                ${section.description ? `<p class="section-description">${section.description}</p>` : ''}
                <div class="row">
        `;

                    // Add fields
                    section.fields.forEach(field => {
                        // Determine column width
                        const colClass = field.fullWidth ? "col-12" : "col-md-6";

                        html += `
                <div class="${colClass}">
                    ${generateFieldHtml(field)}
                </div>
            `;
                    });

                    html += `
                </div>
            </div>
        `;
                });

                // Add submit button
                html += `
            <div class="form-submit-container text-center mt-4">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-paper-plane mr-2"></i> Submit
                </button>
            </div>
        </form>
    </div>
    `;

                return html;
            }

            // Helper function to generate field HTML - removed icons
            function generateFieldHtml(field) {
                let html = '';

                // Special handling for section and html types
                if (field.type === 'section') {
                    return `<h4 class="sub-section-title">${field.label}</h4>${field.htmlContent ? field.htmlContent : ''}`;
                }

                if (field.type === 'html') {
                    return `<div class="html-content">${field.htmlContent ? field.htmlContent : ''}</div>`;
                }

                // Start with field label
                html += `
        <div class="form-group">
            <label for="${field.id}">${field.label}${field.required ? ' <span class="required-indicator">*</span>' : ''}</label>
    `;

                // Add field based on type - removed icons for cleaner look
                switch (field.type) {
                    case 'text':
                    case 'email':
                    case 'tel':
                    case 'number':
                    case 'date':
                        html += `
                <input type="${field.type}" class="form-control" id="${field.id}" name="${field.id}" placeholder="${field.placeholder || ''}" ${field.required ? 'required' : ''}>
                <div class="invalid-feedback">Please provide a valid ${field.label.toLowerCase()}.</div>
            `;
                        break;

                    case 'textarea':
                        html += `
                <textarea class="form-control" id="${field.id}" name="${field.id}" rows="3" placeholder="${field.placeholder || ''}" ${field.required ? 'required' : ''}></textarea>
                <div class="invalid-feedback">Please provide a valid ${field.label.toLowerCase()}.</div>
            `;
                        break;

                    case 'select':
                        html += `
                <select class="form-control" id="${field.id}" name="${field.id}" ${field.required ? 'required' : ''}>
                    <option value="">${field.placeholder || 'Select an option'}</option>
            `;

                        // Add options
                        if (field.options && field.options.length > 0) {
                            field.options.forEach(option => {
                                html += `<option value="${option.value}">${option.text}</option>`;
                            });
                        }

                        html += `
                </select>
                <div class="invalid-feedback">Please select a ${field.label.toLowerCase()}.</div>
            `;
                        break;

                    case 'radio':
                        html += `<div class="radio-group">`;

                        // Add options
                        if (field.options && field.options.length > 0) {
                            field.options.forEach(option => {
                                html += `
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="${field.id}" id="${field.id}_${option.value}" value="${option.value}" ${field.required ? 'required' : ''}>
                            <label class="form-check-label" for="${field.id}_${option.value}">${option.text}</label>
                        </div>
                    `;
                            });
                        }

                        html += `
                <div class="invalid-feedback">Please select a ${field.label.toLowerCase()}.</div>
                </div>
            `;
                        break;

                    case 'checkbox':
                        html += `<div class="checkbox-group">`;

                        // Add options
                        if (field.options && field.options.length > 0) {
                            field.options.forEach(option => {
                                html += `
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="${field.id}[]" id="${field.id}_${option.value}" value="${option.value}" ${field.required ? 'required' : ''}>
                            <label class="form-check-label" for="${field.id}_${option.value}">${option.text}</label>
                        </div>
                    `;
                            });
                        }

                        html += `
                <div class="invalid-feedback">Please select at least one option.</div>
                </div>
            `;
                        break;
                }

                // Add help text if available
                if (field.helpText) {
                    html += `<small class="form-text text-muted">${field.helpText}</small>`;
                }

                html += `</div>`;

                return html;
            }


            // Helper function to generate preview field HTML
            function generatePreviewFieldHtml(field) {
                let html = '';

                // Special handling for section and html types
                if (field.type === 'section') {
                    return `<h4 class="sub-section-title">${field.label}</h4>${field.htmlContent ? field.htmlContent : ''}`;
                }

                if (field.type === 'html') {
                    return `<div class="html-content">${field.htmlContent ? field.htmlContent : ''}</div>`;
                }

                // Start with form group
                html += `<div class="form-group">`;

                // Add label
                html += `<label for="preview_${field.id}">${field.label}${field.required ? ' <span class="required-indicator">*</span>' : ''}</label>`;

                // Add field based on type - removed icons from inputs for cleaner look
                switch (field.type) {
                    case 'text':
                    case 'email':
                    case 'tel':
                    case 'number':
                        html += `
                <input type="${field.type}" class="form-control" id="preview_${field.id}" placeholder="${field.placeholder || ''}" disabled>
            `;
                        break;

                    case 'date':
                        html += `
                <input type="date" class="form-control" id="preview_${field.id}" disabled>
            `;
                        break;

                    case 'textarea':
                        html += `
                <textarea class="form-control" id="preview_${field.id}" rows="3" placeholder="${field.placeholder || ''}" disabled></textarea>
            `;
                        break;

                    case 'select':
                        html += `
                <select class="form-control" id="preview_${field.id}" disabled>
                    <option value="">${field.placeholder || 'Select an option'}</option>
            `;

                        // Add options
                        if (field.options && field.options.length > 0) {
                            field.options.forEach(option => {
                                html += `<option value="${option.value}">${option.text}</option>`;
                            });
                        }

                        html += `</select>`;
                        break;

                    case 'radio':
                        html += `<div class="radio-group">`;

                        // Add options
                        if (field.options && field.options.length > 0) {
                            field.options.forEach(option => {
                                html += `
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="preview_${field.id}" id="preview_${field.id}_${option.value}" value="${option.value}" disabled>
                            <label class="form-check-label" for="preview_${field.id}_${option.value}">${option.text}</label>
                        </div>
                    `;
                            });
                        }

                        html += `</div>`;
                        break;

                    case 'checkbox':
                        html += `<div class="checkbox-group">`;

                        // Add options
                        if (field.options && field.options.length > 0) {
                            field.options.forEach(option => {
                                html += `
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="preview_${field.id}[]" id="preview_${field.id}_${option.value}" value="${option.value}" disabled>
                            <label class="form-check-label" for="preview_${field.id}_${option.value}">${option.text}</label>
                        </div>
                    `;
                            });
                        }

                        html += `</div>`;
                        break;
                }

                // Add help text if available
                if (field.helpText) {
                    html += `<small class="form-text text-muted">${field.helpText}</small>`;
                }

                html += `</div>`;

                return html;
            }


            function updatePreview() {
                // Update form name and description
                $("#previewFormName").text(formData.name || "Expression of Interest Form");
                $("#previewFormDescription").text(formData.description || "Please fill out the form below to express your interest.");

                // Apply current theme
                applyFormTheme(formData.theme);

                // Debug formData
                // console.log("Form Data for Preview:", JSON.stringify(formData, null, 2));

                // Generate HTML for preview
                let previewHtml = '';

                if (formData.sections && formData.sections.length > 0) {
                    formData.sections.forEach(section => {
                        previewHtml += `<h3>${section.title}</h3>`;

                        if (section.description) {
                            previewHtml += `<p class="text-muted mb-3">${section.description}</p>`;
                        }

                        // Create rows for fields
                        if (section.fields && section.fields.length > 0) {
                            let currentRow = null;

                            for (let i = 0; i < section.fields.length; i++) {
                                const field = section.fields[i];

                                // Handle section and HTML content
                                if (field.type === 'section' || field.type === 'html') {
                                    if (currentRow) {
                                        previewHtml += `</div>`; // Close current row
                                        currentRow = null;
                                    }

                                    previewHtml += generatePreviewFieldHtml(field);
                                    continue;
                                }

                                // Start a new row if needed
                                if (!currentRow) {
                                    previewHtml += `<div class="row">`;
                                    currentRow = true;
                                }

                                // Add field with appropriate column width
                                const colClass = field.fullWidth ? "col-12" : "col-md-6";
                                previewHtml += `<div class="${colClass}">${generatePreviewFieldHtml(field)}</div>`;

                                // Close row if this field is full width or it's the last field
                                if (field.fullWidth || i === section.fields.length - 1) {
                                    previewHtml += `</div>`;
                                    currentRow = null;
                                }
                            }
                        } else {
                            previewHtml += `<p class="text-muted">No fields in this section</p>`;
                        }
                    });
                } else {
                    previewHtml = `
            <div class="empty-placeholder">
                <i class="fas fa-eye fa-2x mb-3"></i>
                <p>Form preview will appear here as you build your form</p>
            </div>
        `;
                }

                // Update preview content with smooth transition
                const $previewContent = $("#previewFormContent");
                $previewContent.fadeOut(150, function() {
                    $(this).html(previewHtml).fadeIn(150);
                });
            }

            // Initialize tooltips for buttons
            function initializeTooltips() {
                $('[title]').tooltip({
                    placement: 'top',
                    trigger: 'hover'
                });
            }


            $(document).on('click', function(e) {
                // Only close the context menu if clicking outside of it
                if (contextMenu && !$(e.target).closest('.context-menu, .add-field-btn').length) {
                    removeContextMenu();
                }
            });

            // ESC key handler to close context menu
            $(document).on('keydown', function(e) {
                if (e.keyCode === 27) { // ESC key
                    removeContextMenu();
                }
            });

            // Initialize tooltips
            initializeTooltips();

            // Initial update of preview
            updatePreview();


            // Add field button click event
            $(document).on("click", ".add-field-btn", function() {
                console.log("Add field button clicked");
                const sectionId = $(this).data("section-id");
                console.log("Section ID:", sectionId);
                showFieldTypeContextMenu($(this), sectionId);
            });

            // Right-click on section to add field
            $(document).on("contextmenu", ".form-section", function(e) {
                console.log("Right-click detected on section");
                e.preventDefault();
                const sectionId = $(this).data("section-id");
                console.log("Section ID from right-click:", sectionId);

            });



            // Function to generate theme-specific CSS
            function generateThemeCSS(theme) {
                // Base styles that apply to all themes
                let baseCSS = `
    .eoi-form {
        font-family: 'Nunito', sans-serif;
        padding: 28px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
    }
    
    .eoi-form h2, .eoi-form h3 {
        margin-bottom: 24px;
        padding-bottom: 12px;
        font-weight: 600;
        position: relative;
    }
    
    .eoi-form h2 {
        font-size: 1.8rem;
        margin-top: 0;
    }
    
    .eoi-form h3 {
        font-size: 1.4rem;
        margin-top: 1.5rem;
    }
    
    .eoi-form .form-group {
        margin-bottom: 24px;
    }
    
    .eoi-form label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        font-size: 0.95rem;
        letter-spacing: 0.01em;
    }
    
    .eoi-form .form-control,
    .eoi-form select,
    .eoi-form textarea {
        width: 100%;
        padding: 12px 16px;
        font-size: 1rem;
        border-radius: 6px;
        transition: all 0.2s ease-in-out;
        line-height: 1.5;
    }
    
    .eoi-form .form-control:focus,
    .eoi-form select:focus,
    .eoi-form textarea:focus {
        outline: 0;
    }
    
    .eoi-form .form-text {
        display: block;
        margin-top: 6px;
        font-size: 0.875rem;
    }
    
    .eoi-form .form-check {
        padding-left: 0;
        margin-bottom: 12px;
    }
    
    .eoi-form .form-check-input {
        margin-right: 10px;
        margin-top: 0.3rem;
    }
    
    .eoi-form .form-check-label {
        font-weight: 400;
        margin-bottom: 0;
    }
    
    .eoi-form .radio-group,
    .eoi-form .checkbox-group {
        margin-top: 8px;
    }
    
    .eoi-form .radio-group .form-check,
    .eoi-form .checkbox-group .form-check {
        margin-bottom: 10px;
    }
    
    .eoi-form .btn-primary {
        padding: 12px 28px;
        font-size: 1rem;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
        font-weight: 500;
        letter-spacing: 0.01em;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
    }
    
    .eoi-form .required-indicator {
        color: #dc3545;
        font-weight: bold;
        margin-left: 2px;
    }`;

                // Theme-specific CSS
                let themeCSS = '';

                switch (theme) {
                    case 'default':
                        themeCSS = `
            .eoi-form.default-theme {
                background-color: #ffffff;
                border: 1px solid #e9ecef;
                color: #343a40;
            }
            
            .eoi-form.default-theme h2,
            .eoi-form.default-theme h3 {
                color: #343a40;
                border-bottom: 1px solid #e9ecef;
            }
            
            .eoi-form.default-theme label {
                color: #495057;
            }
            
            .eoi-form.default-theme .form-control,
            .eoi-form.default-theme select,
            .eoi-form.default-theme textarea {
                border: 1px solid #ced4da;
                background-color: #ffffff;
                color: #495057;
            }
            
            .eoi-form.default-theme .form-control:focus,
            .eoi-form.default-theme select:focus,
            .eoi-form.default-theme textarea:focus {
                border-color: #80bdff;
                box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
            }
            
            .eoi-form.default-theme .form-control::placeholder {
                color: #adb5bd;
            }
            
            .eoi-form.default-theme .form-text {
                color: #6c757d;
            }
            
            .eoi-form.default-theme .btn-primary {
                background-color: #007bff;
                border-color: #007bff;
                color: white;
            }
            
            .eoi-form.default-theme .btn-primary:hover {
                background-color: #0069d9;
                border-color: #0062cc;
            }`;
                        break;

                    case 'modern':
                        themeCSS = `
            .eoi-form.modern-theme {
                font-family: 'Nunito', sans-serif;
                background-color: #ffffff;
                border-radius: 12px;
                padding: 32px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
                border: none;
                color: #333333;
            }
            
            .eoi-form.modern-theme h2,
            .eoi-form.modern-theme h3 {
                color: #333333;
                font-weight: 600;
                border-bottom: none;
                padding-bottom: 0;
                position: relative;
            }
            
            .eoi-form.modern-theme h2 {
                font-size: 2rem;
                margin-bottom: 8px;
            }
            
            .eoi-form.modern-theme h3 {
                font-size: 1.3rem;
                color: #555555;
                margin-top: 2rem;
                margin-bottom: 1.25rem;
            }
            
            .eoi-form.modern-theme label {
                font-weight: 600;
                color: #555555;
                font-size: 0.9rem;
                margin-bottom: 10px;
            }
            
            .eoi-form.modern-theme .form-control,
            .eoi-form.modern-theme select,
            .eoi-form.modern-theme textarea {
                border: 1px solid #e0e0e0;
                border-radius: 8px;
                background-color: #f8f9fa;
                padding: 14px 18px;
                transition: all 0.3s ease;
                color: #333333;
            }
            
            .eoi-form.modern-theme .form-control:focus,
            .eoi-form.modern-theme select:focus,
            .eoi-form.modern-theme textarea:focus {
                background-color: #ffffff;
                border-color: #007bff;
                box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.15);
                transform: translateY(-1px);
            }
            
            .eoi-form.modern-theme .form-control::placeholder {
                color: #9e9e9e;
                font-weight: 300;
            }
            
            .eoi-form.modern-theme .form-text {
                color: #757575;
                font-size: 0.85rem;
                margin-top: 8px;
            }
            
            .eoi-form.modern-theme .btn-primary {
                background: linear-gradient(135deg, #0070e0, #005bb5);
                border: none;
                color: white;
                border-radius: 8px;
                padding: 14px 30px;
                font-weight: 600;
                letter-spacing: 0.02em;
                box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
            }
            
            .eoi-form.modern-theme .btn-primary:hover {
                background: linear-gradient(135deg, #0062cc, #004c99);
                box-shadow: 0 6px 15px rgba(0, 123, 255, 0.4);
                transform: translateY(-2px);
            }`;
                        break;

                    case 'classic':
                        themeCSS = `
            .eoi-form.classic-theme {
                font-family: 'Georgia', serif;
                background-color: #fffef9;
                border: 1px solid #e0d9c5;
                padding: 30px;
                box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
                border-radius: 4px;
                color: #3a3a3a;
            }
            
            .eoi-form.classic-theme h2,
            .eoi-form.classic-theme h3 {
                font-family: 'Georgia', serif;
                color: #3a3a3a;
                text-align: center;
                border-bottom: 2px solid #e0d9c5;
                padding-bottom: 12px;
                font-weight: normal;
            }
            
            .eoi-form.classic-theme h2 {
                font-size: 2rem;
                margin-bottom: 1.5rem;
            }
            
            .eoi-form.classic-theme h3 {
                font-size: 1.5rem;
                margin-top: 2rem;
                margin-bottom: 1.5rem;
            }
            
            .eoi-form.classic-theme label {
                font-weight: normal;
                color: #3a3a3a;
                font-size: 1rem;
            }
            
            .eoi-form.classic-theme .form-control,
            .eoi-form.classic-theme select,
            .eoi-form.classic-theme textarea {
                border: 1px solid #c9c2b0;
                border-radius: 3px;
                background-color: #fffef9;
                color: #3a3a3a;
                padding: 10px 14px;
                box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.05);
            }
            
            .eoi-form.classic-theme .form-control:focus,
            .eoi-form.classic-theme select:focus,
            .eoi-form.classic-theme textarea:focus {
                border-color: #a99d7c;
                box-shadow: 0 0 0 2px rgba(169, 157, 124, 0.25);
            }
            
            .eoi-form.classic-theme .form-control::placeholder {
                color: #a99d7c;
                font-style: italic;
            }
            
            .eoi-form.classic-theme .form-text {
                color: #6c6756;
                font-style: italic;
            }
            
            .eoi-form.classic-theme .btn-primary {
                background-color: #6c6756;
                border-color: #5a5646;
                color: white;
                font-family: 'Georgia', serif;
                font-style: normal;
                border-radius: 3px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            }
            
            .eoi-form.classic-theme .btn-primary:hover {
                background-color: #5a5646;
                border-color: #4a4636;
            }`;
                        break;

                    case 'minimal':
                        themeCSS = `
            .eoi-form.minimal-theme {
                font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
                background-color: #fff;
                padding: 40px;
                border: none;
                box-shadow: none;
                color: #333;
                max-width: 700px;
                margin: 0 auto;
            }
            
            .eoi-form.minimal-theme h2,
            .eoi-form.minimal-theme h3 {
                color: #333;
                border: none;
                font-weight: 300;
                text-align: center;
                padding-bottom: 0;
            }
            
            .eoi-form.minimal-theme h2 {
                font-size: 1.8rem;
                margin-bottom: 2rem;
            }
            
            .eoi-form.minimal-theme h3 {
                font-size: 1.2rem;
                margin-top: 2rem;
                margin-bottom: 1.5rem;
                color: #555;
            }
            
            .eoi-form.minimal-theme label {
                font-size: 0.9rem;
                color: #555;
                font-weight: 400;
                margin-bottom: 6px;
            }
            
            .eoi-form.minimal-theme .form-control,
            .eoi-form.minimal-theme select,
            .eoi-form.minimal-theme textarea {
                border: none;
                border-bottom: 1px solid #ddd;
                border-radius: 0;
                padding: 10px 2px;
                background: transparent;
                color: #333;
            }
            
            .eoi-form.minimal-theme .form-control:focus,
            .eoi-form.minimal-theme select:focus,
            .eoi-form.minimal-theme textarea:focus {
                border-bottom-color: #333;
                box-shadow: none;
            }
            
            .eoi-form.minimal-theme .form-control::placeholder {
                color: #bbb;
            }
            
            .eoi-form.minimal-theme .form-text {
                color: #999;
                font-size: 0.8rem;
            }
            
            .eoi-form.minimal-theme .btn-primary {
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
            
            .eoi-form.minimal-theme .btn-primary:hover {
                background-color: #000;
                transform: none;
                box-shadow: none;
            }`;
                        break;

                    case 'dark':
                        themeCSS = `
            .eoi-form.dark-theme {
                background-color: #1e2024;
                color: #ffffff;
                border: 1px solid #32363a;
                border-radius: 8px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            }
            
            .eoi-form.dark-theme h2,
            .eoi-form.dark-theme h3 {
                color: #ffffff;
                border-bottom-color: #32363a;
            }
            
            .eoi-form.dark-theme h2 {
                font-weight: 600;
            }
            
            .eoi-form.dark-theme h3 {
                color: #ffffff;
            }
            
            .eoi-form.dark-theme label {
                color: #ffffff;
                font-weight: 500;
            }
            
            .eoi-form.dark-theme .form-control,
            .eoi-form.dark-theme select,
            .eoi-form.dark-theme textarea {
                background-color: #32363a;
                border: 1px solid #474b50;
                color: #ffffff;
            }
            
            .eoi-form.dark-theme .form-control::placeholder {
                color: #d1d5db;
                opacity: 0.8;
            }
            
            .eoi-form.dark-theme .form-control:focus,
            .eoi-form.dark-theme select:focus,
            .eoi-form.dark-theme textarea:focus {
                background-color: #3a3f44;
                border-color: #15aabf;
                box-shadow: 0 0 0 3px rgba(21, 170, 191, 0.25);
            }
            
            .eoi-form.dark-theme .form-text {
                color: #d1d5db;
            }
            
            .eoi-form.dark-theme .form-check-label {
                color: #ffffff;
            }
            
            .eoi-form.dark-theme .btn-primary {
                background-color: #15aabf;
                border-color: #15aabf;
                color: #ffffff;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            }
            
            .eoi-form.dark-theme .btn-primary:hover {
                background-color: #1098ac;
                border-color: #1098ac;
                box-shadow: 0 6px 14px rgba(0, 0, 0, 0.4);
            }
            
            .eoi-form.dark-theme .required-indicator {
                color: #f5c245;
            }`;
                        break;

                    case 'corporate':
                        themeCSS = `
            .eoi-form.corporate-theme {
                font-family: 'Segoe UI', 'Arial', sans-serif;
                background-color: #ffffff;
                border: 1px solid #e6e6e6;
                padding: 30px;
                border-radius: 6px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
                color: #333333;
            }
            
            .eoi-form.corporate-theme h2,
            .eoi-form.corporate-theme h3 {
                color: #2c3e50;
                border-bottom: 1px solid #e6e6e6;
                padding-bottom: 15px;
                font-weight: 600;
            }
            
            .eoi-form.corporate-theme h2 {
                font-size: 1.8rem;
            }
            
            .eoi-form.corporate-theme h3 {
                font-size: 1.4rem;
                margin-top: 2rem;
            }
            
            .eoi-form.corporate-theme label {
                color: #4a5568;
                font-weight: 600;
                font-size: 0.9rem;
            }
            
            .eoi-form.corporate-theme .form-control,
            .eoi-form.corporate-theme select,
            .eoi-form.corporate-theme textarea {
                border: 1px solid #cbd5e0;
                border-radius: 4px;
                background-color: #f8fafc;
                color: #2d3748;
                padding: 12px 16px;
                box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.05);
            }
            
            .eoi-form.corporate-theme .form-control:focus,
            .eoi-form.corporate-theme select:focus,
            .eoi-form.corporate-theme textarea:focus {
                border-color: #4299e1;
                background-color: #ffffff;
                box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.15);
            }
            
            .eoi-form.corporate-theme .form-control::placeholder {
                color: #a0aec0;
            }
            
            .eoi-form.corporate-theme .form-text {
                color: #718096;
                font-size: 0.85rem;
            }
            
            .eoi-form.corporate-theme .btn-primary {
                background-color: #3182ce;
                border-color: #3182ce;
                color: white;
                font-weight: 600;
                padding: 12px 24px;
                border-radius: 4px;
                box-shadow: 0 3px 6px rgba(49, 130, 206, 0.15);
            }
            
            .eoi-form.corporate-theme .btn-primary:hover {
                background-color: #2b6cb0;
                border-color: #2b6cb0;
                box-shadow: 0 4px 8px rgba(49, 130, 206, 0.2);
            }`;
                        break;

                    case 'vibrant':
                        themeCSS = `
            .eoi-form.vibrant-theme {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(145deg, #f0f4fd 0%, #e8f0fc 100%);
                border: none;
                padding: 35px;
                border-radius: 12px;
                box-shadow: 0 10px 30px rgba(0, 82, 174, 0.08);
                color: #333333;
            }
            
            .eoi-form.vibrant-theme h2,
            .eoi-form.vibrant-theme h3 {
                color: #1a56db;
                border: none;
                position: relative;
                padding-bottom: 5px;
            }
            
            .eoi-form.vibrant-theme h2 {
                font-size: 2rem;
                font-weight: 700;
                margin-bottom: 10px;
            }
            
            .eoi-form.vibrant-theme h3 {
                font-size: 1.3rem;
                font-weight: 600;
                color: #3672eb;
                margin-top: 30px;
            }
            
            .eoi-form.vibrant-theme h2::after {
                content: '';
                position: absolute;
                bottom: -5px;
                left: 0;
                width: 100px;
                height: 4px;
                background: linear-gradient(90deg, #4776E6, #8E54E9);
                border-radius: 2px;
            }
            
            .eoi-form.vibrant-theme label {
                color: #4b5563;
                font-weight: 500;
                margin-bottom: 10px;
                font-size: 0.95rem;
            }
            
            .eoi-form.vibrant-theme .form-control,
            .eoi-form.vibrant-theme select,
            .eoi-form.vibrant-theme textarea {
                border: 1px solid #d1d5db;
                border-radius: 10px;
                background-color: rgba(255, 255, 255, 0.95);
                padding: 13px 18px;
                color: #374151;
                transition: all 0.3s ease;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.03);
            }
            
            .eoi-form.vibrant-theme .form-control:focus,
            .eoi-form.vibrant-theme select:focus,
            .eoi-form.vibrant-theme textarea:focus {
                border-color: #4776E6;
                background-color: #ffffff;
                box-shadow: 0 0 0 4px rgba(71, 118, 230, 0.15);
                transform: translateY(-2px);
            }
            
            .eoi-form.vibrant-theme .form-control::placeholder {
                color: #9ca3af;
            }
            
            .eoi-form.vibrant-theme .form-text {
                color: #6b7280;
                font-size: 0.85rem;
                margin-top: 8px;
            }
            
            .eoi-form.vibrant-theme .btn-primary {
                background: linear-gradient(135deg, #4776E6, #8E54E9);
                border: none;
                color: white;
                border-radius: 10px;
                padding: 14px 30px;
                font-weight: 600;
                box-shadow: 0 8px 15px rgba(71, 118, 230, 0.3);
                transform: translateY(0);
                transition: all 0.3s ease;
            }
            
            .eoi-form.vibrant-theme .btn-primary:hover {
                box-shadow: 0 10px 20px rgba(71, 118, 230, 0.4);
                transform: translateY(-3px);
            }
            
            .eoi-form.vibrant-theme .btn-primary:active {
                box-shadow: 0 5px 10px rgba(71, 118, 230, 0.2);
                transform: translateY(-1px);
            }
            
            .eoi-form.vibrant-theme .required-indicator {
                color: #ef4444;
            }`;
                        break;

                    default:
                        // Default to the default theme
                        themeCSS = `
            .eoi-form.default-theme {
                background-color: #ffffff;
                border: 1px solid #e9ecef;
                color: #343a40;
            }
            
            .eoi-form.default-theme h2,
            .eoi-form.default-theme h3 {
                color: #343a40;
                border-bottom: 1px solid #e9ecef;
            }
            
            .eoi-form.default-theme label {
                color: #495057;
            }
            
            .eoi-form.default-theme .form-control,
            .eoi-form.default-theme select,
            .eoi-form.default-theme textarea {
                border: 1px solid #ced4da;
                background-color: #ffffff;
                color: #495057;
            }
            
            .eoi-form.default-theme .form-control:focus,
            .eoi-form.default-theme select:focus,
            .eoi-form.default-theme textarea:focus {
                border-color: #80bdff;
                box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
            }
            
            .eoi-form.default-theme .form-control::placeholder {
                color: #adb5bd;
            }
            
            .eoi-form.default-theme .form-text {
                color: #6c757d;
            }
            
            .eoi-form.default-theme .btn-primary {
                background-color: #007bff;
                border-color: #007bff;
                color: white;
            }
            
            .eoi-form.default-theme .btn-primary:hover {
                background-color: #0069d9;
                border-color: #0062cc;
            }`;
                        break;
                }

                // Return combined CSS
                return baseCSS + themeCSS;
            }

            // Function to generate and return styling object
            function generateStylingObject(theme) {
                const fontFamilies = {
                    'default': "'Nunito', sans-serif",
                    'modern': "'Nunito', sans-serif",
                    'classic': "'Georgia', serif",
                    'minimal': "'Helvetica Neue', Helvetica, Arial, sans-serif",
                    'dark': "'Nunito', sans-serif",
                    'corporate': "'Segoe UI', 'Arial', sans-serif",
                    'vibrant': "'Poppins', sans-serif"
                };

                const colorSchemes = {
                    'default': {
                        background: '#ffffff',
                        text: '#343a40',
                        border: '#e9ecef',
                        input: {
                            background: '#ffffff',
                            border: '#ced4da',
                            text: '#495057',
                            placeholder: '#adb5bd'
                        },
                        button: {
                            background: '#007bff',
                            text: '#ffffff',
                            hover: '#0069d9'
                        },
                        required: '#dc3545'
                    },
                    'modern': {
                        background: '#ffffff',
                        text: '#333333',
                        border: '#e0e0e0',
                        input: {
                            background: '#f8f9fa',
                            border: '#e0e0e0',
                            text: '#333333',
                            placeholder: '#9e9e9e'
                        },
                        button: {
                            background: 'linear-gradient(135deg, #0070e0, #005bb5)',
                            text: '#ffffff',
                            hover: 'linear-gradient(135deg, #0062cc, #004c99)'
                        },
                        required: '#dc3545'
                    },
                    'classic': {
                        background: '#fffef9',
                        text: '#3a3a3a',
                        border: '#e0d9c5',
                        input: {
                            background: '#fffef9',
                            border: '#c9c2b0',
                            text: '#3a3a3a',
                            placeholder: '#a99d7c'
                        },
                        button: {
                            background: '#6c6756',
                            text: '#ffffff',
                            hover: '#5a5646'
                        },
                        required: '#dc3545'
                    },
                    'minimal': {
                        background: '#ffffff',
                        text: '#333333',
                        border: '#dddddd',
                        input: {
                            background: 'transparent',
                            border: '#dddddd',
                            text: '#333333',
                            placeholder: '#bbbbbb'
                        },
                        button: {
                            background: '#333333',
                            text: '#ffffff',
                            hover: '#000000'
                        },
                        required: '#dc3545'
                    },
                    'dark': {
                        background: '#1e2024',
                        text: '#ffffff',
                        border: '#32363a',
                        input: {
                            background: '#32363a',
                            border: '#474b50',
                            text: '#ffffff',
                            placeholder: '#d1d5db'
                        },
                        button: {
                            background: '#15aabf',
                            text: '#ffffff',
                            hover: '#1098ac'
                        },
                        required: '#f5c245'
                    },
                    'corporate': {
                        background: '#ffffff',
                        text: '#333333',
                        border: '#e6e6e6',
                        input: {
                            background: '#f8fafc',
                            border: '#cbd5e0',
                            text: '#2d3748',
                            placeholder: '#a0aec0'
                        },
                        button: {
                            background: '#3182ce',
                            text: '#ffffff',
                            hover: '#2b6cb0'
                        },
                        required: '#dc3545'
                    },
                    'vibrant': {
                        background: 'linear-gradient(145deg, #f0f4fd 0%, #e8f0fc 100%)',
                        text: '#333333',
                        border: '#d1d5db',
                        input: {
                            background: 'rgba(255, 255, 255, 0.95)',
                            border: '#d1d5db',
                            text: '#374151',
                            placeholder: '#9ca3af'
                        },
                        button: {
                            background: 'linear-gradient(135deg, #4776E6, #8E54E9)',
                            text: '#ffffff',
                            hover: 'linear-gradient(135deg, #4776E6, #8E54E9)'
                        },
                        required: '#ef4444'
                    }
                };

                const borderRadius = {
                    'default': '6px',
                    'modern': '8px',
                    'classic': '4px',
                    'minimal': '0',
                    'dark': '8px',
                    'corporate': '4px',
                    'vibrant': '10px'
                };

                const boxShadow = {
                    'default': '0 2px 10px rgba(0, 0, 0, 0.05)',
                    'modern': '0 10px 30px rgba(0, 0, 0, 0.08)',
                    'classic': '0 3px 10px rgba(0, 0, 0, 0.08)',
                    'minimal': 'none',
                    'dark': '0 5px 15px rgba(0, 0, 0, 0.3)',
                    'corporate': '0 4px 15px rgba(0, 0, 0, 0.08)',
                    'vibrant': '0 10px 30px rgba(0, 82, 174, 0.08)'
                };

                const padding = {
                    'default': '28px',
                    'modern': '32px',
                    'classic': '30px',
                    'minimal': '40px',
                    'dark': '28px',
                    'corporate': '30px',
                    'vibrant': '35px'
                };

                // Return the styling configuration for the selected theme
                return {
                    fontFamily: fontFamilies[theme] || fontFamilies['default'],
                    colors: colorSchemes[theme] || colorSchemes['default'],
                    borderRadius: borderRadius[theme] || borderRadius['default'],
                    boxShadow: boxShadow[theme] || boxShadow['default'],
                    padding: padding[theme] || padding['default'],
                    theme: theme || 'default'
                };
            }


        });
    </script>
</body>