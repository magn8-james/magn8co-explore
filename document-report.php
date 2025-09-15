<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="dist/css/custom.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Outstanding Document Report</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Outstanding Document Report");
                    close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive mt-40">
                                    <button id="exportBtn" class="btn btn-info btn-md">Export Data</button>
                                    <table class="table display table-bordered table-striped" id="example">
                                        <thead>
                                            <tr>
                                                <th>Learner</th>
                                                <th>Total Outstanding</th>
                                                <th>Missing Documents</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $learners = $scdb->get_results("SELECT ID, CONCAT(firstName, ' ', lastName) AS learnerName, expectedDocs, checkedDocs FROM leads ORDER BY firstName ASC;");
                                                $requiredDocs = $scdb->get_results("SELECT * FROM file_types WHERE active = 1 AND learnerRequired = 1;");
                                                foreach ($learners as $learner) 
                                                {
                                                    $missingDocs = [];
                                                    foreach ($requiredDocs as $type) 
                                                    {
                                                        $status = $scdb->get_var("SELECT checked FROM learner_docs WHERE leadID = '" . $learner->ID . "' AND fileType = '" . $type->ID . "' AND active = 1 ORDER BY ID DESC;");
                                                        $docStatus = "Pending";

                                                        if ($status === "0") $docStatus = "Uploaded";
                                                        if ($status === "1") continue;
                                                        if ($status === "2") $docStatus = "Rejected";

                                                        $missingDocs[] = (object)
                                                        [
                                                            "type" => $type->type,
                                                            "status" => $docStatus
                                                        ];
                                                    }
                                            ?>
                                                    <tr>
                                                        <td><a href="get-learner.php?id=<?= $learner->ID; ?>"><?= $learner->learnerName; ?></a></td>
                                                        <td><?= count($missingDocs); ?> Documents</td>
                                                        <td class="d-flex">
                                                            <?php
                                                                foreach ($missingDocs as $key => $doc) 
                                                                {
                                                            ?>
                                                                    <strong class="docStatus status<?= $doc->status; ?> <?= $key >= 1 ? "ml-1" : ""; ?>" title="<?= $doc->status; ?>"><?= $doc->type; ?></strong>
                                                            <?php
                                                                }
                                                            ?>
                                                        </td>
                                                    </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                    <form id="exportForm" action="export_document_report.php" method="post"
                                        style="display: none;">
                                        <input type="hidden" name="filter_query"
                                            value="SELECT ID, firstName, lastName, expectedDocs, checkedDocs FROM leads WHERE docsComplete = '0';">
                                    </form>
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
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script>
        $(function() {
            $('#example').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25,
            });
        });

        document.getElementById('exportBtn').addEventListener('click', function() {
            document.getElementById('exportForm').submit();
        });
    </script>
</body>

</html>