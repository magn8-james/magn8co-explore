<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);


//variables for the check against whether this is new paperwork or we are editing an original one
$editMode = false;
$paperworkData = null;
$pdfId = null;
$pdfData = null;

if (isset($_GET['id']) && !empty($_GET['id'])) {
    //theres an id present so we are in edit mode
    $editMode = true;
    $paperworkId = (int)$_GET['id'];

    //fetch the paperwork details
    $paperworkQuery = "SELECT * FROM paperworks WHERE ID = '" . $paperworkId . "'";
    $paperworkData = $scdb->get_row($paperworkQuery);

    //if the paperwork data isnt found then display an error and redirect to the manager page 
    if (!$paperworkData) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Paperwork not found!'
            }).then(() => {
                window.location.href = 'paperwork-manager.php';
            });
        </script>";
        exit;
    }

    //grab the pdf id
    $pdfId = $paperworkData->pdfID;

    if ($pdfId) {

        $pdfQuery = "SELECT * FROM pdfs WHERE id = {$pdfId}";
        $pdfInfo = $scdb->get_row($pdfQuery);

        if ($pdfInfo && file_exists($pdfInfo->filePath)) {
            $pdfData = base64_encode(file_get_contents($pdfInfo->filePath));
        }
    }
}




?>
<!DOCTYPE html>
<html lang="en">
<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
$icon_path = 'assets/images/' . img_prefix() . '-favicon.png';
$title = strtoupper(company_name()) . ' | Powered by Magn8';
?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $icon_path ?>">
    <title><?php echo $title ?></title>
    <link href="dist/css/style.min.css" rel="stylesheet">
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">

    <!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="dist/css/pages/paperwork-builder.css">
    <link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

</head>

<body class="horizontal-nav skin-megna fixed-layout">
    <script>
        function setCSSVariables() {
            //NOTE USE THIS TO SET VARIABLES FOR ALL THEMED ELEMENTS IE BUTTONS, TEXT, SIDEBAR ETC
            var r = document.querySelector(':root');
            r.style.setProperty('--primaryColour', '<?php echo header_colour(); ?>');
            r.style.setProperty('--secondaryColour', '<?php echo secondary_colour(); ?>');
            r.style.setProperty('--topbarColour', '<?php echo topbar_colour(); ?>');
            r.style.setProperty('--textColour', '<?php echo text_colour(); ?>');
            r.style.setProperty('--sectionColour', '<?php echo section_colour(); ?>');
        }
        setCSSVariables();
    </script>

    <div class="container-fluid full-width-container">
        <!-- Upload Screen Header - Will be hidden after file upload -->
        <div id="uploadHeader" class="row page-header">
            <div class="col-10">
                <h2 class="header-title">Paperwork Builder</h2>
            </div>
            <div class="col-2 text-right">
                <a href="paperwork-manager.php" class="btn btn-primary back-button">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Manager
                </a>
            </div>
        </div>

        <div class="row main-content">
            <div class="col-12 col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div id="uploadSpinner" style="display: none;">
                            <p>Loading, please wait...</p>
                        </div>

                        <!--initial upload -->
                        <!-- Replace the existing upload-card div with this enhanced version -->
                        <div id="uploadCard" class="upload-container">
                            <div class="upload-card">
                                <div class="upload-card-header">
                                    <?php if (isset($_GET['id'])) { ?>
                                        <h4><i class="fas fa-file-pdf"></i> Edit Paperwork Template</h4>
                                    <?php } else { ?>
                                        <h4><i class="fas fa-file-pdf"></i> New Paperwork Template</h4>
                                    <?php } ?>
                                </div>
                                <div class="upload-card-body">



                                    <!-- Modified upload form section for paperwork-builder.php -->
                                    <form id="paperworkForm">
                                        <div class="form-group mb-4">
                                            <label for="paperworkName" class="form-label">Paperwork Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="paperworkName" name="paperworkName" required
                                                value="<?php echo isset($_GET['id']) ? htmlspecialchars($paperworkData->paperworkName) : ''; ?>">
                                        </div>

                                        <div class="form-group mb-4">
                                            <label for="paperworkDetails" class="form-label">Paperwork Details</label>
                                            <textarea class="form-control" id="paperworkDetails" name="paperworkDetails" rows="3"><?php
                                                                                                                                    echo isset($_GET['id']) ? htmlspecialchars($paperworkData->paperworkDetails) : '';
                                                                                                                                    ?></textarea>
                                        </div>

                                        <?php if (isset($_GET['id'])): ?>
                                            <!-- Hidden fields for edit mode -->
                                            <input type="hidden" id="editMode" name="editMode" value="1">
                                            <input type="hidden" id="paperworkId" name="paperworkId" value="<?php echo $_GET['id']; ?>">
                                            <input type="hidden" id="pdfId" name="pdfId" value="<?php echo $pdfId; ?>">
                                        <?php endif; ?>

                                        <!-- File upload area for new paperworks -->
                                        <?php if (!isset($_GET['id'])): ?>
                                            <!-- New upload mode toggle -->
                                            <div class="form-group mb-3">
                                                <label class="form-label">Upload Mode</label>
                                                <div class="upload-mode-switch">
                                                    <div class="btn-group" role="group" aria-label="Upload mode selection">
                                                        <button type="button" class="btn btn-primary active" id="singleModeBtn">Single PDF</button>
                                                        <button type="button" class="btn btn-outline-primary" id="multipleModeBtn">Multiple PDFs (Merge)</button>
                                                    </div>
                                                    <input type="hidden" name="uploadMode" id="uploadMode" value="single">
                                                </div>
                                            </div>

                                            <!-- Single upload area (default) -->
                                            <div id="singleUploadArea">
                                                <div id="drop-area" class="drop-area">
                                                    <div class="upload-icon">
                                                        <i class="fas fa-cloud-upload-alt"></i>
                                                    </div>
                                                    <h3 class="drop-title">Upload your PDF Document</h3>
                                                    <p class="drop-subtitle">Drag and drop your PDF file here, or click the button below to select a file</p>
                                                    <input type="file" id="fileInput" name="pdf" accept=".pdf" style="display: none;">

                                                    <button type="button" id="uploadBtn" class="upload-btn">
                                                        <i class="fas fa-file-upload"></i> Choose File
                                                    </button>
                                                    <div class="file-info" id="fileInfo" style="display: none;">
                                                        <i class="fas fa-file-pdf"></i>
                                                        <span class="file-name" id="fileName">document.pdf</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Multiple upload area (initially hidden) -->
                                            <div id="multipleUploadArea" style="display: none;">
                                                <div id="multi-drop-area" class="drop-area">
                                                    <div class="upload-icon">
                                                        <i class="fas fa-file-import"></i>
                                                    </div>
                                                    <h3 class="drop-title">Upload Multiple PDF Documents</h3>
                                                    <p class="drop-subtitle">Drag and drop your PDF files here, or click the button below to select files</p>
                                                    <input type="file" id="multiFileInput" name="pdfs[]" accept=".pdf" multiple style="display: none;">

                                                    <button type="button" id="multiUploadBtn" class="upload-btn">
                                                        <i class="fas fa-file-upload"></i> Choose Files
                                                    </button>
                                                </div>

                                                <!-- File list for re-ordering -->
                                                <div class="file-list-container mt-3" style="display: none;">
                                                    <div class="card">
                                                        <div class="card-header bg-primary text-white">
                                                            <h5 class="mb-0">PDF Files (Drag to Reorder)</h5>
                                                        </div>
                                                        <div class="card-body p-0">
                                                            <ul id="pdfSortable" class="list-group list-group-flush pdf-file-list">
                                                                <!-- Files will be added here dynamically -->
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        <?php endif; ?>

                                        <div class="text-center mt-4">
                                            <button type="submit" id="submitPaperwork" class="btn btn-primary" <?php echo (!isset($_GET['id']) && empty($_FILES['pdf']['tmp_name'])) ? 'disabled' : ''; ?>>
                                                <i class="fas fa-<?php echo isset($_GET['id']) ? 'file-pdf' : 'save'; ?>"></i>
                                                <?php echo isset($_GET['id']) ? 'Load Paperwork' : 'Save Template'; ?>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>


                        <!-- Combined row for both annotations and PDF -->
                        <div id="viewerRow" class="row flex-nowrap" style="display: none;">
                            <!-- Annotations Slim Column -->
                            <div id="annotationsColumn" class="my-annotations-panel">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-center align-items-center">
                                        <h4 class="mb-0 text-white">Field Categories</h4>
                                    </div>
                                    <div class="card-body" id="categoriesBody">
                                        <div id="categoriesList" class="accordion">
                                            <!-- Categories will be dynamically loaded here -->
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- PDF Viewer Column -->
                            <div id="pdfColumn" class="my-pdf-panel">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h4 class="mb-0 text-white">PDF Viewer</h4>
                                        <div class="back-button-container">
                                            <a href="paperwork-manager.php" class="btn btn-primary back-button">
                                                <i class="fas fa-arrow-left mr-1"></i> Back to Manager
                                            </a>
                                        </div>
                                    </div>
                                    <div class="card-body p-0"> <!-- Removed padding -->
                                        <!-- Centered Pagination Controls -->
                                        <div class="pagination-controls-wrapper">
                                            <button id="prevPage" class="btn btn-custom mx-2">
                                                <i class="fas fa-chevron-left"></i> Previous
                                            </button>
                                            <div class="page-info px-3 py-2 mx-2 bg-white rounded border">
                                                Page <span id="currentPage">0</span> of <span id="totalPages">0</span>
                                            </div>
                                            <button id="nextPage" class="btn btn-custom mx-2">
                                                Next <i class="fas fa-chevron-right"></i>
                                            </button>
                                        </div>

                                        <!-- PDF Viewer -->
                                        <div id="pdfViewer" class="position-relative"
                                            style="min-height: calc(100vh - 180px); overflow: auto;">
                                            <div class="pdf-container position-relative" style="margin: 0 auto; width: fit-content;">
                                                <canvas id="pdfCanvas"></canvas>
                                                <div id="annotationLayer" style="position: absolute; top: 0; left: 0; pointer-events: all;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="pdf-footer">
        <div class="footer-copyright">© 2025 all rights reserved - powered by magn8</div>
        <div class="center-save-button">
            <button id="footerSaveButton" class="footer-save-btn">
                <i class="fas fa-save mr-1"></i> Save All
            </button>
        </div>
    </div>



    <!-- ============================================================== -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!--Wave Effects -->
    <script src="dist/js/waves.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/interact.js/1.10.17/interact.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <!--morris JavaScript -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>


</body>



