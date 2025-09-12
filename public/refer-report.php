<?php
include 'load.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Refer A Friend Report</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Refer A Friend Report");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive mt-40">
                                    <table class="table display table-bordered table-striped" id="example">
                                        <thead>
                                            <tr>
                                                <th>Learner Name</th>
                                                <th>Refer Code</th>
                                                <th>Learners Referred</th>
                                                <th>Learners Completed</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $learners = $scdb->get_results("SELECT
                                                        l1.ID,
                                                        l1.firstName,
                                                        l1.lastName,
                                                        l1.referredBy,
                                                        COUNT(l2.ID) AS totalLearners,
                                                        SUM(
                                                            CASE 
                                                                WHEN (SELECT COUNT(*) 
                                                                    FROM cohort_aim_register car 
                                                                    WHERE car.learnerID = l2.ID) >= 14 THEN 1 
                                                                ELSE 0 
                                                            END
                                                        ) AS completedLearners
                                                    FROM 
                                                        leads l1
                                                    LEFT JOIN 
                                                        leads l2
                                                    ON 
                                                        l2.referredBy = l1.ID
                                                    GROUP BY 
                                                        l1.ID
                                                    HAVING 
                                                        COUNT(l2.ID) > 0
                                                ;");

                                                foreach ($learners as $learner) 
                                                {
                                            ?>
                                                    <tr>
                                                        <td>
                                                            <a href="get-learner.php?id=<?php echo $learner->ID; ?>">
                                                                <?php echo $learner->firstName . ' ' . $learner->lastName; ?>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <?php echo $learner->ID; ?>
                                                        </td>
                                                        <td>
                                                            <?php echo $learner->totalLearners; ?>
                                                        </td>
                                                        <td>
                                                            <?php echo $learner->completedLearners; ?>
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