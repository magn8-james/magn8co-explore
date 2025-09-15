<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';
get_header_top();

$cus = getCustomer();
$leadID = $cus['ID'];

?>


<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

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
                <div class="row page-titles">
                    <!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600"><b>
                                <?php echo $cus['firstName'] . " " . $cus['lastName']; ?>
                            </b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Learner Documents</li>

                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <!--left side -->
                    <div class="col-sm-4">


                        <div class="card">
                            <div class="card-body">
                                <div class="policy_side">
                                    <h4 class="card-title section_title">Generate Paperwork</h4>
                                    <p class="mt-4">Use the dropdown below to select the paperwork you want to Generate. The paperwork will be available on the document list when complete.</p>
                                    <form method="post">

                                        <div class="form-group">
                                            <label class="form-label">Choose Paperwork</label>
                                            <?php $paperworks = $scdb->get_results("
                                                SELECT 
                                                    pw.ID,
                                                    pw.paperworkName, 
                                                    pw.paperworkDetails, 
                                                    p.filePath, 
                                                    p.id AS pdfId
                                                FROM paperworks pw
                                                JOIN pdfs p ON pw.pdfID = p.id
                                                ORDER BY pw.createdAt DESC
                                            "); ?>
                                            <select class="form-control" id="paperwork" name="paperwork">
                                                <option value="">Select Paperwork</option>
                                                <?php foreach ($paperworks as $paperwork) { ?>
                                                    <option value="<?php echo $paperwork->ID; ?>"><?php echo $paperwork->paperworkName; ?></option>
                                                <?php } ?>

                                            </select>

                                        </div>



                                        <button type="submit" name="generatePaperwork" value="generatePaperwork" class="btn btn-lg btn-info paperButton hidden">Generate Paperwork</button>

                                    </form>

                                </div>
                            </div>
                        </div>

                    </div>


                    <!--right side -->
                    <div class="col-sm-8">

                        <div class="card">
                            <div class="card-body">
                                <div class="policy_side">
                                    <h4 class="card-title section_title">Documents</h4>
                                    <a href="#" class="btn btn-md btn-info mb-3 export">Select For Export</a>
                                    <table id="documents-table" class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Document Name</th>
                                                <th>Type</th>
                                                <th>State</th>
                                                <th>Uploaded By</th>
                                                <th>Created At</th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $learnersDocuments = $scdb->get_results("SELECT * FROM learner_documents WHERE leadID = '" . $cus['ID'] . "' AND active = 1 ORDER BY ID DESC");

                                            foreach ($learnersDocuments as $doc) {
                                                $adminUser = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $doc->createdByUser . "'");
                                                $adminName = $adminUser->firstName . " " . $adminUser->lastName;
                                                //get the createdAt from the document table
                                                $createdAt = date("d/m/Y", $doc->createdAt);
                                                //get the document type from document type table
                                                $documentType = $scdb->get_var("SELECT documentType FROM document_types WHERE ID = '" . $doc->documentType . "'");
                                                //get the document state from the document state table
                                                $documentState = $scdb->get_var("SELECT stateName FROM document_states WHERE ID = '" . $doc->documentState . "'");
                                                //get the document state description from the document state table
                                                $documentStateDescription = $scdb->get_var("SELECT stateDescription FROM document_states WHERE ID = '" . $doc->documentState . "'");
                                            ?>
                                                <tr>
                                                    <td><?php echo $doc->documentDisplayName ?></td>
                                                    <td><?php echo $documentType ?></td>
                                                    <td><?php echo $documentState ?></td>
                                                    <td><?php echo $adminName ?></td>
                                                    <td><?php echo $createdAt ?></td>
                                                    <td>
                                                        <a href="#" class="view-document" data-document-id="<?php echo $doc->ID ?>" data-document-path="<?php echo $doc->documentFilePath ?>" data-document-name="<?php echo $doc->documentDisplayName ?>" data-toggle="tooltip" title="View Document">
                                                            <i class="fas fa-eye text-info"></i>
                                                        </a>
                                                        <a href="<?php echo $doc->documentFilePath ?>" download="<?php echo $doc->documentDisplayName ?>.pdf" class="ml-2" data-toggle="tooltip" title="Download Document">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>


                        <!-- Add the PDF Viewer Modal -->
                        <div class="modal fade" id="pdfViewerModal" tabindex="-1" role="dialog" aria-labelledby="pdfViewerModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl" role="document" style="max-width: 95%; margin: 10px auto;">
                                <div class="modal-content" style="height: 95vh;">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="pdfViewerModalLabel">Document Viewer</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body p-0" style="height: calc(100% - 56px);">
                                        <iframe id="pdfFrame" style="width: 100%; height: 100%; border: none;" src="" title="PDF Viewer"></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php
                        $esignChecks = $scdb->get_results("SELECT * FROM esign_details WHERE leadID = '" . $cus['ID'] . "'");
                        if ($esignChecks) {
                        ?>

                            <div class="card">
                                <div class="card-body">
                                    <div class="policy_side">
                                        <h4 class="card-title section_title">Esign Sent</h4>
                                        <table id="documents-table" class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Document</th>
                                                    <th>Sent Date</th>
                                                    <th>Viewed Date</th>
                                                    <th>Signed Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>

                        <div class="card <?php echo $rejectedDocCount >= 1 ? null : "hidden" ?>">
                            <div class="card-body">
                                <div class="policy_side">
                                    <h4 class="card-title section_title">Rejected Documents</h4>
                                    <table id="documents-table" class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Document</th>
                                                <th>Type</th>
                                                <th>Uploaded By</th>
                                                <th>Date</th>
                                                <th>Deletable On</th>
                                                <th>Rejected By</th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <style>
            .swal-wide {
                width: 600px !important;
            }

            .form-group {
                margin-bottom: 1rem;
            }

            .form-control {
                display: block;
                width: 100%;
                padding: .375rem .75rem;
                font-size: 1rem;
                line-height: 1.5;
                color: #495057;
                background-color: #fff;
                background-clip: padding-box;
                border: 1px solid #ced4da;
                border-radius: .25rem;
                transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
            }

            .text-left {
                text-align: left !important;
            }

            .form-check {
                position: relative;
                display: block;
                padding-left: 1.25rem;
                margin-top: 1rem;
            }

            .form-check-input {
                position: absolute;
                margin-top: .3rem;
                margin-left: -1.25rem;
            }

            .form-check-label {
                margin-bottom: 0;
            }

            label {
                display: inline-block;
                margin-bottom: .5rem;
            }

            /* Custom styles for PDF viewer modal */
            .modal-xl {
                max-width: 95%;
                margin: 10px auto;
            }

            .modal-content {
                border-radius: 6px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, .5);
            }

            .modal-header {
                border-bottom: 1px solid #e9ecef;
                background-color: #f8f9fa;
                border-top-left-radius: 6px;
                border-top-right-radius: 6px;
            }

            .modal-body {
                padding: 0;
                background-color: #f1f1f1;
            }

            #pdfFrame {
                background-color: #f1f1f1;
                transition: all 0.3s ease;
            }

            /* Tool icons styles */
            .fa-eye,
            .fa-download {
                font-size: 18px;
                transition: transform 0.2s ease;
            }

            .fa-eye:hover,
            .fa-download:hover {
                transform: scale(1.2);
            }

            .view-document,
            .view-document:hover {
                text-decoration: none;
            }

            /* Fix for modal backdrop */
            .modal-backdrop.show {
                opacity: 0.7;
            }

            /* Improve table responsiveness */
            .table td,
            .table th {
                vertical-align: middle;
            }

            /* Animation for modal */
            .modal.fade .modal-dialog {
                transition: transform 0.3s ease-out;
                transform: translate(0, -25px);
            }

            .modal.show .modal-dialog {
                transform: translate(0, 0);
            }

            /* Close button */
            .close {
                font-size: 1.5rem;
                opacity: 0.8;
                transition: opacity 0.2s;
            }

            .close:hover {
                opacity: 1;
            }
        </style>



        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>

    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!--Wave Effects -->
    <script src="dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <!--morris JavaScript -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/pdf-lib/dist/pdf-lib.min.js"></script>


    <script>
        // Document viewer functionality
        $(document).ready(function() {
            // Initialize DataTables
            $('#documents-table').DataTable({
                "order": [
                    [4, 'desc'] // Sort by Created At column by default
                ],
                "responsive": true,
                "pageLength": 10,
                "lengthMenu": [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ]
            });

            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();

            // Handle view document button click
            $(document).on('click', '.view-document', function(e) {
                e.preventDefault();

                const documentPath = $(this).data('document-path');
                const documentName = $(this).data('document-name');

                // Set the document title in the modal
                $('#pdfViewerModalLabel').text(documentName);

                // Set the PDF source in the iframe
                // Add a timestamp parameter to prevent caching issues
                $('#pdfFrame').attr('src', documentPath + '?t=' + new Date().getTime());

                // Show the modal
                $('#pdfViewerModal').modal('show');
            });

            // Reset iframe when modal is closed to stop PDF loading/display
            $('#pdfViewerModal').on('hidden.bs.modal', function() {
                $('#pdfFrame').attr('src', '');
            });

            // Enable modal to be dismissed by pressing Escape key
            $(document).keyup(function(e) {
                if (e.key === "Escape" && $('#pdfViewerModal').hasClass('show')) {
                    $('#pdfViewerModal').modal('hide');
                }
            });

            // Also dismiss when clicking outside the modal content
            $('#pdfViewerModal').on('click', function(e) {
                if ($(e.target).is('#pdfViewerModal')) {
                    $('#pdfViewerModal').modal('hide');
                }
            });

            // Fix download functionality for PDF files
            $('.fa-download').parent().on('click', function(e) {
                const downloadUrl = $(this).attr('href');
                const fileName = $(this).attr('download');

                // If the browser doesn't support the download attribute or it's not working
                if (!downloadUrl.startsWith('data:') && !downloadUrl.includes('blob:')) {
                    e.preventDefault();

                    // Create an AJAX request to fetch the file and trigger download
                    fetch(downloadUrl)
                        .then(response => response.blob())
                        .then(blob => {
                            const url = window.URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.style.display = 'none';
                            a.href = url;
                            a.download = fileName || 'document.pdf';
                            document.body.appendChild(a);
                            a.click();
                            window.URL.revokeObjectURL(url);
                        })
                        .catch(error => {
                            console.error('Download failed:', error);
                            alert('Download failed. Please try again later.');
                        });
                }
            });
        });




        // Add this script at the end of your learner-documents-new.php file before </body>

        // Include the PDF-Lib library



        $(document).ready(function() {
            // Show the Generate button when paperwork is selected
            $('#paperwork').on('change', function() {
                if ($(this).val()) {
                    $('.paperButton').removeClass('hidden');
                } else {
                    $('.paperButton').addClass('hidden');
                }
            });

            // Handle the Generate Paperwork button click
            $('button[name="generatePaperwork"]').on('click', function(e) {
                e.preventDefault();

                const paperworkId = $('#paperwork').val();
                const leadId = <?php echo $leadID; ?>;

                console.log(paperworkId, leadId);

                if (!paperworkId) {
                    Swal.fire('Error', 'Please select a paperwork to generate', 'error');
                    return;
                }

                // Show the configuration modal using SweetAlert
                showGenerateOptions(paperworkId, leadId);
            });
        });

        // Show the generation options modal using SweetAlert
        function showGenerateOptions(paperworkId, leadId) {
            // Get the selected paperwork name for default document name
            const paperworkName = $('#paperwork option:selected').text();

            Swal.fire({
                title: 'Document Generation Options',
                html: `
                <div class="form-group text-left">
                    <label>Document Name</label>
                    <input type="text" class="form-control" id="swal-documentName" value="${paperworkName}" required>
                </div>
                <div class="form-group text-left">
                    <label>Default Font Size</label>
                    <input type="number" class="form-control" id="swal-defaultFontSize" value="12">
                </div>
                <div class="form-group text-left">
                    <label>Minimum Font Size</label>
                    <input type="number" class="form-control" id="swal-minFontSize" value="8">
                </div>
                <div class="form-group text-left">
                    <label>Maximum Font Size</label>
                    <input type="number" class="form-control" id="swal-maxFontSize" value="16">
                </div>
                <div class="form-group text-left">
                    <label>Text Padding (px)</label>
                    <input type="number" class="form-control" id="swal-textPadding" value="4">
                </div>
                <div class="form-group text-left">
                    <label>Text Alignment</label>
                    <select class="form-control" id="swal-textAlignment">
                        <option value="left" selected>Left</option>
                        <option value="center">Center</option>
                        <option value="right">Right</option>
                    </select>
                </div>
                <div class="form-check text-left">
                    <input type="checkbox" class="form-check-input" id="swal-showDebugInfo">
                    <label class="form-check-label" for="swal-showDebugInfo">Include Debug Information</label>
                </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Generate Document',
                cancelButtonText: 'Cancel',
                customClass: {
                    container: 'swal-wide',
                    content: 'text-left'
                },
                preConfirm: () => {
                    const documentName = document.getElementById('swal-documentName').value;
                    if (!documentName) {
                        Swal.showValidationMessage('Please enter a document name');
                        return false;
                    }

                    return {
                        documentName: documentName,
                        defaultFontSize: document.getElementById('swal-defaultFontSize').value,
                        minFontSize: document.getElementById('swal-minFontSize').value,
                        maxFontSize: document.getElementById('swal-maxFontSize').value,
                        textPadding: document.getElementById('swal-textPadding').value,
                        textAlignment: document.getElementById('swal-textAlignment').value,
                        showDebugInfo: document.getElementById('swal-showDebugInfo').checked
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Generate the document with the settings
                    generateDocument(paperworkId, leadId, result.value);
                }
            });
        }

        // Generate the document with the given settings
        async function generateDocument(paperworkId, leadId, settings) {
            Swal.fire({
                title: 'Generating Document...',
                text: 'Please wait while we process your request',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            try {
                // Fetch annotation data
                const annotationRes = await fetch(`ajax/Learner-Documents/get-annotations2.php?pdfId=${paperworkId}&leadId=${leadId}`);
                if (!annotationRes.ok) throw new Error("Failed to fetch annotations");
                const annotationData = await annotationRes.json();
                console.log(annotationData);
                // Download the original PDF
                const pdfUrl = annotationData.pdfUrl || `/${annotationData.filePath}`;
                console.log(pdfUrl);
                const pdfArrayBuffer = await fetch(pdfUrl).then(r => r.arrayBuffer());

                // Process with pdf-lib
                const {
                    PDFDocument,
                    StandardFonts,
                    rgb
                } = PDFLib;
                const pdfDoc = await PDFDocument.load(pdfArrayBuffer);
                const helvetica = await pdfDoc.embedFont(StandardFonts.Helvetica);
                const helveticaBold = await pdfDoc.embedFont(StandardFonts.HelveticaBold);

                // Process each annotation
                for (let ann of annotationData.annotations) {
                    const pageIndex = ann.pageNumber - 1;
                    if (pageIndex < 0 || pageIndex >= pdfDoc.getPageCount()) continue;

                    const page = pdfDoc.getPage(pageIndex);
                    const pageHeight = page.getHeight();

                    // Calculate positioning
                    let x = ann.xCoord;
                    let y = pageHeight - ann.yCoord - ann.boxHeight;
                    const boxWidth = ann.boxWidth;
                    const boxHeight = ann.boxHeight;

                    // Determine font size based on available space
                    let fontSize = determineFontSize(boxWidth, boxHeight, ann.fieldValue, helvetica,
                        settings.minFontSize, settings.maxFontSize, settings.defaultFontSize);
                    const font = ann.isBold ? helveticaBold : helvetica;

                    // Draw the text content
                    if (ann.fieldValue) {
                        if (font.widthOfTextAtSize(ann.fieldValue, fontSize) > boxWidth - (settings.textPadding * 2)) {
                            // Handle wrapped text
                            drawWrappedText(page, ann.fieldValue, {
                                x: x + parseInt(settings.textPadding),
                                y: y + boxHeight - parseInt(settings.textPadding),
                                maxWidth: boxWidth - (parseInt(settings.textPadding) * 2),
                                fontSize,
                                font,
                                lineHeight: fontSize * 1.2,
                                alignment: settings.textAlignment,
                                color: rgb(0, 0, 0)
                            });
                        } else {
                            // Position based on alignment setting
                            const textWidth = font.widthOfTextAtSize(ann.fieldValue, fontSize);
                            const textHeight = font.heightAtSize(fontSize);

                            let textX;
                            // Apply alignment
                            if (settings.textAlignment === 'center') {
                                textX = x + (boxWidth - textWidth) / 2;
                            } else if (settings.textAlignment === 'right') {
                                textX = x + boxWidth - textWidth - parseInt(settings.textPadding);
                            } else { // left alignment
                                textX = x + parseInt(settings.textPadding);
                            }

                            const centerY = y + (boxHeight - textHeight) / 2;

                            page.drawText(ann.fieldValue, {
                                x: textX,
                                y: centerY,
                                size: fontSize,
                                font,
                                color: rgb(0, 0, 0)
                            });
                        }
                    }

                    // If debug mode is active, draw field boundaries and coordinates
                    if (settings.showDebugInfo) {
                        page.drawRectangle({
                            x,
                            y,
                            width: boxWidth,
                            height: boxHeight,
                            borderColor: rgb(1, 0, 0),
                            borderWidth: 1,
                            opacity: 0.3
                        });

                        // Draw field ID or name
                        page.drawText(`Field: ${ann.fieldName || ann.id || 'unnamed'}`, {
                            x: x + 2,
                            y: y + boxHeight + 2,
                            size: 6,
                            font: helvetica,
                            color: rgb(0, 0, 1)
                        });

                        page.drawText(`x:${x.toFixed(1)},y:${y.toFixed(1)},w:${boxWidth.toFixed(1)},h:${boxHeight.toFixed(1)}`, {
                            x: x + 2,
                            y: y - 6,
                            size: 6,
                            font: helvetica,
                            color: rgb(0, 0, 1)
                        });
                    }
                }

                // Save the PDF
                const pdfBytes = await pdfDoc.save();

                // Convert to base64 for sending to server
                const base64Data = arrayBufferToBase64(pdfBytes);

                // Save the document to the server and database
                saveDocument(base64Data, settings.documentName, paperworkId, leadId);

            } catch (err) {
                console.error(err);
                Swal.close();
                Swal.fire("Error", err.message || "Failed to generate PDF", "error");
            }
        }

        // Helper function: Convert ArrayBuffer to Base64
        function arrayBufferToBase64(buffer) {
            let binary = '';
            const bytes = new Uint8Array(buffer);
            const len = bytes.byteLength;
            for (let i = 0; i < len; i++) {
                binary += String.fromCharCode(bytes[i]);
            }
            return window.btoa(binary);
        }

        // Helper function: Determine font size
        function determineFontSize(boxWidth, boxHeight, text, font, minSize, maxSize, defaultSize) {
            if (!text) return parseInt(defaultSize); // Default size for empty text

            // Base size on dimensions, with minimums to ensure readability
            const widthBasedSize = boxWidth / (text.length * 0.6);
            const heightBasedSize = boxHeight * 0.7; // Use 70% of height as maximum

            // Use the smaller of the two calculations, but set minimum and maximum bounds
            let calculatedSize = Math.min(widthBasedSize, heightBasedSize);

            // Ensure font size is reasonable
            if (calculatedSize < parseInt(minSize)) calculatedSize = parseInt(minSize);
            if (calculatedSize > parseInt(maxSize)) calculatedSize = parseInt(maxSize);

            return calculatedSize;
        }

        // Helper function: Draw wrapped text
        function drawWrappedText(page, text, {
            x,
            y,
            maxWidth,
            fontSize,
            font,
            lineHeight,
            alignment,
            color
        }) {
            const words = text.split(' ');
            let line = '';
            let yPosition = y;
            const lines = [];

            // First, break text into lines
            for (let i = 0; i < words.length; i++) {
                const testLine = line + words[i] + ' ';
                const testWidth = font.widthOfTextAtSize(testLine, fontSize);

                if (testWidth > maxWidth && i > 0) {
                    lines.push(line.trim());
                    line = words[i] + ' ';
                } else {
                    line = testLine;
                }
            }

            // Add the last line
            if (line.trim().length > 0) {
                lines.push(line.trim());
            }

            // Now draw each line with proper alignment
            for (let i = 0; i < lines.length; i++) {
                const lineWidth = font.widthOfTextAtSize(lines[i], fontSize);
                let xPos = x;

                // Adjust x position based on alignment
                if (alignment === 'center') {
                    xPos = x + (maxWidth - lineWidth) / 2;
                } else if (alignment === 'right') {
                    xPos = x + maxWidth - lineWidth;
                }

                page.drawText(lines[i], {
                    x: xPos,
                    y: yPosition,
                    size: fontSize,
                    font,
                    color
                });

                yPosition -= lineHeight;
            }
        }

        // Save the document to the server
        function saveDocument(base64Data, documentName, paperworkId, leadId) {
            // Create form data for the AJAX request
            const formData = new FormData();
            formData.append('action', 'saveDocument');
            formData.append('pdfData', base64Data);
            formData.append('documentName', documentName);
            formData.append('paperworkId', paperworkId);
            formData.append('leadId', leadId);

            // Send the request to save the document
            $.ajax({
                url: 'ajax/Learner-Documents/save-document.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    try {
                        const result = JSON.parse(response);

                        if (result.success) {
                            Swal.fire({
                                title: "Success!",
                                text: "Document has been generated and saved.",
                                icon: "success",
                                showCancelButton: true,
                                confirmButtonText: "View Document",
                                cancelButtonText: "Close"
                            }).then((result) => {
                                if (result.isConfirmed && response.documentUrl) {
                                    window.open(response.documentUrl, '_blank');
                                }
                                // Refresh the documents table
                                location.reload();
                            });
                        } else {
                            Swal.fire("Error", result.message || "Failed to save document", "error");
                        }
                    } catch (e) {
                        console.error(e);
                        Swal.fire("Error", "Server response error", "error");
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error);
                    Swal.close();
                    Swal.fire("Error", "Failed to communicate with the server", "error");
                }
            });
        }
    </script>
</body>

</html>