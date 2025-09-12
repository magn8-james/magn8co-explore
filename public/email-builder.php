<?php
include 'load.php';
error_reporting(E_ALL);
ini_set("display_errors", 1);

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>




    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>


        <div class="page-wrapper">
            <div class="container-fluid">



                <!--  landing page cards -->
                <div class="landing-page" id="landingView">
                    <div class="row justify-content-center">
                        <div class="col-md-4">
                            <div class="card landing-card h-100 shadow">
                                <div class="card-body text-center p-5">
                                    <div class="icon-circle mb-4">
                                        <i class="fas fa-paint-brush"></i>
                                    </div>
                                    <h3 class="card-title mb-4">Email Template Editor</h3>
                                    <p class="card-text mb-4">Create beautiful email templates with our drag-and-drop editor. Perfect for designing responsive emails.</p>
                                    <button onclick="showUnlayerEditor()" class="btn btn-primary btn-lg rounded-pill px-4">Start Designing</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card landing-card h-100 shadow">
                                <div class="card-body text-center p-5">
                                    <div class="icon-circle mb-4">
                                        <i class="fas fa-code"></i>
                                    </div>
                                    <h3 class="card-title mb-4">Import HTML Template</h3>
                                    <p class="card-text mb-4">Already have an HTML template? Import it directly and start using it right away.</p>
                                    <button onclick="showHtmlImport()" class="btn btn-primary btn-lg rounded-pill px-4">Import HTML</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card landing-card h-100 shadow">
                                <div class="card-body text-center p-5">
                                    <div class="icon-circle mb-4">
                                        <i class="fas fa-folder-open"></i>
                                    </div>
                                    <h3 class="card-title mb-4">Manage Templates</h3>
                                    <p class="card-text mb-4">View, preview, and manage all your email templates in one place. Organize and maintain your template library.</p>
                                    <button onclick="showTemplateManager()" class="btn btn-primary btn-lg rounded-pill px-4">View Templates</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="action-buttons-container">
                    <div class="row page-titles">
                        <!-- Left side with back button -->
                        <div class="col-md-5 align-self-center">
                            <div class="back-button" style="display: none;">
                                <a href="email-builder.php" class="btn btn-outline-primary">
                                    <i class="fas fa-arrow-left"></i> Back to Options
                                </a>
                            </div>
                        </div>

                        <!-- Right side with action buttons -->
                        <div class="col-md-7 align-self-center text-right">
                            <div class="d-flex justify-content-end align-items-center">
                                <button type="button" class="btn btn-primary mr-2" id="saveButton" onclick="saveDesign()">Save Design</button>
                                <button type="button" class="btn btn-success mr-2" id="updateButton" onclick="updateCurrentTemplate()" style="display:none">Update Design</button>
                                <button type="button" class="btn btn-info mr-2" onclick="loadTemplateModal()">Load Template</button>
                                <button type="button" class="btn btn-outline-primary" onclick="newDesign()">New Design</button>
                            </div>
                        </div>
                    </div>
                </div>



                <!-- HTML Import View -->
                <div class="html-import-view" id="htmlImportView" style="display: none;">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card shadow-sm">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h4 class="mb-0" style="color: white; font-weight: 500;">Import HTML Template</h4>
                                    <button onclick="showLandingPage()" class="btn btn-light rounded-pill">
                                        <i class="fas fa-arrow-left"></i> Back
                                    </button>
                                </div>
                                <div class="card-body">
                                    <form id="htmlImportForm">
                                        <div class="form-group mb-4">
                                            <label for="templateName">Template Name</label>
                                            <input type="text" class="form-control" id="templateName" required>
                                        </div>
                                        <div class="form-group mb-4">
                                            <label>HTML Content</label>
                                            <div class="html-drop-zone p-5 text-center border rounded" id="dropZone">
                                                <i class="fas fa-file-code mb-3" style="font-size: 48px;"></i>
                                                <p class="mb-2">Drag and drop your HTML file here</p>
                                                <p class="text-muted">or</p>
                                                <textarea class="form-control mb-3" id="htmlContent" rows="10" placeholder="Paste your HTML here"></textarea>
                                                <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('fileInput').click()">
                                                    Choose File
                                                </button>
                                                <input type="file" id="fileInput" accept=".html" style="display: none;">
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <button type="submit" class="btn btn-primary">Import Template</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



                <!-- unlayer editor -->
                <div id="editor-container" style="display: none;">

                </div>




                <!-- unlayer editor -->
                <div class="modal fade" id="saveModal" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Save Template</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Template Name</label>
                                    <input type="text" class="form-control" id="saveTemplateName">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary" onclick="confirmSave()">Save</button>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="card custom-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Manage Email Templates</h4>
                        <button onclick="showLandingPage()" class="btn btn-light rounded-pill">
                            <i class="fas fa-arrow-left"></i> Back
                        </button>
                    </div>
                    <div class="card-body">
                        <!-- Rest of your code remains unchanged -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-primary active" data-filter="all">All Templates</button>
                                    <button type="button" class="btn btn-primary" data-filter="unlayer">Editor Templates</button>
                                    <button type="button" class="btn btn-primary" data-filter="imported">Imported Templates</button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="templateSearch" placeholder="Search templates...">
                                    <div class="input-group-append">
                                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row" id="templatesGrid"></div>
                    </div>
                </div>


                <!-- Load Modal -->
                <div class="modal fade" id="loadModal" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Load Template</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <input type="text" class="form-control mb-3" id="templateSearch" placeholder="Search templates...">
                                </div>
                                <div class="templates-list"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>







        <div class="footer-spacer"></div>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>

    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="dist/js/waves.js"></script>
    <script src="dist/js/sidebarmenu.js"></script>
    <script src="dist/js/custom.min.js"></script>
    <script src="https://editor.unlayer.com/embed.js"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script src="assets/node_modules/tinymce/tinymce.min.js"></script>
    <script src="assets/node_modules/tinymce/tinymce.min.js"></script>
    <script src="assets/node_modules/tinymce/themes/modern/theme.min.js"></script>
    <script src="assets/node_modules/tinymce/plugins/paste/plugin.min.js"></script>
    <script src="assets/node_modules/tinymce/plugins/link/plugin.min.js"></script>
    <script src="assets/node_modules/tinymce/plugins/table/plugin.min.js"></script>
    <script src="assets/node_modules/tinymce/plugins/code/plugin.min.js"></script>
    <script src="assets/node_modules/tinymce/plugins/preview/plugin.min.js"></script>


    <style>
        :root {
            /* Default values that will be overridden by setCSSVariables() */
            --primaryColour: #211047;
            --secondaryColour: #2a1659;
            --topbarColour: #021327;
            --textColour: #FFFFFF;
            --sectionColour: #707070;
            --backgroundColor: #f4f6f8;
            --cardBackground: #ffffff;
            --borderColor: rgba(0, 0, 0, 0.05);
            --footerBackground: #ffffff;
        }

        /* Page wrapper */
        .page-wrapper {
            min-height: calc(100vh - 64px) !important;
            padding-bottom: 70px;
            background: var(--backgroundColor);
            position: relative;
            overflow: visible;
        }

        /* Container */
        .container-fluid {
            padding: 20px;
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 180px);
            overflow: visible;
            position: relative;
        }

        /* Editor main container */
        #editor-container {
            flex: 1;
            min-height: 850px !important;
            height: calc(100vh - 180px) !important;
            width: 100%;
            margin: 0;
            padding: 0;
            background: var(--cardBackground);
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 1;
            display: block;
        }

        /* Critical fix for the iframe - ensure it takes up full space */
        #editor-container iframe {
            width: 100% !important;
            height: 100% !important;
            min-height: 850px !important;
            min-width: 100% !important;
            border: none !important;
            display: block !important;
        }

        /* Action buttons container */
        .action-buttons-container {
            position: sticky;
            top: 0;
            z-index: 10;
            background: var(--backgroundColor);
            padding: 10px 0;
            margin-bottom: 15px;
            border-bottom: 1px solid var(--borderColor);
            width: 100%;
        }

        /* Buttons row */
        .row.page-titles {
            margin: 0 !important;
            padding: 0 !important;
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        /* Editing mode body */
        body.editing-mode {
            overflow: visible;
        }

        /* Editing mode editor container */
        body.editing-mode #editor-container {
            position: relative;
            top: auto;
            left: auto;
            right: auto;
            bottom: auto;
            z-index: 10;
            height: calc(100vh - 180px) !important;
            margin-bottom: 70px;
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: 0;
            right: 0;
            left: 0;
            z-index: 999;
            padding: 15px;
            background: var(--footerBackground);
            border-top: 1px solid var(--borderColor);
        }

        /* Body */
        body {
            overflow-x: hidden;
            padding-bottom: 60px;
        }

        /* Footer spacer */
        .footer-spacer {
            height: 70px;
            width: 100%;
            clear: both;
        }

        /* Back button */
        .back-button {
            display: inline-block !important;
            position: relative;
            margin: 0 !important;
            padding: 0 !important;
        }

        .action-buttons-container .btn {
            border-radius: 4px;
            font-size: 14px;
            padding: 8px 15px;
            margin-right: 8px;
        }

        /* Keep other button styling consistent */
        .action-buttons-container .btn i {
            margin-right: 6px;
        }

        /* Modal Styling */
        .modal-header {
            background-color: var(--primaryColour);
            color: var(--textColour);
            border-radius: 4px 4px 0 0;
        }

        .modal-header .close {
            color: var(--textColour);
            opacity: 0.8;
        }

        .modal-header .close:hover {
            opacity: 1;
            color: var(--textColour);
        }

        .modal-title {
            font-weight: 500;
        }

        .list-group-item {
            border-left: none;
            border-right: none;
            transition: all 0.2s ease;
        }

        .list-group-item:first-child {
            border-top: none;
        }

        .list-group-item:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }

        .list-group-item small {
            color: #6c757d;
        }

        .btn-primary {
            background-color: var(--primaryColour);
            border-color: var(--primaryColour);
            color: var(--textColour);
        }

        .btn-primary:hover {
            background-color: var(--secondaryColour);
            border-color: var(--secondaryColour);
            color: var(--textColour);
        }

        .swal2-popup {
            border-radius: 4px;
        }

        .swal2-styled.swal2-confirm {
            background-color: var(--primaryColour);
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }

        .landing-page {
            padding: 150px 0;
            min-height: calc(100vh - 250px);
            display: flex;
            align-items: center;
            width: 100%;
        }

        .landing-page .row {
            width: 100%;
            margin: 0 auto;
            max-width: 1200px;
        }

        .landing-page .col-md-5:first-child {
            margin-right: 30px;
        }

        .landing-page .col-md-5 {
            width: 45%;
            max-width: 500px;
        }

        .landing-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            background: var(--cardBackground);
            min-height: 450px;
            height: 100%;
        }

        .landing-card .card-body {
            padding: 4.5rem !important;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .landing-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(33, 16, 71, 0.1) !important;
        }

        .btn-primary.rounded-pill {
            padding: 12px 30px;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-size: 14px;
        }

        .card-text {
            margin-bottom: 2.5rem !important;
            font-size: 1.2rem;
            line-height: 1.7;
            color: #666;
        }

        .icon-circle {
            width: 100px;
            height: 100px;
            background: rgba(var(--primaryColour-rgb, 33, 16, 71), 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem auto;
        }

        .icon-circle i {
            font-size: 40px;
            color: var(--primaryColour);
        }

        .html-import-view {
            padding: 40px 0;
            min-height: calc(100vh - 250px);
        }

        .html-import-view .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(33, 16, 71, 0.1);
        }

        .html-import-view .card-header {
            background: linear-gradient(45deg, var(--primaryColour), var(--secondaryColour));
            color: var(--textColour);
            padding: 1.5rem;
            border: none;
        }

        .html-import-view .card-body {
            padding: 2rem;
        }

        .html-drop-zone {
            background: rgba(var(--primaryColour-rgb, 33, 16, 71), 0.02);
            border: 2px dashed var(--primaryColour);
            border-radius: 15px;
            padding: 3rem !important;
            transition: all 0.3s ease;
        }

        .html-drop-zone.dragover {
            background: rgba(var(--primaryColour-rgb, 33, 16, 71), 0.05);
            border-color: var(--secondaryColour);
        }

        .html-drop-zone textarea {
            border: 1px solid rgba(var(--primaryColour-rgb, 33, 16, 71), 0.1);
            border-radius: 10px;
            padding: 1rem;
            font-family: monospace;
        }

        .html-import-view .form-control {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            border: 1px solid rgba(var(--primaryColour-rgb, 33, 16, 71), 0.1);
        }

        .html-import-view .form-control:focus {
            border-color: var(--primaryColour);
            box-shadow: 0 0 0 0.2rem rgba(var(--primaryColour-rgb, 33, 16, 71), 0.1);
        }

        .html-import-view .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 500;
        }

        .html-drop-zone i {
            transition: transform 0.3s ease;
        }

        .html-drop-zone:hover i {
            transform: scale(1.1);
        }

        .back-button .btn {
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 500;
        }

        .back-button .btn i {
            margin-right: 8px;
        }

        #templatesGrid {
            overflow-y: auto;
            padding-bottom: 100px;
        }

        .template-card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background-color: var(--cardBackground);
            margin-bottom: 20px;
        }

        .template-card .card-body {
            padding: 1rem;
            background-color: #f8f9fa;
            border-radius: 8px 8px 0 0;
        }

        .template-card .card-title {
            color: var(--primaryColour);
            font-size: 1.1rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .template-info {
            color: #6c757d;
        }

        .template-info i {
            color: var(--primaryColour);
            opacity: 0.7;
        }

        .template-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .template-card .btn-primary {
            background-color: var(--primaryColour);
            border-color: var(--primaryColour);
        }

        .template-card .btn-info {
            background-color: var(--secondaryColour);
            border-color: var(--secondaryColour);
        }

        .template-card .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-group .btn-sm {
            padding: 0.25rem 0.5rem;
        }

        .btn-group .btn-sm+.btn-sm {
            margin-left: 0.25rem;
        }

        #htmlEditorModal .modal-content {
            border: none;
            border-radius: 8px;
            overflow: hidden;
        }

        #htmlEditorModal .modal-header {
            background-color: var(--primaryColour);
            color: var(--textColour);
            padding: 1rem 1.5rem;
        }

        #htmlEditorModal .modal-body {
            padding: 20px;
        }

        #htmlEditorModal .tox.tox-tinymce {
            border: 1px solid #e2e8f0;
            border-radius: 4px;
        }

        #htmlEditorModal .modal-footer {
            border-top: 1px solid #e2e8f0;
            padding: 1rem 1.5rem;
        }

        #htmlEditorModal .btn-primary {
            background-color: var(--primaryColour);
            border-color: var(--primaryColour);
        }

        #htmlEditorModal .btn-primary:hover {
            background-color: var(--secondaryColour);
            border-color: var(--secondaryColour);
        }

        #livePreview {
            background: white;
        }

        .modal-backdrop.show {
            opacity: 0.7;
        }

        .card.custom-card .card-header {
            background-color: var(--primaryColour);
            padding: 1.5rem;
        }

        .card.custom-card .card-header h4 {
            color: var(--textColour);
            font-size: 1.5rem;
            font-weight: 500;
        }

        .btn-group .btn.active {
            background-color: var(--primaryColour) !important;
            border-color: var(--primaryColour) !important;
            color: var(--textColour) !important;
        }

        .btn-group .btn {
            background-color: var(--backgroundColor);
            color: var(--primaryColour);
            border-color: var(--primaryColour);
        }

        .btn-group .btn:hover {
            background-color: var(--primaryColour);
            color: var(--textColour);
            border-color: var(--textColour);
        }
    </style>






    <script>
        let currentTemplateId = null;
        let currentTemplateName = null;

        const emptyDesign = {
            "counters": {
                "u_column": 0,
                "u_row": 0
            },
            "body": {
                "rows": [],
                "values": {
                    "backgroundColor": "#ffffff",
                    "backgroundImage": {
                        "url": "",
                        "fullWidth": true,
                        "repeat": "no-repeat",
                        "size": "custom",
                        "position": "center"
                    },
                    "contentWidth": "500px",
                    "fontFamily": {
                        "label": "Arial",
                        "value": "arial,helvetica,sans-serif"
                    }
                }
            },
            "schemaVersion": 7
        };

        function showLandingPage() {
            $('#landingView').show();
            $('#htmlImportView').hide();
            $('#editor-container').hide();
            $('.card.custom-card').hide();
            $('.back-button').hide();
            $('body').removeClass('editing-mode');
        }

        function showHtmlImport() {
            $('#landingView').hide();
            $('#htmlImportView').show();
            $('#editor-container').hide();
            $('.back-button').show(); // Just show, don't change style
            // Hide the top bar buttons
            $('#saveButton, #updateButton, .btn-info, .btn-outline-primary').hide();
        }

        function showUnlayerEditor() {
            $('#landingView').hide();
            $('#htmlImportView').hide();
            $('#editor-container').show();
            $('.back-button').show(); // Just show, don't change style
            $('.card.custom-card').hide();
            $('#saveButton, .btn-info, .btn-outline-primary').show();
            $('#editor-container').empty();

            $('body').addClass('editing-mode');
            initializeEditor();
        }


        function showTemplateManager() {
            $('#landingView').hide();
            $('#htmlImportView').hide();
            $('#editor-container').hide();
            $('.card.custom-card').show();
            $('#templateManagementView').show();
            // Load templates when view is shown
            loadTemplates();
        }





        //template Management Functions
        function loadTemplates() {
            $.ajax({
                url: 'email-actions.php',
                method: 'POST',
                data: {
                    action: 'list'
                },
                success: function(response) {
                    if (response.success) {
                        displayTemplates(response.templates);
                    } else {
                        showNotification('error', 'Error', 'Failed to load templates');
                    }
                },
                error: function() {
                    showNotification('error', 'Error', 'Failed to load templates');
                }
            });
        }


        function displayTemplates(templates) {
            const grid = $('#templatesGrid');
            grid.empty();

            templates.forEach(template => {
                // Convert isUnlayer from string or number to boolean
                const isUnlayer = template.isUnlayer == '1' || template.isUnlayer == 1;

                const card = `
            <div class="col-md-4 template-item mb-4" data-type="${isUnlayer ? 'unlayer' : 'imported'}">
                <div class="card template-card h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-3">${template.templateName}</h5>
                        <div class="template-info mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas ${isUnlayer ? 'fa-paint-brush' : 'fa-code'} text-muted mr-2"></i>
                                <span class="text-muted">${isUnlayer ? 'Editor Template' : 'HTML Template'}</span>
                            </div>
                            <small class="text-muted">Created: ${new Date(template.createdAt).toLocaleDateString()}</small>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-between align-items-center">
                            <button class="btn btn-sm btn-primary" onclick="previewTemplate(${template.ID})">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <div class="btn-group">
                                <button class="btn btn-sm btn-info" onclick="${isUnlayer ? 'editTemplate' : 'editHtmlTemplate'}(${template.ID})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteTemplate(${template.ID}, '${template.templateName}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
                grid.append(card);
            });
        }

        function editTemplate(id) {
            loadTemplate(id);
            showUnlayerEditor();
        }

        function editHtmlTemplate(id) {
            $.ajax({
                url: 'email-actions.php',
                method: 'POST',
                data: {
                    action: 'load',
                    id: id
                },
                success: function(response) {
                    if (response.success) {
                        // Create TinyMCE editor modal if it doesn't exist
                        if (!$('#htmlEditorModal').length) {
                            $('body').append(`
                        <div class="modal fade" id="htmlEditorModal" tabindex="-1">
                            <div class="modal-dialog modal-xl" style="max-width: 95%; margin: 20px auto;">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title text-white">Edit Email Template</h5>
                                        <button type="button" class="close text-white" data-dismiss="modal">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body p-3">
                                        <div class="row">
                                            <div class="col-12">
                                                <textarea id="emailEditor">${response.html}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="button" class="btn btn-primary" onclick="saveHtmlTemplate(${id})">Save Changes</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `);

                            // Initialize TinyMCE with email-specific settings
                            tinymce.init({
                                selector: '#emailEditor',
                                height: '70vh',
                                plugins: [
                                    'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                                    'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                                    'insertdatetime', 'media', 'table', 'help', 'wordcount', 'template',
                                    'paste', 'code', 'textcolor', 'emoticons'
                                ],
                                toolbar1: 'undo redo | styles | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify',
                                toolbar2: 'bullist numlist outdent indent | link image | forecolor backcolor | table | code preview',
                                menubar: true,
                                element_format: 'html',
                                convert_urls: false,
                                paste_data_images: true,
                                valid_elements: '*[*]',
                                valid_children: '+body[style],+div[style]',
                                extended_valid_elements: 'style,link[href|rel|type]',
                                custom_elements: 'style,link,~link',
                                content_css: false,
                                content_style: `
                            body { 
                                margin: 15px; 
                                font-family: Arial, sans-serif;
                                font-size: 14px;
                                line-height: 1.6;
                            }
                            table { width: 100%; }
                            img { max-width: 100%; height: auto; }
                        `,
                                setup: function(editor) {
                                    editor.on('init', function() {
                                        editor.setContent(response.html);
                                    });
                                },
                                init_instance_callback: function(editor) {
                                    editor.setContent(response.html);
                                }
                            });

                            // Show the modal after initialization
                            $('#htmlEditorModal').modal('show');
                        }
                    } else {
                        showNotification('error', 'Error', 'Failed to load template');
                    }
                },
                error: function() {
                    showNotification('error', 'Error', 'Failed to load template');
                }
            });
        }

        // Update the saveHtmlTemplate function
        function saveHtmlTemplate(id) {
            const editor = tinymce.get('emailEditor');
            if (!editor) {
                showNotification('error', 'Error', 'Editor not initialized');
                return;
            }

            const html = editor.getContent();

            $.ajax({
                url: 'email-actions.php',
                method: 'POST',
                data: {
                    action: 'update',
                    id: id,
                    html: html,
                    design: '',
                    isUnlayer: 0
                },
                success: function(response) {
                    if (response.success) {
                        // Clean up TinyMCE
                        tinymce.remove('#emailEditor');
                        // Hide modal
                        $('#htmlEditorModal').modal('hide');
                        // Remove modal from DOM
                        $('#htmlEditorModal').remove();
                        // Show success message
                        showNotification('success', 'Success', 'Template updated successfully');
                        // Refresh template list
                        loadTemplates();
                    } else {
                        showNotification('error', 'Error', response.error || 'Failed to update template');
                    }
                },
                error: function() {
                    showNotification('error', 'Error', 'Failed to update template');
                }
            });
        }

        function previewTemplate(id) {
            $.ajax({
                url: 'email-actions.php',
                method: 'POST',
                data: {
                    action: 'load',
                    id: id
                },
                success: function(response) {
                    if (response.success) {
                        if (!$('#previewModal').length) {
                            $('body').append(`
                        <div class="modal fade" id="previewModal" tabindex="-1">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Template Preview</h5>
                                        <button type="button" class="close" data-dismiss="modal">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="previewContent" style="min-height: 500px;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `);
                        }

                        if (response.html) {
                            $('#previewContent').html(response.html);
                        } else if (response.design) {
                            $('#previewContent').html('<div class="alert alert-info">This template was created with the email editor. Please use the edit button to view it.</div>');
                        }

                        $('#previewModal').modal('show');
                    }
                }
            });
        }

        function filterTemplates(filter) {
            const searchTerm = $('#templateSearch').val().toLowerCase();
            $('.template-item').each(function() {
                const type = $(this).data('type');
                const title = $(this).find('.card-title').text().toLowerCase();
                const matchesFilter = filter === 'all' || type === filter;
                const matchesSearch = title.includes(searchTerm);
                $(this).toggle(matchesFilter && matchesSearch);
            });
        }

        //end of template management functions

        $(document).ready(function() {

            // Hide the editor buttons initially
            $('#saveButton, #updateButton, .btn-info, .btn-outline-primary').hide();
            // Your existing template search handler
            $(document).on('keyup', '#templateSearch', function() {
                const searchTerm = $(this).val().toLowerCase();
                $('.list-group-item').each(function() {
                    const text = $(this).text().toLowerCase();
                    $(this).toggle(text.includes(searchTerm));
                });
            });

            // Add the new HTML import handlers
            const dropZone = document.getElementById('dropZone');
            const fileInput = document.getElementById('fileInput');
            const htmlContent = document.getElementById('htmlContent');

            if (dropZone) { // Check if element exists before adding listeners
                dropZone.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    dropZone.classList.add('dragover');
                });

                dropZone.addEventListener('dragleave', () => {
                    dropZone.classList.remove('dragover');
                });

                dropZone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    dropZone.classList.remove('dragover');
                    const file = e.dataTransfer.files[0];
                    if (file && file.type === 'text/html') {
                        readFile(file);
                    } else {
                        showNotification('error', 'Error', 'Please drop a valid HTML file');
                    }
                });
            }

            if (fileInput) { // Check if element exists before adding listener
                fileInput.addEventListener('change', (e) => {
                    const file = e.target.files[0];
                    if (file) {
                        readFile(file);
                    }
                });
            }

            function readFile(file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    htmlContent.value = e.target.result;
                };
                reader.readAsText(file);
            }

            // Add HTML import form handler
            $('#htmlImportForm').on('submit', function(e) {
                e.preventDefault();
                const templateName = $('#templateName').val();
                const html = $('#htmlContent').val();

                if (!templateName || !html) {
                    showNotification('error', 'Error', 'Please fill in all fields');
                    return;
                }

                $.ajax({
                    url: 'email-actions.php',
                    method: 'POST',
                    data: {
                        action: 'save',
                        name: templateName,
                        html: html,
                        design: '',
                        isUnlayer: 0
                    },
                    success: function(response) {
                        if (response.success) {
                            showNotification('success', 'Success', 'Template imported successfully');
                            $('#templateName').val('');
                            $('#htmlContent').val('');
                            showLandingPage();
                        } else {
                            showNotification('error', 'Error', response.error || 'Failed to import template');
                        }
                    },
                    error: function() {
                        showNotification('error', 'Error', 'Failed to import template');
                    }
                });
            });
            // Initialize the editor
            initializeEditor();

            // Show landing page initially
            showLandingPage();


            // Filter buttons click handler
            $('.btn-group [data-filter]').click(function() {
                const filter = $(this).data('filter');
                $(this).siblings().removeClass('active');
                $(this).addClass('active');
                filterTemplates(filter);
            });

            // Search input handler
            $('#templateSearch').on('input', function() {
                const filter = $('.btn-group .btn.active').data('filter');
                filterTemplates(filter);
            });


            $(document).on('hidden.bs.modal', '#htmlEditorModal', function() {
                if (tinymce.get('emailEditor')) {
                    tinymce.remove('#emailEditor');
                }
                $(this).remove();
            });


            $(window).on('resize', function() {
                if ($('#editor-container').is(':visible')) {
                    $('#editor-container iframe').css({
                        'width': '100%',
                        'height': '100%',
                        'min-height': '850px',
                        'min-width': '100%',
                        'border': 'none',
                        'display': 'block'
                    });
                }
            });



        });


        function initializeEditor() {
            // Only initialize if editor container is visible
            if ($('#editor-container').is(':visible')) {
                // Clear the container first to avoid potential issues
                $('#editor-container').empty();

                // Add a class to the body to indicate we're in editor mode
                $('body').addClass('editing-mode');

                // Initialize Unlayer editor with improved settings
                unlayer.init({
                    id: 'editor-container',
                    projectId: 268930,
                    displayMode: 'email',
                    options: {
                        features: {
                            previewDesktop: true,
                            previewMobile: true
                        },
                        editor: {
                            minHeight: '850px',
                            height: 'calc(100vh - 180px)'
                        }
                    }
                });

                // Load empty design template
                unlayer.loadDesign(emptyDesign);

                // Make sure the action buttons container is visible
                $('.action-buttons-container').show();

                // Fix iframe sizing after a short delay to ensure the editor is fully loaded
                setTimeout(function() {
                    const editorIframe = $('#editor-container iframe');
                    if (editorIframe.length) {
                        editorIframe.css({
                            'width': '100%',
                            'height': '100%',
                            'min-height': '850px',
                            'border': '0'
                        });
                    }
                }, 500);
            }
        }


        function saveDesign() {
            $('#saveModal').modal('show');
        }

        function showNotification(type, title, message) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: type,
                title: message
            });
        }


        function confirmSave() {
            const templateName = $('#saveTemplateName').val().trim(); // Updated ID reference

            console.log('Attempting to save template with name:', templateName);

            if (!templateName) {
                showNotification('error', 'Error', 'Please enter a template name');
                return;
            }

            unlayer.exportHtml(function(data) {
                const design = JSON.stringify(data.design); // Ensure it's stringified
                const html = data.html;

                console.log('Sending data:', {
                    action: 'save',
                    name: templateName,
                    designLength: design ? design.length : 0,
                    htmlLength: html ? html.length : 0
                });

                $.ajax({
                    url: 'email-actions.php',
                    method: 'POST',
                    data: {
                        action: 'save',
                        name: templateName,
                        design: design,
                        html: html,
                        isUnlayer: 1
                    },
                    success: function(response) {
                        console.log('Save response:', response);
                        if (response.success) {
                            $('#saveModal').modal('hide');
                            $('#saveTemplateName').val(''); // Clear the input
                            showNotification('success', 'Success', 'Template saved successfully');
                        } else {
                            const errorMsg = response.error || 'Failed to save template';
                            console.error('Save failed:', errorMsg);
                            showNotification('error', 'Error', errorMsg);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Save error:', {
                            status: status,
                            error: error,
                            responseText: xhr.responseText
                        });
                        showNotification('error', 'Error', 'Failed to save template. Please check console for details.');
                    }
                });
            });
        }

        function loadTemplateModal() {
            $.ajax({
                url: 'email-actions.php',
                method: 'POST',
                data: {
                    action: 'list',
                    unlayerOnly: true
                },
                success: function(response) {
                    if (response.success) {
                        let html = '<div class="list-group">';
                        response.templates.forEach(template => {
                            //only show Unlayer templates in this modal
                            if (template.isUnlayer == 1) {
                                html += `<div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div style="cursor: pointer;" onclick="loadTemplate(${template.ID})">
                                    <strong>${template.templateName}</strong>
                                    <small class="text-muted d-block">
                                        Created: ${new Date(template.createdAt).toLocaleDateString()}
                                    </small>
                                </div>
                                <button class="btn btn-danger btn-sm" onclick="deleteTemplate(${template.ID}, '${template.templateName}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>`;
                            }
                        });
                        html += '</div>';
                        $('.templates-list').html(html);
                        $('#loadModal').modal('show');
                    }
                }
            });
        }

        function deleteTemplate(id, name) {
            Swal.fire({
                title: 'Delete Template?',
                text: `Are you sure you want to delete "${name}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#211047',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: 'email-actions.php',
                        method: 'POST',
                        data: {
                            action: 'delete',
                            id: id
                        },
                        success: function(response) {
                            if (response.success) {
                                showNotification('success', 'Success', 'Template deleted successfully');
                                loadTemplateModal(); // Refresh the list
                            } else {
                                showNotification('error', 'Error', response.error || 'Failed to delete template');
                            }
                        }
                    });
                }
            });
        }

        function loadTemplate(id) {
            $.ajax({
                url: 'email-actions.php',
                method: 'POST',
                data: {
                    action: 'load',
                    id: id
                },
                success: function(response) {
                    if (response.success) {
                        try {
                            unlayer.loadDesign(response.design);
                            $('#loadModal').modal('hide');
                            showNotification('success', 'Success', 'Template loaded successfully');

                            // Store the current template info
                            currentTemplateId = id;
                            currentTemplateName = response.templateName; // Make sure this is returned from PHP

                            // Toggle buttons
                            $('#saveButton').hide();
                            $('#updateButton').show();
                        } catch (e) {
                            console.error('Error loading design:', e);
                            showNotification('error', 'Error', 'Failed to load template');
                        }
                    } else {
                        showNotification('error', 'Error', response.error || 'Failed to load template');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Ajax error:', error);
                    showNotification('error', 'Error', 'Failed to load template');
                }
            });
        }

        function updateCurrentTemplate() {
            if (!currentTemplateId) {
                showNotification('error', 'Error', 'No template selected for update');
                return;
            }

            Swal.fire({
                title: 'Update Template',
                text: `Are you sure you want to update "${currentTemplateName}"?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#211047',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, update it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    unlayer.exportHtml(function(data) {
                        const design = JSON.stringify(data.design);
                        const html = data.html;

                        console.log('Updating template:', {
                            id: currentTemplateId,
                            name: currentTemplateName,
                            designLength: design.length
                        });

                        $.ajax({
                            url: 'email-actions.php',
                            method: 'POST',
                            data: {
                                action: 'update',
                                id: currentTemplateId,
                                name: currentTemplateName,
                                design: design,
                                html: html
                            },
                            success: function(response) {
                                console.log('Update response:', response);
                                if (response.success) {
                                    showNotification('success', 'Success', 'Template updated successfully');
                                } else {
                                    showNotification('error', 'Error', response.error || 'Failed to update template');
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error('Update error:', {
                                    status: status,
                                    error: error,
                                    response: xhr.responseText
                                });
                                showNotification('error', 'Error', 'Failed to update template');
                            }
                        });
                    });
                }
            });
        }

        function newDesign() {
            Swal.fire({
                title: 'New Design',
                text: 'Are you sure you want to start a new design? Any unsaved changes will be lost.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#211047',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, start new'
            }).then((result) => {
                if (result.isConfirmed) {
                    //first destroy existing editor instance if it exists
                    if (window.unlayer) {
                        unlayer.destroy();
                    }

                    //show the editor view
                    showUnlayerEditor();

                    //reset template state
                    currentTemplateId = null;
                    currentTemplateName = null;
                    $('#saveButton').show();
                    $('#updateButton').hide();
                    showNotification('success', 'Success', 'Started new design');
                }
            });
        }
    </script>

