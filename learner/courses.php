<?php
include 'load-learner.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$userDetails = $scdb->get_row("SELECT * FROM leads LEFT JOIN onboarding_contact_details ocd ON leads.ID = ocd.leadID WHERE leads.ID = '" . $user->learnerID . "';");

get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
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

<!-- END OF PAGE HEAD FILES -->
<?php
get_header_end();
?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div id="main-wrapper">
        <?php
            get_topbar();
            get_mobile_topbar();
            // get_leftbar(); 
        ?>
        <div class="page-wrapper" style="padding-top: 0px;">
            <div class="learnerPortalBanner"><img src="assets/images/learner_portal_banner.png" alt="Learner Portal Banner"></div>
            <?php 
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "My Courses");
                close_breadcrumbs();
            ?>

            <div class="row justify-content-center mx-2 mt-2" style="height: calc(100dvh - 180px)">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title d-flex justify-content-between">My Courses</h4>
                            <div class="table-responsive mt-40">
                                <table id="recorded-training-table" class="table display table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Course</th>
                                            <th>Criteria Progress</th>
                                            <th>Skills Coach</th>
                                            <th>Start Date</th>
                                            <th>Estimated End Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $courses = $scdb->get_results("SELECT * FROM learner_eps_courses WHERE learnerID = '" . $user->learnerID . "';");
                                            foreach ($courses as $course)
                                            {
                                                if (!empty($course->actualEndDate) && $course->actualEndDate < time()) continue;

                                                $tutorDetails = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $course->staffID . "';");
                                                $courseName = $scdb->get_var("SELECT courseName FROM eps_courses WHERE ID = '" . $course->courseID . "';");

                                                $criteriaMetCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_criteria WHERE learnerCourseID = '" . $course->ID . "' AND status = '1';");
                                                $criteriaTotalCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_criteria WHERE learnerCourseID = '" . $course->ID . "';");
                                                $metWidth = round(($criteriaMetCount / $criteriaTotalCount) * 100, 1);

                                                $progress = "
                                                    <div class='taskBar' title='" . (100 - $metWidth) . "% of Criteria Remaining.'>
                                                        <div class='taskPercent' style='width: " . $metWidth . "%;' title='" . $metWidth . "% of Criteria Met.'></div>
                                                    </div>
                                                ";
                                        ?>
                                                <tr>
                                                    <td><a href="learner-overview.php?cid=<?= $course->ID; ?>"><?= $courseName; ?></a></td>
                                                    <td><?= $progress; ?></td>
                                                    <td><?= $tutorDetails->firstName . " " . $tutorDetails->lastName; ?></td>
                                                    <td><?= date("jS F Y", $course->start_date); ?></td>
                                                    <td><?= date("jS F Y", $course->end_date); ?></td>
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
    <script>
        function onReady(callback) {
            var intervalID = window.setInterval(checkReady, 500);

            function checkReady() {
                if (document.getElementsByTagName('body')[0] !== undefined) {
                    window.clearInterval(intervalID);
                    callback.call(this);
                }
            }
        }

        function show(id, value) {
            document.getElementById(id).style.display = value ? 'block' : 'none';
        }

        onReady(function() {
            show('page', true);
            show('loading', false);
        });
    </script>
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
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <!-- ============================================================== -->
    <script src="assets/node_modules/Chart.js/chartjs.init.js"></script>
    <script src="assets/node_modules/Chart.js/Chart.min.js"></script>
    <script src="assets/node_modules/sparkline/jquery.sparkline.min.js"></script>
    <script src="assets/node_modules/gauge/gauge.min.js"></script>

    <script src="/dist/js/dropify.min.js"></script>
    <script>
        $(function() {
            $('.dropify').dropify();
        });
    </script>
</body>

<style>
    .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        border: none;
    }
</style>

</html>