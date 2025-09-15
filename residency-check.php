<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$search_term = isset($_POST['search']) ? $_POST['search'] : NULL;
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
            <p class="loader__label">View Learners</p>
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
                $crumbs = array("Home=index.php", "View Learners");
                $buttons = array("Add a Learner=fa-user-plus=init-assessment.php");
                echo get_breadcrumbs("View Learners", $crumbs);
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Residency Check</h4>

                                <div class="table-responsive mt-2">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>Status</th>
                                                <th>Last Update</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $apps = $scdb->get_results("SELECT * FROM onboarding_residence_eligibility WHERE ukNational = '0' OR livingInUK = '0' AND checked = '0'");
                                            foreach ($apps as $app) {
                                                $cus = getCustomer($app->leadID);
                                                $check = $scdb->get_results("SELECT * FROM online_residence_eligibility WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                                                $status = $scdb->get_results("SELECT * FROM status WHERE ID = '" . $cus['status'] . "'", ARRAY_A)[0];
                                                $source = $scdb->get_results("SELECT * FROM lead_sources WHERE ID = '" . $cus['sourceID'] . "'", ARRAY_A)[0];
                                                if ($cus['statusUpdate'] > '2000-12-12') {
                                                    $ud = date('d-m-Y', strtotime($cus['statusUpdate']));
                                                } else {
                                                    $ud = '';
                                                }
                                                if ($cus && $check) {
                                            ?>
                                                    <tr>
                                                        <td><?php echo $cus['firstName'] . " " . $cus['lastName']; ?></td>
                                                        <td><?php echo $cus['emailAddress']; ?></td>
                                                        <td><?php echo $cus['tel']; ?></td>
                                                        <td><?php echo $status['status']; ?></td>
                                                        <td><?php echo $ud; ?></td>
                                                        <td align="center"><a href="check-docs.php?id=<?php echo $cus['ID']; ?>" title="check docs"><i class="fas fa-search fa-lg"></i></a></td>
                                                    </tr>
                                            <?php }
                                            } ?>
                                        </tbody>
                                    </table>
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
    <!--morris JavaScript -->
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
</body>

</html>