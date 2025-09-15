<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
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
            <p class="loader__label">Learners on ILR</p>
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
                        <h2 class="text-themecolor w600"><b>Learners on ILR</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Learners on ILR</li>
                            </ol>

                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <!-- End Funding Year Selector -->

                                <div class="row align-items-center">
                                    <div class="col-7 text-left">
                                        <h4 class="card-title">ILR Learners</h4>
                                        <h6 class="card-subtitle">Below is a list of the Learners added to the ILR.</h6>
                                    </div>
                                    <div class="col-5 text-right">
                                        <a href="generate_ilr_xml_new.php">
                                            <button type="button" class="btn btn-md btn-success">Export ILR</button>
                                        </a>
                                    </div>
                                </div>
                                <!-- Add Funding Year Selector -->
                                <!-- <div class="row">
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="fundYear">Choose Funding Year</label>
                                            <select id="fundYear" class="form-control">
                                                <option value="1718">1718 Fund Year</option>
                                                <option value="1819">1819 Fund Year</option>
                                                <option value="1920">1920 Fund Year</option>
                                                <option value="2021">2021 Fund Year</option>
                                                <option value="2122">2122 Fund Year</option>
                                                <option value="2223">2223 Fund Year</option>
                                                <option value="2324">2324 Fund Year</option>
                                                <option value="2425" selected>2425 Fund Year</option>
                                            </select>
                                        </div>
                                    </div>
                                </div> -->

                                <div class="table-responsive m-t-10">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>Aims</th>
<!--
                                                <th>Added to ILR</th>
                                                <th>Last Update</th>
-->
                                                <th>ILR Start Date</th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            

                                            $apps = $scdb->get_results("SELECT DISTINCT(learnerID) FROM on_ilr_aims WHERE active = '1'");

                                            foreach ($apps as $app) {
                                                $cus = getCustomer($app->learnerID);
                                                $aimCnt = $scdb->get_var("SELECT COUNT(*) FROM on_ilr_aims WHERE learnerID = '" . $app->learnerID . "'");
												$startDate = $scdb->get_var("SELECT MIN(startDate) FROM on_ilr_aims WHERE learnerID = '".$app->learnerID."'");
                                                ?>
                                                <tr>
                                                    <td>
                                                        <?php echo $cus['firstName'] . " " . $cus['lastName']; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $cus['emailAddress']; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $cus['tel']; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $aimCnt; ?>
                                                    </td>
<!--
                                                    <td>
                                                        <?php echo date('d/m/Y', strtotime($app->createDate)); ?>
                                                    </td>
                                                    <td>
                                                        <?php echo date('d/m/Y', strtotime($app->dateUpdated)); ?>
                                                    </td>
-->
                                                    <td>
                                                        <?php echo date('d/m/Y', strtotime($startDate)); ?>
                                                    </td>
                                                    <td align="center"><a href="get-learner.php?id=<?php echo $app->learnerID; ?>"
                                                            title="view profile"><i class="fas fa-search fa-lg"></i></a>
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
        $(function () {
            $('#example').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>
    <script>
        document.getElementById('fundYear').addEventListener('change', function () {
            const selectedYear = this.value;
            window.location.href = `learners-on-ilr.php?fundYear=${selectedYear}`;
        });
    </script>

</body>

</html>