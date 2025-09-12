<?php
include 'validate.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addDestination'] == 'addDestination') {

    $lrn = $lid;
    $guln = $scdb->get_results("SELECT * FROM learner_eligibility WHERE leadID = '" . $lid . "'", ARRAY_A)[0];
    $uln = $guln['ulnNumber'] ?? 'default_uln';

    $employer          = !empty($_POST['employer']) ? $_POST['employer'] : '';
    $employerPostcode  = !empty($_POST['employerPostcode']) ? $_POST['employerPostcode'] : '';
    $startDate         = !empty($_POST['startDate']) ? $_POST['startDate'] : date('Y-m-d');
    $sector            = !empty($_POST['sector']) ? $_POST['sector'] : '';
    $hours             = !empty($_POST['hours']) ? $_POST['hours'] : '';
    $contractType      = !empty($_POST['contractType']) ? $_POST['contractType'] : '';
    $OutType           = isset($_POST['OutType']) ? $_POST['OutType'] : '';
    $OutCode           = isset($_POST['OutType_' . $OutType]) ? (int)$_POST['OutType_' . $OutType] : 0;
    $OutStartDate      = !empty($_POST['OutStartDate']) ? $_POST['OutStartDate'] : date('Y-m-d');
    $studyType         = !empty($_POST['studyType']) ? $_POST['studyType'] : '';
    $eduStartDate      = !empty($_POST['eduStartDate']) ? $_POST['eduStartDate'] : '';
    $signature         = !empty($_POST['signature']) ? $_POST['signature'] : '';

    $dataToInsert = [
        'leadID'         => $lid,
        'legacyID'       => $lid,
        'uln'            => $uln,
        'OutType'        => $OutType,
        'OutCode'        => $OutCode,
        'OutStartDate'   => $startDate,
        'OutCollDate'    => date('Y-m-d'),
        'employer'       => $employer,
        'employerPostcode' => $employerPostcode,
        'sector'         => $sector,
        'hours'          => $hours,
        'contractType'   => $contractType,
        'studyType'      => $studyType,
        'eduStartDate'   => $eduStartDate,
        'signature'      => $signature
    ];

    $inserted = $scdb->insert('destination', $dataToInsert);

    $scdb->insert('learner_history', [
        'leadID' => $lid,
        'action' => "Destination record added"
    ]);

    header("Location: index.php?id=" . $link . "&success=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/magn8-favicon.png">

    <title><?php echo site_name(); ?> | powered by magn8</title>

    <link href="../dist/css/style.min.css" rel="stylesheet">
    <script src="../assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <link rel="stylesheet" href="../assets/node_modules/dropify/dist/css/dropify.min.css">
</head>

<body>
    <?php get_upload_topbar(); ?>

    <div class="row mt-5">
        <div class="col-12 col-md-6 offset-md-3">
            <div class="card mt-2">
                <div class="card-body">
                    <h4 class="card-title section_title">Add Employment Record</h4>

                    <form method="post" enctype="multipart/form-data" id="destinationForm">
                        <label class="mt-3">Are you currently in employment?</label>
                        <select name="OutType" class="form-control" id="OutType">
                            <option value="" selected>--- please select ---</option>
                            <?php

                            $ots = $scdb->get_results("SELECT * FROM ilr_OutType WHERE code IN ('EMP', 'NPE', 'EDU')");
                            foreach ($ots as $ot) { ?>
                                <option value="<?php echo $ot->code; ?>">
                                    <?php echo $ot->be_display; ?>
                                </option>
                            <?php } ?>
                        </select>

                        <div id="emp" class="hidden mt-3">
                            <label class="mt-3">Select an option:</label>
                            <select name="OutType_EMP" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_EMP");
                                foreach ($ots as $ot) { ?>
                                    <option value="<?php echo $ot->code; ?>">
                                        <?php echo $ot->be_display; ?>
                                    </option>
                                <?php } ?>
                            </select>

                            <label class="mt-3">Name of Employer:</label>
                            <input type="text"
                                name="employer"
                                class="form-control"
                                placeholder="Employer name"
                                required>

                            <label class="mt-3">Employer Postcode:</label>
                            <input type="text"
                                name="employerPostcode"
                                class="form-control"
                                placeholder="Employer postcode"
                                required>

                            <label class="mt-3">Start Date:</label>
                            <input type="date"
                                name="startDate"
                                class="form-control"
                                required>

                            <label class="mt-3">Employer Sector:</label>
                            <input type="text"
                                name="sector"
                                class="form-control"
                                placeholder="Manufacturing etc."
                                required>

                            <label class="mt-3">Hours:</label>
                            <select name="hours" class="form-control" required>
                                <option value="" selected>--- please select ---</option>
                                <option value="part-time">Part-time</option>
                                <option value="full-time">Full-time</option>
                            </select>

                            <label class="mt-3">Contract Type:</label>
                            <select name="contractType" class="form-control" required>
                                <option value="" selected>--- please select ---</option>
                                <option value="temporary">Temporary</option>
                                <option value="permanent">Permanent</option>
                            </select>
                        </div>

                        <div id="npe" class="hidden mt-3">
                            <label class="mt-3">Select an option:</label>
                            <select name="OutType_NPE" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_NPE");
                                foreach ($ots as $ot) { ?>
                                    <option value="<?php echo $ot->code; ?>">
                                        <?php echo $ot->be_display; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div id="edu" class="hidden mt-3">
                            <label class="mt-3">Select an option:</label>
                            <select name="OutType_EDU" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_EDU");
                                foreach ($ots as $ot) { ?>
                                    <option value="<?php echo $ot->code; ?>">
                                        <?php echo $ot->be_display; ?>
                                    </option>
                                <?php } ?>
                            </select>

                            <label class="mt-3">Are you studying full-time or part-time?</label>
                            <select name="studyType" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <option value="full-time">Full-time</option>
                                <option value="part-time">Part-time</option>
                            </select>

                            <label class="mt-3">Start Date:</label>
                            <input type="date"
                                name="eduStartDate"
                                class="form-control"
                                required>
                        </div>

                        <div class="esign_section_title" id="signature-section" style="display: none;">
                            <h4 class="card-title mb-0 mt-4">Sign Application Here</h4>
                        </div>
                        <p class="mt-4" id="signature-text" style="display: none;">
                            If all the information is correct on the document, sign in the field provided below.
                        </p>
                        <div class="row" id="signature-container" style="display: none;">
                            <div class="col-md-12">
                                <canvas id="sig-canvas"
                                    style="touch-action: none;"
                                    width="360"
                                    height="160">
                                </canvas>
                            </div>
                        </div>

                        <textarea id="sig-dataUrl"
                            name="signature"
                            class="form-control"
                            rows="5"
                            hidden>
                        </textarea>

                        <button
                            type="submit"
                            class="btn btn-md btn-success mt-4"
                            name="addDestination"
                            value="addDestination">
                            Add Destination
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php get_footer(); ?>
    <script src="../dist/js/dropify.min.js"></script>
    <script>
        $(function() {

            // 1) Initialize Dropify (if used)
            $('.dropify').dropify();

            // 2) Toggle sections based on OutType selection
            $("#OutType").change(function() {
                var outcomeType = $(this).val();

                // Hide all sections and remove 'required' from all relevant fields
                $("#emp, #npe, #edu").addClass('hidden');
                $("#emp input, #emp select, #npe select, #edu input, #edu select")
                    .removeAttr('required');

                // Show certain section(s) and set 'required' as needed
                if (outcomeType === 'EMP') {
                    $("#emp").removeClass('hidden');
                    $("#emp input, #emp select").attr('required', true);
                } else if (outcomeType === 'NPE') {
                    $("#npe").removeClass('hidden');
                    $("#npe select").attr('required', true);
                } else if (outcomeType === 'EDU') {
                    $("#edu").removeClass('hidden');
                    $("#edu input, #edu select").attr('required', true);
                }

                // Show/hide signature area
                if (outcomeType) {
                    $("#signature-section, #signature-text, #signature-container").fadeIn();
                } else {
                    $("#signature-section, #signature-text, #signature-container").fadeOut();
                }

                // Clear the existing signature if outcome type changes
                clearCanvas();
            });

            // 3) Canvas setup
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

            // Helper: get mouse position
            function getMousePos(canvasDom, mouseEvent) {
                var rect = canvasDom.getBoundingClientRect();
                return {
                    x: mouseEvent.clientX - rect.left,
                    y: mouseEvent.clientY - rect.top
                };
            }

            // Helper: get touch position
            function getTouchPos(canvasDom, touchEvent) {
                var rect = canvasDom.getBoundingClientRect();
                return {
                    x: touchEvent.touches[0].clientX - rect.left,
                    y: touchEvent.touches[0].clientY - rect.top
                };
            }

            // Continually render new lines as the mouse moves
            function renderCanvas() {
                if (drawing) {
                    ctx.moveTo(lastPos.x, lastPos.y);
                    ctx.lineTo(mousePos.x, mousePos.y);
                    ctx.stroke();
                    lastPos = mousePos;
                }
            }

            // Clears the canvas (and hidden field)
            function clearCanvas() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                $("#sig-dataUrl").val('');
            }

            // Helper: check if canvas is blank
            function isCanvasBlank(canvasEl) {
                const blankCanvas = document.createElement('canvas');
                blankCanvas.width = canvasEl.width;
                blankCanvas.height = canvasEl.height;
                // Compare the data URLs of current canvas vs. an empty one
                return canvasEl.toDataURL() === blankCanvas.toDataURL();
            }

            // 4) Mouse events
            canvas.addEventListener("mousedown", function(e) {
                drawing = true;
                lastPos = getMousePos(canvas, e);
            }, false);

            canvas.addEventListener("mouseup", function() {
                drawing = false;
            }, false);

            canvas.addEventListener("mousemove", function(e) {
                if (drawing) {
                    mousePos = getMousePos(canvas, e);
                }
            }, false);

            // 5) Touch events (for mobile)
            canvas.addEventListener("touchstart", function(e) {
                mousePos = getTouchPos(canvas, e);
                drawing = true;
                var me = new MouseEvent("mousedown", {
                    clientX: mousePos.x,
                    clientY: mousePos.y
                });
                canvas.dispatchEvent(me);
            }, false);

            canvas.addEventListener("touchmove", function(e) {
                var touch = e.touches[0];
                var me = new MouseEvent("mousemove", {
                    clientX: touch.clientX,
                    clientY: touch.clientY
                });
                canvas.dispatchEvent(me);
            }, false);

            canvas.addEventListener("touchend", function() {
                var me = new MouseEvent("mouseup", {});
                canvas.dispatchEvent(me);
                drawing = false;
            }, false);

            // Prevent scrolling while drawing on the canvas
            document.body.addEventListener("touchstart", function(e) {
                if (e.target === canvas) e.preventDefault();
            }, {
                passive: false
            });

            document.body.addEventListener("touchend", function(e) {
                if (e.target === canvas) e.preventDefault();
            }, {
                passive: false
            });

            document.body.addEventListener("touchmove", function(e) {
                if (e.target === canvas) e.preventDefault();
            }, {
                passive: false
            });

            // Continuously update the canvas as needed
            (function drawLoop() {
                requestAnimationFrame(drawLoop);
                renderCanvas();
            })();

            // 6) On form submission, require a signature
            $("#destinationForm").on("submit", function(e) {
                if (isCanvasBlank(canvas)) {
                    // Stop form submission
                    e.preventDefault();
                    alert("You must sign before submitting.");
                } else {
                    // Store the signature as a dataURL in the hidden field
                    var dataUrl = canvas.toDataURL();
                    $("#sig-dataUrl").val(dataUrl);
                }
            });
        });
    </script>


    <style>
        #sig-canvas {
            border: 2px solid black;
            border-radius: 5px;
        }
    </style>
</body>

</html>