</body>

</html>




<?php

// function loadTemplate(id) {
//     $.ajax({
//         url: 'email-actions.php',
//         method: 'POST',
//         data: {
//             action: 'load',
//             id: id
//         },
//         success: function(response) {
//             if (response.success) {
//                 try {
//                     console.log('Raw response:', response);
//                     console.log('Design JSON before processing:', response.design);

//                     // Let's try to clean the JSON string more thoroughly
//                     let designJSON = response.design;
//                     console.log('Length of design JSON:', designJSON.length);

//                     // Log a sample of the JSON for debugging
//                     console.log('First 100 chars:', designJSON.substring(0, 100));
//                     console.log('Last 100 chars:', designJSON.substring(designJSON.length - 100));

//                     // Try to clean the JSON string
//                     designJSON = designJSON.replace(/\\/g, '');
//                     console.log('After removing backslashes:', designJSON.substring(0, 100));

//                     try {
//                         const parsedDesign = JSON.parse(designJSON);
//                         console.log('Successfully parsed design:', parsedDesign);

//                         unlayer.loadDesign(parsedDesign);
//                         $('#loadModal').modal('hide');
//                         showNotification('success', 'Success', 'Template loaded successfully');
//                     } catch (parseError) {
//                         console.error('Parse error details:', {
//                             message: parseError.message,
//                             position: parseError.message.match(/position (\d+)/)?.[1],
//                             snippet: designJSON.substring(
//                                 Math.max(0, parseError.message.match(/position (\d+)/)?.[1] - 50),
//                                 Math.min(designJSON.length, parseError.message.match(/position (\d+)/)?.[1] + 50)
//                             )
//                         });
//                         throw parseError;
//                     }
//                 } catch (e) {
//                     console.error('Error processing design:', e);
//                     console.error('Error type:', e.constructor.name);
//                     console.error('Error message:', e.message);
//                     showNotification('error', 'Error', 'Failed to parse template data');
//                 }
//             } else {
//                 console.error('Response indicated failure:', response);
//                 showNotification('error', 'Error', response.error || 'Failed to load template');
//             }
//         },
//         error: function(xhr, status, error) {
//             console.error('Ajax error details:', {
//                 status: status,
//                 error: error,
//                 response: xhr.responseText
//             });
//             showNotification('error', 'Error', 'Failed to load template');
//         }
//     });
// }

?>