<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$fid = getFID();
$fun = getFunder();
$fw = $scdb->get_var("SELECT SUM(window_value) FROM funding_windows WHERE fid = '" . $fid . "'");
if (!$fw) {
    $fw = 0;
}
$all_fund = $fun['contract_value'];
$remaining = $all_fund - $fw;
$topups = $scdb->get_results("SELECT * FROM funding_topups WHERE funderID = $fid");
$total_topups = 0;
if ($topups) {
    foreach ($topups as $topup) {
        $total_topups += $topup->topup_value;
    }
}
$total_contract_value = $fun['contract_value'] + $total_topups;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_window'] == 'add_window') {
    if ($_POST['window_value'] > $remaining) {
        $fail = 1;
        $fail_copy = 'You cannot assign more than the available contract amount';
    } else {
        $inserted = $scdb->insert('funding_windows', ['fid' => $fid, 'window_value' => $_POST['window_value'], 'start_date' => $_POST['start_date'], 'end_date' => $_POST['end_date']]);
        $af = $scdb->get_var("SELECT SUM(window_value) FROM funding_windows WHERE fid = '" . $fid . "'");
        $all_fund = $fun['contract_value'];
        $remaining = $all_fund - $af;
        if ($remaining == 0) {
            header('Location: view-funder.php');
        } else {
            $fail = 2;
            $rem_copy = "&pound;" . number_format($remaining, 2);
            $fail_copy = "The funding window has been added, you sill have $rem_copy left to assign to a funding window. Add another funding window below.";
        }
    }
}
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
    <script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>

    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Add Funding Window</p>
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
                        <h2 class="text-themecolor w600">Add a New Funding Window</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="funders.php">Funders</a></li>
                                <li class="breadcrumb-item"><a href="view-funder.php">View Funder</a></li>
                                <li class="breadcrumb-item active">Add New Funding Window</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Add Funding Window</h4>
                                <?php
                                if ($fail == 1) { ?>
                                    <div class="fail_bg">
                                        <?php echo $fail_copy; ?>
                                    </div>
                                <?php } elseif ($fail == 2) { ?>
                                    <div class="more_bg">
                                        <?php echo $fail_copy; ?>
                                    </div>
                                <?php } ?>
                                <form class="form-horizontal p-t-20" method="post">
                                    <h4>Available Contract Value to Assign: &pound;<?php echo number_format($total_contract_value, 2); ?></h4>
                                    <div class="form-group row mt-4">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Assign Funding Amount</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
                                                <input type="number" step="0.01" class="form-control" name="window_value" placeholder="1000000.00" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Window Start Date</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" class="form-control" name="start_date">
                                            </div>
                                            <label for="tel" class="control-label mt-4">Window End Date</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" class="form-control" name="end_date">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row mt-4">
                                        <div class="col-sm-9">
                                            <button type="submit" name="add_window" value="add_window" class="btn btn-info btn-lg waves-effect waves-light">Add Funding Window</button> <a href="view-funder.php"><button type="button" class="btn btn-danger btn-lg">Skip</button></a>
                                        </div>
                                    </div>
                            </div>
                        </div>
                        </form>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Funding Windows Added</h4>
                                <div class="table-responsive mt-40">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>Assigned Funding Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $funws = $scdb->get_results("SELECT * FROM funding_windows WHERE fid = '" . $fid . "'");
                                            foreach ($funws as $funw) { ?>
                                                <tr>
                                                    <td><?php echo date('jS M Y', strtotime($funw->start_date)); ?></td>
                                                    <td><?php echo date('jS M Y', strtotime($funw->end_date)); ?></td>
                                                    <td>&pound;<?php echo number_format($funw->window_value, 2); ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h3>Information</h3>
                                <p>You can break down your available funding into individual funding windows. Simply choose an amount to partition and select the start and end dates of the window.</p>
                                <p>If you are splitting your contract into individual funding windows, <strong>all your contract value</strong> must be assigned.</p>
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
    <script src="dist/js/pca.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
</body>

</html>