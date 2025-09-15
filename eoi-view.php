<?php
include 'load.php';
get_header_top();

// Get the form ID from query parameter
$formId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Check if form exists
if ($formId <= 0) {
    // Invalid form ID, redirect to builder page
    echo '<script>window.location.href = "eoi-builder.php";</script>';
    exit;
}

// Get form data from database
$formData = $scdb->get_row("SELECT * FROM eoi WHERE ID = $formId AND active = 1");

if (!$formData) {
    // Form not found, redirect to builder page
    echo '<script>window.location.href = "eoi-builder.php";</script>';
    exit;
}

// Get form details
$formName = $formData->name;
$formDetails = $formData->details;
$formHtml = $formData->form_html;
$formTheme = $formData->form_theme ?? 'default';
$formType = $formData->form_type ?? 'standard';
$formCreated = date('d M Y', strtotime($formData->createdAt));
$formCreatedBy = $formData->createdBy;
$formUpdated = date('d M Y', strtotime($formData->lastUpdated));
$formUpdatedBy = $formData->lastUpdatedBy;

// Set page title
$pageTitle = "View EOI Form: " . $formName;
?>
<!-- Required CSS -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css">
<link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* Form container styles */
    .eoi-form-container {
        max-width: 1200px;
        margin: 0 auto;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    /* Form header */
    .eoi-form-header {
        padding: 20px;
        background-color: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
    }

    .eoi-form-title {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        color: #343a40;
    }

    .eoi-form-subtitle {
        margin: 10px 0 0;
        font-size: 16px;
        color: #6c757d;
    }

    /* Form details box */
    .eoi-form-details {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 4px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .eoi-form-details-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e9ecef;
    }

    .eoi-form-detail-item {
        display: flex;
        margin-bottom: 10px;
    }

    .eoi-form-detail-label {
        width: 120px;
        font-weight: 600;
        color: #495057;
    }

    .eoi-form-detail-value {
        flex: 1;
        color: #212529;
    }

    /* Form preview container */
    .eoi-form-preview {
        padding: 20px;
    }

    /* Form action buttons */
    .eoi-form-actions {
        padding: 20px;
        background-color: #f8f9fa;
        border-top: 1px solid #e9ecef;
        display: flex;
        justify-content: space-between;
    }

    /* Form Themes */
    .default-theme {
        font-family: 'Nunito', sans-serif;
    }

    .default-theme .form-title {
        font-size: 28px;
        font-weight: 700;
        color: #343a40;
        margin-bottom: 10px;
    }

    .default-theme .form-description {
        font-size: 16px;
        color: #6c757d;
        margin-bottom: 30px;
    }

    .default-theme .section-title {
        font-size: 22px;
        font-weight: 600;
        color: #007bff;
        margin: 30px 0 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e9ecef;
    }

    .default-theme .section-description {
        font-size: 16px;
        color: #6c757d;
        margin-bottom: 20px;
    }

    .default-theme label {
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
    }

    .default-theme .required-indicator {
        color: #dc3545;
    }

    .default-theme .form-control {
        border: 1px solid #ced4da;
        border-radius: 4px;
        padding: 10px 15px;
        width: 100%;
        font-size: 16px;
    }

    .default-theme .form-group {
        margin-bottom: 20px;
    }

    .default-theme .form-text {
        font-size: 14px;
        color: #6c757d;
        margin-top: 5px;
    }

    .default-theme .btn-primary {
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 4px;
        padding: 12px 25px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
    }

    /* Modern Theme */
    .modern-theme {
        font-family: 'Nunito', sans-serif;
    }

    .modern-theme .form-title {
        font-size: 32px;
        font-weight: 800;
        color: #343a40;
        margin-bottom: 15px;
    }

    .modern-theme .form-description {
        font-size: 18px;
        color: #6c757d;
        margin-bottom: 40px;
    }

    .modern-theme .section-title {
        font-size: 24px;
        font-weight: 700;
        color: #343a40;
        margin: 40px 0 20px;
        position: relative;
        padding-left: 15px;
    }

    .modern-theme .section-title:before {
        content: "";
        position: absolute;
        left: 0;
        top: 8px;
        bottom: 8px;
        width: 5px;
        background-color: #007bff;
        border-radius: 3px;
    }

    .modern-theme .section-description {
        font-size: 16px;
        color: #6c757d;
        margin-bottom: 25px;
    }

    .modern-theme label {
        font-weight: 600;
        margin-bottom: 10px;
        display: block;
        color: #343a40;
    }

    .modern-theme .required-indicator {
        color: #dc3545;
        font-weight: 700;
    }

    .modern-theme .form-control {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 12px 20px;
        width: 100%;
        font-size: 16px;
        transition: border-color 0.2s;
    }

    .modern-theme .form-control:focus {
        border-color: #007bff;
        outline: none;
    }

    .modern-theme .form-group {
        margin-bottom: 25px;
    }

    .modern-theme .form-text {
        font-size: 14px;
        color: #6c757d;
        margin-top: 8px;
    }

    .modern-theme .btn-primary {
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 14px 30px;
        font-size: 18px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 4px 6px rgba(0, 123, 255, 0.25);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .modern-theme .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 8px rgba(0, 123, 255, 0.3);
    }

    /* Classic Theme */
    .classic-theme {
        font-family: Georgia, serif;
    }

    .classic-theme .form-title {
        font-size: 32px;
        font-weight: normal;
        color: #212529;
        margin-bottom: 15px;
        text-align: center;
    }

    .classic-theme .form-description {
        font-size: 18px;
        color: #495057;
        margin-bottom: 40px;
        text-align: center;
        font-style: italic;
    }

    .classic-theme .section-title {
        font-size: 24px;
        font-weight: normal;
        color: #212529;
        margin: 40px 0 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #dee2e6;
    }

    .classic-theme .section-description {
        font-size: 16px;
        color: #495057;
        margin-bottom: 25px;
        font-style: italic;
    }

    .classic-theme label {
        font-weight: normal;
        margin-bottom: 8px;
        display: block;
        color: #212529;
    }

    .classic-theme .required-indicator {
        color: #dc3545;
    }

    .classic-theme .form-control {
        border: 1px solid #ced4da;
        border-radius: 0;
        padding: 10px 15px;
        width: 100%;
        font-size: 16px;
        font-family: Georgia, serif;
    }

    .classic-theme .form-group {
        margin-bottom: 25px;
    }

    .classic-theme .form-text {
        font-size: 14px;
        color: #6c757d;
        margin-top: 5px;
        font-style: italic;
    }

    .classic-theme .btn-primary {
        background-color: #343a40;
        color: #fff;
        border: none;
        border-radius: 0;
        padding: 12px 25px;
        font-size: 16px;
        font-weight: normal;
        cursor: pointer;
        font-family: Georgia, serif;
    }

    /* Minimal Theme */
    .minimal-theme {
        font-family: 'Nunito', sans-serif;
    }

    .minimal-theme .form-title {
        font-size: 28px;
        font-weight: 300;
        color: #212529;
        margin-bottom: 10px;
    }

    .minimal-theme .form-description {
        font-size: 16px;
        color: #6c757d;
        margin-bottom: 30px;
        font-weight: 300;
    }

    .minimal-theme .section-title {
        font-size: 22px;
        font-weight: 300;
        color: #212529;
        margin: 30px 0 15px;
    }

    .minimal-theme .section-description {
        font-size: 16px;
        color: #6c757d;
        margin-bottom: 20px;
        font-weight: 300;
    }

    .minimal-theme label {
        font-weight: 400;
        margin-bottom: 8px;
        display: block;
        color: #212529;
    }

    .minimal-theme .required-indicator {
        color: #adb5bd;
    }

    .minimal-theme .form-control {
        border: 1px solid #dee2e6;
        border-radius: 0;
        padding: 10px 15px;
        width: 100%;
        font-size: 16px;
        background-color: #f8f9fa;
    }

    .minimal-theme .form-group {
        margin-bottom: 25px;
    }

    .minimal-theme .form-text {
        font-size: 14px;
        color: #adb5bd;
        margin-top: 5px;
    }

    .minimal-theme .btn-primary {
        background-color: #f8f9fa;
        color: #212529;
        border: 1px solid #dee2e6;
        border-radius: 0;
        padding: 12px 25px;
        font-size: 16px;
        font-weight: 400;
        cursor: pointer;
    }

    /* Custom code for empty form preview */
    .empty-form-message {
        text-align: center;
        padding: 40px 20px;
        color: #6c757d;
    }

    .empty-form-message i {
        font-size: 48px;
        margin-bottom: 20px;
        color: #adb5bd;
    }

    .empty-form-message h3 {
        font-size: 24px;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .empty-form-message p {
        font-size: 16px;
        max-width: 500px;
        margin: 0 auto;
    }
</style>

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

        <div class="page-wrapper">
            <div class="container-fluid">

                <?php
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $pageTitle);
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-md-12">
                        <div class="eoi-form-container">
                            <!-- Form Header -->
                            <div class="eoi-form-header">
                                <h1 class="eoi-form-title"><?php echo htmlspecialchars($formName); ?></h1>
                                <p class="eoi-form-subtitle"><?php echo htmlspecialchars($formDetails); ?></p>
                            </div>

                            <!-- Form Details -->
                            <div class="eoi-form-preview">
                                <div class="eoi-form-details mb-4">
                                    <h3 class="eoi-form-details-title">Form Details</h3>

                                    <div class="eoi-form-detail-item">
                                        <div class="eoi-form-detail-label">Form ID:</div>
                                        <div class="eoi-form-detail-value"><?php echo $formId; ?></div>
                                    </div>

                                    <div class="eoi-form-detail-item">
                                        <div class="eoi-form-detail-label">Form Type:</div>
                                        <div class="eoi-form-detail-value"><?php echo ucfirst($formType); ?></div>
                                    </div>

                                    <div class="eoi-form-detail-item">
                                        <div class="eoi-form-detail-label">Theme:</div>
                                        <div class="eoi-form-detail-value"><?php echo ucfirst($formTheme); ?></div>
                                    </div>

                                    <div class="eoi-form-detail-item">
                                        <div class="eoi-form-detail-label"></div>