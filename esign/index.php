<?php
include 'validate.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

session_start();

// array with the file types you want to check against
$fileTypes = [
  'GLA_DFE_Bootcamps'
];

function logToLukesLog(...$values)
{
  //define the path to the log file in the root directory
  $logFile = $_SERVER['DOCUMENT_ROOT'] . '/esign.log';

  //open the file for appending. If it doesn't exist, it will be created.
  $fileHandle = fopen($logFile, 'a');

  if ($fileHandle) {
    //loop through each variable and write to the log file
    foreach ($values as $value) {
      //convert the variable to a readable string (for arrays/objects)
      $output = print_r($value, true);
      //write the output to the file, followed by a newline for separation
      fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
    }

    //close the file after writing
    fclose($fileHandle);
  } else {
    //if the file can't be opened, log an error to the default error log
    error_log("Failed to open lukeTesting.log for writing.");
  }
}

// this is the kind of thing that $details holds for an example for future readers
// hello people from the future
// [2025-06-02 09:44:29] stdClass Object
// (
//     [ID] => 7
//     [docID] => 120
//     [leadID] => 210
//     [seclink] => 515584815
//     [docType] => Onboarding Paperwork
//     [sentDate] => 2025-06-02 09:38:16
//     [readDate] => 2025-06-02 09:41:07
//     [signedDate] => 0000-00-00 00:00:00
//     [agentID] => 1001
// )

logToLukesLog($details);
logToLukesLog($details->docType);

if ($details->docType == "exit-review") {
  $doc = $scdb->get_row("SELECT * FROM cohort_exit_reviews WHERE ID = '" . $id . "';");
  $cus = getCustomer($doc->learnerID);
  $filePath = $doc->filePath;
} else if ($details->docType == "timesheet") {
  $doc = $scdb->get_row("SELECT * FROM cohort_timesheets WHERE ID = '" . $id . "';");
  $cus = getCustomer($doc->learnerID);
  $filePath = $doc->filePath;
} else {
  $doc = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $id . "';");
  $cus = getCustomer($doc->leadID);
  $filePath = $doc->docName;
}
$updated = $scdb->query("UPDATE esign_details SET readDate = '" . date('Y-m-d H:i:s') . "' WHERE docID = '" . $id . "' AND seclink = '" . $sec . "';");

// Detect if mobile device
function isMobile()
{
  return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}
$isMobile = isMobile();

// Get file extension
$fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
$isPDF = ($fileExtension === 'pdf');

?>
<!DOCTYPE html>
<html lang="en">
<?php
get_eoi_header_top(); ?>

<link rel="stylesheet" href="../viewer/viewer.min.css">