<script>
    // Set up PDF.js worker
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    // ===== GLOBAL VARIABLES =====
    let pdfDoc = null;
    let pageNum = 1;
    let currentBox = null;
    let annotations = {};
    let pdfId = null;
    let isDrawingMode = false;
    let currentFieldId = null;

    // Zoom settings
    let currentScale = 1.5; // Default scale
    let minScale = 0.5; // Minimum zoom level (50%)
    let maxScale = 4.0; // Maximum zoom level (400%)
    let zoomStep = 0.1; // How much to zoom per scroll event

    // State management
    let isPanning = false;
    let lastPanPosition = {
        x: 0,
        y: 0
    };
    let isRendering = false;
    let pendingRenderTimer = null;
    let lastWheelEventTime = 0;
    //initialize Sortable.js for PDF reordering (load this in your existing scripts)
    let pdfSortable;


    // ===== fix FUNCTIONS =====

    (function() {
        // Check if in edit mode
        const editMode = <?php echo $editMode ? 'true' : 'false'; ?>;
        if (editMode) {
            // Remove any required attributes from the file input
            document.addEventListener('DOMContentLoaded', function() {
                const fileInput = document.getElementById('fileInput');
                if (fileInput) {
                    fileInput.removeAttribute('required');
                }

                // Remove any other form validation related to files
                const paperworkForm = document.getElementById('paperworkForm');
                if (paperworkForm) {
                    paperworkForm.setAttribute('novalidate', 'novalidate');
                }
            });
        }
    })();

    // ===== INITIALIZATION FUNCTIONS =====

    $(window).on('resize', function() {
        updateAnnotationLayer();
    });



    function validateForm() {
        const paperworkName = $('#paperworkName').val().trim();
        const editMode = $('#editMode').val() === '1';
        const uploadMode = $('#uploadMode').val();

        if (!paperworkName) {
            Swal.fire({
                icon: 'warning',
                title: 'Required Field',
                text: 'Please enter a name for the paperwork.'
            });
            return false;
        }

        // Skip file validation in edit mode completely
        if (!editMode) {
            if (uploadMode === 'single') {
                // Validate single file upload
                const fileInput = document.getElementById('fileInput');
                if (!fileInput || !fileInput.files || !fileInput.files[0]) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No File Selected',
                        text: 'Please select a PDF file to upload.'
                    });
                    return false;
                }

                if (fileInput.files[0].type !== 'application/pdf') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Invalid File Type',
                        text: 'Please select a PDF file.'
                    });
                    return false;
                }
            } else if (uploadMode === 'multiple') {
                // Validate multiple file upload
                const fileCount = $('#pdfSortable .pdf-list-item').length;
                if (fileCount === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Files Selected',
                        text: 'Please select at least one PDF file to upload.'
                    });
                    return false;
                }
            }
        }

        return true;
    }



    //initialising and form handling
    // Wait for document ready
    // Wait for document ready
    $(document).ready(function() {
        // Initialize all UI components
        initializeUploadForm();
        initializeButtons();
        loadCategories();
        setupScrollableCategoriesPanel();
        adjustUILayout();
        initializeAnnotationContextMenu();

        // Set up window state tracking
        window.currentlyExpandedCategory = null;

        // Set up resize handlers
        $(window).on('resize', function() {
            adjustUILayout();
        });

        // Initial height adjustment
        adjustPdfViewerHeight();

        // Hide save button initially
        $('.center-save-button').hide();

        // Initialize event handlers
        initializeEventHandlers();

        // Exit drawing mode when clicking outside
        $('#pdfViewer').on('click', function(e) {
            if (!$(e.target).closest('#annotationLayer').length &&
                !$(e.target).closest('.field-item').length &&
                !$(e.target).hasClass('annotation-box') &&
                !$(e.target).closest('.annotation-box').length) {
                // Exit drawing mode
                isDrawingMode = false;
                currentFieldId = null;
                updateAnnotationLayerCursor();
                $('.field-item').removeClass('active');
            }
        });

        // Add debug panel in development mode
        createAdvancedDebugPanel();

        // Determine if we're in edit mode
        const editMode = $('#editMode').val() === '1';

        // In edit mode, enable the submit button and change its text
        if (editMode) {
            $('#submitPaperwork').prop('disabled', false);
            $('#submitPaperwork').html('<i class="fas fa-file-pdf"></i> Load Paperwork');

            // Check if we have an existing PDF to load in edit mode
            const pdfData = <?php echo $pdfData ? json_encode($pdfData) : 'null'; ?>;
            pdfId = <?php echo $pdfId ? $pdfId : 'null'; ?>;

            if (pdfData && pdfId) {
                console.log("Edit mode with existing PDF data detected - waiting for user to confirm details");
            }
        }

        if (!editMode) {

            // Upload mode toggle buttons (for multiple PDF uploads)
            $('#singleModeBtn, #multipleModeBtn').on('click', function() {
                const mode = $(this).attr('id') === 'singleModeBtn' ? 'single' : 'multiple';

                // Update the hidden input value
                $('#uploadMode').val(mode);

                // Update active button
                $('#singleModeBtn, #multipleModeBtn').removeClass('active btn-primary').addClass('btn-outline-primary');
                $(this).removeClass('btn-outline-primary').addClass('active btn-primary');

                // Toggle appropriate upload area
                if (mode === 'single') {
                    $('#singleUploadArea').show();
                    $('#multipleUploadArea').hide();
                } else {
                    $('#singleUploadArea').hide();
                    $('#multipleUploadArea').show();
                }

                // Reset form validation state
                validateFormState();
            })





            // Initialize sortable for PDF reordering
            initializeSortable();

            // Handle multiple PDF file selection
            $('#multiUploadBtn').on('click', function() {
                $('#multiFileInput').click();
            });

            $('#multiFileInput').on('change', function(e) {
                handleMultipleFiles(e.target.files);
            });

            // Setup drag and drop for multiple files
            const multiDropArea = $('#multi-drop-area');

            multiDropArea.on('dragover dragenter', function(e) {
                e.preventDefault();
                $(this).addClass('active');
            });

            multiDropArea.on('dragleave dragend drop', function(e) {
                e.preventDefault();
                $(this).removeClass('active');
            });

            multiDropArea.on('drop', function(e) {
                e.preventDefault();
                const files = e.originalEvent.dataTransfer.files;
                handleMultipleFiles(files);
            });

        }

        // UNIFIED FORM SUBMISSION HANDLER
        // This handles all three cases: single upload, multiple upload, and edit mode
        $('#paperworkForm').on('submit', function(e) {
            e.preventDefault();

            // Validate form regardless of mode
            if (!validateForm()) {
                return false;
            }

            // Show loading spinner
            $('#uploadSpinner').show();

            // Get the current mode
            const editMode = $('#editMode').val() === '1';
            const uploadMode = $('#uploadMode').val();

            // Choose the appropriate endpoint and method based on mode
            let endpoint, formData;

            if (editMode) {
                // EDIT MODE: Use update-paperwork.php endpoint
                endpoint = 'update-paperwork.php';
                formData = new FormData(this);

                // In edit mode with existing PDF data, we need special handling
                const existingPdfData = <?php echo $pdfData ? 'true' : 'false'; ?>;
                if (existingPdfData && pdfId) {
                    console.log("Proceeding with edit mode form submission");
                    // Continue with the form submission to update metadata
                    // but we'll handle PDF loading directly without waiting for response
                    const pdfDataToUse = <?php echo $pdfData ? json_encode($pdfData) : 'null'; ?>;
                }
            } else if (uploadMode === 'multiple') {
                // MULTIPLE PDF MODE: Use the merge-and-upload endpoint
                endpoint = 'ajax/PaperworkBuilder/merge-and-upload-pdfs.php';
                formData = new FormData();

                // Add form fields
                formData.append('paperworkName', $('#paperworkName').val().trim());
                formData.append('paperworkDetails', $('#paperworkDetails').val().trim());
                formData.append('uploadMode', 'multiple');

                // Add all PDF files in order
                const files = getOrderedFiles();
                files.forEach((file, index) => {
                    formData.append('pdf_files[]', file);
                });
            } else {
                // SINGLE PDF MODE: Use the original upload endpoint
                endpoint = 'upload-paperwork.php';
                formData = new FormData(this);
            }


            console.log("Endpoint" + endpoint);

            // AJAX request with unified success/error handling
            $.ajax({
                url: endpoint,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    $('#uploadSpinner').hide();

                    if (response.success) {
                        // Update pdfId if provided in the response
                        if (response.pdfId) {
                            pdfId = response.pdfId;
                        }

                        // Update UI to show PDF viewer
                        $('#uploadHeader').hide();
                        $('#uploadCard').slideUp();
                        $('#viewerRow').css('display', 'flex');

                        // Show save button
                        $('body').addClass('pdf-loaded');
                        $('.center-save-button').show();

                        // Special handling for edit mode with existing PDF
                        if (editMode && <?php echo $pdfData ? 'true' : 'false'; ?> && !response.pdfData) {
                            // Use the existing PDF data since the response won't include it
                            const existingPdfData = <?php echo $pdfData ? json_encode($pdfData) : 'null'; ?>;
                            console.log("Using existing PDF data in edit mode");
                            initPdfWithData(existingPdfData);
                            improvedBoxDrawing();
                            initializeZoomControls();
                            adjustUILayout();
                        }
                        // Regular case where response includes PDF data
                        else if (response.pdfData) {
                            initPdfWithData(response.pdfData);
                            improvedBoxDrawing();
                            initializeZoomControls();
                            adjustUILayout();
                        } else {
                            // Just show success message if no PDF data (metadata-only edit)
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated',
                                text: 'Paperwork details updated successfully.',
                                timer: 1500
                            });
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Operation Failed',
                            text: response.error || 'Unknown error processing paperwork'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    $('#uploadSpinner').hide();

                    let errorMessage = 'Error processing paperwork';

                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        errorMessage = xhr.responseJSON.error;
                    } else if (xhr.responseText) {
                        try {
                            const responseData = JSON.parse(xhr.responseText);
                            if (responseData.error) {
                                errorMessage = responseData.error;
                            }
                        } catch (e) {
                            console.error('Error parsing response:', e);
                        }
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Operation Failed',
                        text: errorMessage
                    });
                }
            });
        });
    });


    //initializing edit mode
    function initializeEditMode() {
        try {
            console.log("Initializing edit mode...");

            // Hide upload screen, show PDF viewer
            $('#uploadHeader').hide();
            $('#uploadCard').hide();
            $('#viewerRow').css('display', 'flex');
            $('body').addClass('pdf-loaded');
            $('.center-save-button').show();

            // Initialize with the existing PDF data
            const pdfData = <?php echo $pdfData ? json_encode($pdfData) : 'null'; ?>;
            pdfId = <?php echo $pdfId ? $pdfId : 'null'; ?>;

            if (pdfData) {
                console.log("PDF data available, initializing viewer...");

                // Check if the required functions exist before calling them
                if (typeof initPdfWithData === 'function') {
                    // Initialize PDF viewer with data
                    initPdfWithData(pdfData);

                    if (typeof improvedBoxDrawing === 'function') {
                        improvedBoxDrawing();
                    } else {
                        console.error("Function improvedBoxDrawing is not defined");
                    }

                    if (typeof initializeZoomControls === 'function') {
                        initializeZoomControls();
                    } else {
                        console.error("Function initializeZoomControls is not defined");
                    }

                    if (typeof adjustUILayout === 'function') {
                        adjustUILayout();
                    } else {
                        console.error("Function adjustUILayout is not defined");
                    }
                } else {
                    console.error("Function initPdfWithData is not defined");
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Could not initialize PDF viewer. Please refresh the page.'
                    });
                }
            } else {
                console.error("No PDF data available");
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Could not load PDF data!'
                });
            }
        } catch (error) {
            console.error("Error in initializeEditMode:", error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred initializing the editor: ' + error.message
            });
        }
    }

    // Add this function to your paperwork-builder.php file
    function initPdfWithData(pdfData) {
        console.log("Initializing PDF with base64 data");

        try {
            // Convert base64 to binary
            const binaryString = atob(pdfData);

            // Convert to Uint8Array for PDF.js
            const bytes = new Uint8Array(binaryString.length);
            for (let i = 0; i < binaryString.length; i++) {
                bytes[i] = binaryString.charCodeAt(i);
            }

            // Initialize PDF viewer with the binary data
            initPdfViewer(bytes);
        } catch (error) {
            console.error('Error initializing PDF with data:', error);
            Swal.fire({
                icon: 'error',
                title: 'PDF Loading Error',
                text: 'An error occurred while loading the PDF. Please try again.'
            });
        }
    }


    function initializeEventHandlers() {
        // Footer save button
        $('#footerSaveButton').click(saveAllAnnotations);

        // Save and cancel annotation buttons
        $(document).on('click', '.save-edit', function() {
            const $box = $(this).closest('.annotation-box');
            saveAnnotationChanges($box);
        });

        $(document).on('click', '.cancel-edit', function() {
            const $box = $(this).closest('.annotation-box');
            cancelAnnotationEdit($box);
        });

        // Page navigation clears annotations
        $('#prevPage, #nextPage').click(function() {
            $('.field-annotations').empty();
        });

        // Edit button in sidebar
        $(document).on('click', '.edit-annotation-btn', function(e) {
            e.preventDefault();
            const button = $(this);
            const annotationItem = button.closest('.annotation-item');
            const annotationId = annotationItem.data('annotation-id');

            // If already in edit mode, save changes
            if (button.hasClass('in-edit-mode')) {
                const box = $(`.annotation-box[data-annotation-id="${annotationId}"]`);
                saveAnnotationChanges(box);
            } else {
                // Reset other buttons first
                $('.edit-annotation-btn').removeClass('in-edit-mode').html('<i class="fas fa-edit"></i>');

                // Enter edit mode
                button.addClass('in-edit-mode').html('<i class="fas fa-save"></i>');
                highlightAnnotation(annotationId);
            }
        });
    }

    function initializeAnnotationLayer() {
        updateAnnotationLayer();
    }


    function initializeUploadForm() {
        const $dropArea = $('#drop-area');
        const $fileInput = $('#fileInput');
        const $uploadBtn = $('#uploadBtn');
        const $fileInfo = $('#fileInfo');
        const $fileName = $('#fileName');
        const $submitBtn = $('#submitPaperwork');
        const $paperworkForm = $('#paperworkForm');
        let selectedFile = null;

        // Prevent default drag behaviors
        $dropArea.on('dragover dragenter', function(e) {
            e.preventDefault();
            $(this).addClass('active');
        });

        $dropArea.on('dragleave dragend drop', function(e) {
            e.preventDefault();
            $(this).removeClass('active');
        });

        // Handle dropped files
        $dropArea.on('drop', function(e) {
            const file = e.originalEvent.dataTransfer.files[0];
            handleSelectedFile(file);
        });

        // Handle file input change
        $fileInput.change(function(e) {
            const file = e.target.files[0];
            handleSelectedFile(file);
        });

        // Trigger file input when button is clicked
        $uploadBtn.click(function() {
            $fileInput.click();
        });

        // Make droparea clickable
        $dropArea.find('.upload-icon, .drop-title, .drop-subtitle').on('click', function() {
            $fileInput.click();
        });

        $dropArea.on('click', function(e) {
            if ($(e.target).is($dropArea)) {
                $fileInput.click();
            }
        });



        // Helper functions
        function handleSelectedFile(file) {
            if (file && file.type === 'application/pdf') {
                selectedFile = file;
                $fileName.text(file.name);
                $fileInfo.css('display', 'flex');

                // Enable submit button when file is selected
                $submitBtn.prop('disabled', false);
            } else if (file) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid File Type',
                    text: 'Please select a PDF file.'
                });
            }
        }






        function uploadPaperwork() {
            // Show loading spinner
            $('#uploadSpinner').show();

            // Create FormData object
            const formData = new FormData();
            formData.append('pdf', selectedFile);
            formData.append('paperworkName', $('#paperworkName').val().trim());
            formData.append('paperworkDetails', $('#paperworkDetails').val().trim());

            // Send AJAX request
            $.ajax({
                url: 'upload-paperwork.php',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    $('#uploadSpinner').hide();

                    if (response.success) {
                        // Update UI to show PDF viewer
                        pdfId = response.pdfId;

                        // Update UI to show PDF viewer
                        $('#uploadHeader').hide();
                        $('#uploadCard').slideUp();
                        $('#viewerRow').css('display', 'flex');

                        // Show save button
                        $('body').addClass('pdf-loaded');
                        $('.center-save-button').show();

                        // Initialize PDF viewer with the uploaded file data
                        initPdfWithData(response.pdfData);

                        // Initialize annotation drawing
                        improvedBoxDrawing();

                        // Initialize zoom controls
                        initializeZoomControls();

                        // Adjust layout
                        adjustUILayout();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Upload Failed',
                            text: response.error || 'Unknown error uploading paperwork'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    $('#uploadSpinner').hide();

                    let errorMessage = 'Error uploading paperwork';

                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        errorMessage = xhr.responseJSON.error;
                    } else if (xhr.responseText) {
                        try {
                            const responseData = JSON.parse(xhr.responseText);
                            if (responseData.error) {
                                errorMessage = responseData.error;
                            }
                        } catch (e) {
                            console.error('Error parsing response:', e);
                        }
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Upload Failed',
                        text: errorMessage
                    });
                }
            });
        }

        // Helper function to initialize PDF with data
        function initPdfWithData(pdfData) {
            try {
                // Decode base64 data
                const binaryString = atob(pdfData);

                // Convert to Uint8Array
                const bytes = new Uint8Array(binaryString.length);
                for (let i = 0; i < binaryString.length; i++) {
                    bytes[i] = binaryString.charCodeAt(i);
                }

                // Initialize the PDF viewer with the binary data
                initPdfViewer(bytes);
            } catch (error) {
                console.error('Error initializing PDF with data:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'PDF Loading Error',
                    text: 'An error occurred while loading the PDF. Please try refreshing the page.'
                });
            }
        }
    }


    function initializeButtons() {
        // Previous page button
        $('#prevPage').click(function() {
            if (pageNum <= 1) {
                $(this).addClass('disabled');
                showPageNavigationTooltip('This is the first page');
                return false;
            }

            $(this).removeClass('disabled');
            $('#nextPage').removeClass('disabled');
            pageNum--;
            renderPage(pageNum);
        });

        // Next page button
        $('#nextPage').click(function() {
            if (!pdfDoc || pageNum >= pdfDoc.numPages) {
                $(this).addClass('disabled');
                showPageNavigationTooltip('This is the last page');
                return false;
            }

            $(this).removeClass('disabled');
            $('#prevPage').removeClass('disabled');
            pageNum++;
            renderPage(pageNum);
        });
    }

    // ===== COORDINATE CONVERSION FUNCTIONS (deprecated) =====





    // ===== PDF HANDLING FUNCTIONS =====


    async function initPdfViewer(pdfData) {
        try {
            pdfDoc = await pdfjsLib.getDocument({
                data: pdfData
            }).promise;

            $('#totalPages').text(pdfDoc.numPages);

            // Render first page
            renderPage(1);
        } catch (error) {
            console.error('Error loading PDF:', error);
            alert('Error loading PDF file. Please try again with a different file.');
        }
    }

    async function renderPage(num) {
        try {
            await safeRenderPage(num);
        } catch (error) {
            console.error('Error rendering page:', error);
        }
    }

    // ===== ANNOTATION DRAWING FUNCTIONS =====

    /**
     * COMPREHENSIVE FIXES FOR PDF ANNOTATION TOOL
     * 
     * This file contains fixes for:
     * 1. Scrolling bug with annotations
     * 2. Category switching issue 
     * 3. Improved debug tools with removal option
     * 
     * Implementation instructions at the end.
     */

    /**
     * FIX 1: IMPROVED BOX DRAWING WITH SCROLL SUPPORT
     * - Complete replacement for the initializeBoxDrawing function
     * - Ensures boxes are drawn in the correct position regardless of scroll
     */

    function improvedBoxDrawing() {
        // Get reference to the annotation layer directly
        const annotationLayer = document.getElementById('annotationLayer');
        if (!annotationLayer) return;

        // Remove any previous handlers to avoid duplicates
        $(annotationLayer).off('mousedown');

        // Add enhanced mousedown handler with improved performance
        $(annotationLayer).on('mousedown', function(e) {
            if (!currentFieldId || !isDrawingMode) return;
            e.preventDefault();

            // Get canvas and its position directly from DOM for better performance
            const canvas = document.getElementById('pdfCanvas');
            const canvasRect = canvas.getBoundingClientRect();

            // Calculate position with direct DOM access for better performance
            const startX = e.clientX - canvasRect.left;
            const startY = e.clientY - canvasRect.top;

            // Create box with vanilla JS for better performance
            const drawingBox = document.createElement('div');
            drawingBox.className = 'annotation-box drawing-in-progress';
            drawingBox.style.position = 'absolute';
            drawingBox.style.left = startX + 'px';
            drawingBox.style.top = startY + 'px';
            drawingBox.style.width = '0px';
            drawingBox.style.height = '0px';
            drawingBox.style.pointerEvents = 'none'; // Critical for preventing event capture

            // Add to DOM directly
            annotationLayer.appendChild(drawingBox);
            currentBox = drawingBox;

            // Use direct document-level event handling for mousemove
            const mouseMoveHandler = function(moveEvent) {
                if (!currentBox) return;

                // Direct position calculation for better performance
                const currentX = moveEvent.clientX - canvasRect.left;
                const currentY = moveEvent.clientY - canvasRect.top;

                // Calculate dimensions directly
                const width = Math.abs(currentX - startX);
                const height = Math.abs(currentY - startY);

                // Determine top-left corner
                const boxLeft = Math.min(currentX, startX);
                const boxTop = Math.min(currentY, startY);

                // Update box dimensions directly with vanilla JS
                currentBox.style.left = boxLeft + 'px';
                currentBox.style.top = boxTop + 'px';
                currentBox.style.width = width + 'px';
                currentBox.style.height = height + 'px';
            };

            // Add the mousemove handler
            document.addEventListener('mousemove', mouseMoveHandler);

            // Use once:true pattern for clean mouseup handling
            document.addEventListener('mouseup', function mouseUpHandler(upEvent) {
                // Clean up event handlers immediately
                document.removeEventListener('mousemove', mouseMoveHandler);
                document.removeEventListener('mouseup', mouseUpHandler);

                if (!currentBox) return;

                // Get final position
                const endX = upEvent.clientX - canvasRect.left;
                const endY = upEvent.clientY - canvasRect.top;

                // Calculate dimensions
                const width = Math.abs(endX - startX);
                const height = Math.abs(endY - startY);

                // Skip if the box is too small
                if (width < 5 || height < 5) {
                    if (currentBox.parentNode) {
                        currentBox.parentNode.removeChild(currentBox);
                    }
                    currentBox = null;
                    return;
                }

                // Determine top-left corner
                const boxLeft = Math.min(endX, startX);
                const boxTop = Math.min(endY, startY);

                // Convert to PDF coordinates for storage
                const pdfLeft = boxLeft / currentScale;
                const pdfTop = boxTop / currentScale;
                const pdfWidth = width / currentScale;
                const pdfHeight = height / currentScale;

                // Create annotation
                const annotation = {
                    paperworkFieldId: currentFieldId,
                    x: pdfLeft,
                    y: pdfTop,
                    width: pdfWidth,
                    height: pdfHeight,
                    page: pageNum
                };

                // Remove drawing box
                if (currentBox.parentNode) {
                    currentBox.parentNode.removeChild(currentBox);
                }
                currentBox = null;

                // Save the annotation
                saveAnnotation(annotation);
            }, {
                once: true
            }); // Using once:true for clean self-removal
        });

        // Update cursor styles with direct DOM access
        $(document).off('keyup.cursor').on('keyup.cursor', function(e) {
            if (e.key === "Escape" && isDrawingMode) {
                isDrawingMode = false;
                currentFieldId = null;
                // Direct DOM style update for immediate cursor change
                annotationLayer.style.cursor = 'default';
                $('.field-item').removeClass('active');
            }
        });

        console.log("✅ Enhanced box drawing with optimized performance");
    }

    function updateAnnotationLayerCursor() {
        const annotationLayer = document.getElementById('annotationLayer');
        if (!annotationLayer) return;

        if (isDrawingMode) {
            annotationLayer.style.cursor = 'crosshair';
        } else {
            annotationLayer.style.cursor = 'default';
        }
    }

    function createAnnotationBox(annotation, isEditable = false) {
        // Parse PDF coordinates
        const pdfCoords = {
            x: parseFloat(annotation.xCoord),
            y: parseFloat(annotation.yCoord),
            width: parseFloat(annotation.boxWidth),
            height: parseFloat(annotation.boxHeight)
        };

        // Convert PDF coordinates to canvas coordinates
        const canvasX = pdfCoords.x * currentScale;
        const canvasY = pdfCoords.y * currentScale;
        const canvasWidth = pdfCoords.width * currentScale;
        const canvasHeight = pdfCoords.height * currentScale;

        // Create box element with exact canvas coordinates
        const $box = $('<div>')
            .addClass('annotation-box')
            .attr('data-annotation-id', annotation.id)
            .attr('data-field-id', annotation.paperworkFieldId)
            .attr('data-pdf-x', pdfCoords.x)
            .attr('data-pdf-y', pdfCoords.y)
            .attr('data-pdf-width', pdfCoords.width)
            .attr('data-pdf-height', pdfCoords.height)
            .css({
                position: 'absolute',
                left: canvasX + 'px',
                top: canvasY + 'px',
                width: canvasWidth + 'px',
                height: canvasHeight + 'px',
                transform: ''
            });

        // Add label
        const $label = $('<div>')
            .addClass('annotation-label')
            .text(annotation.fieldName);
        $box.append($label);

        // Add editing controls if needed
        if (isEditable) {
            $box.addClass('editable');
            const $controls = $('<div>')
                .addClass('pdf-box-controls')
                .append(
                    $('<button>')
                    .addClass('btn btn-sm btn-info save-edit mr-2')
                    .html('<i class="fas fa-save"></i> Save'),
                    $('<button>')
                    .addClass('btn btn-sm btn-danger cancel-edit')
                    .html('<i class="fas fa-times"></i> Cancel')
                );
            $box.append($controls);

            // Make editable
            makeAnnotationEditable($box[0]);
        }

        return $box;
    }


    // ===== ANNOTATION EDITING FUNCTIONS =====

    function makeAnnotationEditable(element) {
        // First clean up any existing interaction
        if (interact.isSet(element)) {
            interact(element).unset();
        }

        // Reset transform
        element.style.transform = '';
        $(element).removeAttr('data-x data-y');

        // Store PDF coordinates
        const pdfX = parseFloat($(element).attr('data-pdf-x'));
        const pdfY = parseFloat($(element).attr('data-pdf-y'));
        const pdfWidth = parseFloat($(element).attr('data-pdf-width'));
        const pdfHeight = parseFloat($(element).attr('data-pdf-height'));

        // Store canvas position and original dimensions for reference
        const $box = $(element);
        $box.data('original-canvas-x', pdfX * currentScale);
        $box.data('original-canvas-y', pdfY * currentScale);
        $box.data('original-width', pdfWidth * currentScale);
        $box.data('original-height', pdfHeight * currentScale);

        // Add visual indicators for resize handles
        $box.find('.resize-handle, .annotation-inner-handle, .edit-mode-indicator').remove();

        // Add resize handles to each corner and edge
        const handles = ['n', 'e', 's', 'w', 'ne', 'se', 'sw', 'nw'];
        handles.forEach(position => {
            $('<div>')
                .addClass('resize-handle')
                .addClass(`resize-handle-${position}`)
                .css({
                    'position': 'absolute',
                    'width': '10px',
                    'height': '10px',
                    'background-color': 'white',
                    'border': '1px solid #3498db',
                    'border-radius': '50%',
                    'z-index': '300',
                    'cursor': `${position}-resize`,
                    'pointer-events': 'auto' // Ensure handles can receive events
                })
                .appendTo($box);
        });

        // Position the resize handles
        $box.find('.resize-handle-n').css({
            top: '-5px',
            left: '50%',
            transform: 'translateX(-50%)'
        });
        $box.find('.resize-handle-e').css({
            right: '-5px',
            top: '50%',
            transform: 'translateY(-50%)'
        });
        $box.find('.resize-handle-s').css({
            bottom: '-5px',
            left: '50%',
            transform: 'translateX(-50%)'
        });
        $box.find('.resize-handle-w').css({
            left: '-5px',
            top: '50%',
            transform: 'translateY(-50%)'
        });
        $box.find('.resize-handle-ne').css({
            top: '-5px',
            right: '-5px'
        });
        $box.find('.resize-handle-se').css({
            bottom: '-5px',
            right: '-5px'
        });
        $box.find('.resize-handle-sw').css({
            bottom: '-5px',
            left: '-5px'
        });
        $box.find('.resize-handle-nw').css({
            top: '-5px',
            left: '-5px'
        });

        // Add move handle in the center
        const $moveHandle = $('<div>')
            .addClass('annotation-inner-handle')
            .css({
                'position': 'absolute',
                'top': '0',
                'left': '0',
                'right': '0',
                'bottom': '0',
                'z-index': '200',
                'cursor': 'move',
                'pointer-events': 'auto' // Ensure move handle can receive events
            })
            .appendTo($box);

        // Visual indicator that box is in move mode
        $moveHandle.append(
            $('<div>')
            .addClass('move-indicator')
            .css({
                'position': 'absolute',
                'top': '50%',
                'left': '50%',
                'transform': 'translate(-50%, -50%)',
                'background': 'rgba(255, 255, 255, 0.7)',
                'padding': '4px',
                'border-radius': '50%',
                'opacity': '0.6'
            })
            .html('<i class="fas fa-arrows-alt"></i>')
        );

        // Add operation mode indicator
        const $modeIndicator = $('<div>')
            .addClass('edit-mode-indicator')
            .css({
                'position': 'absolute',
                'bottom': '-20px',
                'left': '50%',
                'transform': 'translateX(-50%)',
                'background': 'rgba(0, 0, 0, 0.7)',
                'color': 'white',
                'font-size': '10px',
                'padding': '2px 6px',
                'border-radius': '3px',
                'white-space': 'nowrap',
                'z-index': '250',
                'opacity': '0.8'
            })
            .text('Click to edit')
            .appendTo($box);

        // Create tracking variable for current mode
        let currentMode = 'none'; // 'none', 'move', or 'resize'

        // Set up interact.js with improved settings
        interact(element)
            .draggable({
                inertia: false,
                allowFrom: '.annotation-inner-handle', // Only allow dragging from center
                ignoreFrom: '.resize-handle', // Ignore drag from resize handles
                onstart: function(event) {
                    currentMode = 'move';
                    $box.addClass('move-mode').removeClass('resize-mode');
                    $box.find('.edit-mode-indicator').text('Moving');
                },
                onmove: function(event) {
                    if (currentMode !== 'move') return; // Skip if not in move mode

                    // Get current position
                    let x = parseFloat(element.getAttribute('data-x')) || 0;
                    let y = parseFloat(element.getAttribute('data-y')) || 0;

                    // Update position
                    x += event.dx;
                    y += event.dy;

                    // Apply transform
                    element.style.transform = `translate(${x}px, ${y}px)`;

                    // Store position
                    element.setAttribute('data-x', x);
                    element.setAttribute('data-y', y);
                }
            })
            .resizable({
                edges: {
                    top: '.resize-handle-n, .resize-handle-nw, .resize-handle-ne',
                    left: '.resize-handle-w, .resize-handle-nw, .resize-handle-sw',
                    bottom: '.resize-handle-s, .resize-handle-sw, .resize-handle-se',
                    right: '.resize-handle-e, .resize-handle-ne, .resize-handle-se'
                },
                inertia: false,
                onstart: function(event) {
                    currentMode = 'resize';
                    $box.addClass('resize-mode').removeClass('move-mode');
                    $box.find('.edit-mode-indicator').text('Resizing');
                },
                onmove: function(event) {
                    if (currentMode !== 'resize') return; // Skip if not in resize mode

                    // Calculate new width and height
                    element.style.width = `${event.rect.width}px`;
                    element.style.height = `${event.rect.height}px`;

                    // Handle resizing from top/left while maintaining position
                    if (event.edges.top || event.edges.left) {
                        // Get current transform
                        let x = parseFloat(element.getAttribute('data-x')) || 0;
                        let y = parseFloat(element.getAttribute('data-y')) || 0;

                        // Adjust position based on resized edges
                        if (event.edges.left) x += event.deltaRect.left;
                        if (event.edges.top) y += event.deltaRect.top;

                        // Update transform
                        element.style.transform = `translate(${x}px, ${y}px)`;

                        // Store new position
                        element.setAttribute('data-x', x);
                        element.setAttribute('data-y', y);
                    }
                }
            });

        // Add enhanced mouse event to clearly indicate modes
        $box.off('mousedown.mode').on('mousedown.mode', function(e) {
            const $target = $(e.target);

            // Update visual mode based on what was clicked
            if ($target.hasClass('resize-handle') || $target.closest('.resize-handle').length) {
                currentMode = 'resize';
                $box.addClass('resize-mode').removeClass('move-mode');
                $box.find('.edit-mode-indicator').text('Resizing');
            } else if ($target.hasClass('annotation-inner-handle') || $target.closest('.annotation-inner-handle').length) {
                currentMode = 'move';
                $box.addClass('move-mode').removeClass('resize-mode');
                $box.find('.edit-mode-indicator').text('Moving');
            }
        });

        // Add keyboard shortcuts
        setupKeyboardShortcuts(element);

        console.log("📏 Enhanced edit controls for annotation: " + $box.data('annotation-id'));
    }

    function updateAnnotationLayer() {
        const canvas = document.getElementById('pdfCanvas');
        const annotationLayer = document.getElementById('annotationLayer');

        if (canvas && annotationLayer) {
            // Ensure annotation layer dimensions match canvas
            $(annotationLayer).css({
                'position': 'absolute',
                'top': '0',
                'left': '0',
                'width': canvas.width + 'px',
                'height': canvas.height + 'px',
                'pointer-events': 'all',
                'overflow': 'visible'
            });

            // Ensure all resize handles have proper z-index
            $('.resize-handle').css('z-index', '300');
            $('.annotation-inner-handle').css('z-index', '200');
        }
    }

    function handleAnnotationDragMove(event) {
        const target = event.target;

        // Get current position
        let x = parseFloat(target.getAttribute('data-x')) || 0;
        let y = parseFloat(target.getAttribute('data-y')) || 0;

        // Update position
        x += event.dx;
        y += event.dy;

        // Update transform
        target.style.transform = `translate(${x}px, ${y}px)`;

        // Store position
        target.setAttribute('data-x', x);
        target.setAttribute('data-y', y);

        event.preventDefault();
    }

    function handleAnnotationDragEnd(event) {
        const target = event.target;

        // Ensure data attributes exist
        const x = parseFloat(target.getAttribute('data-x')) || 0;
        const y = parseFloat(target.getAttribute('data-y')) || 0;

        target.setAttribute('data-x', x);
        target.setAttribute('data-y', y);
    }

    function handleAnnotationResize(event) {
        const target = event.target;

        // Get current position
        let x = parseFloat(target.getAttribute('data-x')) || 0;
        let y = parseFloat(target.getAttribute('data-y')) || 0;

        // Update size
        target.style.width = `${event.rect.width}px`;
        target.style.height = `${event.rect.height}px`;

        // Update position if resizing from top or left
        x += event.deltaRect.left;
        y += event.deltaRect.top;

        // Update transform
        target.style.transform = `translate(${x}px, ${y}px)`;

        // Store position
        target.setAttribute('data-x', x);
        target.setAttribute('data-y', y);
    }

    function setupKeyboardShortcuts(element) {
        const $element = $(element);
        const annotationId = $element.data('annotation-id');

        // Remove existing handlers
        $(document).off('keypress.annotation-' + annotationId);
        $(document).off('keyup.annotation-' + annotationId);

        // Add new handlers
        $(document).on('keypress.annotation-' + annotationId, function(e) {
            if (e.which === 13) { // Enter key
                saveAnnotationChanges($element);
            }
        });

        $(document).on('keyup.annotation-' + annotationId, function(e) {
            if (e.key === 'Escape') {
                cancelAnnotationEdit($element);
            }
        });
    }

    function highlightAnnotation(annotationId) {
        // Clean up previous highlight
        $('.annotation-box.highlighted, .annotation-box.editable').each(function() {
            cleanupAnnotationEdit($(this));
        });

        // Find and highlight new annotation
        const box = $(`.annotation-box[data-annotation-id="${annotationId}"]`);
        if (box.length) {
            box.addClass('highlighted editable');
            makeAnnotationEditable(box[0]);
        }
    }

    function saveAnnotationChanges($box) {
        if (!$box || !$box.length) return;

        const annotationId = $box.data('annotation-id');

        // Get original PDF coordinates
        const originalPdfX = parseFloat($box.attr('data-pdf-x'));
        const originalPdfY = parseFloat($box.attr('data-pdf-y'));

        // Get transform values
        let transformX = 0;
        let transformY = 0;

        if ($box[0].style.transform) {
            const transform = $box[0].style.transform.match(/translate\(([^,]+)px,\s*([^)]+)px\)/);
            if (transform && transform.length >= 3) {
                transformX = parseFloat(transform[1]) || 0;
                transformY = parseFloat(transform[2]) || 0;
            }
        }

        // Calculate new position
        const originalCanvasX = originalPdfX * currentScale;
        const originalCanvasY = originalPdfY * currentScale;

        const newCanvasX = originalCanvasX + transformX;
        const newCanvasY = originalCanvasY + transformY;

        const newPdfX = newCanvasX / currentScale;
        const newPdfY = newCanvasY / currentScale;

        // Get dimensions
        const pdfWidth = $box[0].offsetWidth / currentScale;
        const pdfHeight = $box[0].offsetHeight / currentScale;

        // Update on server
        $.ajax({
            url: 'ajax/PaperworkBuilder/update-annotation.php',
            type: 'POST',
            data: {
                id: annotationId,
                x: newPdfX,
                y: newPdfY,
                width: pdfWidth,
                height: pdfHeight
            },
            success: function(response) {
                if (response.success) {
                    cleanupAnnotationEdit($box);
                    renderAnnotations(pageNum);
                } else {
                    console.error('Failed to update annotation:', response);
                    Swal.fire('Error', response.message || 'Failed to update annotation', 'error');
                }
            },
            error: function(error) {
                console.error('Save error:', error);
                Swal.fire('Error', 'Failed to save changes', 'error');
            }
        });
    }

    function cancelAnnotationEdit($box) {
        if (!$box || !$box.length) return;

        // Get original position
        const pdfX = parseFloat($box.attr('data-pdf-x'));
        const pdfY = parseFloat($box.attr('data-pdf-y'));

        // Convert to canvas coordinates
        const canvasX = pdfX * currentScale;
        const canvasY = pdfY * currentScale;

        // Reset position
        $box.css({
            'left': canvasX + 'px',
            'top': canvasY + 'px',
            'transform': ''
        });

        // Remove edit mode
        cleanupAnnotationEdit($box);

        // Refresh view
        renderAnnotations(pageNum);
    }

    function cleanupAnnotationEdit($box) {
        if (!$box || !$box.length) return;

        const annotationId = $box.data('annotation-id');

        // Reset buttons
        $('.edit-annotation-btn').each(function() {
            $(this).html('<i class="fas fa-edit"></i>').removeClass('in-edit-mode');
        });

        // Clean up annotation
        $box.find('.annotation-inner-handle, .resize-handle, .edit-mode-indicator, .move-indicator').remove();
        $box.removeClass('editable highlighted move-mode resize-mode');
        $box.css({
            'transform': '',
            'cursor': 'default'
        });
        $box.removeAttr('data-x data-y');

        // Ensure the box still has its proper size and position
        const pdfX = parseFloat($box.attr('data-pdf-x'));
        const pdfY = parseFloat($box.attr('data-pdf-y'));
        const pdfWidth = parseFloat($box.attr('data-pdf-width'));
        const pdfHeight = parseFloat($box.attr('data-pdf-height'));

        $box.css({
            'left': (pdfX * currentScale) + 'px',
            'top': (pdfY * currentScale) + 'px',
            'width': (pdfWidth * currentScale) + 'px',
            'height': (pdfHeight * currentScale) + 'px'
        });

        // Destroy interact
        if ($box[0] && interact.isSet($box[0])) {
            interact($box[0]).unset();
        }

        // Remove event listeners
        $(document).off('keypress.annotation-' + annotationId);
        $(document).off('keyup.annotation-' + annotationId);
        $box.off('mousedown');
    }

    // ===== RENDERING FUNCTIONS =====

    async function safeRenderPage(num) {
        return new Promise(function(resolve, reject) {
            // If currently rendering, schedule for later
            if (isRendering) {
                if (pendingRenderTimer) {
                    clearTimeout(pendingRenderTimer);
                }

                pendingRenderTimer = setTimeout(function() {
                    safeRenderPage(num).then(resolve).catch(reject);
                }, 100);
                return;
            }

            // Set rendering flag
            isRendering = true;
            pendingRenderTimer = null;

            // Find any editing annotation
            let editingAnnotationStates = [];
            $('.annotation-box.editable, .annotation-box.highlighted').each(function() {
                const $box = $(this);
                editingAnnotationStates.push({
                    id: $box.data('annotation-id'),
                    transform: $box[0].style.transform,
                    dataX: $box.attr('data-x'),
                    dataY: $box.attr('data-y'),
                    isEditable: $box.hasClass('editable'),
                    isHighlighted: $box.hasClass('highlighted')
                });
            });

            // Render page
            renderPageInternal(num)
                .then(function() {
                    isRendering = false;

                    // Restore editing state
                    if (editingAnnotationStates.length > 0) {
                        setTimeout(function() {
                            editingAnnotationStates.forEach(state => {
                                const $newBox = $(`.annotation-box[data-annotation-id="${state.id}"]`);
                                if ($newBox.length) {
                                    // Restore classes
                                    if (state.isEditable) $newBox.addClass('editable');
                                    if (state.isHighlighted) $newBox.addClass('highlighted');

                                    // Make editable if needed
                                    if (state.isEditable) {
                                        makeAnnotationEditable($newBox[0]);
                                    }

                                    // Restore transform
                                    if (state.transform) {
                                        $newBox[0].style.transform = state.transform;

                                        // Extract transform values
                                        if (state.dataX) $newBox.attr('data-x', state.dataX);
                                        if (state.dataY) $newBox.attr('data-y', state.dataY);
                                    }
                                }
                            });
                        }, 10);
                    }

                    resolve();
                })
                .catch(function(error) {
                    console.error('Render error:', error);
                    isRendering = false;
                    reject(error);
                });
        });
    }

    async function renderPageInternal(num) {
        try {
            // Store annotation states
            const annotationStates = saveAnnotationStates();

            // Get page
            const page = await pdfDoc.getPage(num);

            // Set up canvas
            const canvas = document.getElementById('pdfCanvas');
            const context = canvas.getContext('2d');

            // Clear canvas
            context.clearRect(0, 0, canvas.width, canvas.height);

            // Create viewport
            const viewport = page.getViewport({
                scale: currentScale
            });

            // Set canvas dimensions
            canvas.width = viewport.width;
            canvas.height = viewport.height;

            // Set annotation layer dimensions
            $('#annotationLayer').css({
                width: viewport.width + 'px',
                height: viewport.height + 'px'
            });

            // Render PDF
            await page.render({
                canvasContext: context,
                viewport: viewport
            }).promise;

            // Update UI
            $('#currentPage').text(num);
            updatePageNavigationButtons();

            // Load annotations
            renderAnnotations(num);

            // Restore states
            setTimeout(function() {
                restoreAnnotationStates(annotationStates);
            }, 50);

        } catch (error) {
            console.error('Error rendering page:', error);
            throw error;
        }
    }

    function saveAnnotationStates() {
        const states = [];

        $('.annotation-box').each(function() {
            const $box = $(this);

            states.push({
                id: $box.data('annotation-id'),
                fieldId: $box.data('field-id'),
                pdfX: parseFloat($box.attr('data-pdf-x')),
                pdfY: parseFloat($box.attr('data-pdf-y')),
                pdfWidth: parseFloat($box.attr('data-pdf-width')),
                pdfHeight: parseFloat($box.attr('data-pdf-height')),
                transform: $box[0].style.transform,
                dataX: $box.attr('data-x'),
                dataY: $box.attr('data-y'),
                isEditable: $box.hasClass('editable'),
                isHighlighted: $box.hasClass('highlighted')
            });
        });

        return states;
    }


    function restoreAnnotationStates(states) {
        states.forEach(state => {
            const $box = $(`.annotation-box[data-annotation-id="${state.id}"]`);

            if ($box.length) {
                // Restore data attributes
                $box.attr('data-pdf-x', state.pdfX);
                $box.attr('data-pdf-y', state.pdfY);
                $box.attr('data-pdf-width', state.pdfWidth);
                $box.attr('data-pdf-height', state.pdfHeight);

                // Restore transform
                if (state.transform) {
                    $box[0].style.transform = state.transform;
                }

                // Restore data-x/data-y
                if (state.dataX) $box.attr('data-x', state.dataX);
                if (state.dataY) $box.attr('data-y', state.dataY);

                // Restore classes
                if (state.isEditable) $box.addClass('editable');
                if (state.isHighlighted) $box.addClass('highlighted');

                // Restore interactive behavior
                if (state.isEditable) {
                    makeAnnotationEditable($box[0]);
                }
            }
        });
    }

    // ===== ANNOTATION SERVER FUNCTIONS =====

    /**
     * UPDATED renderAnnotations function
     * This tracks which category each annotation belongs to and refreshes all listings
     */
    function renderAnnotations(pageNumber) {
        // Clear existing boxes
        $('#annotationLayer').empty();

        // Exit if no PDF loaded
        if (!pdfId) return;

        // Fetch annotations
        $.ajax({
            url: `ajax/PaperworkBuilder/get-annotations.php?pdfId=${pdfId}&pageNumber=${pageNumber}`,
            type: 'GET',
            success: function(response) {
                if (response.success && Array.isArray(response.data)) {
                    // Create annotation boxes
                    response.data.forEach(annotation => {
                        const box = createAnnotationBox(annotation);
                        $('#annotationLayer').append(box);

                        // Always update field submenu for every annotation, regardless of current category
                        updateFieldSubmenu(annotation);
                    });

                    // Make sure fields with annotations are properly marked
                    // But don't force any category to open
                    trackFieldsWithAnnotations();
                } else {
                    console.log('No annotations found or invalid response format');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching annotations:', error);
            }
        });
    }

    /**
     * NEW FUNCTION: Track which fields have annotations without forcing categories open
     */
    function trackFieldsWithAnnotations() {
        // Remove any existing markers
        $('.field-item').removeClass('has-annotations');

        // Mark fields that have annotation submenus
        $('.field-annotations').each(function() {
            // If this submenu has any annotation items
            if ($(this).find('.annotation-item').length > 0) {
                // Mark the associated field item
                $(this).prev('.field-item').addClass('has-annotations');
            } else {
                // Remove empty annotation submenus
                $(this).remove();
            }
        });
    }

    function saveAnnotation(annotation) {
        if (!pdfId) return;

        $.ajax({
            url: 'save-annotation.php',
            type: 'POST',
            data: JSON.stringify({
                pdfId: pdfId,
                annotation: annotation
            }),
            contentType: 'application/json',
            success: function(response) {
                if (response.success) {
                    // Reset drawing mode
                    isDrawingMode = false;
                    currentFieldId = null;
                    $('.field-item').removeClass('active');
                    $('#annotationLayer').css('cursor', 'default');

                    // Refresh annotations
                    renderAnnotations(pageNum);
                }
            }
        });
    }

    async function saveAllAnnotations() {
        if (!pdfId) {
            alert('Please upload a PDF first');
            return;
        }

        try {
            const response = await $.ajax({
                url: 'save-annotations.php',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({
                    pdfId: pdfId,
                    annotations: annotations
                })
            });

            if (response.success) {
                Swal.fire('Success', 'Annotations saved successfully!', 'success');
            } else {
                Swal.fire('Error', 'Error saving annotations', 'error');
            }
        } catch (error) {
            console.error('Error saving annotations:', error);
            Swal.fire('Error', 'Error saving annotations', 'error');
        }
    }

    function deleteAnnotation(annotationId) {
        Swal.fire({
            title: 'Delete Annotation?',
            text: "This cannot be undone",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Deleting...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: 'ajax/PaperworkBuilder/delete-annotation.php',
                    type: 'POST',
                    data: {
                        id: annotationId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response && response.success) {
                            // Remove from DOM
                            $('#annotationLayer').find(`.annotation-box[data-annotation-id="${annotationId}"]`).remove();

                            // Remove from sidebar
                            const $annotationItem = $(`.annotation-item[data-annotation-id="${annotationId}"]`);
                            const $fieldAnnotations = $annotationItem.closest('.field-annotations');

                            $annotationItem.remove();

                            // Check if last annotation
                            if ($fieldAnnotations.length && $fieldAnnotations.children().length === 0) {
                                $fieldAnnotations.remove();
                            }

                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Annotation has been removed.',
                                timer: 1500
                            });
                        } else {
                            const errorMsg = response && response.message ? response.message : 'Unknown error occurred';
                            console.error('Delete error:', errorMsg);
                            Swal.fire('Error', errorMsg, 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', status, error);

                        try {
                            const errorObj = JSON.parse(xhr.responseText);
                            Swal.fire('Error', errorObj.message || 'Server error occurred', 'error');
                        } catch (e) {
                            Swal.fire('Error', 'Network or server error occurred', 'error');
                        }
                    }
                });
            }
        });
    }

    // ===== CATEGORY & FIELD MANAGEMENT =====

    function loadCategories() {
        $.ajax({
            url: 'ajax/PaperworkManager/get-categories.php',
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    const categoriesList = $('#categoriesList');
                    categoriesList.empty();

                    response.data.forEach(category => {
                        const categoryHtml = `
                    <div class="category-section" id="category-${category.ID}">
                        <div class="category-item" onclick="toggleFields(${category.ID})">
                            <i class="fas fa-chevron-right"></i> ${category.categoryName}
                        </div>
                        <div class="fields-submenu" id="fields-${category.ID}" style="display: none;">
                            <!-- Fields will be loaded here -->
                        </div>
                    </div>
                    `;
                        categoriesList.append(categoryHtml);
                    });
                }
            }
        });
    }

    function loadFieldsForCategory(categoryId) {
        $.ajax({
            url: `ajax/PaperworkManager/fetch-all-fields.php?categoryId=${categoryId}`,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    const fieldsContainer = $(`#fields-${categoryId}`);
                    fieldsContainer.empty();

                    if (Array.isArray(response.data) && response.data.length > 0) {
                        response.data.forEach(field => {
                            const fieldHtml = `
                        <div class="field-item"
                             data-field-id="${field.ID}"
                             onclick="activateField(${field.ID}, '${field.fieldName}', ${categoryId})">
                            ${field.fieldName}
                            <i class="fas fa-chevron-right text-muted"></i>
                        </div>
                        `;
                            fieldsContainer.append(fieldHtml);
                        });
                    } else {
                        fieldsContainer.append('<div>No fields found.</div>');
                    }
                }
            }
        });
    }

    function updateFieldSubmenu(annotation) {
        // Find the field item using the field ID
        const fieldItem = $(`.field-item[data-field-id="${annotation.paperworkFieldId}"]`);

        // If we found the field
        if (fieldItem.length) {
            // Get or create the annotation submenu
            let submenu = fieldItem.next('.field-annotations');
            if (!submenu.length) {
                submenu = $('<div>')
                    .addClass('field-annotations')
                    .insertAfter(fieldItem);
            }

            // Remove any existing annotation with the same ID
            submenu.find(`.annotation-item[data-annotation-id="${annotation.id}"]`).remove();

            // Create the annotation item
            const annotationItem = $(`
          <div class="annotation-item" data-annotation-id="${annotation.id}">
            <div class="annotation-item-content">
              <span>
                ${annotation.fieldName}
                <br/>
                <small>
                  X: ${annotation.xCoord}, Y: ${annotation.yCoord}, 
                  W: ${annotation.boxWidth}, H: ${annotation.boxHeight}
                </small>
              </span>
              <div class="annotation-controls">
                <button class="btn btn-sm btn-info edit-annotation-btn">
                  <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-danger delete-annotation-btn">
                  <i class="fas fa-trash"></i>
                </button>
              </div>
            </div>
          </div>
        `);

            // Add click handlers for edit and delete
            annotationItem.find('.edit-annotation-btn').click(() => {
                highlightAnnotation(annotation.id);
            });

            annotationItem.find('.delete-annotation-btn').click(() => {
                deleteAnnotation(annotation.id);
            });

            // Add to submenu
            submenu.append(annotationItem);

            // Mark this field as having annotations
            fieldItem.addClass('has-annotations');
        }
    }


    /**
     *  ensureFieldsWithAnnotationsAreVisible function
     * This fixes the issue by not forcing a category to remain open
     */
    function ensureFieldsWithAnnotationsAreVisible() {
        // Check if we're already in a category
        if (window.currentlyExpandedCategory !== null) {
            // We're already in a category, so only handle fields in this category
            const fieldsWithAnnotations = $(`.category-section#category-${window.currentlyExpandedCategory} .field-annotations`).prev('.field-item');

            if (fieldsWithAnnotations.length > 0) {
                // Fields are already in an open category, so we don't need to do anything special
                return;
            }
        }

        // This function is now only used for the initial state
        // It won't force a category to stay open if the user wants to switch
    }

    /**
     * toggleFields function
     * This fixes the issue where you can't switch between top-level categories
     * after creating annotations in one of them
     */
    window.toggleFields = function(categoryId) {
        // Convert categoryId to a number
        categoryId = parseInt(categoryId);

        // Get the relevant DOM elements
        const fieldsContainer = $(`#fields-${categoryId}`);
        const categoryItem = $(`#category-${categoryId} .category-item`);
        const chevron = categoryItem.find('i');

        console.log("Toggle category:", categoryId, "Currently expanded:", window.currentlyExpandedCategory);

        // If this category is already expanded, close it
        if (fieldsContainer.is(':visible')) {
            fieldsContainer.slideUp();
            chevron.removeClass('fa-chevron-down').addClass('fa-chevron-right');
            categoryItem.removeClass('expanded');
            window.currentlyExpandedCategory = null;

            // Reset drawing mode when closing a category
            isDrawingMode = false;
            currentFieldId = null;
            $('#annotationLayer').css('cursor', 'default');
            $('.field-item').removeClass('active');

            return;
        }

        // CRITICAL FIX: Force close all other category fields to ensure proper switching
        $('.fields-submenu').slideUp();
        $('.category-item i').removeClass('fa-chevron-down').addClass('fa-chevron-right');
        $('.category-item').removeClass('expanded');

        // If another category is expanded, note that we've already closed it above
        if (window.currentlyExpandedCategory !== null && window.currentlyExpandedCategory !== categoryId) {
            console.log("Closing previous category:", window.currentlyExpandedCategory);

            // Reset drawing mode when switching categories
            isDrawingMode = false;
            currentFieldId = null;
            $('#annotationLayer').css('cursor', 'default');
            $('.field-item').removeClass('active');
        }

        // Load fields for this category
        loadFieldsForCategory(categoryId);

        // Update UI
        chevron.removeClass('fa-chevron-right').addClass('fa-chevron-down');
        categoryItem.addClass('expanded');
        fieldsContainer.slideDown();

        // Set current expanded category
        window.currentlyExpandedCategory = categoryId;

        // IMPORTANT: Refresh annotation listings for the current page
        // This ensures annotations show up when switching back to a category
        setTimeout(() => {
            refreshAnnotationListings(pageNum, categoryId);
        }, 400);
    };


    /**
     * Refresh annotation listings for a specific page and category
     * This ensures annotations show properly when switching between categories
     */
    function refreshAnnotationListings(pageNumber, categoryId) {
        if (!pdfId) return;

        // Fetch all annotations for the current page
        $.ajax({
            url: `ajax/PaperworkBuilder/get-annotations.php?pdfId=${pdfId}&pageNumber=${pageNumber}`,
            type: 'GET',
            success: function(response) {
                if (response.success && Array.isArray(response.data)) {
                    // Group annotations by their field's category
                    response.data.forEach(annotation => {
                        const fieldItem = $(`.field-item[data-field-id="${annotation.paperworkFieldId}"]`);

                        // Only update listings for the current category
                        if (fieldItem.closest('.category-section').attr('id') === `category-${categoryId}`) {
                            updateFieldSubmenu(annotation);
                        }
                    });
                }
            }
        });
    }

    window.activateField = function(fieldId, fieldName, categoryId) {
        // First deactivate all fields
        $('.field-item').removeClass('active');

        // Then activate the selected field
        const fieldItem = $(`.field-item[data-field-id="${fieldId}"]`);
        fieldItem.addClass('active');

        // Set drawing mode
        currentFieldId = fieldId;
        isDrawingMode = true;

        // Update cursor style immediately using direct DOM access
        const annotationLayer = document.getElementById('annotationLayer');
        if (annotationLayer) {
            annotationLayer.style.cursor = 'crosshair';
        }

        // Make sure the current expanded category is updated
        window.currentlyExpandedCategory = categoryId;
    };

    function setupScrollableCategoriesPanel() {
        $('#categoriesBody').addClass('scrollable-categories');

        $(window).on('resize', function() {
            adjustCategoriesPanelHeight();
        });

        adjustCategoriesPanelHeight();
    }

    function adjustCategoriesPanelHeight() {
        const categoriesBody = $('#categoriesBody');
        const windowHeight = $(window).height();
        const headerHeight = $('.card-header').outerHeight();
        const footerHeight = 40;

        categoriesBody.css('max-height', (windowHeight - headerHeight - footerHeight - 40) + 'px');
    }

    // ===== LAYOUT FUNCTIONS =====

    function adjustUILayout() {
        const windowHeight = window.innerHeight;
        const footerHeight = 40;

        $('.full-width-container').css('height', windowHeight + 'px');
        $('.main-content').css('height', (windowHeight - footerHeight) + 'px');

        $('#viewerRow').css('height', (windowHeight - footerHeight) + 'px');
        $('.my-annotations-panel').css('height', (windowHeight - footerHeight) + 'px');
        $('.my-pdf-panel').css('height', (windowHeight - footerHeight) + 'px');

        const headerHeight = 60;
        const paginationHeight = 50;
        const pdfViewerHeight = windowHeight - footerHeight - headerHeight - paginationHeight;
        $('#pdfViewer').css('height', pdfViewerHeight + 'px');

        initializeAnnotationLayer();
    }

    function adjustPdfViewerHeight() {
        const viewerHeight = window.innerHeight - 160;
        $('#pdfViewer').css('height', viewerHeight + 'px');
        $('.my-annotations-panel').css('height', (window.innerHeight - 100) + 'px');
    }

    // ===== NAVIGATION FUNCTIONS =====

    function showPageNavigationTooltip(message) {
        $('.page-nav-tooltip').remove();

        const tooltip = $('<div>')
            .addClass('page-nav-tooltip')
            .text(message)
            .appendTo('body')
            .fadeIn(200);

        const pageInfo = $('.page-info');
        const position = pageInfo.offset();

        tooltip.css({
            top: position.top - tooltip.outerHeight() - 10,
            left: position.left + (pageInfo.outerWidth() - tooltip.outerWidth()) / 2
        });

        setTimeout(() => {
            tooltip.fadeOut(200, function() {
                $(this).remove();
            });
        }, 2000);
    }

    function updatePageNavigationButtons() {
        if (pageNum <= 1) {
            $('#prevPage').addClass('disabled');
        } else {
            $('#prevPage').removeClass('disabled');
        }

        if (pdfDoc && pageNum >= pdfDoc.numPages) {
            $('#nextPage').addClass('disabled');
        } else {
            $('#nextPage').removeClass('disabled');
        }
    }

    // ===== ZOOM FUNCTIONS =====

    function initializeZoomControls() {
        createZoomControls();
        setupScrollWheelZoom();
        setupPanningControls();
        updateZoomDisplay();
    }

    function createZoomControls() {
        const zoomControlsHtml = `
        <div class="zoom-controls mx-2">
            <button id="zoomOut" class="btn btn-sm btn-custom mx-1" title="Zoom Out">
                <i class="fas fa-search-minus"></i>
            </button>
            <span id="zoomLevel" class="px-2 py-1 bg-white rounded border">150%</span>
            <button id="zoomIn" class="btn btn-sm btn-custom mx-1" title="Zoom In">
                <i class="fas fa-search-plus"></i>
            </button>
            <button id="zoomReset" class="btn btn-sm btn-custom mx-1" title="Reset Zoom">
                <i class="fas fa-compress-arrows-alt"></i>
            </button>
        </div>
    `;

        $('.pagination-controls-wrapper').append(zoomControlsHtml);

        $('#zoomIn').on('click', function() {
            changeZoomLevel(currentScale + zoomStep * 2);
        });

        $('#zoomOut').on('click', function() {
            changeZoomLevel(currentScale - zoomStep * 2);
        });

        $('#zoomReset').on('click', function() {
            changeZoomLevel(1.5);
        });
    }

    function setupScrollWheelZoom() {
        const $pdfViewer = $('#pdfViewer');

        $pdfViewer.on('wheel', function(e) {
            if (e.ctrlKey) {
                e.preventDefault();

                const now = Date.now();
                if (now - lastWheelEventTime < 50) {
                    return;
                }
                lastWheelEventTime = now;

                const viewerRect = $pdfViewer[0].getBoundingClientRect();
                const mouseX = e.clientX - viewerRect.left;
                const mouseY = e.clientY - viewerRect.top;

                const scrollLeft = $pdfViewer.scrollLeft();
                const scrollTop = $pdfViewer.scrollTop();

                const pointXBeforeZoom = scrollLeft + mouseX;
                const pointYBeforeZoom = scrollTop + mouseY;

                const delta = e.originalEvent.deltaY;
                const oldScale = currentScale;
                const newScale = delta < 0 ?
                    Math.min(maxScale, currentScale + zoomStep) :
                    Math.max(minScale, currentScale - zoomStep);

                if (oldScale === newScale) return;

                currentScale = newScale;

                safeRenderPage(pageNum).then(() => {
                    const scaleRatio = newScale / oldScale;

                    const pointXAfterZoom = pointXBeforeZoom * scaleRatio;
                    const pointYAfterZoom = pointYBeforeZoom * scaleRatio;

                    $pdfViewer.scrollLeft(pointXAfterZoom - mouseX);
                    $pdfViewer.scrollTop(pointYAfterZoom - mouseY);

                    updateZoomDisplay();
                });
            }
        });
    }

    function setupPanningControls() {
        const $pdfViewer = $('#pdfViewer');

        $pdfViewer.on('mousedown', function(e) {
            if (e.button === 1 || (e.button === 0 && e.altKey)) {
                e.preventDefault();
                isPanning = true;

                $pdfViewer.addClass('panning').css('cursor', 'grabbing');

                lastPanPosition = {
                    x: e.pageX,
                    y: e.pageY
                };
            }
        });

        let lastPanUpdateTime = 0;
        $(document).on('mousemove', function(e) {
            if (isPanning) {
                const now = Date.now();
                if (now - lastPanUpdateTime < 16) {
                    return;
                }
                lastPanUpdateTime = now;

                const deltaX = e.pageX - lastPanPosition.x;
                const deltaY = e.pageY - lastPanPosition.y;

                $pdfViewer.scrollLeft($pdfViewer.scrollLeft() - deltaX);
                $pdfViewer.scrollTop($pdfViewer.scrollTop() - deltaY);

                lastPanPosition = {
                    x: e.pageX,
                    y: e.pageY
                };
            }
        });

        $(document).on('mouseup', function(e) {
            if (isPanning) {
                isPanning = false;
                $pdfViewer.removeClass('panning').css('cursor', 'auto');
            }
        });

        $(window).on('mouseleave', function() {
            if (isPanning) {
                isPanning = false;
                $pdfViewer.removeClass('panning').css('cursor', 'auto');
            }
        });
    }

    function updateZoomDisplay() {
        $('#zoomLevel').text(Math.round(currentScale * 100) + '%');
    }

    function changeZoomLevel(newScale) {
        // Apply min/max bounds
        newScale = Math.max(minScale, Math.min(maxScale, newScale));

        // Only proceed if scale changed
        if (newScale !== currentScale) {
            // Store old scale for ratio calculation
            const oldScale = currentScale;

            // Update the scale value
            currentScale = newScale;

            // Render the page with new scale
            safeRenderPage(pageNum).then(() => {
                // Use debounced function here instead of direct call
                debouncedRenderAnnotations(pageNum);

                // Update the zoom display (this is fine to call directly)
                updateZoomDisplay();
            });
        }
    }

    // ===== Debounce function =====

    /**
     * Creates a debounced function that delays invoking func until after wait milliseconds
     * have elapsed since the last time the debounced function was invoked.
     * 
     * @param {Function} func - The function to debounce
     * @param {number} wait - The number of milliseconds to delay
     * @return {Function} - The debounced function
     */
    function debounce(func, wait) {
        let timeout;

        return function executedFunction(...args) {
            // Save this context
            const context = this;

            // Clear previous timeout
            clearTimeout(timeout);

            // Set new timeout
            timeout = setTimeout(() => {
                func.apply(context, args);
            }, wait);
        };
    }

    // ===== Annotation quick edit function =====

    // Add the context menu styles to the document
    function addContextMenuStyles() {
        // Add styles if they don't already exist
        if ($('#annotation-context-menu-styles').length === 0) {
            $('<style id="annotation-context-menu-styles">')
                .text(`
                .annotation-context-menu {
                    position: absolute;
                    background: white;
                    border-radius: 4px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
                    padding: 5px 0;
                    min-width: 150px;
                    z-index: 1000;
                    animation: contextMenuFadeIn 0.1s ease-out;
                }
                
                @keyframes contextMenuFadeIn {
                    from { opacity: 0; transform: translateY(5px); }
                    to { opacity: 1; transform: translateY(0); }
                }

                .context-menu-item {
                    padding: 8px 15px;
                    display: flex;
                    align-items: center;
                    cursor: pointer;
                    color: #333;
                    font-size: 13px;
                    transition: background 0.2s;
                }
                
                .context-menu-item:hover {
                    background: #f0f0f0;
                }
                
                .context-menu-item:active {
                    background: #e0e0e0;
                }
                
                .context-menu-item i {
                    margin-right: 8px;
                    width: 16px;
                    text-align: center;
                    font-size: 14px;
                }
                
                .context-menu-item.danger {
                    color: #e74c3c;
                }
                
                .context-menu-item.danger:hover {
                    background: #ffeeee;
                }
                
                .context-menu-divider {
                    height: 1px;
                    background: #e0e0e0;
                    margin: 5px 0;
                }
            `)
                .appendTo('head');
        }
    }

    // Initialize the context menu functionality
    function initializeAnnotationContextMenu() {
        // Add styles
        addContextMenuStyles();

        // Remove any existing context menu event handlers
        $(document).off('contextmenu.annotation mousedown.contextmenu');

        // Add context menu handler to annotations
        $(document).on('contextmenu.annotation', '.annotation-box', function(e) {
            e.preventDefault();

            // Get the annotation box
            const $box = $(this);
            const annotationId = $box.data('annotation-id');
            const fieldId = $box.data('field-id');

            // Check if already in edit mode
            const isEditable = $box.hasClass('editable');

            // Remove existing context menus
            $('.annotation-context-menu').remove();

            // Create new context menu
            const $menu = $('<div>')
                .addClass('annotation-context-menu')
                .css({
                    top: e.pageY + 'px',
                    left: e.pageX + 'px'
                });

            // Add menu items
            if (!isEditable) {
                // Edit option
                $menu.append(
                    $('<div>')
                    .addClass('context-menu-item')
                    .append($('<i>').addClass('fas fa-edit'))
                    .append('Edit Annotation')
                    .on('click', function() {
                        // Start editing the annotation
                        highlightAnnotation(annotationId);
                        $menu.remove();
                    })
                );
            } else {
                // Save option
                $menu.append(
                    $('<div>')
                    .addClass('context-menu-item')
                    .append($('<i>').addClass('fas fa-save'))
                    .append('Save Changes')
                    .on('click', function() {
                        // Save editing changes
                        saveAnnotationChanges($box);
                        $menu.remove();
                    })
                );

                // Cancel option
                $menu.append(
                    $('<div>')
                    .addClass('context-menu-item')
                    .append($('<i>').addClass('fas fa-times'))
                    .append('Cancel Editing')
                    .on('click', function() {
                        // Cancel editing
                        cancelAnnotationEdit($box);
                        $menu.remove();
                    })
                );
            }

            // Add divider
            $menu.append($('<div>').addClass('context-menu-divider'));

            // Get annotation information
            const annotationPageNumber = pageNum;
            const pdfCoords = {
                x: parseFloat($box.attr('data-pdf-x')),
                y: parseFloat($box.attr('data-pdf-y')),
                width: parseFloat($box.attr('data-pdf-width')),
                height: parseFloat($box.attr('data-pdf-height'))
            };

            // Field details
            let fieldName = $box.find('.annotation-label').text() || 'Unknown Field';

            // Add annotation details option
            $menu.append(
                $('<div>')
                .addClass('context-menu-item')
                .append($('<i>').addClass('fas fa-info-circle'))
                .append('Annotation Details')
                .on('click', function() {
                    // Show annotation details
                    showAnnotationDetails(annotationId, fieldName, pdfCoords, annotationPageNumber);
                    $menu.remove();
                })
            );

            // Add divider
            $menu.append($('<div>').addClass('context-menu-divider'));

            // Delete option
            $menu.append(
                $('<div>')
                .addClass('context-menu-item danger')
                .append($('<i>').addClass('fas fa-trash'))
                .append('Delete Annotation')
                .on('click', function() {
                    // Delete the annotation
                    deleteAnnotation(annotationId);
                    $menu.remove();
                })
            );

            // Add to document
            $('body').append($menu);

            // Close menu when clicking elsewhere
            $(document).on('mousedown.contextmenu', function(e) {
                if (!$(e.target).closest('.annotation-context-menu').length) {
                    $('.annotation-context-menu').remove();
                    $(document).off('mousedown.contextmenu');
                }
            });
        });
    }

    // Show annotation details in a modal
    function showAnnotationDetails(annotationId, fieldName, coords, pageNumber) {
        // Create the modal if it doesn't exist
        if ($('#annotation-details-modal').length === 0) {
            const $modal = $(`
            <div id="annotation-details-modal" style="
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 9999;
                opacity: 0;
                transition: opacity 0.2s;
            ">
                <div class="modal-content" style="
                    background: white;
                    border-radius: 5px;
                    width: 400px;
                    padding: 20px;
                    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
                    transform: translateY(20px);
                    transition: transform 0.2s;
                ">
                    <div class="modal-header" style="
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        margin-bottom: 15px;
                    ">
                        <h3 style="margin: 0; font-size: 18px;">Annotation Details</h3>
                        <button id="close-details-modal" style="
                            background: none;
                            border: none;
                            font-size: 20px;
                            cursor: pointer;
                            color: #999;
                        ">&times;</button>
                    </div>
                    <div class="modal-body">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="padding: 8px; border-bottom: 1px solid #eee; font-weight: bold;">ID:</td>
                                <td style="padding: 8px; border-bottom: 1px solid #eee;" id="details-id"></td>
                            </tr>
                            <tr>
                                <td style="padding: 8px; border-bottom: 1px solid #eee; font-weight: bold;">Field:</td>
                                <td style="padding: 8px; border-bottom: 1px solid #eee;" id="details-field"></td>
                            </tr>
                            <tr>
                                <td style="padding: 8px; border-bottom: 1px solid #eee; font-weight: bold;">Page:</td>
                                <td style="padding: 8px; border-bottom: 1px solid #eee;" id="details-page"></td>
                            </tr>
                            <tr>
                                <td style="padding: 8px; border-bottom: 1px solid #eee; font-weight: bold;">Position:</td>
                                <td style="padding: 8px; border-bottom: 1px solid #eee;" id="details-position"></td>
                            </tr>
                            <tr>
                                <td style="padding: 8px; border-bottom: 1px solid #eee; font-weight: bold;">Size:</td>
                                <td style="padding: 8px; border-bottom: 1px solid #eee;" id="details-size"></td>
                            </tr>
                        </table>
                    </div>
                    <div class="modal-footer" style="
                        margin-top: 20px;
                        text-align: right;
                    ">
                        <button id="edit-from-details" style="
                            background: #3498db;
                            color: white;
                            border: none;
                            padding: 8px 15px;
                            border-radius: 4px;
                            cursor: pointer;
                            margin-right: 10px;
                        ">Edit</button>
                        <button id="close-details-btn" style="
                            background: #eee;
                            border: none;
                            padding: 8px 15px;
                            border-radius: 4px;
                            cursor: pointer;
                        ">Close</button>
                    </div>
                </div>
            </div>
        `);

            $('body').append($modal);

            // Close modal events
            $('#close-details-modal, #close-details-btn').on('click', function() {
                $('#annotation-details-modal').css('opacity', '0');
                $('#annotation-details-modal .modal-content').css('transform', 'translateY(20px)');
                setTimeout(function() {
                    $('#annotation-details-modal').hide();
                }, 200);
            });
        }

        // Populate modal with annotation details
        $('#details-id').text(annotationId);
        $('#details-field').text(fieldName);
        $('#details-page').text(pageNumber);
        $('#details-position').text(`X: ${coords.x.toFixed(2)}, Y: ${coords.y.toFixed(2)}`);
        $('#details-size').text(`Width: ${coords.width.toFixed(2)}, Height: ${coords.height.toFixed(2)}`);

        // Edit button event
        $('#edit-from-details').off('click').on('click', function() {
            highlightAnnotation(annotationId);
            $('#close-details-btn').click();
        });

        // Show modal with animation
        $('#annotation-details-modal').show().css('opacity', '1');
        setTimeout(function() {
            $('#annotation-details-modal .modal-content').css('transform', 'translateY(0)');
        }, 10);
    }


    // ===== DEBUGGING TOOLS =====

    function enhancedDebugPanel() {
        // Remove any existing debug tools first
        $('#debugButton, #debugPanel').remove();

        // Create enhanced debug button
        const $button = $('<button>')
            .attr('id', 'debugButton')
            .addClass('btn btn-info')
            .text('Debug')
            .css({
                position: 'fixed',
                top: '80px',
                right: '20px',
                zIndex: 9998,
                padding: '5px 15px',
                borderRadius: '4px',
                boxShadow: '0 2px 5px rgba(0,0,0,0.2)'
            })
            .on('click', function() {
                if ($('#debugPanel').length) {
                    $('#debugPanel').toggle();
                } else {
                    createEnhancedDebugPanel();
                }
            });

        $('body').append($button);
    }

    function createEnhancedDebugPanel() {
        // Create enhanced panel HTML with test box controls
        const debugPanelHtml = `
        <div id="debugPanel" style="position: fixed; bottom: 60px; right: 20px; width: 350px; 
             background: white; border: 1px solid #ccc; box-shadow: 0 0 15px rgba(0,0,0,0.3);
             z-index: 9999; padding: 15px; border-radius: 5px; font-size: 13px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <h5 style="margin: 0; font-weight: bold;">PDF Annotation Debug Tools</h5>
                <button id="closeDebug" style="background: none; border: none; cursor: pointer; font-size: 16px; color: #666;">×</button>
            </div>
            
            <div style="margin-bottom: 15px; display: flex; gap: 8px; flex-wrap: wrap;">
                <button id="testCoordinates" class="btn btn-sm btn-primary">Test Coords</button>
                <button id="toggleDebugMode" class="btn btn-sm btn-info">Show Coords</button>
                <button id="createTestBox" class="btn btn-sm btn-success">Add Test Box</button>
                <button id="removeTestBoxes" class="btn btn-sm btn-danger">Remove Test Boxes</button>
                <button id="removeDebugTool" class="btn btn-sm btn-warning">Remove Debug Tool</button>
            </div>
            
            <div style="background: #f8f9fa; padding: 10px; border-radius: 4px; margin-bottom: 10px;">
                <div><strong>Mouse:</strong> <span id="debugMousePos">-</span></div>
                <div><strong>PDF Coords:</strong> <span id="debugPdfCoords">-</span></div>
                <div><strong>Scale:</strong> <span id="debugScale">${currentScale}</span></div>
                <div><strong>Scroll:</strong> <span id="debugScroll">-</span></div>
            </div>
            
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <strong>Debug Log:</strong>
                    <button id="clearLog" class="btn btn-sm btn-link">Clear</button>
                </div>
                <div id="debugLog" style="height: 100px; overflow-y: auto; font-size: 12px; 
                     background: #f5f5f5; padding: 5px; border: 1px solid #ddd; margin-top: 5px;"></div>
            </div>
        </div>
    `;

        // Add panel to document
        $('body').append(debugPanelHtml);

        // Set up event handlers
        $('#closeDebug').on('click', function() {
            $('#debugPanel').hide();
        });

        $('#testCoordinates').on('click', function() {
            testCoordinateSystem();
        });

        $('#clearLog').on('click', function() {
            $('#debugLog').empty();
            debugLog('Log cleared');
        });

        $('#createTestBox').on('click', function() {
            createTestAnnotationBox();
        });

        $('#removeTestBoxes').on('click', function() {
            $('.annotation-box.test-annotation').remove();
            debugLog('Test boxes removed');
        });

        $('#removeDebugTool').on('click', function() {
            $('#debugButton, #debugPanel').remove();
            debugLog('Debug tool removed');
        });

        let debugMode = false;
        $('#toggleDebugMode').on('click', function() {
            debugMode = !debugMode;
            if (debugMode) {
                $(this).text('Hide Coords').addClass('btn-warning').removeClass('btn-info');
                setupEnhancedDebugMouseTracking();
            } else {
                $(this).text('Show Coords').addClass('btn-info').removeClass('btn-warning');
                $('#annotationLayer').off('mousemove.debug');
            }
        });

        // Log initialization
        debugLog('Debug panel initialized');
    }

    function setupEnhancedDebugMouseTracking() {
        $('#annotationLayer').on('mousemove.debug', function(e) {
            const canvas = document.getElementById('pdfCanvas');
            const canvasRect = canvas.getBoundingClientRect();
            const $viewer = $('#pdfViewer');

            // Get scroll position
            const scrollLeft = $viewer.scrollLeft();
            const scrollTop = $viewer.scrollTop();

            // Get mouse position
            const mouseX = e.clientX;
            const mouseY = e.clientY;

            // Calculate canvas-relative position with scroll
            const canvasX = (mouseX - canvasRect.left) + scrollLeft;
            const canvasY = (mouseY - canvasRect.top) + scrollTop;

            // Convert to PDF coordinates
            const pdfX = canvasX / currentScale;
            const pdfY = canvasY / currentScale;

            // Update debug panel
            $('#debugMousePos').text(`X: ${mouseX}, Y: ${mouseY}`);
            $('#debugPdfCoords').text(`X: ${pdfX.toFixed(1)}, Y: ${pdfY.toFixed(1)}`);
            $('#debugScale').text(currentScale.toFixed(2));
            $('#debugScroll').text(`L: ${scrollLeft}, T: ${scrollTop}`);
        });
    }

    function createTestAnnotationBox() {
        // Get scroll position for accurate placement
        const $viewer = $('#pdfViewer');
        const scrollLeft = $viewer.scrollLeft();
        const scrollTop = $viewer.scrollTop();

        // Get canvas position
        const canvas = document.getElementById('pdfCanvas');
        const canvasRect = canvas.getBoundingClientRect();

        // Calculate center of visible area in canvas coordinates
        const visibleCenterX = scrollLeft + ($viewer.width() / 2);
        const visibleCenterY = scrollTop + ($viewer.height() / 2);

        // Convert to PDF coordinates
        const pdfX = visibleCenterX / currentScale;
        const pdfY = visibleCenterY / currentScale;

        // Create test annotation data
        const testAnnotation = {
            id: 'test-' + Date.now(),
            paperworkFieldId: 0,
            fieldName: 'Test Box',
            xCoord: pdfX - 50, // offset from center
            yCoord: pdfY - 25,
            boxWidth: 100,
            boxHeight: 50
        };

        // Create box element
        const $box = createAnnotationBox(testAnnotation);
        $box.addClass('test-annotation')
            .css('background-color', 'rgba(255, 100, 100, 0.3)')
            .css('border', '2px dashed #ff5722');

        // Add to annotation layer
        $('#annotationLayer').append($box);

        // Log action
        debugLog(`Test box created at PDF(${testAnnotation.xCoord.toFixed(1)}, ${testAnnotation.yCoord.toFixed(1)})`);
    }

    function debugLog(message) {
        const $debugLog = $('#debugLog');
        if ($debugLog.length) {
            const timestamp = new Date().toLocaleTimeString();
            $debugLog.prepend(`<div style="border-bottom: 1px solid #eee; padding-bottom: 3px;">[${timestamp}] ${message}</div>`);
        } else {
            console.log('[Debug]', message);
        }
    }

    function simplifiedCoordinateDebugger() {
        // Remove existing
        $('#position-indicator, #toggle-debugger-btn').remove();

        // Create a position indicator that follows the mouse exactly
        const $indicator = $('<div id="position-indicator">')
            .css({
                position: 'absolute',
                width: '10px',
                height: '10px',
                borderRadius: '50%',
                background: 'red',
                border: '2px solid white',
                transform: 'translate(-50%, -50%)',
                pointerEvents: 'none',
                zIndex: 9999,
                boxShadow: '0 0 5px rgba(0,0,0,0.5)'
            })
            .appendTo('#annotationLayer');

        // Track mouse movement DIRECTLY relative to canvas
        $('#annotationLayer').on('mousemove', function(e) {
            const canvas = document.getElementById('pdfCanvas');
            const canvasRect = canvas.getBoundingClientRect();

            // Get position relative to canvas without scroll adjustments
            const x = e.clientX - canvasRect.left;
            const y = e.clientY - canvasRect.top;

            // Position the indicator
            $indicator.css({
                left: x + 'px',
                top: y + 'px',
                display: 'block'
            });
        });

        // Hide when mouse leaves
        $('#annotationLayer').on('mouseleave', function() {
            $indicator.css('display', 'none');
        });

        return {
            remove: function() {
                $indicator.remove();
                $('#annotationLayer').off('mousemove mouseleave');
            }
        };
    }

    /**
     * Important: Check if there is a CSS mismatch between the position:absolute 
     * elements and the PDF canvas causing this issue
     */
    function fixAnnotationLayerCSS() {
        // Make sure annotation layer and canvas are properly aligned
        const $annotationLayer = $('#annotationLayer');
        const $canvas = $('#pdfCanvas');

        $annotationLayer.css({
            position: 'absolute',
            top: '0',
            left: '0',
            width: $canvas.width() + 'px',
            height: $canvas.height() + 'px',
            pointerEvents: 'all',
            // Important: make sure overflow is visible
            overflow: 'visible'
        });

        // Make sure the container is properly positioned
        $('.pdf-container').css({
            position: 'relative',
            overflow: 'visible'
        });
    }

    const debouncedRenderAnnotations = debounce(renderAnnotations, 150);

    /**
     * Advanced Debug Panel for PDF Annotation Tool
     * This provides developers with robust debugging tools for the PDF annotation system
     */

    // Global state tracking for debug purposes
    const debugState = {
        active: false,
        mode: 'inactive', // Values: inactive, grid, coords, ruler, tracking
        trackedObjects: [],
        showStateOverlay: false,
        gridSettings: {
            size: 50,
            color: 'rgba(0, 100, 255, 0.3)',
            visible: false
        },
        rulerSettings: {
            visible: false,
            startX: 0,
            startY: 0,
            endX: 0,
            endY: 0
        }
    };

    function createAdvancedDebugPanel() {
        // Remove any existing debug panel
        $('#advancedDebugPanel, #debugToggleButton, #stateOverlay, #debugGrid, #debugRuler').remove();

        // Create toggle button with badge
        const $toggleButton = $('<button>')
            .attr('id', 'debugToggleButton')
            .html('<i class="fas fa-bug"></i>')
            .append($('<span>').addClass('debug-badge').text('DEV'))
            .addClass('debug-toggle-btn')
            .css({
                position: 'fixed',
                top: '10px',
                right: '10px',
                zIndex: 9999,
                padding: '8px 12px',
                borderRadius: '4px',
                background: 'linear-gradient(45deg, #444, #222)',
                color: '#fff',
                border: 'none',
                boxShadow: '0 2px 8px rgba(0,0,0,0.3)',
                cursor: 'pointer',
                display: 'flex',
                alignItems: 'center',
                justifyContent: 'center',
                fontSize: '16px'
            });

        // Add badge style
        $('<style>')
            .text(`
            .debug-badge {
                font-size: 10px;
                background: #f44336;
                color: white;
                border-radius: 10px;
                padding: 2px 5px;
                margin-left: 5px;
                font-weight: bold;
            }
            .debug-toggle-btn:hover {
                background: linear-gradient(45deg, #555, #333) !important;
                transform: translateY(-2px);
                transition: all 0.2s ease;
            }
            .debug-section {
                margin-bottom: 15px;
                border-bottom: 1px solid #eee;
                padding-bottom: 10px;
            }
            .debug-section-title {
                font-weight: bold;
                margin-bottom: 8px;
                color: #333;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .debug-grid {
                position: absolute;
                top: 0;
                left: 0;
                pointer-events: none;
                z-index: 1000;
            }
            .debug-ruler {
                position: absolute;
                pointer-events: none;
                z-index: 1001;
                background: rgba(255, 100, 100, 0.5);
            }
            .debug-ruler-label {
                position: absolute;
                background: rgba(0, 0, 0, 0.7);
                color: white;
                padding: 2px 6px;
                border-radius: 4px;
                font-size: 12px;
                white-space: nowrap;
                z-index: 1002;
            }
            .state-overlay {
                position: fixed;
                top: 60px;
                right: 10px;
                background: rgba(0, 0, 0, 0.7);
                color: white;
                padding: 10px;
                border-radius: 5px;
                font-family: monospace;
                font-size: 12px;
                z-index: 9998;
                max-width: 300px;
                pointer-events: none;
            }
            .tool-button {
                padding: 5px 10px;
                margin: 0 3px;
                border-radius: 3px;
                background: #f0f0f0;
                border: 1px solid #ddd;
                cursor: pointer;
                font-size: 12px;
                transition: all 0.2s;
            }
            .tool-button:hover {
                background: #e0e0e0;
            }
            .tool-button.active {
                background: #3498db;
                color: white;
                border-color: #2980b9;
            }
            .debug-log-entry {
                padding: 4px 0;
                border-bottom: 1px solid #eee;
                font-family: monospace;
                font-size: 11px;
            }
            .debug-log-entry.info { color: #333; }
            .debug-log-entry.warning { color: #f39c12; }
            .debug-log-entry.error { color: #e74c3c; }
            .debug-log-entry.success { color: #27ae60; }
        `)
            .appendTo('head');

        // Create state overlay (initially hidden)
        const $stateOverlay = $('<div>')
            .attr('id', 'stateOverlay')
            .addClass('state-overlay')
            .hide()
            .appendTo('body');

        // Create grid overlay (initially hidden)
        const $gridCanvas = $('<canvas>')
            .attr('id', 'debugGrid')
            .addClass('debug-grid')
            .hide()
            .appendTo('body');

        // Create ruler elements (initially hidden)
        const $ruler = $('<div>')
            .attr('id', 'debugRuler')
            .addClass('debug-ruler')
            .hide()
            .appendTo('body');

        const $rulerLabel = $('<div>')
            .attr('id', 'debugRulerLabel')
            .addClass('debug-ruler-label')
            .hide()
            .appendTo('body');

        // Main debug panel (initially hidden)
        const $debugPanel = $('<div>')
            .attr('id', 'advancedDebugPanel')
            .css({
                position: 'fixed',
                bottom: '10px',
                right: '10px',
                width: '370px',
                maxHeight: 'calc(100vh - 120px)',
                overflowY: 'auto',
                background: 'white',
                border: '1px solid #ccc',
                borderRadius: '5px',
                boxShadow: '0 2px 15px rgba(0,0,0,0.2)',
                zIndex: 9998,
                padding: '15px',
                display: 'none'
            })
            .appendTo('body');

        // Toggle debug panel visibility
        $toggleButton.on('click', function() {
            debugState.active = !debugState.active;

            if (debugState.active) {
                $debugPanel.slideDown(200);
                debugLog('Debug mode activated', 'info');
            } else {
                $debugPanel.slideUp(200);
                deactivateAllTools();
                debugLog('Debug mode deactivated', 'info');
            }
        });

        // Create panel content
        $debugPanel.html(`
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="margin: 0; font-size: 16px;">PDF Annotation Debug Tools</h3>
            <div>
                <button id="debugRefreshBtn" class="tool-button"><i class="fas fa-sync-alt"></i></button>
                <button id="debugCloseBtn" class="tool-button"><i class="fas fa-times"></i></button>
            </div>
        </div>
        
        <!-- Tools Section -->
        <div class="debug-section">
            <div class="debug-section-title">Visual Tools</div>
            <div style="display: flex; flex-wrap: wrap; gap: 5px; margin-bottom: 10px;">
                <button id="showGridBtn" class="tool-button">Grid</button>
                <button id="showCoordsBtn" class="tool-button">Coordinates</button>
                <button id="showRulerBtn" class="tool-button">Ruler</button>
                <button id="showStateBtn" class="tool-button">State Overlay</button>
            </div>
            
            <div id="gridOptions" style="display: none; margin-top: 8px;">
                <label style="font-size: 12px; display: block; margin-bottom: 5px;">Grid Size: <span id="gridSizeValue">50</span>px</label>
                <input type="range" id="gridSizeSlider" min="10" max="100" value="50" style="width: 100%;">
            </div>
        </div>
        
        <!-- Current State Section -->
        <div class="debug-section">
            <div class="debug-section-title">Current State</div>
            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 10px; font-size: 12px;">
                <div style="flex: 1;">
                    <div><strong>PDF:</strong> <span id="debug-pdf-id">-</span></div>
                    <div><strong>Scale:</strong> <span id="debug-scale">-</span></div>
                    <div><strong>Page:</strong> <span id="debug-page">-</span></div>
                </div>
                <div style="flex: 1;">
                    <div><strong>Mode:</strong> <span id="debug-mode">-</span></div>
                    <div><strong>Active Field:</strong> <span id="debug-field">-</span></div>
                    <div><strong>Annotations:</strong> <span id="debug-annotations-count">-</span></div>
                </div>
            </div>
        </div>
        
        <!-- Mouse Position Section -->
        <div class="debug-section">
            <div class="debug-section-title">Mouse Position</div>
            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 10px; font-size: 12px;">
                <div style="flex: 1;">
                    <div><strong>Canvas X:</strong> <span id="debug-canvas-x">-</span></div>
                    <div><strong>Canvas Y:</strong> <span id="debug-canvas-y">-</span></div>
                </div>
                <div style="flex: 1;">
                    <div><strong>PDF X:</strong> <span id="debug-pdf-x">-</span></div>
                    <div><strong>PDF Y:</strong> <span id="debug-pdf-y">-</span></div>
                </div>
            </div>
        </div>
        
        <!-- Testing Tools -->
        <div class="debug-section">
            <div class="debug-section-title">Testing Tools</div>
            <div style="display: flex; flex-wrap: wrap; gap: 5px; margin-bottom: 10px;">
                <button id="createTestBoxBtn" class="tool-button">Add Test Box</button>
                <button id="clearTestBoxesBtn" class="tool-button">Clear Test Boxes</button>
                <button id="testCanvasBtn" class="tool-button">Check Canvas</button>
                <button id="fixLayersBtn" class="tool-button">Fix Layers</button>
            </div>
        </div>
        
        <!-- Debug Log Section -->
        <div class="debug-section" style="margin-bottom: 0; border-bottom: none;">
            <div class="debug-section-title">
                Debug Log
                <button id="clearLogBtn" class="tool-button" style="padding: 2px 6px; font-size: 10px;">Clear</button>
            </div>
            <div id="debugLogContainer" style="max-height: 200px; overflow-y: auto; background: #f8f8f8; border: 1px solid #eee; padding: 5px; font-size: 12px;">
            </div>
        </div>
    `);

        // Button handlers
        $('#debugCloseBtn').on('click', function() {
            $debugPanel.slideUp(200);
            debugState.active = false;
            deactivateAllTools();
        });

        $('#debugRefreshBtn').on('click', function() {
            updateDebugInfo();
            debugLog('Debug info refreshed', 'info');
        });

        // Grid control
        $('#showGridBtn').on('click', function() {
            toggleTool('grid');
            $(this).toggleClass('active', debugState.gridSettings.visible);
            $('#gridOptions').toggle(debugState.gridSettings.visible);

            if (debugState.gridSettings.visible) {
                updateGrid();
            }
        });

        // Grid size slider
        $('#gridSizeSlider').on('input', function() {
            const size = parseInt($(this).val());
            debugState.gridSettings.size = size;
            $('#gridSizeValue').text(size);

            if (debugState.gridSettings.visible) {
                updateGrid();
            }
        });

        // Coordinates tracking
        $('#showCoordsBtn').on('click', function() {
            toggleTool('coords');
            $(this).toggleClass('active', debugState.mode === 'coords');
        });

        // Ruler tool
        $('#showRulerBtn').on('click', function() {
            toggleTool('ruler');
            $(this).toggleClass('active', debugState.rulerSettings.visible);

            if (debugState.rulerSettings.visible) {
                enableRulerMode();
            } else {
                disableRulerMode();
            }
        });

        // State overlay
        $('#showStateBtn').on('click', function() {
            debugState.showStateOverlay = !debugState.showStateOverlay;
            $(this).toggleClass('active', debugState.showStateOverlay);

            if (debugState.showStateOverlay) {
                updateStateOverlay();
                $('#stateOverlay').show();
            } else {
                $('#stateOverlay').hide();
            }
        });

        // Test box
        $('#createTestBoxBtn').on('click', function() {
            createTestAnnotationBox();
        });

        // Clear test boxes
        $('#clearTestBoxesBtn').on('click', function() {
            $('.annotation-box.test-annotation').remove();
            debugLog('Cleared all test boxes', 'success');
        });

        // Canvas test
        $('#testCanvasBtn').on('click', function() {
            testCanvasSetup();
        });

        // Fix layers
        $('#fixLayersBtn').on('click', function() {
            fixAnnotationLayerCSS();
            debugLog('Fixed annotation layer CSS', 'success');
        });

        // Clear log
        $('#clearLogBtn').on('click', function() {
            $('#debugLogContainer').empty();
            debugLog('Log cleared', 'info');
        });

        // Initial debug log entry
        debugLog('Debug panel initialized', 'info');

        // Add to page
        $('body').append($toggleButton);

        // Initialize periodic state updates
        setInterval(updateDebugInfo, 1000);

        return {
            toggle: function() {
                $toggleButton.click();
            },
            log: debugLog
        };

        enableGridScrollTracking();
    }

    // Toggle tools
    function toggleTool(tool) {
        // Deactivate other tools first
        if (tool !== 'grid') {
            debugState.gridSettings.visible = false;
            $('#debugGrid').hide();
            $('#showGridBtn').removeClass('active');

            // Remove grid scroll handler when grid is inactive
            $('#pdfViewer').off('scroll.grid');
        }

        if (tool !== 'coords') {
            $('#annotationLayer').off('mousemove.debug');
            debugState.mode = 'inactive';
        }

        if (tool !== 'ruler') {
            debugState.rulerSettings.visible = false;
            $('#debugRuler, #debugRulerLabel').hide();
            $(document).off('mousedown.ruler mousemove.ruler mouseup.ruler');
        }

        // Activate the selected tool
        switch (tool) {
            case 'grid':
                debugState.gridSettings.visible = !debugState.gridSettings.visible;
                if (debugState.gridSettings.visible) {
                    updateGrid();
                    $('#debugGrid').show();

                    // Enable grid scroll tracking
                    enableGridScrollTracking();

                } else {
                    $('#debugGrid').hide();

                    // Disable grid scroll tracking
                    $('#pdfViewer').off('scroll.grid');
                }
                break;

            case 'coords':
                if (debugState.mode !== 'coords') {
                    debugState.mode = 'coords';
                    setupCoordinateTracking();
                    debugLog('Coordinate tracking enabled', 'info');
                } else {
                    debugState.mode = 'inactive';
                    debugLog('Coordinate tracking disabled', 'info');
                }
                break;

            case 'ruler':
                debugState.rulerSettings.visible = !debugState.rulerSettings.visible;
                break;
        }
    }

    // Deactivate all tools
    function deactivateAllTools() {
        debugState.gridSettings.visible = false;
        debugState.mode = 'inactive';
        debugState.rulerSettings.visible = false;
        debugState.showStateOverlay = false;

        $('#debugGrid').hide();
        $('#annotationLayer').off('mousemove.debug');
        $('#debugRuler, #debugRulerLabel').hide();
        $('#stateOverlay').hide();
        $(document).off('mousedown.ruler mousemove.ruler mouseup.ruler');

        // Reset buttons
        $('.tool-button').removeClass('active');
        $('#gridOptions').hide();
    }

    // Add event listener for scrolling to update the grid
    function enableGridScrollTracking() {
        // Remove any existing scroll handler for grid
        $('#pdfViewer').off('scroll.grid');

        // Add new scroll handler
        $('#pdfViewer').on('scroll.grid', function() {
            if (debugState.gridSettings.visible) {
                updateGrid();
            }
        });
    }

    // Update grid
    function updateGrid() {
        const canvas = document.getElementById('pdfCanvas');
        if (!canvas) return;

        const canvasRect = canvas.getBoundingClientRect();
        const gridCanvas = document.getElementById('debugGrid');
        const ctx = gridCanvas.getContext('2d');
        const $pdfViewer = $('#pdfViewer');

        // Get scroll position
        const scrollLeft = $pdfViewer.scrollLeft();
        const scrollTop = $pdfViewer.scrollTop();

        // Set canvas size to match PDF canvas
        gridCanvas.width = canvas.width;
        gridCanvas.height = canvas.height;

        // Position grid canvas over PDF canvas, accounting for scroll
        $(gridCanvas).css({
            position: 'absolute',
            top: canvasRect.top + 'px',
            left: canvasRect.left + 'px',
            width: canvas.width + 'px',
            height: canvas.height + 'px',
            pointerEvents: 'none'
        });

        // Clear canvas
        ctx.clearRect(0, 0, gridCanvas.width, gridCanvas.height);

        // Calculate grid cells based on PDF coordinates
        const gridSize = debugState.gridSettings.size * currentScale;
        const colorMajor = 'rgba(0, 100, 255, 0.3)';
        const colorMinor = 'rgba(0, 100, 255, 0.15)';

        // Calculate offsets based on scroll position
        const offsetX = scrollLeft % gridSize;
        const offsetY = scrollTop % gridSize;

        // Calculate starting grid coordinates to include the scrolled area
        const startX = -offsetX;
        const startY = -offsetY;

        ctx.beginPath();

        // Draw vertical lines
        for (let x = startX; x <= gridCanvas.width; x += gridSize) {
            ctx.moveTo(x, 0);
            ctx.lineTo(x, gridCanvas.height);
        }

        // Draw horizontal lines
        for (let y = startY; y <= gridCanvas.height; y += gridSize) {
            ctx.moveTo(0, y);
            ctx.lineTo(gridCanvas.width, y);
        }

        ctx.strokeStyle = colorMajor;
        ctx.lineWidth = 1;
        ctx.stroke();

        // Calculate the starting PDF coordinate for labeling
        const startPdfX = Math.floor(scrollLeft / gridSize) * debugState.gridSettings.size;
        const startPdfY = Math.floor(scrollTop / gridSize) * debugState.gridSettings.size;

        // Draw labels (every 5 grid cells)
        ctx.font = '10px Arial';
        ctx.fillStyle = 'rgba(0, 0, 0, 0.7)';
        ctx.textAlign = 'center';

        for (let i = 0; startX + i * gridSize <= gridCanvas.width; i += 5) {
            const x = startX + i * gridSize;
            if (x >= 0) {
                // Calculate PDF coordinate for this line
                const pdfX = startPdfX + i * debugState.gridSettings.size;
                ctx.fillText(pdfX.toString(), x, 12);
            }
        }

        ctx.textAlign = 'right';
        for (let i = 0; startY + i * gridSize <= gridCanvas.height; i += 5) {
            const y = startY + i * gridSize;
            if (y >= 0) {
                // Calculate PDF coordinate for this line
                const pdfY = startPdfY + i * debugState.gridSettings.size;
                ctx.fillText(pdfY.toString(), 20, y + 4);
            }
        }
    }

    // Setup coordinate tracking
    function setupCoordinateTracking() {
        $('#annotationLayer').on('mousemove.debug', function(e) {
            const canvas = document.getElementById('pdfCanvas');
            if (!canvas) return;

            const canvasRect = canvas.getBoundingClientRect();

            // Calculate canvas coordinates
            const canvasX = Math.round(e.clientX - canvasRect.left);
            const canvasY = Math.round(e.clientY - canvasRect.top);

            // Calculate PDF coordinates
            const pdfX = (canvasX / currentScale).toFixed(2);
            const pdfY = (canvasY / currentScale).toFixed(2);

            // Update debug panel
            $('#debug-canvas-x').text(canvasX);
            $('#debug-canvas-y').text(canvasY);
            $('#debug-pdf-x').text(pdfX);
            $('#debug-pdf-y').text(pdfY);
        });
    }

    // Enable ruler mode
    function enableRulerMode() {
        let isDrawing = false;
        const $ruler = $('#debugRuler');
        const $rulerLabel = $('#debugRulerLabel');

        $(document).on('mousedown.ruler', '#annotationLayer', function(e) {
            if (!debugState.rulerSettings.visible) return;

            const canvas = document.getElementById('pdfCanvas');
            if (!canvas) return;

            isDrawing = true;
            const canvasRect = canvas.getBoundingClientRect();

            // Store start position
            debugState.rulerSettings.startX = e.clientX - canvasRect.left;
            debugState.rulerSettings.startY = e.clientY - canvasRect.top;

            // Update end position to match start (no drag yet)
            debugState.rulerSettings.endX = debugState.rulerSettings.startX;
            debugState.rulerSettings.endY = debugState.rulerSettings.startY;

            updateRuler();
            $ruler.show();
            $rulerLabel.show();
        });

        $(document).on('mousemove.ruler', function(e) {
            if (!isDrawing || !debugState.rulerSettings.visible) return;

            const canvas = document.getElementById('pdfCanvas');
            if (!canvas) return;

            const canvasRect = canvas.getBoundingClientRect();

            // Update end position
            debugState.rulerSettings.endX = e.clientX - canvasRect.left;
            debugState.rulerSettings.endY = e.clientY - canvasRect.top;

            updateRuler();
        });

        $(document).on('mouseup.ruler', function() {
            if (!debugState.rulerSettings.visible) return;

            isDrawing = false;
        });

        debugLog('Ruler mode activated - Click and drag to measure', 'info');
    }

    // Disable ruler mode
    function disableRulerMode() {
        $(document).off('mousedown.ruler mousemove.ruler mouseup.ruler');
        $('#debugRuler, #debugRulerLabel').hide();
        debugLog('Ruler mode deactivated', 'info');
    }

    // Update ruler display
    function updateRuler() {
        const $ruler = $('#debugRuler');
        const $rulerLabel = $('#debugRulerLabel');
        const canvas = document.getElementById('pdfCanvas');
        if (!canvas) return;

        const canvasRect = canvas.getBoundingClientRect();

        // Calculate ruler dimensions & position
        const startX = debugState.rulerSettings.startX;
        const startY = debugState.rulerSettings.startY;
        const endX = debugState.rulerSettings.endX;
        const endY = debugState.rulerSettings.endY;

        // Calculate angle to determine which dimension is larger
        const angle = Math.atan2(endY - startY, endX - startX);
        const isHorizontal = Math.abs(Math.cos(angle)) > Math.abs(Math.sin(angle));

        // Set ruler dimensions based on orientation
        let width, height, left, top;

        if (isHorizontal) {
            width = Math.abs(endX - startX);
            height = 2;
            left = Math.min(startX, endX);
            top = startY;
        } else {
            width = 2;
            height = Math.abs(endY - startY);
            left = startX;
            top = Math.min(startY, endY);
        }

        $ruler.css({
            left: (canvasRect.left + left) + 'px',
            top: (canvasRect.top + top) + 'px',
            width: width + 'px',
            height: height + 'px'
        });

        // Calculate distance in PDF coordinates
        const pdfDistanceX = Math.abs(endX - startX) / currentScale;
        const pdfDistanceY = Math.abs(endY - startY) / currentScale;
        const pdfDistance = Math.sqrt(
            Math.pow(pdfDistanceX, 2) +
            Math.pow(pdfDistanceY, 2)
        );

        // Update label
        $rulerLabel.text(
            `Canvas: ${Math.round(width)}x${Math.round(height)}px | PDF: ${pdfDistance.toFixed(2)}px`
        ).css({
            left: (canvasRect.left + ((startX + endX) / 2)) + 'px',
            top: (canvasRect.top + ((startY + endY) / 2) - 25) + 'px'
        });
    }

    // Update state overlay
    function updateStateOverlay() {
        if (!debugState.showStateOverlay) return;

        const $overlay = $('#stateOverlay');

        // Get annotation counts
        const annotationCount = $('#annotationLayer .annotation-box').length;
        const editableCount = $('#annotationLayer .annotation-box.editable').length;

        // Get current mode
        let mode = 'Viewing';
        if (isDrawingMode) {
            mode = 'Drawing';
        } else if (editableCount > 0) {
            mode = 'Editing';
        }

        // Construct state HTML
        const stateHtml = `
        <div><b>PDF:</b> ${pdfId || 'None'}</div>
        <div><b>Page:</b> ${pageNum}/${pdfDoc ? pdfDoc.numPages : '?'}</div>
        <div><b>Scale:</b> ${(currentScale * 100).toFixed(0)}%</div>
        <div><b>Mode:</b> ${mode}</div>
        <div><b>Field:</b> ${currentFieldId || 'None'}</div>
        <div><b>Annotations:</b> ${annotationCount}</div>
        ${editableCount > 0 ? `<div><b>Editing:</b> ${editableCount}</div>` : ''}
    `;

        $overlay.html(stateHtml);
    }

    // Update debug panel info
    function updateDebugInfo() {
        if (!debugState.active) return;

        // Update PDF info
        $('#debug-pdf-id').text(pdfId || 'None');
        $('#debug-scale').text((currentScale * 100).toFixed(0) + '%');
        $('#debug-page').text(pageNum + (pdfDoc ? '/' + pdfDoc.numPages : ''));

        // Update mode info
        let mode = 'Viewing';
        if (isDrawingMode) {
            mode = 'Drawing';
        } else if ($('#annotationLayer .annotation-box.editable').length > 0) {
            mode = 'Editing';
        }

        $('#debug-mode').text(mode);
        $('#debug-field').text(currentFieldId || 'None');
        $('#debug-annotations-count').text($('#annotationLayer .annotation-box').length);

        // Update state overlay if enabled
        if (debugState.showStateOverlay) {
            updateStateOverlay();
        }

        // Update grid if enabled
        if (debugState.gridSettings.visible) {
            updateGrid();
        }
    }

    // Debug logging with log levels
    function debugLog(message, level = 'info') {
        const timestamp = new Date().toTimeString().split(' ')[0];
        const $logContainer = $('#debugLogContainer');

        const $entry = $('<div>')
            .addClass('debug-log-entry')
            .addClass(level)
            .html(`[${timestamp}] ${message}`);

        $logContainer.prepend($entry);

        // Keep log size reasonable
        if ($logContainer.children().length > 100) {
            $logContainer.children().last().remove();
        }

        // Also log to console
        console.log(`[DEBUG] ${message}`);

        return message;
    }

    // Test annotation box creation
    function createTestAnnotationBox() {
        if (!pdfDoc) {
            debugLog('Cannot create test box: No PDF loaded', 'error');
            return;
        }

        const canvas = document.getElementById('pdfCanvas');
        if (!canvas) {
            debugLog('Cannot create test box: Canvas not found', 'error');
            return;
        }

        // Get the center of the visible canvas area
        const $viewer = $('#pdfViewer');
        const canvasRect = canvas.getBoundingClientRect();
        const scrollLeft = $viewer.scrollLeft();
        const scrollTop = $viewer.scrollTop();

        const visibleWidth = $viewer.width();
        const visibleHeight = $viewer.height();

        const centerCanvasX = scrollLeft + (visibleWidth / 2);
        const centerCanvasY = scrollTop + (visibleHeight / 2);

        // Convert to PDF coordinates
        const pdfX = centerCanvasX / currentScale;
        const pdfY = centerCanvasY / currentScale;

        // Create test annotation data
        const testId = 'test-' + Date.now();
        const testAnnotation = {
            id: testId,
            paperworkFieldId: 0,
            fieldName: 'Test Box',
            xCoord: pdfX - 50,
            yCoord: pdfY - 25,
            boxWidth: 100,
            boxHeight: 50
        };

        // Create box element
        const $box = createAnnotationBox(testAnnotation);
        $box.addClass('test-annotation')
            .css({
                'background-color': 'rgba(255, 100, 100, 0.3)',
                'border': '2px dashed #ff5722'
            });

        // Add to annotation layer
        $('#annotationLayer').append($box);

        debugLog(`Created test box (ID: ${testId}) at PDF(${pdfX.toFixed(0)}, ${pdfY.toFixed(0)})`, 'success');

        return testId;
    }

    // Test canvas setup
    function testCanvasSetup() {
        const canvas = document.getElementById('pdfCanvas');
        if (!canvas) {
            debugLog('Cannot test canvas: Canvas not found', 'error');
            return;
        }

        const annotationLayer = document.getElementById('annotationLayer');
        if (!annotationLayer) {
            debugLog('Cannot test canvas: Annotation layer not found', 'error');
            return;
        }

        // Log canvas information
        const canvasRect = canvas.getBoundingClientRect();
        const annotationRect = annotationLayer.getBoundingClientRect();

        debugLog('Canvas size: ' + canvas.width + 'x' + canvas.height + 'px', 'info');
        debugLog('Canvas position: ' + Math.round(canvasRect.left) + ',' + Math.round(canvasRect.top), 'info');
        debugLog('Annotation layer size: ' + $(annotationLayer).width() + 'x' + $(annotationLayer).height() + 'px', 'info');

        // Check if positions match
        const positionsMatch =
            Math.abs(canvasRect.left - annotationRect.left) < 2 &&
            Math.abs(canvasRect.top - annotationRect.top) < 2;

        if (!positionsMatch) {
            debugLog('Position mismatch detected!', 'error');
            debugLog('Canvas: (' + Math.round(canvasRect.left) + ',' + Math.round(canvasRect.top) +
                ') vs Layer: (' + Math.round(annotationRect.left) + ',' + Math.round(annotationRect.top) + ')', 'error');

            // Offer auto-fix
            if (confirm('Canvas and annotation layer positions do not match. Fix automatically?')) {
                fixAnnotationLayerCSS();
            }
        } else {
            debugLog('Canvas and annotation layer positions match', 'success');
        }

        // Check if sizing matches
        const sizesMatch =
            Math.abs(canvas.width - $(annotationLayer).width()) < 2 &&
            Math.abs(canvas.height - $(annotationLayer).height()) < 2;

        if (!sizesMatch) {
            debugLog('Size mismatch detected!', 'error');
            debugLog('Canvas: ' + canvas.width + 'x' + canvas.height +
                ' vs Layer: ' + $(annotationLayer).width() + 'x' + $(annotationLayer).height(), 'error');

            // Offer auto-fix
            if (confirm('Canvas and annotation layer sizes do not match. Fix automatically?')) {
                fixAnnotationLayerCSS();
            }
        } else {
            debugLog('Canvas and annotation layer sizes match', 'success');
        }

        // Visual test - create temporary overlay to show the boundaries
        const $testOverlay = $('<div>')
            .attr('id', 'debugTestOverlay')
            .css({
                position: 'absolute',
                top: 0,
                left: 0,
                width: canvas.width + 'px',
                height: canvas.height + 'px',
                border: '3px dashed red',
                zIndex: 1000,
                pointerEvents: 'none'
            })
            .appendTo(annotationLayer);

        debugLog('Created visual test overlay (red border)', 'info');

        // Remove after 3 seconds
        setTimeout(function() {
            $testOverlay.remove();
            debugLog('Removed visual test overlay', 'info');
        }, 3000);
    }

    // Fix annotation layer CSS
    // One-click solution to fix common CSS positioning issues
    function fixAnnotationLayerCSS() {
        const canvas = document.getElementById('pdfCanvas');
        const annotationLayer = document.getElementById('annotationLayer');

        if (!canvas || !annotationLayer) {
            debugLog('Cannot fix layers: Canvas or annotation layer not found', 'error');
            return false;
        }

        // Apply correct styles to annotation layer
        $(annotationLayer).css({
            position: 'absolute',
            top: '0',
            left: '0',
            width: canvas.width + 'px',
            height: canvas.height + 'px',
            pointerEvents: 'all',
            overflow: 'visible'
        });

        //make sure the container is properly positioned
        $('.pdf-container').css({
            position: 'relative',
            overflow: 'visible'
        });

        debugLog('Fixed annotation layer CSS', 'success');

        //create visual confirmation of the fix
        const $fixConfirm = $('<div>')
            .css({
                position: 'fixed',
                top: '50%',
                left: '50%',
                transform: 'translate(-50%, -50%)',
                background: 'rgba(39, 174, 96, 0.8)',
                color: 'white',
                padding: '10px 20px',
                borderRadius: '5px',
                fontWeight: 'bold',
                zIndex: 9999
            })
            .text('Layer CSS Fixed!')
            .appendTo('body');

        setTimeout(function() {
            $fixConfirm.fadeOut(300, function() {
                $(this).remove();
            });
        }, 1500);

        return true;
    }


    // Multiple PDF Upload & Merge JavaScript
    // Initialize sortable for PDF reordering
    function initializeSortable() {
        // Check if Sortable.js is loaded
        if (typeof Sortable !== 'undefined') {
            const el = document.getElementById('pdfSortable');
            pdfSortable = Sortable.create(el, {
                animation: 150,
                ghostClass: 'sortable-ghost',
                onEnd: function() {
                    // Update the order internally if needed
                    updateFileOrder();
                }
            });
        } else {
            // Load Sortable.js dynamically if not available
            $.getScript('https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js', function() {
                const el = document.getElementById('pdfSortable');
                pdfSortable = Sortable.create(el, {
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    onEnd: function() {
                        // Update the order internally if needed
                        updateFileOrder();
                    }
                });
            });
        }
    }

    // Handle multiple PDF files
    function handleMultipleFiles(files) {
        // Filter out non-PDF files
        const pdfFiles = Array.from(files).filter(file => file.type === 'application/pdf');

        if (pdfFiles.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No PDF Files',
                text: 'Please select only PDF files.'
            });
            return;
        }

        // Clear the current list
        $('#pdfSortable').empty();

        // Add each file to the list
        pdfFiles.forEach((file, index) => {
            addFileToList(file, index);
        });

        // Show the file list container
        $('.file-list-container').show();

        // Update form validation state
        validateFormState();
    }

    // Add a file to the sortable list
    function addFileToList(file, index) {
        const fileId = 'pdf-file-' + Date.now() + '-' + index;
        const fileSize = formatFileSize(file.size);

        const listItem = `
        <li class="list-group-item pdf-list-item" data-file-id="${fileId}">
            <div class="d-flex align-items-center">
                <div class="drag-handle px-2">
                    <i class="fas fa-grip-lines"></i>
                </div>
                <div class="file-icon px-2">
                    <i class="fas fa-file-pdf text-danger"></i>
                </div>
                <div class="file-details flex-grow-1">
                    <div class="file-name">${file.name}</div>
                    <div class="file-size text-muted">${fileSize}</div>
                </div>
                <div class="file-actions">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-file" data-file-id="${fileId}">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </li>
    `;

        const $listItem = $(listItem);
        $('#pdfSortable').append($listItem);

        // Store the file object with the list item
        $listItem.data('file', file);

        // Set up remove button
        $listItem.find('.remove-file').on('click', function() {
            $listItem.remove();

            // Hide the container if no files left
            if ($('#pdfSortable').children().length === 0) {
                $('.file-list-container').hide();
            }

            // Update form validation state
            validateFormState();
        });
    }

    // Format file size for display
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';

        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));

        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Get ordered files from the sortable list
    function getOrderedFiles() {
        const files = [];

        $('#pdfSortable .pdf-list-item').each(function() {
            const file = $(this).data('file');
            if (file) {
                files.push(file);
            }
        });

        return files;
    }

    // Update file order after drag and drop
    function updateFileOrder() {
        // This function can be extended if you need to track order changes
        console.log('PDF order updated');
    }

    // Validate the form state and update UI accordingly
    function validateFormState() {
        const uploadMode = $('#uploadMode').val();
        let isValid = true;

        const paperworkName = $('#paperworkName').val().trim();
        if (!paperworkName) {
            isValid = false;
        }

        if (uploadMode === 'single') {
            // For single mode, check if a file is selected
            const hasFile = $('#fileInfo').is(':visible');
            if (!hasFile) {
                isValid = false;
            }
        } else {
            // For multiple mode, check if files are added
            const hasFiles = $('#pdfSortable').children().length > 0;
            if (!hasFiles) {
                isValid = false;
            }
        }

        // Update the submit button state
        $('#submitPaperwork').prop('disabled', !isValid);
    }

    // Process multiple PDFs for merging before upload
    function processMultiplePDFs() {
        // Show loading spinner
        $('#uploadSpinner').show();

        // Get ordered files
        const files = getOrderedFiles();

        if (files.length === 0) {
            $('#uploadSpinner').hide();
            Swal.fire({
                icon: 'warning',
                title: 'No PDFs Selected',
                text: 'Please select at least one PDF file.'
            });
            return;
        }

        // Create FormData with all the PDFs
        const formData = new FormData();

        // Add regular form fields
        formData.append('paperworkName', $('#paperworkName').val().trim());
        formData.append('paperworkDetails', $('#paperworkDetails').val().trim());
        formData.append('uploadMode', 'multiple');
        // Add all PDF files with index for order
        files.forEach((file, index) => {
            formData.append('pdf_files[]', file);
        });

        // Send to the merge-and-upload endpoint
        $.ajax({
            url: 'ajax/PaperworkBuilder/merge-and-upload-pdfs.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                $('#uploadSpinner').hide();

                if (response.success) {
                    // PDF was merged and uploaded successfully
                    pdfId = response.pdfId;

                    // Update UI to show PDF viewer
                    $('#uploadHeader').hide();
                    $('#uploadCard').slideUp();
                    $('#viewerRow').css('display', 'flex');

                    // Show save button
                    $('body').addClass('pdf-loaded');
                    $('.center-save-button').show();

                    // Initialize PDF viewer with the merged PDF data
                    initPdfWithData(response.pdfData);
                    improvedBoxDrawing();
                    initializeZoomControls();
                    adjustUILayout();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Upload Failed',
                        text: response.error || 'Failed to merge and upload PDFs'
                    });
                }
            },
            error: function(xhr, status, error) {
                $('#uploadSpinner').hide();

                let errorMessage = 'Error processing PDFs';

                if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMessage = xhr.responseJSON.error;
                } else if (xhr.responseText) {
                    try {
                        const responseData = JSON.parse(xhr.responseText);
                        if (responseData.error) {
                            errorMessage = responseData.error;
                        }
                    } catch (e) {
                        console.error('Error parsing response:', e);
                    }
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Upload Failed',
                    text: errorMessage
                });
            }
        });
    }

    // Function to handle the original single PDF upload
    function submitSinglePDF() {
        // This uses the existing form submission logic
        // Show loading spinner
        $('#uploadSpinner').show();

        // Create FormData using the form
        const formData = new FormData($('#paperworkForm')[0]);

        // Send to the original upload-paperwork endpoint
        $.ajax({
            url: 'upload-paperwork.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                $('#uploadSpinner').hide();

                if (response.success) {
                    // Update UI to show PDF viewer
                    pdfId = response.pdfId;

                    // Update UI to show PDF viewer
                    $('#uploadHeader').hide();
                    $('#uploadCard').slideUp();
                    $('#viewerRow').css('display', 'flex');

                    // Show save button
                    $('body').addClass('pdf-loaded');
                    $('.center-save-button').show();

                    // Initialize PDF viewer with the uploaded file data
                    initPdfWithData(response.pdfData);
                    improvedBoxDrawing();
                    initializeZoomControls();
                    adjustUILayout();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Upload Failed',
                        text: response.error || 'Unknown error uploading paperwork'
                    });
                }
            },
            error: function(xhr, status, error) {
                $('#uploadSpinner').hide();

                let errorMessage = 'Error uploading paperwork';

                if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMessage = xhr.responseJSON.error;
                } else if (xhr.responseText) {
                    try {
                        const responseData = JSON.parse(xhr.responseText);
                        if (responseData.error) {
                            errorMessage = responseData.error;
                        }
                    } catch (e) {
                        console.error('Error parsing response:', e);
                    }
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Upload Failed',
                    text: errorMessage
                });
            }
        });
    }





    // ===== deprecated code =====



    // async function handlePDFFile(file) {
    //     if (file && file.type === 'application/pdf') {
    //         $('#uploadSpinner').show();

    //         // Update file info
    //         $('#fileName').text(file.name);
    //         $('#fileInfo').addClass('visible');

    //         const reader = new FileReader();
    //         reader.onload = async function(e) {
    //             const pdfData = new Uint8Array(e.target.result);
    //             const uploadSuccess = await uploadPdfToServer(file);

    //             $('#uploadSpinner').hide();

    //             if (uploadSuccess) {
    //                 // Update UI to show PDF viewer
    //                 $('#uploadHeader').hide();
    //                 $('#uploadCard').slideUp();
    //                 $('#viewerRow').css('display', 'flex');

    //                 // Show save button
    //                 $('body').addClass('pdf-loaded');
    //                 $('.center-save-button').show();

    //                 // Initialize PDF viewer
    //                 await initPdfViewer(pdfData);

    //                 // Initialize annotation drawing
    //                 initializeBoxDrawing();

    //                 // Initialize zoom controls
    //                 initializeZoomControls();

    //                 // Adjust layout
    //                 adjustUILayout();
    //             }
    //         };
    //         reader.readAsArrayBuffer(file);
    //     }
    // }

    // async function uploadPdfToServer(file) {
    //     const formData = new FormData();
    //     formData.append('pdf', file);

    //     try {
    //         const response = await $.ajax({
    //             url: 'upload-pdf.php',
    //             method: 'POST',
    //             data: formData,
    //             processData: false,
    //             contentType: false,
    //             dataType: 'json'
    //         });

    //         if (response.success) {
    //             pdfId = response.pdfId;
    //             return true;
    //         } else {
    //             alert(response.error || 'Unknown error uploading PDF');
    //             return false;
    //         }
    //     } catch (error) {
    //         let errorMessage = 'Error uploading PDF';

    //         if (error.responseJSON && error.responseJSON.error) {
    //             errorMessage = error.responseJSON.error;
    //         } else if (error.responseText) {
    //             try {
    //                 const responseData = JSON.parse(error.responseText);
    //                 if (responseData.error) {
    //                     errorMessage = responseData.error;
    //                 }
    //             } catch (e) {
    //                 console.error('Error parsing response:', e);
    //             }
    //         }

    //         alert(errorMessage);
    //         return false;
    //     }
    // }

    // function initializeBoxDrawing() {
    //     const $annotationLayer = $('#annotationLayer');

    //     // Remove any previous handlers to avoid duplicates
    //     $annotationLayer.off('mousedown');

    //     $annotationLayer.on('mousedown', function(e) {
    //         if (!currentFieldId || !isDrawingMode) return;
    //         e.preventDefault();

    //         // Get canvas and its position
    //         const canvas = document.getElementById('pdfCanvas');
    //         const canvasRect = canvas.getBoundingClientRect();

    //         // DIRECT METHOD: Get position relative to canvas element without scroll adjustments
    //         const startX = e.clientX - canvasRect.left;
    //         const startY = e.clientY - canvasRect.top;

    //         // Create box directly at mouse position
    //         const $drawingBox = $('<div>')
    //             .addClass('annotation-box drawing-in-progress')
    //             .css({
    //                 position: 'absolute',
    //                 left: startX + 'px',
    //                 top: startY + 'px',
    //                 width: '0px',
    //                 height: '0px'
    //             });

    //         $annotationLayer.append($drawingBox);
    //         currentBox = $drawingBox[0];

    //         // Handle mouse movement
    //         $(document).on('mousemove.drawing', function(moveEvent) {
    //             if (!currentBox) return;

    //             // Get current position relative to canvas
    //             const currentX = moveEvent.clientX - canvasRect.left;
    //             const currentY = moveEvent.clientY - canvasRect.top;

    //             // Calculate width and height
    //             const width = Math.abs(currentX - startX);
    //             const height = Math.abs(currentY - startY);

    //             // Determine top-left corner
    //             const boxLeft = Math.min(currentX, startX);
    //             const boxTop = Math.min(currentY, startY);

    //             // Update box dimensions
    //             $drawingBox.css({
    //                 left: boxLeft + 'px',
    //                 top: boxTop + 'px',
    //                 width: width + 'px',
    //                 height: height + 'px'
    //             });
    //         });

    //         // Handle mouse up to complete drawing
    //         $(document).one('mouseup', function(upEvent) {
    //             $(document).off('mousemove.drawing');

    //             if (!currentBox) return;

    //             // Get final position
    //             const endX = upEvent.clientX - canvasRect.left;
    //             const endY = upEvent.clientY - canvasRect.top;

    //             // Calculate dimensions
    //             const width = Math.abs(endX - startX);
    //             const height = Math.abs(endY - startY);

    //             // Skip if the box is too small
    //             if (width < 5 || height < 5) {
    //                 $(currentBox).remove();
    //                 currentBox = null;
    //                 return;
    //             }

    //             // Determine top-left corner
    //             const boxLeft = Math.min(endX, startX);
    //             const boxTop = Math.min(endY, startY);

    //             // Convert to PDF coordinates for storage
    //             const pdfLeft = boxLeft / currentScale;
    //             const pdfTop = boxTop / currentScale;
    //             const pdfWidth = width / currentScale;
    //             const pdfHeight = height / currentScale;

    //             // Create annotation
    //             const annotation = {
    //                 paperworkFieldId: currentFieldId,
    //                 x: pdfLeft,
    //                 y: pdfTop,
    //                 width: pdfWidth,
    //                 height: pdfHeight,
    //                 page: pageNum
    //             };

    //             // Remove drawing box
    //             $(currentBox).remove();
    //             currentBox = null;

    //             // Save the annotation
    //             saveAnnotation(annotation);
    //         });
    //     });
    // }
</script>



</html>