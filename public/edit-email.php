<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$id = isset($_GET['eid']) ? $_GET['eid'] : 0;
$email = $scdb->get_results("SELECT * FROM emails WHERE ID = '" . $id . "'", ARRAY_A)[0];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_email'] == 'add_email') {
    $format = isset($_POST['format']) ? $_POST['format'] : '';
    $subject = isset($_POST['subject']) ? addslashes($_POST['subject']) : '';
    $emType = isset($_POST['emType']) ? $_POST['emType'] : '';

    if ($emType == 2) {
        $status = isset($_POST['status']) ? $_POST['status'] : 0;
        $statusType = explode("_", $statusID)[0] == "learner" ? 0 : 1;
        $statusID = explode("_", $statusID)[1];
    } else {
        $jID = 0;
        $statusID = 0;
    }

    if ($format == "E" || $format == "E&S") {
        $emailContent = addslashes($_POST['emailContent']);
        $referrer = $_POST['referrer'];
    } else {
        $filename = "";
        $emailContent = "";
        $referrer = 0;
    }

    if ($format == 'E&S' || $format == 'S') {
        $smsContent = isset($_POST['smsContent']) ? addslashes($_POST['smsContent']) : '';
    } else {
        $smsContent = '';
    }

    $updated = $scdb->query("
        UPDATE
            emails
        SET
            title = '" . $subject . "',
            format = '" . $format . "',
            emType = '" . $emType . "',
            statusID = '" . $statusID . "',
            statusType = '" . $statusType . "',
            subject = '" . $subject . "',
            emailContent = '" . $emailContent . "',
            referrer = '" . $referrer . "',
            smsContent = '" . $smsContent . "'
        WHERE
            ID = '" . $id . "'
    ;");

    header('Location: message-centre.php');
}
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">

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
                    <!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600">Edit Email</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="message-centre.php">View Emails</a></li>
                                <li class="breadcrumb-item active">Edit Email</li>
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
                                            <h4 class="card-title mt-4"><b>Email Type</b></h4>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="userlevel" class="col-sm-3 control-label">Choose Email type*</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-star"></i></span></div>
                                                <select name="emType" id="emtype" class="form-control" required>
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php
                                                    $fil = $scdb->get_results("SELECT * FROM email_types ORDER BY ID ASC");
                                                    foreach ($fil as $fl) {
                                                    ?>
                                                        <option value="<?php echo $fl->ID; ?>" <?php if ($email['emType'] == $fl->ID) { ?>selected
                                                            <?php } ?>>
                                                            <?php echo $fl->emType; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <script>
                                        $("#emtype").change(function() {
                                            if ($(this).val() == 2) {
                                                $("#em_status").removeClass('hidden');
                                            } else {
                                                $("#em_status").addClass('hidden');
                                            }
                                        });
                                    </script>

                                    <div id="em_status" <?php if ($email['emType'] == 1) { ?>class="hidden" <?php } ?>>
                                        <div class="row">
                                            <div class="col-12">
                                                <h4 class="card-title mt-4"><b>Choose Status</b></h4>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="userlevel" class="col-sm-3 control-label">Choose Status*</label>
                                            <div class="col-sm-9">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-star"></i></span></div>
                                                    <select name="status" id="userlevel" class="form-control">
                                                        <option value="0" selected>--- please select ---</option>
                                                        <optgroup label="Learner Statuses">
                                                            <?php
                                                            $statuses = $scdb->get_results("SELECT * FROM status WHERE active = 1 ORDER BY ordering ASC;");
                                                            foreach ($statuses as $status) {
                                                            ?>
                                                                <option value="learner_<?php echo $status->ID; ?>" <?php echo $email['statusID'] == $status->ID && $email['statusType'] == 0 ? "selected" : null; ?>> <?php echo $status->status; ?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </optgroup>
                                                        <optgroup label="Course Statuses">
                                                            <?php
                                                            $statuses = $scdb->get_results("SELECT * FROM learner_course_statuses WHERE active = 1 ORDER BY ordering ASC;");
                                                            foreach ($statuses as $status) {
                                                            ?>
                                                                <option value="course_<?php echo $status->ID; ?>" <?php echo $email['statusID'] == $status->ID && $email['statusType'] == 1 ? "selected" : null; ?>> <?php echo $status->status; ?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </optgroup>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <h4 class="card-title mt-4"><b>Message Format</b></h4>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="userlevel" class="col-sm-3 control-label">Choose Message Format*</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="icon-star"></i></span></div>
                                                <select name="format" id="format" class="form-control" required>
                                                    <option value="" selected>--- please select ---</option>
                                                    <option value="E" <?php echo $email['format'] == "E" ? 'selected' : null; ?>>Email Only</option>
                                                    <option value="S" <?php echo $email['format'] == "S" ? 'selected' : null; ?>>SMS Only</option>
                                                    <option value="E&S" <?php echo $email['format'] == "E&S" ? 'selected' : null; ?>>Email & SMS</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <script>
                                        $("#format").change(function() {
                                            if ($(this).val() == "E") {
                                                $("#email").removeClass('hidden');
                                                $("#sms").addClass('hidden');
                                            }
                                            if ($(this).val() == "S") {
                                                $("#email").addClass('hidden');
                                                $("#sms").removeClass('hidden');
                                            }
                                            if ($(this).val() == "E&S") {
                                                $("#email").removeClass('hidden');
                                                $("#sms").removeClass('hidden');
                                            }
                                            if ($(this).val() == "") {
                                                $("#email").addClass('hidden');
                                                $("#sms").addClass('hidden');
                                            }
                                        });
                                    </script>

                                    <div class="row">
                                        <div class="col-12">
                                            <h4 class="card-title mt-4"><b>Title</b></h4>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="userlevel" class="col-sm-3 control-label">Title (Will also be email subject if email is chosen)*</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="icon-star"></i></span></div>
                                                <input type="text" class="form-control" name="subject"
                                                    value="<?php echo $email['subject']; ?>" placeholder="Title">
                                            </div>
                                        </div>
                                    </div>

                                    <hr>
                                    <div class="hidden" id="email">
                                        <div class="row">
                                            <div class="col-12">
                                                <h4 class="card-title mt-4"><b>Email Attachments</b></h4>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-6">
                                                <label for="currentAttachments" class="control-label">Current Attachments:</label>
                                                <table id="attachmentsTable" class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Attachment</th>
                                                            <th>Tools</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $attachments = explode(",", $email['attachment']);

                                                        if ($attachments) {
                                                            foreach ($attachments as $attachment) {
                                                                if ($attachment != "") {
                                                        ?>
                                                                    <tr>
                                                                        <td><a href='#' class="viewFile" data-path="<?php echo $attachment; ?>" title="View Attachment"><?php echo substr(end(explode('/', $attachment)), 17); ?></a></td>
                                                                        <td><a href='#' class="deleteFile" data-path="<?php echo $attachment; ?>" title="Delete Attachment"><i class="fas fa-trash-alt fa-lg" style="color: red;"></i></a></td>
                                                                    </tr>
                                                            <?php
                                                                }
                                                            }
                                                        } else {
                                                            ?>
                                                            <tr>
                                                                <td colspan="2">No attachments found.</td>
                                                            </tr>
                                                        <?php
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="addAttachment" class="control-label">Add Attachment:</label>
                                                <br>
                                                <input type="file" name="attachment" class="dropify">
                                                <button type="button" class="btn btn-success mt-2" id="uploadAttachment">Upload Attachment</button>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <h4 class="card-title mt-4"><b>Email Content</b></h4>
                                            <textarea name="emailContent" class="form-control mt-3" id="mymce"><?php echo $email['emailContent']; ?></textarea>
                                            <hr>
                                        </div>

                                        <div class="row">
                                            <div class="col-12">
                                                <h4 class="card-title mt-4"><b>Include Referrer?</b></h4>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="userlevel" class="col-sm-3 control-label">Include Referrer in Email?*</label>
                                            <div class="col-sm-9">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-star"></i></span></div>
                                                    <select name="referrer" class="form-control" required>
                                                        <option value="0" selected>--- please select ---</option>
                                                        <option value="Y" <?php echo $email['referrer'] == "Y" ? 'selected' : null; ?>>Yes</option>
                                                        <option value="N" <?php echo $email['referrer'] == "N" ? 'selected' : null; ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="<?php echo $email['format'] == "E" ? 'hidden' : null; ?>" id="sms">
                                        <h4 class="card-title mt-4"><b>SMS Content</b></h4>
                                        <textarea name="smsContent" class="form-control mt-3" rows="4"><?php echo $email['smsContent']; ?></textarea>
                                    </div>


                                    <div class="form-group row m-b-0 mt-4">
                                        <div class="col-sm-9">
                                            <button type="submit" name="add_email" value="add_email" class="btn btn-success btn-lg waves-effect waves-light">Edit Email</button>
                                            <a href="message-centre.php"><button type="button" class="btn btn-info btn-lg">Cancel</button></a>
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
                                <p>You can use the following placeholders in the email subject, email body, and SMS body:</p>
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
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%agent_name%</strong></div>
                                    <div class="col-sm-8 text-right">Sender full name.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%agent_email%</strong></div>
                                    <div class="col-sm-8 text-right">Sender email address.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%agent_tel%</strong></div>
                                    <div class="col-sm-8 text-right">Sender WildX phone number.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%agent_clicksend%</strong></div>
                                    <div class="col-sm-8 text-right">Sender ClickSend phone number.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%owner_name%</strong></div>
                                    <div class="col-sm-8 text-right">Learner Owner's full name.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%owner_email%</strong></div>
                                    <div class="col-sm-8 text-right">Learner Owner's email address.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%owner_tel%</strong></div>
                                    <div class="col-sm-8 text-right">Learner Owner's WildX phone number.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%owner_clicksend%</strong></div>
                                    <div class="col-sm-8 text-right">Learner Owner's ClickSend phone number.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%onboarding_link%</strong></div>
                                    <div class="col-sm-8 text-right">Link to the extended online onboarding form.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%course_name%</strong></div>
                                    <div class="col-sm-8 text-right">Name of the course they are booked on.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%course_location%</strong></div>
                                    <div class="col-sm-8 text-right">Location field of the cohort.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%course_datetime%</strong></div>
                                    <div class="col-sm-8 text-right">The next scheduled session for their cohort.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%applied_date%</strong></div>
                                    <div class="col-sm-8 text-right">Course applied for start date (Qualification Plan).</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%refer_code%</strong></div>
                                    <div class="col-sm-8 text-right">Learner's refer a friend code.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%IDLink%</strong></div>
                                    <div class="col-sm-8 text-right">A secure link to the upload portal.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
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
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script>
        $(function() {
            $('.dropify').dropify();
        });
    </script>
    <script>
        $(document).ready(function() {
            if ($("#mymce").length > 0) {
                tinymce.init({
                    selector: "textarea#mymce",
                    theme: "modern",
                    height: 200,
                    plugins: [
                        "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                        "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                        "save table contextmenu directionality emoticons template paste textcolor"
                    ],
                    toolbar: "insertfile undo redo | styleselect | bold italic forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent ",

                });
            }
        });
    </script>
    <script src="assets/node_modules/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
    <script>
        $(function() {
            // For select 2
            $(".select2").select2();
            $(".ajax").select2({
                ajax: {
                    url: "https://api.github.com/search/repositories",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term, // search term
                            page: params.page
                        };
                    },
                    processResults: function(data, params) {
                        // parse the results into the format expected by Select2
                        // since we are using custom formatting functions we do not need to
                        // alter the remote JSON data, except to indicate that infinite
                        // scrolling can be used
                        params.page = params.page || 1;
                        return {
                            results: data.items,
                            pagination: {
                                more: (params.page * 30) < data.total_count
                            }
                        };
                    },
                    cache: true
                },
                escapeMarkup: function(markup) {
                    return markup;
                }, // let our custom formatter work
                minimumInputLength: 1,
                //templateResult: formatRepo, // omitted for brevity, see the source of this page
                //templateSelection: formatRepoSelection // omitted for brevity, see the source of this page
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('#uploadAttachment').on('click', function(e) {
                e.preventDefault();
                var formData = new FormData();

                formData.append('attachment', $('input[name="attachment"]')[0].files[0]);
                formData.append('folder', '/email_attachments/');

                $.ajax({
                    url: 'ajax/upload-handler.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        console.log(response);
                        if (response.success) {
                            $.ajax({
                                url: 'ajax/emails/update-attachments.php',
                                type: 'POST',
                                data: {
                                    id: <?php echo $id; ?>,
                                    filename: response.filename
                                },
                                dataType: 'json',
                                success: function(response) {
                                    console.log(response);
                                    if (response.success) {
                                        console.log('Success');
                                        Swal.fire({
                                            position: "top-end",
                                            icon: "success",
                                            title: "Your attachment has been uploaded.",
                                            showConfirmButton: false,
                                            timer: 1500
                                        });

                                        // Append the new attachment to the list
                                        $('table').append('<tr><td><a href="#" class="viewFile" data-path="' + response.fileName + '">' + response.displayName + '</a></td><td><a href="#"class="deleteFile" data-path="' + response.fileName + '" title="Delete Attachment"><i class="fas fa-trash-alt fa-lg" style="color: red;"></i></a></td></tr>');

                                        // Clear the file input
                                        $('input[name="attachment"]').val('');

                                        // Remove focus from the upload button
                                        $('#uploadAttachment').blur();
                                    } else {
                                        Swal.fire({
                                            position: "top-end",
                                            icon: "error",
                                            text: "Your attachment could not be uploaded.",
                                            showConfirmButton: false,
                                            timer: 1500
                                        });
                                    }
                                }
                            });
                        } else {
                            Swal.fire({
                                position: "top-end",
                                icon: "error",
                                text: "Your attachment could not be uploaded.",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        }
                    }
                });
            });

            $(document).on('click', '.deleteFile', function(e) {
                e.preventDefault();
                var filename = $(this).data('path');

                $.ajax({
                    url: 'ajax/emails/delete-attachment.php',
                    type: 'POST',
                    data: {
                        id: <?php echo $id; ?>,
                        filename: filename
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                position: "top-end",
                                icon: "success",
                                title: "Your attachment has been deleted.",
                                showConfirmButton: false,
                                timer: 1500
                            });

                            // Remove the attachment from the list
                            $('a[data-path="' + filename + '"]').closest('tr').remove();
                        } else {
                            Swal.fire({
                                position: "top-end",
                                icon: "error",
                                text: "Your attachment could not be deleted.",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        }
                    }
                });
            })

            const format = $('#format').val();
            if (format === "E") {
                $("#email").removeClass('hidden');
                $("#sms").addClass('hidden');
            } else if (format === "S") {
                $("#email").addClass('hidden');
                $("#sms").removeClass('hidden');
            } else if (format === "E&S") {
                $("#email").removeClass('hidden');
                $("#sms").removeClass('hidden');
            } else {
                $("#email").addClass('hidden');
                $("#sms").addClass('hidden');
            }
        });
    </script>

    <script>
        $(document).on("click", ".viewFile", function() {
            let filepath = $(this).data("path");

            $.ajax({
                type: 'POST',
                url: 'create-file-pointer.php',
                data: {
                    filepath: filepath
                },
                success: function(code) {
                    $(location).attr('href', "file-viewer.php?id=" + code);
                }
            });
        });
    </script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
</body>

</html>