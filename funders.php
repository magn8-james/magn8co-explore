<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';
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
            <p class="loader__label">Funders</p>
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
                        <h2 class="text-themecolor w600"><b>Funders</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="view-users.php">Home</a></li>
                                <li class="breadcrumb-item active">Funders</li>
                            </ol>
                            <a href="add-funder.php"><button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fas fa-user-plus"></i> Add Funder</button></a>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive mt-40">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Source of Funding</th>
                                                <th>Delivery Type</th>
                                                <th>Contract Manager</th>
                                                <th>Contract Length</th>
                                                <th>Contract Start Date</th>
                                                <th>Total Contract Value</th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $funders = $scdb->get_results("SELECT * FROM funders WHERE active = 1 ORDER BY sofCode ASC");
                                            foreach ($funders as $funder) {
                                                $user = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '" . $funder->intID . "'", ARRAY_A)[0];

                                                // Calculate the total contract value
                                                $topups = $scdb->get_results("SELECT SUM(topup_value) AS total_topups FROM funding_topups WHERE funderID = '" . $funder->ID . "'");
                                                $total_topups = $topups[0]->total_topups ?? 0;
                                                $total_contract_value = $funder->contract_value + $total_topups;
                                            ?>
                                                <tr>
                                                    <td><?php echo $funder->sofName; ?></td>
                                                    <td><?php echo $funder->deliveryType; ?></td>
                                                    <td><?php echo $user['firstName'] . " " . $user['lastName']; ?></td>
                                                    <td><?php echo $funder->contract_length; ?> months</td>
                                                    <td><?php echo date('d-m-Y', strtotime($funder->start_date)); ?></td>
                                                    <td>&pound;<?php echo number_format($total_contract_value, 2); ?></td>
                                                    <td>
                                                        <a href="get-funder.php?id=<?php echo $funder->ID; ?>" title="View Funder"><i class="fas fa-search fa-lg"></i></a> &nbsp;
                                                        <a href="get-funder.php?id=<?php echo $funder->ID; ?>&target=edit" title="Edit Funder"><i class="fas fa-pencil-alt fa-lg"></i></a> &nbsp;
                                                        <?php
                                                            if ($aul == 1)
                                                            {
                                                        ?>
                                                            <a href="del-funder.php?fid=<?php echo $funder->ID; ?>" title="Delete Funder"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a>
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
                    [0, 'desc']
                ],
                "displayLength": 25,
            });
        });
    </script>
</body>

</html>