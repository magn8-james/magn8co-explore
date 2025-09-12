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
            <p class="loader__label">Added Learning Aims</p>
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
                        <h2 class="text-themecolor w600"><b>Added Learning Aims</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="view-users.php">Home</a></li>
                                <li class="breadcrumb-item active">Added Learning Aims</li>
                            </ol>
                            <a href="add-aim.php"><button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fas fa-user-plus"></i> Add
                                    Learning Aim</button></a>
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
                                                <th>Aim Reference</th>
                                                <th>Name</th>
                                                <th>Source of Funding</th>
                                                <th>Guided Learning Hours</th>
                                                <th>Funding Value</th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $aims = $scdb->get_results("SELECT * FROM our_aims ORDER BY aimName ASC");
                                            foreach ($aims as $aim) {
                                                $sof = $scdb->get_col("SELECT be_display FROM ilr_LearnDelFAMType_SOF lookup LEFT JOIN our_aims_funding_sources oafs ON oafs.fundingSourceID = lookup.code WHERE oafs.ourAimID = '" . $aim->ID . "'");
                                            ?>
                                                <tr>
                                                    <td><?php echo $aim->aimRef; ?></td>
                                                    <td><?php echo $aim->aimName; ?></td>
                                                    <td><?php echo join(',<br>', $sof); ?></td>
                                                    <td><?php echo $aim->glh; ?></td>
                                                    <td>&pound;<?php echo number_format($aim->fundingVal, 2); ?></td>
                                                    <td><a href="view-aim.php?aid=<?php echo $aim->ID; ?>"><i class="fas fa-search fa-lg"></i></a></td>
                                                </tr>
                                            <?php } ?>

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
                    [0, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>
</body>

</html>