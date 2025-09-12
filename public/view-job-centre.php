<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$jcid = isset($_GET['jcid']) ? $_GET['jcid'] : 0;
$jc = $scdb->get_results("SELECT * FROM job_centres WHERE ID = '".$jcid."'", ARRAY_A)[0];

if (!isset($_COOKIE['activeTabJc'])) {
    setcookie("activeTabJc", "overview", time() + 3600, "/");
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_activity'] == 'add_activity') 
{
    $insertArgs =
    [
        'centreID' => $jcid,
        'typeID' => $_POST['type'],
        'userID' => $_POST['user'],
        'details' => $_POST['details'],
        'created' => time()
    ];
    
    $inserted = simpleInsert("job_centre_activity", $insertArgs);

    header("Location: view-job-centre.php?jcid=" . $jcid);
    exit();
}

get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />

<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">View Prisons</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php 
		get_topbar();get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
                    <!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600"><b><?php echo $jc['companyName'];?></b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="job-centres.php">Job Centres</a></li>
                                <li class="breadcrumb-item active">Job Centre View</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->

                <div class="row">
                    <div class="col-12 col-md-12">
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                            <li class="nav-item"> <a class="nav-link<?php echo $_COOKIE['activeTabJc'] == "overview" ? " active" : "" ?>" data-toggle="tab" href="#overview"
                                    role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span>
                                    <span class="hidden-xs-down">Centre Overview</span></a></li>
                            <li class="nav-item"> <a class="nav-link<?php echo $_COOKIE['activeTabJc'] == "activity" ? " active" : "" ?>" data-toggle="tab" href="#activity"
                                    role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span>
                                    <span class="hidden-xs-down">Activity</span></a></li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane<?php echo (!isset($_COOKIE['activeTabJc']) || $_COOKIE['activeTabJc'] == "overview") ? " active" : "" ?>" id="overview" role="tabpanel">
                                <?php include('inc/job_overview.php');?>
                            </div>

                            <div class="tab-pane<?php echo (!isset($_COOKIE['activeTabJc']) || $_COOKIE['activeTabJc'] == "activity") ? " active" : "" ?>" id="activity" role="tabpanel">
                                <?php include('inc/job_activity.php');?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <footer class="footer">
            <?php include("inc/footer-text.php");?>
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
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script src="assets/node_modules/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>

    <script>
    $(function() {
        // For select 2
        $(".select2").select2();
        $('.dropify').dropify();

    });
    </script>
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
    <script>
    $(function() {
        $('#example2').DataTable({
            "order": [
                [2, 'asc']
            ],
            "displayLength": 25,
        });
    });
    </script>
    <script>
        $(document).ready(function() {
            // Handle tab clicks
            $('.nav-link').on('click', function() {
                // Get the tab ID without the '#'
                let tabId = $(this).attr('href').substring(1);
                // Set cookie to expire in 1 hour (3600 seconds)
                document.cookie = "activeTabJc=" + tabId + "; path=/; max-age=3600";
            });
        });
    </script>
</body>

</html>