<?php
get_header_end();
?>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    #sig-canvas {
        border: 2px dotted #CCCCCC;
        border-radius: 15px;
        cursor: crosshair;
    }

    .document-viewer {
        width: 100%;
        height: 80vh;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    @media (max-width: 768px) {
        .document-viewer {
            height: 70vh;
        }
    }

    .btn-group-mobile {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    @media (min-width: 768px) {
        .btn-group-mobile {
            flex-direction: row;
        }

        .btn-group-mobile .btn {
            margin-right: 10px;
        }
    }

    .loading-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 200px;
        flex-direction: column;
    }

    .error-container {
        text-align: center;
        padding: 40px;
        color: #666;
    }

    .mobile-notice {
        background: #e3f2fd;
        border: 1px solid #bbdefb;
        border-radius: 6px;
        padding: 15px;
        margin: 15px 0;
        color: #1565c0;
    }

    .desktop-viewer {
        display: block;
    }

    .mobile-options {
        display: none;
    }

    @media (max-width: 768px) {
        .desktop-viewer {
            display: none;
        }

        .mobile-options {
            display: block;
        }
    }

    /* PDF.js Mobile Viewer Styles */
    .pdf-viewer-container {
        position: relative;
        width: 100%;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        background: white;
        overflow: hidden;
    }

    .pdf-canvas-container {
        width: 100%;
        height: 70vh;
        overflow: auto;
        -webkit-overflow-scrolling: touch;
        background: #f5f5f5;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 10px;
    }

    #pdfCanvas {
        max-width: 100%;
        height: auto;
        border: 1px solid #ddd;
        border-radius: 4px;
        background: white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .mobile-pdf-viewer {
        width: 100%;
        height: 70vh;
        border: none;
        border-radius: 8px;
    }

    .mobile-scroll-hint {
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        border-radius: 6px;
        padding: 10px;
        margin: 10px 0;
        color: #856404;
        font-size: 14px;
        text-align: center;
    }

    /* PDF Navigation Controls */
    .pdf-controls {
        background: #ffffff;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 15px;
        border: 1px solid #e9ecef;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .pdf-nav-buttons {
        display: flex;
        gap: 10px;
        margin-bottom: 15px;
    }

    .pdf-nav-buttons .btn {
        flex: 1;
        font-size: 18px;
        padding: 15px 20px;
        font-weight: 600;
        border-radius: 8px;
        border: 2px solid;
        transition: all 0.2s ease;
    }

    .pdf-nav-buttons .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
    }

    .pdf-nav-buttons .btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
    }

    .pdf-nav-buttons .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
        color: white;
    }

    .pdf-nav-buttons .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .page-input-group {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        font-size: 16px;
        margin-bottom: 15px;
        font-weight: 500;
    }

    .page-input {
        width: 70px;
        text-align: center;
        border: 2px solid #ced4da;
        border-radius: 6px;
        padding: 10px 8px;
        font-size: 16px;
        font-weight: 600;
    }

    .page-input:focus {
        border-color: #007bff;
        outline: none;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
    }

    .page-total {
        color: #495057;
        font-weight: 600;
    }

    .pdf-loading {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 70vh;
        color: #6c757d;
    }

    .pdf-error {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 70vh;
        color: #dc3545;
        text-align: center;
        padding: 20px;
    }

    /* Zoom controls */
    .zoom-controls {
        display: flex;
        gap: 8px;
        justify-content: center;
    }

    .zoom-controls .btn {
        padding: 10px 15px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 6px;
        min-width: 50px;
    }
    </style>
</head>

