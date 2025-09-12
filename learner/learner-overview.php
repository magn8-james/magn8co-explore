<?php
include 'load-learner.php';
include '../inc/simple-table.php';

$courseID = $scdb->get_var("SELECT courseID FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");
$courseName = $scdb->get_var("SELECT courseName FROM eps_courses WHERE ID = '" . $courseID . "';");

/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
$cus = getCustomer();
get_header_top(); ?>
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
<link href="../dist/css/simple-table.css" rel="stylesheet" type="text/css" />


<!-- END OF PAGE HEAD FILES -->
<?php
get_header_end();
?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div id="main-wrapper">
        <?php
            get_topbar();
        ?>
        <div class="row">
            <div class="col-12">
                <?php 
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $courseName);
                    close_breadcrumbs();
                ?>
            </div>
        </div>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 col-md-12">
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                            <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#course" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Course Overview</span></a></li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#offthejob" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span> <span class="hidden-xs-down">Off The Job</span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#sessions" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span> <span class="hidden-xs-down">Live Sessions</span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#timesheets" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span> <span class="hidden-xs-down">Timesheets</span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#materials" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span> <span class="hidden-xs-down">Course Resources</span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#knowledgeChecks" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span> <span class="hidden-xs-down">Knowledge Checks</span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#skillsScans" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span> <span class="hidden-xs-down">Reviews & Skills Scans</span></a> </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane active" id="course" role="tabpanel">
                                <?php include('course.php'); ?>
                            </div>
                            <div class="tab-pane" id="offthejob" role="tabpanel">
                                <?php include('off-the-job.php'); ?>
                            </div>
                            <div class="tab-pane" id="sessions" role="tabpanel">
                                <?php include('sessions.php'); ?>
                            </div>
                            <div class="tab-pane" id="timesheets" role="tabpanel">
                                <?php include('timesheets.php'); ?>
                            </div>
                            <div class="tab-pane" id="materials" role="tabpanel">
                                <?php include('materials.php'); ?>
                            </div>
                            <div class="tab-pane" id="knowledgeChecks" role="tabpanel">
                                <?php include('knowledge-checks.php'); ?>
                            </div>
                            <div class="tab-pane" id="skillsScans" role="tabpanel">
                                <?php include('skills-scans.php'); ?>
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
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script src="assets/node_modules/Chart.js/chartjs.init.js"></script>
    <script src="assets/node_modules/Chart.js/Chart.min.js"></script>
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script src="dist/js/jquery.maskedinput.js"></script>
    <script type="text/javascript" src="dist/js/pages/gauge.js"></script>

</body>

</html>

<style>
    .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        border: none;
    }

    .tab-content > .tab-pane {
    padding-top: 20px;
}

.tab-pane:empty {
    display: none !important;
}

.container-fluid:empty,
.row:empty {
    display: none;
}
</style>

<script>
    $(document).ready(function() {

        if ($('#course').hasClass('active')) {
            $('[id^=taskList_]').each(function() {
                $(this).css('width', '100%');
            });
        }
    });
</script>