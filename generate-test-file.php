<?php
/* 
   Example manager page using pdf-lib via CDN. 
   - Lists PDFs from your DB
   - On "Simulate" click, does client-side generation
*/
include 'load.php';
get_header_top();
?>

<!-- Include DataTables & SweetAlert CSS as before -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <?php get_header_end(); ?>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">PDF Documents</h4>
                                <div class="table-responsive">
                                    <table id="pdfTable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Paperwork Name</th>
                                                <th>Paperwork Details</th>
                                                <th>File Path</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Join paperworks and pdfs tables
                                            $paperworks = $scdb->get_results("
                                                SELECT 
                                                    pw.paperworkName, 
                                                    pw.paperworkDetails, 
                                                    p.filePath, 
                                                    p.id AS pdfId
                                                FROM paperworks pw
                                                JOIN pdfs p ON pw.pdfID = p.id
                                                ORDER BY pw.createdAt DESC
                                            ");
                                            foreach ($paperworks as $paperwork) {
                                                echo "<tr>";
                                                echo "<td>{$paperwork->paperworkName}</td>";
                                                echo "<td>{$paperwork->paperworkDetails}</td>";
                                                echo "<td>{$paperwork->filePath}</td>";
                                                echo "<td>
                                                    <button class='btn btn-info btn-sm simulate-btn' 
                                                            data-pdf-id='{$paperwork->pdfId}' 
                                                            data-file-path='{$paperwork->filePath}'>
                                                        <i class='fas fa-cog'></i> Simulate Generate
                                                    </button>
                                                  </td>";
                                                echo "</tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div> <!-- .card-body -->
                        </div> <!-- .card -->
                    </div> <!-- .col-12 -->
                </div> <!-- .row -->
            </div> <!-- .container-fluid -->
        </div> <!-- .page-wrapper -->

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div> <!-- #main-wrapper -->

    <!-- ============= JS Dependencies ============= -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <script src="dist/js/waves.js"></script>
    <script src="dist/js/sidebarmenu.js"></script>
    <script src="dist/js/custom.min.js"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- ============= PDF-LIB (CDN) ============= -->
    <script src="https://unpkg.com/pdf-lib/dist/pdf-lib.min.js"></script>
    <!-- Optionally: If you want PDF.js for viewing, you can add a script here, 
     but we'll focus on generation with pdf-lib. -->


    <script>
        // Modified code for the debug options modal - add text alignment option
        // Modified code for the debug options modal - add text alignment option
        $(document).ready(function() {
            // Add debug mode toggle button to the card header
            $('.card-title').after(`
        <div class="float-right">
            <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="debugModeToggle">
                <label class="custom-control-label" for="debugModeToggle">Debug Mode</label>
            </div>
        </div>
    `);

            // Modified simulate button click handler with debug mode support
            $(document).on('click', '.simulate-btn', async function() {
                const pdfId = $(this).data('pdf-id');
                const filePath = $(this).data('file-path');
                const leadId = $(this).data('lead-id') || 11;
                const debugMode = $('#debugModeToggle').is(':checked');

                Swal.fire({
                    title: 'Generating PDF...',
                    text: 'Please wait while we process your request',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                try {
                    // Fetch annotation data
                    const annotationRes = await fetch(`get-annotations.php?pdfId=${pdfId}&leadId=${leadId}`);
                    if (!annotationRes.ok) throw new Error("Failed to fetch annotations");
                    const annotationData = await annotationRes.json();

                    // Download the original PDF
                    const pdfUrl = annotationData.pdfUrl || `/${filePath}`;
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

                    // Get text alignment setting
                    const textAlignment = $('#debugModeToggle').is(':checked') ?
                        $('#textAlignment').val() : 'left'; // Default to left if not in debug mode
                    const textPadding = $('#debugModeToggle').is(':checked') ?
                        parseFloat($('#textPadding').val()) : 4;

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
                        let fontSize = determineFontSize(boxWidth, boxHeight, ann.fieldValue, helvetica);
                        const font = ann.isBold ? helveticaBold : helvetica;

                        // Draw the text content
                        if (ann.fieldValue) {
                            if (font.widthOfTextAtSize(ann.fieldValue, fontSize) > boxWidth - (textPadding * 2)) {
                                // Handle wrapped text
                                drawWrappedText(page, ann.fieldValue, {
                                    x: x + textPadding, // Apply padding from left
                                    y: y + boxHeight - textPadding,
                                    maxWidth: boxWidth - (textPadding * 2),
                                    fontSize,
                                    font,
                                    lineHeight: fontSize * 1.2,
                                    color: rgb(0, 0, 0)
                                });
                            } else {
                                // Position based on alignment setting
                                const textWidth = font.widthOfTextAtSize(ann.fieldValue, fontSize);
                                const textHeight = font.heightAtSize(fontSize);

                                let textX;
                                // Apply alignment
                                if (textAlignment === 'center') {
                                    textX = x + (boxWidth - textWidth) / 2;
                                } else if (textAlignment === 'right') {
                                    textX = x + boxWidth - textWidth - textPadding;
                                } else { // left alignment
                                    textX = x + textPadding;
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
                        if (debugMode) {
                            // Get the current settings for field boundaries and coordinates
                            const showFieldBoundaries = $('#showFieldBoundaries').is(':checked');
                            const showCoordinates = $('#showCoordinates').is(':checked');

                            // Draw box outline only if showFieldBoundaries is checked
                            if (showFieldBoundaries) {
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
                            }

                            // Draw coordinates for reference only if showCoordinates is checked
                            if (showCoordinates) {
                                page.drawText(`x:${x.toFixed(1)},y:${y.toFixed(1)},w:${boxWidth.toFixed(1)},h:${boxHeight.toFixed(1)}`, {
                                    x: x + 2,
                                    y: y - 6,
                                    size: 6,
                                    font: helvetica,
                                    color: rgb(0, 0, 1)
                                });
                            }
                        }
                    }

                    // Save and download
                    const pdfBytes = await pdfDoc.save();
                    downloadPdfBytes(pdfBytes, debugMode ? "debug_annotated.pdf" : "simulated_annotated.pdf");

                    Swal.close();
                    Swal.fire({
                        title: "Success!",
                        text: debugMode ? "Debug PDF has been generated with field boundaries." : "PDF has been generated with improved formatting.",
                        icon: "success"
                    });

                } catch (err) {
                    console.error(err);
                    Swal.close();
                    Swal.fire("Error", err.message || "Failed to generate PDF", "error");
                }
            });

            // Add Debug Options Modal with text alignment option
            $('body').append(`
        <div class="modal fade" id="debugOptionsModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">PDF Debug Options</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Default Font Size</label>
                            <input type="number" class="form-control" id="defaultFontSize" value="12">
                        </div>
                        <div class="form-group">
                            <label>Minimum Font Size</label>
                            <input type="number" class="form-control" id="minFontSize" value="8">
                        </div>
                        <div class="form-group">
                            <label>Maximum Font Size</label>
                            <input type="number" class="form-control" id="maxFontSize" value="16">
                        </div>
                        <div class="form-group">
                            <label>Text Padding (px)</label>
                            <input type="number" class="form-control" id="textPadding" value="4">
                        </div>
                        <div class="form-group">
                            <label>Text Alignment</label>
                            <select class="form-control" id="textAlignment">
                                <option value="left" selected>Left</option>
                                <option value="center">Center</option>
                                <option value="right">Right</option>
                            </select>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="showCoordinates" checked>
                            <label class="form-check-label">Show field coordinates</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="showFieldBoundaries" checked>
                            <label class="form-check-label">Show field boundaries</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="saveDebugOptions">Save Settings</button>
                    </div>
                </div>
            </div>
        </div>
    `);

            // Add Debug Options Button next to the toggle
            $('.card-title').after(`
        <button class="btn btn-sm btn-outline-info ml-2" id="debugOptionsBtn" style="display:none;">
            <i class="fas fa-cogs"></i> Debug Options
        </button>
    `);

            // Toggle debug options button visibility
            $('#debugModeToggle').change(function() {
                if ($(this).is(':checked')) {
                    $('#debugOptionsBtn').show();
                } else {
                    $('#debugOptionsBtn').hide();
                }
            });

            // Open Debug Options Modal
            $('#debugOptionsBtn').click(function() {
                $('#debugOptionsModal').modal('show');
            });

            // Save Debug Options
            $('#saveDebugOptions').click(function() {
                // Here you could save the settings to localStorage if needed
                $('#debugOptionsModal').modal('hide');
                Swal.fire({
                    title: 'Settings Saved',
                    text: 'Debug settings will be applied on next PDF generation',
                    icon: 'success',
                    timer: 1500
                });
            });
        });

        // Helper functions
        function determineFontSize(boxWidth, boxHeight, text, font) {
            if (!text) return 12; // Default size for empty text

            // Base size on dimensions, with minimums to ensure readability
            const widthBasedSize = boxWidth / (text.length * 0.6);
            const heightBasedSize = boxHeight * 0.7; // Use 70% of height as maximum

            // Use the smaller of the two calculations, but set minimum and maximum bounds
            let calculatedSize = Math.min(widthBasedSize, heightBasedSize);

            // Get user settings if debug mode is active
            const minFontSize = $('#debugModeToggle').is(':checked') ?
                parseFloat($('#minFontSize').val()) : 8;
            const maxFontSize = $('#debugModeToggle').is(':checked') ?
                parseFloat($('#maxFontSize').val()) : 16;

            // Ensure font size is reasonable
            if (calculatedSize < minFontSize) calculatedSize = minFontSize;
            if (calculatedSize > maxFontSize) calculatedSize = maxFontSize;

            return calculatedSize;
        }

        function drawWrappedText(page, text, {
            x,
            y,
            maxWidth,
            fontSize,
            font,
            lineHeight,
            color
        }) {
            const words = text.split(' ');
            let line = '';
            let yPosition = y;

            for (let i = 0; i < words.length; i++) {
                const testLine = line + words[i] + ' ';
                const testWidth = font.widthOfTextAtSize(testLine, fontSize);

                if (testWidth > maxWidth && i > 0) {
                    // Draw the current line and move to the next line
                    page.drawText(line, {
                        x,
                        y: yPosition,
                        size: fontSize,
                        font,
                        color
                    });

                    line = words[i] + ' ';
                    yPosition -= lineHeight;

                    // Safety check - don't go too far down the page
                    if (yPosition < y - maxWidth) {
                        break;
                    }
                } else {
                    line = testLine;
                }
            }

            // Draw the last line
            if (line.trim().length > 0) {
                page.drawText(line, {
                    x,
                    y: yPosition,
                    size: fontSize,
                    font,
                    color
                });
            }
        }

        // Utility: Force a browser download of the generated PDF bytes
        function downloadPdfBytes(pdfBytes, fileName) {
            const blob = new Blob([pdfBytes], {
                type: "application/pdf"
            });
            const url = URL.createObjectURL(blob);
            const link = document.createElement("a");
            link.href = url;
            link.download = fileName;
            link.click();
            URL.revokeObjectURL(url);
        }
    </script>


</body>

</html>