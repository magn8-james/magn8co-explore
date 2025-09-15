<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$fid = isset($_GET['fid']) ? $_GET['fid'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_email'] == 'add_email') {
    $format = isset($_POST['format']) ? $_POST['format'] : '';
    $title = isset($_POST['title']) ? addslashes($_POST['title']) : '';
    $subject = isset($_POST['subject']) ? addslashes($_POST['subject']) : '';
    $emType = isset($_POST['emType']) ? $_POST['emType'] : '';
    $statusID = 0;
    if ($emType == "2") 
    {
        $statusID = isset($_POST['status']) ? $_POST['status'] : 0;
        $statusID = explode("_", $statusID)[1];
    }
    if ($format == "E" || $format == "E&S")
    {
        $emailContent = addslashes($_POST['emailContent']);
        $referrer = $_POST['referrer'];
    }
    else
    {
        $filename = "";
        $emailContent = "";
        $referrer = 0;
    }

    if ($format == 'E&S' || $format == 'S') {
        $smsContent = isset($_POST['smsContent']) ? $_POST['smsContent'] : '';
    }
    else
    {
        $smsContent = '';
    }

    $inserted = $scdb->insert('emails', 
    [
        'format' => $format, 
        'emType' => $emType, 
        'statusID' => $statusID, 
        'title' => $title, 
        'subject' => $subject,
        'emailContent' => addslashes($emailContent), 
        'referrer' => $referrer, 
        'smsContent' => $smsContent,
        'folderID' => $fid
    ]);
    header('Location: message-centre.php?fid=' . $fid);
}
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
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
                    <!--- BREADCUMBS --->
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
                                            <h4 class="card-title mt-4"><b>Email Type</b></h4>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="userlevel" class="col-sm-3 control-label">Choose Email type*</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="icon-star"></i></span></div>
                                                <select name="emType" id="emtype" class="form-control" required>
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php
                                                    $fil = $scdb->get_results("SELECT * FROM email_types ORDER BY ID ASC");
                                                    foreach ($fil as $fl) { ?>
                                                    <option value="<?php echo $fl->ID; ?>">
                                                        <?php echo $fl->emType; ?>
                                                    </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <script>
                                        $("#emtype").change(function () {
                                            if ($(this).val() == 2) {
                                                $("#em_status").removeClass('hidden');
                                            } else {
                                                $("#em_status").addClass('hidden');
                                            }
                                        });
                                    </script>

                                    <div id="em_status" class="hidden">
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
                                                                foreach ($statuses as $status) 
                                                                {
                                                            ?>
                                                                    <option value="learner_<?php echo $status->ID; ?>" <?php echo $email['statusID'] == $status->ID && $email['statusType'] == 0 ? "selected" : null; ?>> <?php echo $status->status; ?></option>
                                                            <?php
                                                                }
                                                            ?>
                                                        </optgroup>
                                                        <optgroup label="Course Statuses">
                                                            <?php
                                                                $statuses = $scdb->get_results("SELECT * FROM learner_course_statuses WHERE active = 1 ORDER BY ordering ASC;");
                                                                foreach ($statuses as $status) 
                                                                {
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
                                                    <option value="E">Email Only</option>
                                                    <option value="S">SMS Only</option>
                                                    <option value="E&S">Email & SMS</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <script>
                                        $("#format").change(function () {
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
                                        <label for="userlevel" class="col-sm-3 control-label">Choose Template Title*</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="icon-star"></i></span></div>
                                                <input type="text" class="form-control" name="title"
                                                    placeholder="Title">
                                            </div>
                                        </div>
                                    </div>

                                    <hr>

                                    <div class="hidden" id="email">

                                        <div class="form-group row">
                                            <label for="userlevel" class="col-sm-3 control-label">Email Subject</label>
                                            <div class="col-sm-9">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                                class="icon-star"></i></span></div>
                                                    <input type="text" class="form-control" name="subject"
                                                        placeholder="Subject">
                                                </div>
                                            </div>
                                        </div>

                                        <h6>To add attachments to the email, you must first create the email.</h6>

                                        <h4 class="card-title mt-4"><b>Email Content</b></h4>
                                        <textarea name="emailContent" class="form-control mt-3" id="mymce"></textarea>
                                        <hr>

                                        <div class="row">
                                            <div class="col-12">
                                                <h4 class="card-title mt-4"><b>Include Referrer?</b></h4>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="userlevel" class="col-sm-3 control-label">Include Referrer in
                                                Email?*</label>
                                            <div class="col-sm-9">
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i
                                                                class="icon-star"></i></span></div>
                                                    <select name="referrer" class="form-control" required>
                                                        <option value="0" selected>--- please select ---</option>
                                                        <option value="Y">Yes</option>
                                                        <option value="N">No</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="hidden" id="sms">
                                        <h4 class="card-title mt-4"><b>SMS Content</b></h4>
                                        <textarea name="smsContent" class="form-control mt-3" rows="4"></textarea>
                                    </div>


                                    <div class="form-group row m-b-0 mt-4">
                                        <div class="col-sm-9">
                                            <button type="submit" name="add_email" value="add_email"
                                                class="btn btn-success btn-lg waves-effect waves-light">Create
                                                Email</button> <a href="message-centre.php"><button type="button"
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
            <?php include ("inc/footer-text.php"); ?>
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
    <script>
        $(document).ready(function () {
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
        $(function () {
            // For select 2
            $(".select2").select2();
            $(".ajax").select2({
                ajax: {
                    url: "https://api.github.com/search/repositories",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term, // search term
                            page: params.page
                        };
                    },
                    processResults: function (data, params) {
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
                escapeMarkup: function (markup) {
                    return markup;
                }, // let our custom formatter work
                minimumInputLength: 1,
                //templateResult: formatRepo, // omitted for brevity, see the source of this page
                //templateSelection: formatRepoSelection // omitted for brevity, see the source of this page
            });
        });

    </script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
</body>

</html>