<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);


if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_email'] == 'add_email') {
    $format = isset($_POST['format']) ? $_POST['format'] : '';
    $name = isset($_POST['name']) ? $_POST['name'] : '';

    if ($format == "E" || $format == "E&S") {
        if (isset($_FILES['attachment']['name']) && $_FILES['attachment']['name'] != '') {
            $rand = rand(10001, 99999);
            move_uploaded_file($_FILES["attachment"]["tmp_name"], "uploaded_docs/" . $rand . "_" . $_FILES["attachment"]["name"]);
            $filename = $rand . "_" . $_FILES["attachment"]["name"];
        } else {
            $filename = "";
        }
    } else {
        $filename = "";
    }

    if ($format == 'E&S' || $format == 'S') {
        $smsContent = isset($_POST['smsContent']) ? $_POST['smsContent'] : '';
        $smsPercentages = isset($_POST['sms_percentage']) ? $_POST['sms_percentage'] : [];
    } else {
        $smsContent = [];
        $smsPercentages = [];
    }

    $subjects = $_POST['subject'];
    $emailBodies = $_POST['emailBody'];
    $subjectPercentages = isset($_POST['subject_percentage']) ? $_POST['subject_percentage'] : [];
    $bodyPercentages = isset($_POST['body_percentage']) ? $_POST['body_percentage'] : [];

    $totalSubjectPercentage = array_sum($subjectPercentages);
    $totalBodyPercentage = array_sum($bodyPercentages);

    if ($totalSubjectPercentage != 100 || $totalBodyPercentage != 100) {
        echo "<script>alert('Total percentage for subjects and bodies must each sum up to 100%. Please adjust the values.'); window.history.back();</script>";
        exit;
    }

    $subjectA = isset($subjects[0]) ? addslashes($subjects[0]) : '';
    $subjectAPercentage = isset($subjectPercentages[0]) ? $subjectPercentages[0] : 0;

    $subjectB = isset($subjects[1]) ? addslashes($subjects[1]) : null;
    $subjectBPercentage = isset($subjectPercentages[1]) ? $subjectPercentages[1] : 0;

    $emailContentA = isset($emailBodies[0]) ? addslashes($emailBodies[0]) : '';
    $emailContentAPercentage = isset($bodyPercentages[0]) ? $bodyPercentages[0] : 0;

    $emailContentB = isset($emailBodies[1]) ? addslashes($emailBodies[1]) : '';
    $emailContentBPercentage = isset($bodyPercentages[1]) ? $bodyPercentages[1] : 0;

    $smsContentA = isset($smsContent[0]) ? addslashes($smsContent[0]) : '';
    $smsContentAPercentage = isset($smsPercentages[0]) ? $smsPercentages[0] : 0;

    $smsContentB = isset($smsContent[1]) ? addslashes($smsContent[1]) : '';
    $smsContentBPercentage = isset($smsPercentages[1]) ? $smsPercentages[1] : 0;

    $inserted = $scdb->insert('marketing_emails', [
        'name' => $name,
        'format' => $format ?? '',
        'subjectA' => $subjectA ?? '',
        'subjectAPercentage' => $subjectAPercentage ?? 0,
        'subjectB' => isset($subjectB) ? $subjectB : '',
        'subjectBPercentage' => $subjectBPercentage ?? 0,
        'emailContentA' => $emailContentA ?? '',
        'emailContentAPercentage' => $emailContentAPercentage ?? 0,
        'emailContentB' => isset($emailContentB) ? $emailContentB : '',
        'emailContentBPercentage' => $emailContentBPercentage ?? 0,
        'smsRequired' => ($format == "S" || $format == "E&S") ? 'Y' : 'N',
        'smsContentA' => $smsContentA ?? '',
        'smsContentAPercentage' => $smsContentAPercentage ?? 0,
        'smsContentB' => isset($smsContentB) ? $smsContentB : '',
        'smsContentBPercentage' => $smsContentBPercentage ?? 0,
        'attachment' => $filename ?? ''
    ]);

    header('Location: marketing-message-centre.php');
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
            <p class="loader__label">Create Email</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
                    <!--- BREADCRUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600">Create Email</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="message-centre.php">View Emails</a></li>
                                <li class="breadcrumb-item active">Create Email</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <form class="form-horizontal p-t-20" method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-12">
                                            <h4 class="card-title mt-4"><b>Email Name</b></h4>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="name" class="col-sm-3 control-label">Name</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-star"></i></span></div>
                                                <input type="text" class="form-control" name="name" id="name" placeholder="Enter email name" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <h4 class="card-title mt-4"><b>Message Format</b></h4>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="format" class="col-sm-3 control-label">Choose Message Format</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="icon-star"></i></span></div>
                                                <select name="format" id="format" class="form-control">
                                                    <option value="" selected>--- please select ---</option>
                                                    <option value="E">Email Only</option>
                                                    <option value="S">SMS Only</option>
                                                    <option value="E&S">Email & SMS</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <h4 class="card-title mt-4"><b>Subject</b></h4>
                                        </div>
                                    </div>
                                    <div id="subject-container">
                                        <div class="subject-group" data-index="0">
                                            <div class="form-group row">
                                                <label for="subject_0" class="col-sm-3 control-label">Subject A</label>
                                                <div class="col-sm-7">
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span
                                                                class="input-group-text"><i
                                                                    class="icon-star"></i></span></div>
                                                        <input type="text" class="form-control" name="subject[]"
                                                            id="subject_0" placeholder="Subject">
                                                    </div>
                                                </div>
                                                <div class="col-sm-2">
                                                    <input type="number" name="subject_percentage[]" min="1" max="100"
                                                        value="100" class="form-control percentage-input-subject"
                                                        readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="subject-group" data-index="1" style="display: none;">
                                            <div class="form-group row">
                                                <label for="subject_1" class="col-sm-3 control-label">Subject B</label>
                                                <div class="col-sm-7">
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span
                                                                class="input-group-text"><i
                                                                    class="icon-star"></i></span></div>
                                                        <input type="text" class="form-control" name="subject[]"
                                                            id="subject_1" placeholder="Subject" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-sm-2">
                                                    <input type="number" name="subject_percentage[]" min="1" max="99"
                                                        value="50" class="form-control percentage-input-subject"
                                                        disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" id="add-subject" class="btn btn-secondary">Add another
                                        subject</button>

                                    <div class="row">
                                        <div class="col-12">
                                            <h4 class="card-title mt-4"><b>Email Body</b></h4>
                                        </div>
                                    </div>
                                    <div id="body-container">
                                        <div class="body-group" data-index="0">
                                            <div class="form-group row">
                                                <label for="body_0" class="col-sm-3 control-label">Body A</label>
                                                <div class="col-sm-7">
                                                    <textarea name="emailBody[]" class="form-control mt-3 mymce"
                                                        rows="5"></textarea>
                                                </div>
                                                <div class="col-sm-2">
                                                    <input type="number" name="body_percentage[]" min="1" max="100"
                                                        value="100" class="form-control percentage-input-body" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="body-group" data-index="1" style="display: none;">
                                            <div class="form-group row">
                                                <label for="body_1" class="col-sm-3 control-label">Body B</label>
                                                <div class="col-sm-7">
                                                    <textarea name="emailBody[]" class="form-control mt-3 mymce"
                                                        rows="5" disabled></textarea>
                                                </div>
                                                <div class="col-sm-2">
                                                    <input type="number" name="body_percentage[]" min="1" max="99"
                                                        value="50" class="form-control percentage-input-body" disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" id="add-body" class="btn btn-secondary">Add another
                                        body</button>

                                    <div id="email-options">
                                        <div class="form-group row">
                                            <label for="attachment" class="col-sm-3 control-label">Email
                                                Attachment</label>
                                            <div class="col-sm-9">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                                class="icon-star"></i></span></div>
                                                    <input type="file" class="form-control" name="attachment"
                                                        accept=".pdf">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="sms">
                                        <h4 class="card-title mt-4"><b>SMS Content</b></h4>
                                        <div id="sms-container">
                                            <div class="sms-group" data-index="0">
                                                <div class="form-group row">
                                                    <label for="sms_0" class="col-sm-3 control-label">SMS A</label>
                                                    <div class="col-sm-7">
                                                        <textarea name="smsContent[]" class="form-control mt-3"
                                                            rows="4"></textarea>
                                                    </div>
                                                    <div class="col-sm-2">
                                                        <input type="number" name="sms_percentage[]" min="1" max="100"
                                                            value="100" class="form-control percentage-input-sms"
                                                            readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="sms-group" data-index="1" style="display: none;">
                                                <div class="form-group row">
                                                    <label for="sms_1" class="col-sm-3 control-label">SMS B</label>
                                                    <div class="col-sm-7">
                                                        <textarea name="smsContent[]" class="form-control mt-3" rows="4"
                                                            disabled></textarea>
                                                    </div>
                                                    <div class="col-sm-2">
                                                        <input type="number" name="sms_percentage[]" min="1" max="99"
                                                            value="50" class="form-control percentage-input-sms">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" id="add-sms" class="btn btn-secondary">Add another
                                            SMS</button>
                                    </div>

                                    <div class="form-group row m-b-0 mt-4">
                                        <div class="col-sm-9">
                                            <button type="submit" name="add_email" value="add_email"
                                                class="btn btn-success btn-lg waves-effect waves-light">Create
                                                Email</button>
                                            <a href="message-centre.php"><button type="button"
                                                    class="btn btn-info btn-lg">Cancel</button></a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h3>Placeholders</h3>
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
                </div>
            </div>
        </div>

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
    $(document).ready(function () {
        var subjectIndex = 1;
        var bodyIndex = 1;
        var smsIndex = 1;

        tinymce.init({
            selector: 'textarea.mymce',
            theme: "modern",
            height: 200,
            plugins: [
                "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                "save table contextmenu directionality emoticons template paste textcolor"
            ],
            toolbar: "insertfile undo redo | styleselect | bold italic forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent",
        });

        // Function to toggle visibility of sections based on format value
        function toggleFieldVisibility(selector, show) {
            if (show) {
                $(selector).show();
                $(selector).find('textarea, input').prop('disabled', false);
            } else {
                $(selector).hide();
                $(selector).find('textarea, input').prop('disabled', true);
            }
        }

        // Function to enable/disable percentage fields based on B value
        function enablePercentagesIfNeeded() {
            if ($('#subject_1').val()) {
                $('.percentage-input-subject').prop('readonly', false);
            }
            if ($('textarea[name="emailBody[]"]').eq(1).val()) {
                $('.percentage-input-body').prop('readonly', false);
            }
            if ($('textarea[name="smsContent[]"]').eq(1).val()) {
                $('.percentage-input-sms').prop('readonly', false);
            }
            updateSubjectPercentages();
            updateBodyPercentages();
            updateSmsPercentages();
        }

        // Function to toggle buttons between Add and Remove
        function toggleAddRemoveButtons() {
            // For subjects
            if ($('#subject_1').is(':visible')) {
                $('#add-subject').text('Remove Subject').removeClass('btn-secondary').addClass('btn-danger');
            } else {
                $('#add-subject').text('Add another subject').removeClass('btn-danger').addClass('btn-secondary');
            }

            // For body
            if ($('textarea[name="emailBody[]"]').eq(1).is(':visible')) {
                $('#add-body').text('Remove Body').removeClass('btn-secondary').addClass('btn-danger');
            } else {
                $('#add-body').text('Add another body').removeClass('btn-danger').addClass('btn-secondary');
            }

            // For SMS
            if ($('textarea[name="smsContent[]"]').eq(1).is(':visible')) {
                $('#add-sms').text('Remove SMS').removeClass('btn-secondary').addClass('btn-danger');
            } else {
                $('#add-sms').text('Add another SMS').removeClass('btn-danger').addClass('btn-secondary');
            }
        }

        // Function to check the initial format selection on page load
        function checkInitialFormat() {
            var selectedFormat = $('#format').val();
            if (selectedFormat == "E") {
                toggleFieldVisibility('#email-options', true);
                toggleFieldVisibility('#sms', false);
            } else if (selectedFormat == "S") {
                toggleFieldVisibility('#email-options', false);
                toggleFieldVisibility('#sms', true);
                tinymce.remove('textarea.mymce');
            } else if (selectedFormat == "E&S") {
                toggleFieldVisibility('#email-options', true);
                toggleFieldVisibility('#sms', true);
            } else {
                toggleFieldVisibility('#email-options', false);
                toggleFieldVisibility('#sms', false);
                tinymce.remove('textarea.mymce');
            }

            enablePercentagesIfNeeded();
            toggleAddRemoveButtons();
        }

        // Call the checkInitialFormat function to ensure correct fields are shown on page load
        checkInitialFormat();

        // Handle changes in the format dropdown
        $('#format').change(function () {
            checkInitialFormat();
        });

        // Handle the add/remove subject button
        $('#add-subject').click(function () {
            var subjectGroup = $('#subject-container').find('[data-index="1"]');
            if (subjectGroup.is(':visible')) {
                toggleFieldVisibility(subjectGroup, false);
                $('#subject_1').val(''); // Clear B subject field
                subjectIndex = 1;
            } else {
                toggleFieldVisibility(subjectGroup, true);
                subjectIndex = 2;
            }
            toggleAddRemoveButtons();
            updateSubjectPercentages();
        });

        // Handle the add/remove body button
        $('#add-body').click(function () {
            var bodyGroup = $('#body-container').find('[data-index="1"]');
            if (bodyGroup.is(':visible')) {
                toggleFieldVisibility(bodyGroup, false);
                $('textarea[name="emailBody[]"]').eq(1).val(''); // Clear B body field
                bodyIndex = 1;
            } else {
                toggleFieldVisibility(bodyGroup, true);
                bodyIndex = 2;
            }
            toggleAddRemoveButtons();
            updateBodyPercentages();
        });

        // Handle the add/remove SMS button
        $('#add-sms').click(function () {
            var smsGroup = $('#sms-container').find('[data-index="1"]');
            if (smsGroup.is(':visible')) {
                toggleFieldVisibility(smsGroup, false);
                $('textarea[name="smsContent[]"]').eq(1).val(''); // Clear B SMS field
                smsIndex = 1;
            } else {
                toggleFieldVisibility(smsGroup, true);
                smsIndex = 2;
            }
            toggleAddRemoveButtons();
            updateSmsPercentages();
        });

        // Update percentage fields
        function updateSubjectPercentages() {
            var inputs = $('.percentage-input-subject');
            if (inputs.length > 1 && $('#subject_1').val()) {
                inputs.prop('readonly', false).val(50);
            } else {
                inputs.prop('readonly', true).val(100);
            }
        }

        function updateBodyPercentages() {
            var inputs = $('.percentage-input-body');
            if (inputs.length > 1 && $('textarea[name="emailBody[]"]').eq(1).val()) {
                inputs.prop('readonly', false).val(50);
            } else {
                inputs.prop('readonly', true).val(100);
            }
        }

        function updateSmsPercentages() {
            var inputs = $('.percentage-input-sms');
            if (inputs.length > 1 && $('textarea[name="smsContent[]"]').eq(1).val()) {
                inputs.prop('readonly', false).val(50);
            } else {
                inputs.prop('readonly', true).val(100);
            }
        }

        $(document).on('input', '.percentage-input-subject', function () {
            handlePercentageChange('.percentage-input-subject');
        });

        $(document).on('input', '.percentage-input-body', function () {
            handlePercentageChange('.percentage-input-body');
        });

        $(document).on('input', '.percentage-input-sms', function () {
            handlePercentageChange('.percentage-input-sms');
        });

        function handlePercentageChange(selector) {
            var currentInput = $(selector).filter(':focus');
            var otherInput = $(selector).not(currentInput);
            var currentValue = parseInt(currentInput.val()) || 0;

            if (currentValue < 0) {
                currentValue = 0;
                currentInput.val(0);
            } else if (currentValue > 100) {
                currentValue = 100;
                currentInput.val(100);
            }

            var otherValue = 100 - currentValue;
            otherInput.val(otherValue);

            var visibleInputs = $(selector).closest('.form-group:visible').length;
            if (visibleInputs == 1) {
                currentInput.val(100).prop('readonly', true);
            } else {
                $(selector).prop('readonly', false);
            }
        }

        $('form').on('submit', function () {
            tinymce.triggerSave();
        });
    });
</script>


</body>

</html>