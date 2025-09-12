<?php
include 'load.php';


// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = array(
        'name' => $_POST['name'],
        'subject' => $_POST['subject'] ?? '',
        'emailContentID' => $_POST['emailContentID'] ?? '',
        'smsContent' => $_POST['smsContent'] ?? '',
        'format' => $_POST['format'],
        'active' => 1
    );

    if ($id) {
        //update existing record
        $where = array('ID' => $id);
        simpleUpdate('marketing_emails', $data, $where);
    } else {
        //insert new record
        simpleInsert('marketing_emails', $data);
    }

    header('Location: marketing-message-centre.php');
    exit;
}

get_header_top();
?>

<!-- INSERT PAGE DEPENDENT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />

<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Edit Email</p>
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

                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Marketing Campaigns");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-5">
                        <div class="card custom-card">
                            <div class="card-header ">
                                <h4 class="mb-0 text-white">Create Campaign</h4>
                            </div>
                            <div class="card-body">

                                <form method="POST">
                                    <div class="form-group">
                                        <label for="name">Marketing Campaign Name</label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            required>
                                    </div>

                                    <div class="form-group">
                                        <label for="format">Message Format</label>
                                        <select class="form-control" id="format" name="format" required>
                                            <option value="">Select Format</option>
                                            <option value="E">Email Only</option>
                                            <option value="S">SMS Only</option>
                                            <option value="E&S">Email & SMS</option>
                                        </select>
                                    </div>

                                    <!-- Email Section -->
                                    <div id="emailSection" style="display: none;">
                                        <div class="form-group">
                                            <label for="subject">Email Subject</label>
                                            <input type="text" class="form-control" id="subject" name="subject" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="emailContentID">Select Email Template</label>
                                            <select class="form-control" id="emailContentID" name="emailContentID" required>
                                                <option value="">Select Template</option>
                                                <?php
                                                $templates = $scdb->get_results("SELECT ID, templateName FROM emailTemplates", ARRAY_A);
                                                foreach ($templates as $template) {

                                                    echo "<option value='{$template['ID']}'>{$template['templateName']}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- SMS Section -->
                                    <div id="smsSection" style="display: none;">
                                        <div class="form-group">
                                            <label for="smsContent">SMS Content</label>
                                            <textarea class="form-control" id="smsContent" name="smsContent"
                                                rows="4"></textarea>
                                            <small class="form-text text-muted">Character count: <span id="charCount">0</span></small>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Save Marketing Campaign</button>
                                </form>

                            </div>
                        </div>

                        <div class="card custom-card">
                            <div class="card-header ">
                                <h4 class="mb-0 text-white">Placeholders</h4>
                            </div>
                            <div class="card-body">
                                <h4 class="card-title mb-0">
                                    <div>Placeholders</div>
                                </h4>

                                <p>You can use the following placeholders in the email subject, email body, and SMS
                                    body:</p>
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>Placeholder</strong></div>
                                    <div class="col-sm-8 text-right"><strong>Replaced By</strong></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%firstname%</strong></div>
                                    <div class="col-sm-8 text-right">Learner first name.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%lastname%</strong></div>
                                    <div class="col-sm-8 text-right">Learner last name</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%fullname%</strong></div>
                                    <div class="col-sm-8 text-right">Learner full name.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%ampm%</strong></div>
                                    <div class="col-sm-8 text-right">The appropriate timeframe (morning, evening)</div>
                                </div>
                                <hr class="my-0">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-7">
                        <div class="card custom-card">
                            <div class="card-header ">
                                <h4 class="mb-0 text-white">Template Preview</h4>
                            </div>
                            <div class="card-body">
                                <div id="templatePreview" style="border: 1px solid #e0e0e0; min-height: 300px; padding: 15px;">
                                    <div class="text-center text-muted">Select an email template to see preview</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <style>
            /* Professional Card Styling */
            .custom-card {
                border: none;
                border-radius: 8px;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
                transition: all 0.3s ease;
            }

            .custom-card:hover {
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            }

            .custom-card .card-header {
                background-color: var(--primaryColour, #211047);
                border-radius: 8px 8px 0 0;
                padding: 1rem 1.5rem;
            }

            .custom-card .card-header h4 {
                font-weight: 500;
                font-size: 1.1rem;
                color: var(--textColour, #ffffff);
            }

            .custom-card .card-body {
                padding: 1.5rem;
                background-color: var(--cardBackground, #ffffff);
            }

            /* Preview Container Styling */
            .preview-container {
                border: 1px solid var(--borderColor, #e0e0e0);
                border-radius: 4px;
                min-height: 300px;
                padding: 1.5rem;
                background: var(--cardBackground, #fff);
            }

            /* Form Control Styling */
            .form-control {
                border-radius: 4px;
                border: 1px solid var(--borderColor, #e0e0e0);
                padding: 0.5rem 0.75rem;
            }

            .form-control:focus {
                border-color: var(--primaryColour, #211047);
                box-shadow: 0 0 0 0.2rem rgba(var(--primaryColour-rgb, 33, 16, 71), 0.25);
            }

            /* Placeholder Table Styling */
            .row.py-1 {
                margin: 0;
                padding: 0.75rem 0;
            }

            hr.my-0 {
                margin: 0;
                border-color: var(--borderColor, #e0e0e0);
            }

            /* Button Styling */
            .btn-primary {
                background-color: var(--primaryColour, #211047);
                border-color: var(--primaryColour, #211047);
                color: var(--textColour, #ffffff);
            }

            .btn-primary:hover {
                background-color: var(--secondaryColour, #2a1659);
                border-color: var(--secondaryColour, #2a1659);
                color: var(--textColour, #ffffff);
            }
        </style>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>
    <!-- All Jquery -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <!--<script src="assets/node_modules/popper/popper.min.js"></script>-->
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!--Wave Effects -->
    <script src="dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
    <script src="assets/node_modules/tinymce/tinymce.min.js"></script>
    <script>
        $(document).ready(function() {


            function updateRequiredFields(format) {
                const emailFields = $('#subject, #emailContentID');
                const smsFields = $('#smsContent');

                // First, remove required attribute from all fields
                emailFields.prop('required', false);
                smsFields.prop('required', false);

                // Then set required based on format
                switch (format) {
                    case 'E':
                        emailFields.prop('required', true);
                        break;
                    case 'S':
                        smsFields.prop('required', true);
                        break;
                    case 'E&S':
                        emailFields.prop('required', true);
                        smsFields.prop('required', true);
                        break;
                }
            }

            // Function to show/hide sections based on format
            function updateSections(format) {
                const emailSection = $('#emailSection');
                const smsSection = $('#smsSection');

                emailSection.hide();
                smsSection.hide();

                switch (format) {
                    case 'E':
                        emailSection.show();
                        break;
                    case 'S':
                        smsSection.show();
                        break;
                    case 'E&S':
                        emailSection.show();
                        smsSection.show();
                        break;
                }

                // Update required fields whenever sections are shown/hidden
                updateRequiredFields(format);
            }

            // Handle format selection changes
            $('#format').on('change', function() {
                updateSections($(this).val());
            });

            //character counter for SMS
            $('#smsContent').on('input', function() {
                $('#charCount').text($(this).val().length);
            });

            //set initial character count
            $('#charCount').text($('#smsContent').val().length);

            //show correct sections on page load
            updateSections($('#format').val());
            //handle template selection change
            $('#emailContentID').on('change', function() {
                const templateId = $(this).val();
                if (templateId) {
                    loadTemplatePreview(templateId);
                } else {
                    $('#templatePreview').html('<div class="text-center text-muted">Select an email template to see preview</div>');
                }
            });

            function loadTemplatePreview(templateId) {
                $.ajax({
                    url: 'email-actions.php',
                    method: 'POST',
                    data: {
                        action: 'get_template_preview',
                        templateId: templateId
                    },
                    success: function(response) {
                        if (response.success) {
                            //replace placeholders with sample values for preview
                            let previewHtml = response.htmlContent
                                .replace(/%firstname%/g, 'John')
                                .replace(/%lastname%/g, 'Doe')
                                .replace(/%fullname%/g, 'John Doe')
                                .replace(/%ampm%/g, 'morning');

                            $('#templatePreview').html(previewHtml);
                        } else {
                            $('#templatePreview').html('<div class="text-center text-danger">Failed to load preview</div>');
                        }
                    },
                    error: function() {
                        $('#templatePreview').html('<div class="text-center text-danger">Error loading preview</div>');
                    }
                });
            }

            //load preview if template is pre-selected (for edit mode)
            const initialTemplateId = $('#emailContentID').val();
            if (initialTemplateId) {
                loadTemplatePreview(initialTemplateId);
            }
        });
    </script>

</body>

</html>