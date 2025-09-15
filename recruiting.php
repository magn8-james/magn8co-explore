<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
include 'load.php';

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Campaign Manager</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Campaign Manager");
                bread_button("Add Campaign", "add-recruiting-campaign.php", "fa-plus");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <table id="example" class="table display table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Campaign</th>
                                            <th>Staff</th>
                                            <th>Active Staff</th>
                                            <th>Next Allocation</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $campaigns = $scdb->get_results("SELECT * FROM recruiting_campaigns WHERE ID > 0;");
                                        foreach ($campaigns as $campaign) {
                                            $allUsers = unserialize($campaign->allUsers);
                                            $activeCount = 0;
                                            $found = 0;
                                            foreach ($allUsers as $userID) {
                                                $activeCheck = $scdb->get_var("SELECT availableRecruiter FROM admin_users WHERE userID = '" . $userID . "' AND (departments LIKE '%27%' OR departments LIKE '%28%');");
                                                if ($activeCheck == 1) {
                                                    $activeCount += 1;
                                                }

                                                if ($userID > $campaign->lastUser && ($userID < $found || $found == 0)) {
                                                    $found = $userID;
                                                }
                                            }
                                            if ($found == 0) {
                                                $found = min($allUsers);
                                            }

                                            $user = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = " . $found . ";");
                                        ?>
                                            <tr>
                                                <td>
                                                    <?php echo $campaign->name; ?>
                                                </td>
                                                <td>
                                                    <?php echo count($allUsers); ?>
                                                </td>
                                                <td>
                                                    <?php echo $activeCount; ?>
                                                </td>
                                                <td>
                                                    <?php echo $user->firstName . " " . $user->lastName; ?>
                                                </td>
                                                <td align="center"><a
                                                        href="edit-recruiting-campaign.php?cid=<?php echo $campaign->ID; ?>"
                                                        title="Edit Campaign"><i class="fas fa-pencil-alt fa-lg"></i></a>
                                                </td>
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
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
        });
        $(function() {
            $('#example2').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>
</body>

</html>