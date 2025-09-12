<?php
include 'load-learner.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_document'] == 'add_document') 
{
    if ($_FILES['fileToUpload']['size'] > 0) 
    {
        $doc_title = isset($_POST['doc_name']) ? $_POST['doc_name'] : '';
        $fileName = uploadFile($_FILES["fileToUpload"], "/learner_docs/");

        $inserted = $scdb->insert('learner_docs', ['leadID' => $user->learnerID, 'docName' => $fileName, 'displayName' => $doc_title, 'fileType' => $_POST['file_type'], 'agentID' => 0]);
        $inserted = $scdb->insert('learner_history', ['leadID' => $user->learnerID, 'action' => "The document - '" . $doc_title . "' was uploaded", 'userID' => 0]);
    }

    header("Location: documents.php");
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
        ?>
        <div class="page-wrapper" style="padding-top: 0px;">
            <div class="learnerPortalBanner"><img src="assets/images/learner_portal_banner.png" alt="Learner Portal Banner"></div>
            <?php 
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "My Documents");
                close_breadcrumbs();
            ?>

            <div class="row mx-2 mt-3">
                <div class="col-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title section_title">Required Documents</h4>
                        <hr class="mt-2 mb-0">
                        <div class="row py-2">
                            <div class="col-4"><strong>Uploaded:</strong></div>
                            <div class="col-8">
                                <?php
                                    $totalUploaded = 0;
                                    $totalAccepted = 0;
                                    $totalRejected = 0;
                                    
                                    $requiredTypes = $scdb->get_results("SELECT * FROM file_types WHERE learnerRequired = 1 AND active = '1';");
                                    foreach ($requiredTypes as $type) 
                                    {
                                        $status = $scdb->get_var("SELECT checked FROM learner_docs WHERE leadID = '" . $user->learnerID . "' AND fileType = '" . $type->ID . "' AND active = 1 ORDER BY ID DESC;");
                                        
                                        if ($status === "0") $totalUploaded += 1;
                                        if ($status === "1") $totalAccepted += 1;
                                        if ($status === "2") $totalRejected += 1;
                                    }

                                    $uploadedWidth = $totalUploaded > 0 ? round(($totalUploaded / count($requiredTypes)) * 100, 2) : 0;
                                    $acceptedWidth = $totalAccepted > 0 ? round(($totalAccepted / count($requiredTypes)) * 100, 2) : 0;
                                    $rejectedWidth = $totalRejected > 0 ? round(($totalRejected / count($requiredTypes)) * 100, 2) : 0;
                                ?>
                                <div class="taskBar" title="<?= 100 - $acceptedWidth - $uploadedWidth - $rejectedWidth; ?>% of documents remaining.">
                                    <div class="taskPercent" style="width: <?= $acceptedWidth; ?>%;" title="<?= $acceptedWidth; ?>% of documents accepted."></div>
                                    <div class="rejectPercent" style="width: <?= $rejectedWidth; ?>%;" title="<?= $rejectedWidth; ?>% of documents rejected."></div>
                                    <div class="submitPercent" style="width: <?= $uploadedWidth; ?>%;" title="<?= $uploadedWidth; ?>% of documents waiting review."></div>
                                </div>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="d-flex py-1 justify-content-between">
                            <strong>Required Documents</strong>
                            <strong>Status</strong>
                        </div>
                        <hr class="my-0">
                        <?php
                            $types = $scdb->get_results("SELECT * FROM file_types WHERE learnerRequired = 1 AND active = '1';");
                            foreach ($types as $type) 
                            {
                                $status = $scdb->get_var("SELECT checked FROM learner_docs WHERE leadID = '" . $user->learnerID . "' AND fileType = '" . $type->ID . "' AND active = 1 ORDER BY ID DESC;");
                                $docStatus = "Pending";

                                if ($status === "0") $docStatus = "Uploaded";
                                if ($status === "1") $docStatus = "Accepted";
                                if ($status === "2") $docStatus = "Rejected";
                        ?>
                                <div class="row py-1">
                                    <div class="col-8 d-flex align-items-center"><strong><?= $type->type; ?></strong></div>
                                    <div class="col-4 d-flex justify-content-end">
                                        <strong class="docStatus status<?= $docStatus; ?>"><?= $docStatus; ?></strong>
                                    </div>
                                </div>
                                <hr class="my-0">
                        <?php
                            }
                        ?>
                    </div>
                </div>
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title d-flex justify-content-between">Document Upload</h4>
                            <form method="post" enctype="multipart/form-data">
                                <input type="file" name="fileToUpload" class="dropify">
                                <hr class="mt-2 mb-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Document Name:</strong></div>
                                    <div class="col-8">
                                        <input type="text" name="doc_name" class="form-control" placeholder="Document Name..." required>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>File Type:</strong></div>
                                    <div class="col-8">
                                        <select class="form-control" name="file_type">
                                            <option value="">--- please select ---</option>
                                            <?php
                                                $types = $scdb->get_results("SELECT * FROM file_types WHERE active = 1 ORDER BY type ASC;");
                                                foreach ($types as $type) 
                                                {
                                                    $required = $type->learnerRequired == 1 ? " (Required)" : "";
                                            ?>
                                                    <option value="<?= $type->ID; ?>"><?= $type->type . $required; ?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Upload Document:</strong></div>
                                    <div class="col-8">
                                        <button type="submit" class="btn btn-block btn-success" name="add_document" value="add_document">Upload Document</button>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title d-flex justify-content-between">My Documents</h4>
                            <div class="table-responsive">
                                <table id="docs-table" class="table display table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Document</th>
                                            <th>File Type</th>
                                            <th>Uploaded At</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $docs = $scdb->get_results("SELECT * FROM learner_docs WHERE leadID = '" . $user->learnerID . "' AND active = 1;");
                                            foreach ($docs as $doc)
                                            {
                                                $fileType = $scdb->get_var("SELECT type FROM file_types WHERE ID = '" . $doc->fileType . "';");
                                                $uploadedAt = date("jS M Y", strtotime($doc->uploadDate));

                                                $status = "Uploaded";
                                                if ($doc->checked == 1) $status = "Accepted";
                                                if ($doc->checked == 2) $status = "Rejected";
                                        ?>
                                                <tr>
                                                    <td><a href="#" class="viewFile" data-path="<?= $doc->docName; ?>"><?= $doc->displayName; ?></a></td>
                                                    <td><?= $fileType; ?></td>
                                                    <td><?= $uploadedAt; ?></td>
                                                    <td class="d-flex justify-content-center align-items-center"><strong class="docStatus status<?= $status; ?>"><?= $status; ?></strong></td>
                                                </tr>
                                        <?php
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $(document).on("click", ".viewFile", function() 
            {
                let filepath = $(this).data("path");

                $.ajax(
                {
                    type: 'POST',
                    url: '../create-file-pointer.php',
                    data: 
                    {
                        filepath: filepath
                    },
                    success: function(code) 
                    {
                        $(location).attr('href', "../file-viewer.php?id=" + code);
                    }
                });
            });
        </script>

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
            $('#docs-table').DataTable({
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