<?php
include 'load-learner.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$lid = isset($_GET['lid']) ? addslashes($_GET['lid']) : '';

if ($_SERVER['REQUEST_METHOD'] == "POST" && $_POST['edit_details'] == 'edit_details') {
    $firstName = isset($_POST['firstName']) ? addslashes($_POST['firstName']) : '';
    $lastName = isset($_POST['lastName']) ? addslashes($_POST['lastName']) : '';
    $email = isset($_POST['email']) ? addslashes($_POST['email']) : '';
    $mobileTel = isset($_POST['mobileTel']) ? addslashes($_POST['mobileTel']) : '';
    $gender = isset($_POST['gender']) ? addslashes($_POST['gender']) : '';

    if ($_FILES['pfp']['size'] > 0) {
        $rand = rand(10001, 99999);

        move_uploaded_file($_FILES["pfp"]["tmp_name"], "../uploaded_docs/" . $rand . "_" . $lid . "_" . $_FILES["pfp"]["name"]);
        $filename_use = $rand . "_" . $lid . "_" . $_FILES["pfp"]["name"];
    }

    $updated = $scdb->query("UPDATE leads SET
        firstName = '" . $firstName . "',
        lastName = '" . $lastName . "',
        emailAddress = '" . $email . "',
        tel = '" . $mobileTel . "'
        WHERE ID = '" . $lid . "';
    ");

    $updated = $scdb->query("UPDATE learner_accounts SET
        pfp = '" . $filename_use . "'
        WHERE learnerID = '" . $lid . "';");

    $updated = $scdb->query("UPDATE onboarding_contact_details SET
        firstName = '" . $firstName . "',
        lastName = '" . $lastName . "',
        mobileTel = '" . $mobileTel . "',
        email = '" . $email . "',
        gender = '" . $gender . "'
        WHERE leadID = '" . $lid . "';
    ");

    header("Location: edit-details.php?lid=" . $lid);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_document'] == 'add_document') {
    if ($_FILES['fileToUpload']['size'] > 0) {
        $rand = rand(10001, 99999);

        $doc_title = isset($_POST['doc_name']) ? $_POST['doc_name'] : '';
        move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], "uploaded_docs/" . $rand . "_" . $lid . "_" . $_FILES["fileToUpload"]["name"]);
        $filename_use = $rand . "_" . $lid . "_" . $_FILES["fileToUpload"]["name"];

        $inserted = $scdb->insert('learner_docs', ['leadID' => $lid, 'docName' => $filename_use, 'displayName' => $doc_title, 'fileType' => $_POST['file_type'], 'agentID' => 0]);
        $inserted = $scdb->insert('learner_history', ['leadID' => $lid, 'action' => "The document - '" . $doc_title . "' was uploaded", 'userID' => 0]);
    }

    header("Location: edit-details.php?lid=" . $lid);
}

$userDetails = $scdb->get_row("SELECT * FROM leads LEFT JOIN onboarding_contact_details ocd ON leads.ID = ocd.leadID WHERE leads.ID = '" . $lid . "';");

get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="dist/css/pages/float-chart.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link rel="stylesheet" href="dist/css/pages/index.css" />
<script type="text/javascript" src="dist/js/pages/highlight.pack.js"></script>
<script>
    hljs.initHighlightingOnLoad();
</script>
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<link href="assets/node_modules/typeahead.js-master/dist/typehead-min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/chartist-js/dist/chartist.min.css" rel="stylesheet">
<link href="assets/node_modules/chartist-js/dist/chartist-init.css" rel="stylesheet">
<link href="assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css" rel="stylesheet">
<link href="assets/node_modules/css-chart/css-chart.css" rel="stylesheet">
<link rel="stylesheet" href="/dist/css/dropify.min.css">
<link href="dist/css/custom.css" rel="stylesheet" type="text/css" />

<!-- END OF PAGE HEAD FILES -->
<?php
get_header_end();
?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div id="main-wrapper">
        <?php
        get_topbar();
        get_mobile_topbar();
        // get_leftbar(); 
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php 
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "My Profile");
                    close_breadcrumbs();
                ?>

                <div class="row mt-3">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body" style="font-size: 1.1rem;">
                                <h4 class="card-title section_title d-flex justify-content-between">
                                    <div>Personal Details</div>
                                </h4>
                                <form method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-3">
                                            <?php
                                            $pfp = $scdb->get_var("SELECT pfp FROM learner_accounts WHERE learnerID = '" . $lid . "';");
                                            if ($pfp) {
                                            ?>
                                                <img class="pfp" style="width: 125px;" src="../uploaded_docs/<?php echo $pfp; ?>" alt="Profile Picture">
                                            <?php
                                            } else {
                                            ?>
                                                <img class="pfp" style="width: 125px;" src="assets/images/img1.jpg" alt="Profile Picture">
                                            <?php
                                            }
                                            ?>
                                        </div>
                                        <div class="col-6" style="text-align: right;">
                                            Upload a Profile Picture:
                                        </div>
                                        <div class="col-3">
                                            <input type="file" name="pfp" class="dropify">
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-6" style="font-weight: 600">
                                            Username:
                                        </div>
                                        <div class="col-6" style="text-align: right;">
                                            <?php echo $userDetails->firstName . " " . $userDetails->lastName; ?>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-6" style="font-weight: 600">
                                            First Name:
                                        </div>
                                        <div class="col-6" style="text-align: right;">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <input type="text" name="firstName" class="form-control" placeholder="First Name..." value="<?php echo $userDetails->firstName; ?>" style="text-align: right;" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-6" style="font-weight: 600">
                                            Last Name:
                                        </div>
                                        <div class="col-6" style="text-align: right;">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <input type="text" name="lastName" class="form-control" placeholder="First Name..." value="<?php echo $userDetails->lastName; ?>" style="text-align: right;" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-6" style="font-weight: 600">
                                            Email:
                                        </div>
                                        <div class="col-6" style="text-align: right;">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                                <input type="text" name="email" class="form-control" placeholder="First Name..." value="<?php echo $userDetails->email; ?>" style="text-align: right;" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-6" style="font-weight: 600">
                                            Mobile:
                                        </div>
                                        <div class="col-6" style="text-align: right;">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                                <input type="text" name="mobileTel" class="form-control" placeholder="First Name..." value="<?php echo $userDetails->mobileTel; ?>" style="text-align: right;" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-6" style="font-weight: 600">
                                            Gender:
                                        </div>
                                        <div class="col-6" style="text-align: right;">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <select class="form-control" name="gender">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_sex ORDER BY code ASC");
                                                    foreach ($statuses as $stat) {
                                                    ?>
                                                        <option value="<?php echo $stat->code; ?>" <?php echo $userDetails->gender == $stat->code ? 'selected' : ''; ?>><?php echo $stat->be_display; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-6" style="font-weight: 600">
                                            DOB:
                                        </div>
                                        <div class="col-6" style="text-align: right;">
                                            <?php echo $userDetails->dob; ?>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-6" style="font-weight: 600">
                                            ULN:
                                        </div>
                                        <div class="col-6" style="text-align: right;">
                                            <?php echo $userDetails->ulNumber; ?>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-6" style="font-weight: 600">
                                            NI Number:
                                        </div>
                                        <div class="col-6" style="text-align: right;">
                                            <?php echo $userDetails->niNumber; ?>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-md btn-success mt-4" name="edit_details" value="edit_details">Edit Details</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="card">
                            <div class="card-body" style="font-size: 1.1rem;">
                                <h4 class="card-title section_title d-flex justify-content-between">
                                    <div>Document Upload</div>
                                </h4>
                                <p class="mt-3">Upload a document:</p>
                                <form method="post" enctype="multipart/form-data">
                                    <input type="file" name="fileToUpload" class="dropify">
                                    <div class="form-group" style="margin-top: 20px">
                                        <label class="form-label">Document Name</label>
                                        <input type="text" name="doc_name" class="form-control" placeholder="Document Name..." required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">File Type</label>
                                        <select class="form-control" name="file_type">
                                            <option value="">--- please select ---</option>
                                            <?php
                                            $types = $scdb->get_results("SELECT * FROM file_types;");
                                            foreach ($types as $type) {
                                            ?>
                                                <option value="<?php echo $type->ID; ?>"><?php echo $type->type; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-md btn-success mt-4" name="add_document" value="add_document">Add Document</button>
                                </form>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body" style="font-size: 1.1rem;">
                                <h4 class="card-title section_title d-flex justify-content-between">
                                    <div>Expected Documents</div>
                                </h4>
                                <p class="mt-3">Expected documents to be uploaded:</p>
                                <?php
                                $expectedDocs = unserialize($scdb->get_var("SELECT expectedDocs FROM leads WHERE ID = '" . $lid . "';"));
                                foreach ($expectedDocs as $expDoc) {
                                    if (strlen($expDocs) < 1) {
                                        $expDocs = "'$expDoc'";
                                    } else {
                                        $expDocs .= ",'$expDoc'";
                                    }
                                }
                                $expDocCount = $scdb->get_var("SELECT COUNT(DISTINCT fileType) FROM learner_docs WHERE fileType IN ($expDocs) AND leadID = '" . $lid . "' AND active = 1;");
                                $expDocCompletion = $scdb->get_results("SELECT DISTINCT fileType FROM learner_docs WHERE fileType IN ($expDocs) AND leadID = '" . $lid . "' AND active = 1;");
                                $expDocTotalCount = count($expectedDocs);
                                $expDocWidth = floor(($expDocCount / $expDocTotalCount) * 100);
                                ?>
                                <label class="mb-0 mt-2"><strong>Uploaded Documents: </strong></label>
                                <div class="taskBar">
                                    <div class="taskPercent" style="width: <?php echo $expDocWidth; ?>%;"></div>
                                </div>
                                <div class="taskLabels d-flex justify-content-end">
                                    <div class="completeLabel ml-2 mt-1">Uploaded: <?php echo $expDocWidth; ?>%</div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-7">
                                        <strong>Document Type</strong>
                                    </div>
                                    <div class="col-5 d-flex flex-column justify-content-center align-items-center">
                                        <strong>Completed</strong>
                                    </div>
                                </div>
                                <?php
                                if (strpos($expDocs, '6') !== false) {
                                    $uploaded = $scdb->get_row("SELECT * FROM learner_docs WHERE fileType = '6' AND leadID = '" . $lid . "' AND active = 1;");
                                    $checked = isset($uploaded) && $uploaded != 0 ? 1 : 0;
                                ?>
                                    <hr>
                                    <div class="row mt-3">
                                        <div class="col-7">
                                            Proof of Address
                                        </div>
                                        <div class="col-5 d-flex flex-column justify-content-center align-items-center">
                                            <?php
                                            if ($checked) {
                                            ?>
                                                <i class="fas fa-check" style="color: green;"></i>
                                            <?php
                                            } else {
                                            ?>
                                                <i class="fas fa-hourglass-end" style="color: red;"></i>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                <?php
                                }
                                if (strpos($expDocs, '7') !== false) {
                                    $uploaded = $scdb->get_var("SELECT ID FROM learner_docs WHERE fileType = '7' AND leadID = '" . $lid . "' AND active = 1;");
                                    $checked = isset($uploaded) && $uploaded != 0 ? 1 : 0;
                                ?>
                                    <hr>
                                    <div class="row mt-3">
                                        <div class="col-7">
                                            Proof of PhotoID
                                        </div>
                                        <div class="col-5 d-flex flex-column justify-content-center align-items-center">
                                            <?php
                                            if ($checked) {
                                            ?>
                                                <i class="fas fa-check" style="color: green;"></i>
                                            <?php
                                            } else {
                                            ?>
                                                <i class="fas fa-hourglass-end" style="color: red;"></i>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                <?php
                                }
                                if (strpos($expDocs, '8') !== false) {
                                    $uploaded = $scdb->get_var("SELECT ID FROM learner_docs WHERE fileType = '8' AND leadID = '" . $lid . "' AND active = 1;");
                                    $checked = isset($uploaded) && $uploaded != 0 ? 1 : 0;
                                ?>
                                    <hr>
                                    <div class="row mt-3">
                                        <div class="col-7">
                                            Proof of Residency
                                        </div>
                                        <div class="col-5 d-flex flex-column justify-content-center align-items-center">
                                            <?php
                                            if ($checked) {
                                            ?>
                                                <i class="fas fa-check" style="color: green;"></i>
                                            <?php
                                            } else {
                                            ?>
                                                <i class="fas fa-hourglass-end" style="color: red;"></i>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                <?php
                                }
                                if (strpos($expDocs, '9') !== false) {
                                    $uploaded = $scdb->get_var("SELECT ID FROM learner_docs WHERE fileType = '9' AND leadID = '" . $lid . "' AND active = 1;");
                                    $checked = isset($uploaded) && $uploaded != 0 ? 1 : 0;
                                ?>
                                    <hr>
                                    <div class="row mt-3">
                                        <div class="col-7">
                                            Maths and English Prior Attainment
                                        </div>
                                        <div class="col-5 d-flex flex-column justify-content-center align-items-center">
                                            <?php
                                            if ($checked) {
                                            ?>
                                                <i class="fas fa-check" style="color: green;"></i>
                                            <?php
                                            } else {
                                            ?>
                                                <i class="fas fa-hourglass-end" style="color: red;"></i>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                <?php
                                }
                                ?>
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
    <script src="assets/node_modules/typeahead.js-master/dist/typeahead.bundle.min.js"></script>
    <script src="assets/node_modules/typeahead.js-master/typeahead.init.js"></script>
    <script src="dist/js/jquery.maskedinput.js"></script>
    <script type="text/javascript" src="dist/js/pages/gauge.js"></script>
    <script>
        function onReady(callback) {
            var intervalID = window.setInterval(checkReady, 500);

            function checkReady() {
                if (document.getElementsByTagName('body')[0] !== undefined) {
                    window.clearInterval(intervalID);
                    callback.call(this);
                }
            }
        }

        function show(id, value) {
            document.getElementById(id).style.display = value ? 'block' : 'none';
        }

        onReady(function() {
            show('page', true);
            show('loading', false);
        });
    </script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script>
        $(function() {
            $('#example').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <!-- ============================================================== -->
    <script src="assets/node_modules/Chart.js/chartjs.init.js"></script>
    <script src="assets/node_modules/Chart.js/Chart.min.js"></script>
    <script src="assets/node_modules/sparkline/jquery.sparkline.min.js"></script>
    <script src="assets/node_modules/gauge/gauge.min.js"></script>

    <script src="/dist/js/dropify.min.js"></script>
    <script>
        $(function() {
            $('.dropify').dropify();
        });
    </script>
</body>

<style>
    .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        border: none;
    }
</style>

</html>