<body>
    <div id="eoi_nav" style="background-color: <?php echo topbar_colour(); ?>">
        <div class="eoi-container-large">
            <div id="eoi-nav-wrapper">
                <div id="nav-logo" class="text-center text-md-left">
                    <a href="#eoi-hero">
                        <img src="../assets/images/<?php echo img_prefix(); ?>-logo.png" style="max-width:140px;"
                            alt="homepage">
                    </a>
                </div>

                <div id="nav-nav">
                    &nbsp;
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12 col-md-6 offset-md-3">
            <div class="card mt-5">
                <div class="card-body">
                    <div class="esign_section_title">
                        <h4 class="card-title mb-0">Check Application</h4>
                    </div>
                    <div class="form-group mt-2">

                        <p class="mt-4">Hi <?php echo $cus['firstName']; ?></p>
                        <p>Please click on the Check Application button below and carefully read the information added
                            on your behalf.</p>
                        <p>If you are happy with the information provided, add your signature to the field provided in
                            the following section then submit your application.</p>
                        <p><strong>If any of the information is wrong, do not sign the document and contact a member of
                                our team to make them aware of any changes.</strong></p>

                        <!-- Desktop Viewer -->
                        <div class="desktop-viewer">
                            <div class="mt-4">
                                <button class="btn btn-success btn-md check-app" data-toggle="modal"
                                    data-target="#pdfModal">Check Application</button>

                                <div id="documentContainer" style="display: none; margin-top: 20px;">
                                    <div class="loading-container" id="loadingSpinner">
                                        <div class="spinner-border text-primary" role="status"></div>
                                        <p class="mt-2">Loading document...</p>
                                    </div>

                                    <iframe id="documentViewer" class="document-viewer" style="display: none;"
                                        frameborder="0">
                                    </iframe>

                                    <div class="error-container" id="errorContainer" style="display: none;">
                                        <h5>Unable to load document</h5>
                                        <p>Please try one of the options below:</p>
                                        <div class="btn-group-mobile">
                                            <a href="#" class="btn btn-info" id="downloadBtn">Download Document</a>
                                            <button class="btn btn-secondary" id="retryBtn">Retry Preview</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mobile Enhanced Viewer -->
                        <div class="mobile-options">
                            <div class="mobile-notice">
                                <strong>📱 Mobile Document Viewer</strong><br>
                                Navigate between pages and zoom in/out using the controls below.
                            </div>

                            <?php if ($isPDF): ?>
                            <div class="mobile-scroll-hint">
                                💡 <strong>Tip:</strong> Use the page navigation below. Touch and drag to pan around
                                each page.
                            </div>

                            <!-- PDF Navigation Controls -->
                            <div class="pdf-controls">
                                <div class="pdf-nav-buttons">
                                    <button type="button" class="btn btn-primary" id="prevPage">
                                        ← Previous
                                    </button>
                                    <button type="button" class="btn btn-primary" id="nextPage">
                                        Next →
                                    </button>
                                </div>
                                <div class="page-input-group">
                                    <span>Page</span>
                                    <input type="number" class="page-input" id="currentPageInput" value="1" min="1">
                                    <span class="page-total" id="totalPages">of ?</span>
                                </div>
                                <div class="zoom-controls">
                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                        id="zoomOut">−</button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                        id="zoomFit">Fit</button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                        id="zoomIn">+</button>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="mt-4">
                                <h5>Document</h5>
                                <div class="pdf-viewer-container">
                                    <?php if ($isPDF): ?>
                                    <!-- PDF.js Loading State -->
                                    <div id="pdfLoading" class="pdf-loading">
                                        <div class="spinner-border text-primary mb-3" role="status"></div>
                                        <p>Loading PDF...</p>
                                    </div>

                                    <!-- PDF.js Canvas Container -->
                                    <div id="pdfCanvasContainer" class="pdf-canvas-container" style="display: none;">
                                        <canvas id="pdfCanvas"></canvas>
                                    </div>

                                    <!-- PDF.js Error State -->
                                    <div id="pdfError" class="pdf-error" style="display: none;">
                                        <h5>⚠️ Unable to load PDF</h5>
                                        <p>Falling back to browser viewer...</p>
                                        <button class="btn btn-primary" id="retryPdfLoad">Retry</button>
                                    </div>

                                    <!-- Fallback iframe -->
                                    <iframe id="mobileDocumentViewer"
                                        src="direct-file-viewer.php?id=<?php echo $id; ?>&sec=<?php echo $sec; ?><?php echo !empty($type) ? '&type=' . $type : ''; ?>"
                                        class="mobile-pdf-viewer" style="display: none;" frameborder="0"
                                        scrolling="auto" allowfullscreen>
                                    </iframe>
                                    <?php else: ?>
                                    <!-- Non-PDF files -->
                                    <iframe id="mobileDocumentViewer"
                                        src="direct-file-viewer.php?id=<?php echo $id; ?>&sec=<?php echo $sec; ?><?php echo !empty($type) ? '&type=' . $type : ''; ?>"
                                        class="mobile-pdf-viewer" frameborder="0" scrolling="yes" allowfullscreen>
                                    </iframe>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <a href="/esign/sign-doc.php<?php echo (in_array($details->docType, $fileTypes) ? '?docType=' . $details->docType : ''); ?>"
                            class="btn btn-primary">Sign Now</a>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PDF.js from CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script src="../viewer/viewer.min.js"></script>

    <script>
    // PDF.js variables
    let pdfDoc = null;
    let currentPage = 1;
    let totalPages = 0;
    let canvas = null;
    let ctx = null;
    let scale = 1.0;
    let renderTask = null;

    // Configure PDF.js worker
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    $(document).ready(function() {
        // Only run desktop logic if not mobile
        if ($(window).width() > 768) {
            $(".check-app").click(function(e) {
                e.preventDefault(); // Prevent default button behavior

                let url = <?php echo json_encode($filePath); ?>;

                console.log(url);

                $.ajax({
                    type: 'POST',
                    url: '../create-file-pointer.php',
                    data: {
                        filepath: url
                    },
                    success: function(code) {
                        loadDocumentDesktop('../file-viewer.php?id=' + code);
                        $('#downloadBtn').attr('href', '../file-viewer.php?id=' + code +
                            '&download=1');
                        $('#documentContainer').show();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error creating file pointer:', error);
                        alert(
                            'An error occurred while processing your request. Please try again.'
                        );
                    }
                });
            });

            function loadDocumentDesktop(documentUrl) {
                const $viewer = $('#documentViewer');
                const $loading = $('#loadingSpinner');

                let loadTimeout = setTimeout(() => {
                    showError();
                }, 10000);

                $viewer.on('load', function() {
                    clearTimeout(loadTimeout);
                    $loading.hide();
                    $viewer.show();
                }).on('error', function() {
                    clearTimeout(loadTimeout);
                    showError();
                });

                $viewer.attr('src', documentUrl);
            }

            function showError() {
                $('#loadingSpinner').hide();
                $('#documentViewer').hide();
                $('#errorContainer').show();
            }

            // Retry functionality
            $('#retryBtn').click(function() {
                $('#errorContainer').hide();
                $('#loadingSpinner').show();
                $(".check-app").click();
            });
        } else {
            // Mobile-specific initialization
            <?php if ($isPDF): ?>
            console.log('Initializing PDF.js for mobile');
            initializePDFJS();
            <?php else: ?>
            console.log('Non-PDF file, using iframe');
            <?php endif; ?>
        }

        // Handle window resize
        $(window).on('resize', function() {
            if ($(window).width() <= 768) {
                $('.document-viewer, .mobile-pdf-viewer').css('height', '70vh');
                <?php if ($isPDF): ?>
                if (pdfDoc && canvas) {
                    calculateScale();
                    renderPage(currentPage);
                }
                <?php endif; ?>
            } else {
                $('.document-viewer').css('height', '80vh');
            }
        });
    });

    <?php if ($isPDF): ?>

    function initializePDFJS() {
        canvas = document.getElementById('pdfCanvas');
        if (!canvas) {
            console.error('Canvas element not found');
            fallbackToIframe();
            return;
        }

        ctx = canvas.getContext('2d');

        // PDF URL
        const pdfUrl =
            'direct-file-viewer.php?id=<?php echo $id; ?>&sec=<?php echo $sec; ?><?php echo !empty($type) ? '&type=' . $type : ''; ?>';

        console.log('Loading PDF from:', pdfUrl);

        // Load PDF
        pdfjsLib.getDocument(pdfUrl).promise.then(function(pdf) {
            console.log('PDF loaded successfully');
            pdfDoc = pdf;
            totalPages = pdf.numPages;

            // Update UI
            $('#totalPages').text('of ' + totalPages);
            $('#currentPageInput').attr('max', totalPages);

            // Hide loading, show canvas
            $('#pdfLoading').hide();
            $('#pdfCanvasContainer').show();

            // Calculate initial scale and render first page
            calculateScale();
            renderPage(1);

            // Set up event handlers
            setupEventHandlers();

            console.log(`PDF has ${totalPages} pages`);

        }).catch(function(error) {
            console.error('Error loading PDF:', error);
            fallbackToIframe();
        });
    }

    function calculateScale() {
        if (!pdfDoc) return;

        // Get container width
        const container = document.getElementById('pdfCanvasContainer');
        const containerWidth = container.clientWidth - 40; // Account for padding

        // Get device pixel ratio for high-DPI displays
        const pixelRatio = window.devicePixelRatio || 1;

        // Get page viewport to calculate scale
        pdfDoc.getPage(1).then(function(page) {
            const viewport = page.getViewport({
                scale: 1
            });
            // Calculate scale and multiply by pixel ratio for crisp rendering
            scale = (containerWidth / viewport.width) * pixelRatio;
            console.log('Calculated scale:', scale, 'Pixel ratio:', pixelRatio);
        });
    }

    function renderPage(pageNum) {
        if (!pdfDoc || !canvas || !ctx) return;

        console.log('Rendering page:', pageNum);

        // Cancel previous render task
        if (renderTask) {
            renderTask.cancel();
        }

        pdfDoc.getPage(pageNum).then(function(page) {
            // Get device pixel ratio for high-DPI displays
            const pixelRatio = window.devicePixelRatio || 1;

            // Get viewport with our calculated scale
            const viewport = page.getViewport({
                scale: scale
            });

            // Set canvas size considering device pixel ratio
            canvas.height = viewport.height;
            canvas.width = viewport.width;

            // Scale the canvas for high-DPI displays
            canvas.style.width = (viewport.width / pixelRatio) + 'px';
            canvas.style.height = (viewport.height / pixelRatio) + 'px';

            // Scale the drawing context so everything draws at the higher resolution
            ctx.scale(1, 1);

            const renderContext = {
                canvasContext: ctx,
                viewport: viewport,
                // Enable high quality rendering
                transform: null,
                intent: 'display'
            };

            renderTask = page.render(renderContext);

            renderTask.promise.then(function() {
                console.log(`Page ${pageNum} rendered successfully at high resolution`);
                updatePageDisplay();
            }).catch(function(error) {
                if (error.name !== 'RenderingCancelledException') {
                    console.error('Error rendering page:', error);
                }
            });
        });
    }

    function setupEventHandlers() {
        // Previous page
        $('#prevPage').click(function() {
            if (currentPage > 1) {
                currentPage--;
                renderPage(currentPage);
            }
        });

        // Next page
        $('#nextPage').click(function() {
            if (currentPage < totalPages) {
                currentPage++;
                renderPage(currentPage);
            }
        });

        // Page input
        $('#currentPageInput').on('change', function() {
            const pageNum = parseInt($(this).val());
            if (pageNum >= 1 && pageNum <= totalPages) {
                currentPage = pageNum;
                renderPage(currentPage);
            }
        });

        // Zoom controls
        $('#zoomIn').click(function() {
            scale *= 1.3;
            renderPage(currentPage);
        });

        $('#zoomOut').click(function() {
            scale /= 1.3;
            renderPage(currentPage);
        });

        $('#zoomFit').click(function() {
            calculateScale();
            setTimeout(() => renderPage(currentPage), 100);
        });

        // Retry button
        $('#retryPdfLoad').click(function() {
            $('#pdfError').hide();
            $('#pdfLoading').show();
            initializePDFJS();
        });
    }

    function updatePageDisplay() {
        $('#currentPageInput').val(currentPage);
        $('#prevPage').prop('disabled', currentPage <= 1);
        $('#nextPage').prop('disabled', currentPage >= totalPages);

        // Update button styles
        if (currentPage <= 1) {
            $('#prevPage').removeClass('btn-primary').addClass('btn-secondary');
        } else {
            $('#prevPage').removeClass('btn-secondary').addClass('btn-primary');
        }

        if (currentPage >= totalPages) {
            $('#nextPage').removeClass('btn-primary').addClass('btn-secondary');
        } else {
            $('#nextPage').removeClass('btn-secondary').addClass('btn-primary');
        }
    }

    function fallbackToIframe() {
        console.log('Falling back to iframe viewer');
        $('#pdfLoading').hide();
        $('#pdfCanvasContainer').hide();
        $('#pdfError').show();

        // After a delay, show the iframe
        setTimeout(function() {
            $('#pdfError').hide();
            $('#mobileDocumentViewer').show();
        }, 3000);
    }
    <?php endif; ?>

        (function() {
            window.requestAnimFrame = (function(callback) {
                return window.requestAnimationFrame ||
                    window.webkitRequestAnimationFrame ||
                    window.mozRequestAnimationFrame ||
                    window.oRequestAnimationFrame ||
                    window.msRequestAnimaitonFrame ||
                    function(callback) {
                        window.setTimeout(callback, 1000 / 60);
                    };
            })();

            var canvas = document.getElementById("sig-canvas");
            var ctx = canvas.getContext("2d");
            ctx.strokeStyle = "#222222";
            ctx.lineWidth = 4;

            var drawing = false;
            var mousePos = {
                x: 0,
                y: 0
            };
            var lastPos = mousePos;

            canvas.addEventListener("mousedown", function(e) {
                drawing = true;
                lastPos = getMousePos(canvas, e);
            }, false);

            canvas.addEventListener("mouseup", function(e) {
                drawing = false;
            }, false);

            canvas.addEventListener("mousemove", function(e) {
                mousePos = getMousePos(canvas, e);
            }, false);

            // Add touch event support for mobile
            canvas.addEventListener("touchstart", function(e) {

            }, false);

            canvas.addEventListener("touchmove", function(e) {
                var touch = e.touches[0];
                var me = new MouseEvent("mousemove", {
                    clientX: touch.clientX,
                    clientY: touch.clientY
                });
                canvas.dispatchEvent(me);
            }, false);

            canvas.addEventListener("touchstart", function(e) {
                mousePos = getTouchPos(canvas, e);
                var touch = e.touches[0];
                var me = new MouseEvent("mousedown", {
                    clientX: touch.clientX,
                    clientY: touch.clientY
                });
                canvas.dispatchEvent(me);
            }, false);

            canvas.addEventListener("touchend", function(e) {
                var me = new MouseEvent("mouseup", {});
                canvas.dispatchEvent(me);
            }, false);

            function getMousePos(canvasDom, mouseEvent) {
                var rect = canvasDom.getBoundingClientRect();
                return {
                    x: mouseEvent.clientX - rect.left,
                    y: mouseEvent.clientY - rect.top
                }
            }

            function getTouchPos(canvasDom, touchEvent) {
                var rect = canvasDom.getBoundingClientRect();
                return {
                    x: touchEvent.touches[0].clientX - rect.left,
                    y: touchEvent.touches[0].clientY - rect.top
                }
            }

            function renderCanvas() {
                if (drawing) {
                    ctx.moveTo(lastPos.x, lastPos.y);
                    ctx.lineTo(mousePos.x, mousePos.y);
                    ctx.stroke();
                    lastPos = mousePos;
                }
            }

            // Prevent scrolling when touching the canvas
            document.body.addEventListener("touchstart", function(e) {
                if (e.target == canvas) {
                    e.preventDefault();
                }
            }, false);
            document.body.addEventListener("touchend", function(e) {
                if (e.target == canvas) {
                    e.preventDefault();
                }
            }, false);
            document.body.addEventListener("touchmove", function(e) {
                if (e.target == canvas) {
                    e.preventDefault();
                }
            }, false);

            (function drawLoop() {
                requestAnimFrame(drawLoop);
                renderCanvas();
            })();

            function clearCanvas() {
                canvas.width = canvas.width;
            }

            // Set up the UI
            var sigText = document.getElementById("sig-dataUrl");
            var sigImage = document.getElementById("sig-image");
            var clearBtn = document.getElementById("sig-clearBtn");
            var submitBtn = document.getElementById("sig-submitBtn");
            clearBtn.addEventListener("click", function(e) {
                clearCanvas();
                sigText.innerHTML = "Data URL for your signature will go here!";
                sigImage.setAttribute("src", "");
            }, false);
            submitBtn.addEventListener("click", function(e) {
                var dataUrl = canvas.toDataURL();
                sigText.innerHTML = dataUrl;
                sigImage.setAttribute("src", dataUrl);
            }, false);

        })();
    </script>
</body>

</html>