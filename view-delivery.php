<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$did = isset($_GET['did']) ? $_GET['did'] : 0;
$deliveryName = $scdb->get_var("SELECT deliveryName FROM deliveries WHERE ID = '" . $did . "'");

$today = date('Y-m-d');
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />

<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">View Delivery</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "View Delivery");
                if ($aul == 1 || $aul == 2 || $aul == 13) {
                    bread_button("Edit Delivery", "add-delivery.php?did=" . $did, "fas fa-pencil-alt");
                }
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row mt-4" id="activeCohorts">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Active Cohorts</h4>
                                <button type="button" id="showArchived" class="btn btn-md btn-info">View Archived Cohorts</button>
                                <table id="activeCohortsTable" class="table display table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Cohort</th>
                                            <th>Source of Funding</th>
                                            <th>Sub Category</th>
                                            <th>Aim Ref#</th>
                                            <th>Tutor</th>
                                            <th>Support Tutor</th>
                                            <th>PLH</th>
                                            <th>Start</th>
                                            <th>End</th>
                                            <th>Learners</th>
                                            <th>Target Met</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $chts = $scdb->get_results("SELECT cc.*, fcc.status AS subCategoryName FROM course_cohorts AS cc LEFT JOIN courses AS c ON cc.courseID = c.ID LEFT JOIN funding_categories AS fc ON cc.sub_category = fc.ID LEFT JOIN funder_categories AS fcc ON fc.catID = fcc.ID WHERE cc.deliveryID = '" . $did . "' AND cc.active = 1;", ARRAY_A);

                                        foreach ($chts as $cht) {

                                            $sof = $scdb->get_results("SELECT * FROM funders WHERE ID = '" . $course->sof . "'", ARRAY_A)[0];
                                            $aimref = '';
                                            $tutors = '';
                                            $stutors = '';
                                            $postcode = '';
                                            $start_date = '';
                                            $end_date = '';
                                            $plh = '';
                                            $cas = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $cht['ID'] . "'");

                                            foreach ($cas as $ca) {
                                                $plh = $plh . $ca->plh . "<br>";
                                                $funders = unserialize($course->sof);
                                                $funderList = "";
                                                foreach ($funders as $funder) {
                                                    strlen($funderList) > 0 ? $funderList .= "<br>" : null;
                                                    $funderList .= $scdb->get_row("SELECT * FROM funders WHERE ID = '" . $funder . "'")->sofName;
                                                }
                                                $aidc = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $ca->aimID . "'", ARRAY_A)[0];
                                                $aimref = $aimref . $aidc['aimRef'] . '<br>';
                                                $tut = $scdb->get_results("SELECT * FROM accounts WHERE ID = '" . $ca->tutorID . "'", ARRAY_A)[0];
                                                $tutors = $tutors . $tut['firstName'] . " " . $tut['lastName'] . "<br>";
                                                $stut = $scdb->get_results("SELECT * FROM accounts WHERE ID = '" . $ca->supportTutorID . "'", ARRAY_A)[0];
                                                $stutors = $stutors . $stut['firstName'] . " " . $stut['lastName'] . "<br>";
                                                $learnerIDs = $scdb->get_col("SELECT learnerID FROM learner_courses WHERE cohortID = '" . $cht['ID'] . "'");
                                                $learnerString = implode(',', $learnerIDs);
                                                $learnerCount = !empty($learnerIDs) ? $scdb->get_var("SELECT COUNT(ID) FROM leads WHERE ID IN (" . $learnerString . ") AND (status = 90 OR status = 97);") : 0;
                                                if ($ca->deliveryPostcode <= 97 && $ca->deliveryPostcode != 0) {
                                                    $pc = $scdb->get_results("SELECT * FROM venues WHERE ID = '" . $ca->deliveryPostcode . "'", ARRAY_A)[0];
                                                    $po = $pc['postcode'];
                                                } elseif ($ca->deliveryPostcode == 0) {
                                                    $po = 'ZZ99 9ZZ';
                                                } else {
                                                    $po = $ca->postcodeOther;
                                                }
                                                $postcode = $postcode . $po . "<br>";
                                                $start_date = $start_date . date('jS F Y', strtotime($ca->start_date)) . "<br>";
                                                $end_date = $end_date . date('jS F Y', strtotime($ca->end_date)) . "<br>";
                                            }

                                            $date_check = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $cht['ID'] . "' ORDER BY end_date DESC", ARRAY_A)[0];
                                            if ($date_check['end_date'] >= $today) {
                                        ?>
                                                <tr>
                                                    <td><a href="view-cohort.php?cid=<?php echo $cht['ID']; ?>" title="View Cohort"><?php echo $cht['cohortNumber']; ?></a></td>
                                                    <td><?php echo $funderList; ?></td>
                                                    <td><?php echo $cht['subCategoryName']; ?></td>
                                                    <td><?php echo $aimref; ?></td>
                                                    <td><?php echo $tutors; ?></td>
                                                    <td><?php echo $stutors; ?></td>
                                                    <td><?php echo $plh; ?></td>
                                                    <td><?php echo $start_date ?></td>
                                                    <td><?php echo $end_date ?></td>
                                                    <td><?php echo $learnerCount . "/" . $cht['capacity']; ?></td>
                                                    <td><?php echo $learnerCount >= $cht['target'] ? "Yes" : ($cht['target'] - $learnerCount) . " Short"; ?></td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>


                <div class="row mt-4 hidden" id="archivedCohorts">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Completed Cohorts</h4>
                                <button type="button" id="showActive" class="btn btn-md btn-info">View Active Cohorts</button>
                                <table id="completedCohortsTable" class="table display table-bordered table-striped" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>Cohort</th>
                                            <th>Source of Funding</th>
                                            <th>Sub Category</th>
                                            <th>Aim Ref#</th>
                                            <th>Tutor</th>
                                            <th>Support Tutor</th>
                                            <th>PLH</th>
                                            <th>Start</th>
                                            <th>End</th>
                                            <th>Capacity</th>
                                            <th>Learners</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $chts = $scdb->get_results("SELECT cc.*, fc.status AS subCategoryName 
                                                FROM course_cohorts cc 
                                                LEFT JOIN courses AS c ON cc.courseID = c.ID
                                                LEFT JOIN funding_categories fcat ON cc.sof = fcat.fid 
                                                LEFT JOIN funder_categories fc ON fcat.catID = fc.ID 
                                                WHERE cc.deliveryID = '" . $did . "' AND cc.active = 1", ARRAY_A);

                                        foreach ($chts as $cht) {
                                            $sof = $scdb->get_results("SELECT * FROM funders WHERE ID = '" . $course->sof . "'", ARRAY_A)[0];
                                            $aimref = '';
                                            $tutors = '';
                                            $stutors = '';
                                            $postcode = '';
                                            $start_date = '';
                                            $end_date = '';
                                            $plh = '';
                                            $cas = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $cht['ID'] . "'");

                                            foreach ($cas as $ca) {
                                                $plh = $plh . $ca->plh . "<br>";
                                                $funders = unserialize($course->sof);
                                                $funderList = "";

                                                foreach ($funders as $funder) {
                                                    strlen($funderList) > 0 ? $funderList .= "<br>" : null;
                                                    $funderList .= $scdb->get_row("SELECT * FROM funders WHERE ID = '" . $funder . "'")->sofName;
                                                }

                                                $aidc = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $ca->aimID . "'", ARRAY_A)[0];
                                                $aimref = $aimref . $aidc['aimRef'] . '<br>';
                                                $tut = $scdb->get_results("SELECT * FROM accounts WHERE ID = '" . $ca->tutorID . "'", ARRAY_A)[0];
                                                $tutors = $tutors . $tut['firstName'] . " " . $tut['lastName'] . "<br>";
                                                $stut = $scdb->get_results("SELECT * FROM accounts WHERE ID = '" . $ca->supportTutorID . "'", ARRAY_A)[0];
                                                $stutors = $stutors . $stut['firstName'] . " " . $stut['lastName'] . "<br>";
                                                $learners = $scdb->get_var("SELECT COUNT(*) FROM learner_courses WHERE cohortID = '" . $cht['ID'] . "'");

                                                if ($ca->deliveryPostcode <= 97 && $ca->deliveryPostcode != 0) {
                                                    $pc = $scdb->get_results("SELECT * FROM venues WHERE ID = '" . $ca->deliveryPostcode . "'", ARRAY_A)[0];
                                                    $po = $pc['postcode'];
                                                } elseif ($ca->deliveryPostcode == 0) {
                                                    $po = 'ZZ99 9ZZ';
                                                } else {
                                                    $po = $ca->postcodeOther;
                                                }
                                                $postcode = $postcode . $po . "<br>";
                                                $start_date = $start_date . date('d/m/Y', strtotime($ca->start_date)) . "<br>";
                                                $end_date = $end_date . date('d/m/Y', strtotime($ca->end_date)) . "<br>";
                                            }

                                            $date_check = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $cht['ID'] . "' ORDER BY end_date DESC", ARRAY_A)[0];
                                            if ($date_check['end_date'] < $today) {
                                        ?>
                                                <tr>
                                                    <td><a href="view-cohort.php?cid=<?php echo $cht['ID']; ?>" title="View Cohort"><?php echo $cht['cohortNumber']; ?></a></td>
                                                    <td><?php echo $funderList; ?></td>
                                                    <td><?php echo $cht['subCategoryName']; ?></td>
                                                    <td><?php echo $aimref; ?></td>
                                                    <td><?php echo $tutors; ?></td>
                                                    <td><?php echo $stutors; ?></td>
                                                    <td><?php echo $plh; ?></td>
                                                    <td><?php echo $start_date ?></td>
                                                    <td><?php echo $end_date ?></td>
                                                    <td><?php echo $cht['capacity']; ?></td>
                                                    <td><?php echo $learners; ?></td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <script>
                    $("#showArchived").click(function() {
                        $("#activeCohorts").addClass("hidden");
                        $("#archivedCohorts").removeClass("hidden");
                    });
                    $("#showActive").click(function() {
                        $("#activeCohorts").removeClass("hidden");
                        $("#archivedCohorts").addClass("hidden");
                    });
                </script>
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
            $('#activeCohortsTable').DataTable({
                "order": [
                    [0, 'asc']
                ],

                "displayLength": 25,
                "scrollY": '400px',
                "autoWidth": false
            });
        });
        $(function() {
            $('#completedCohortsTable').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25,
                "scrollY": '400px',
                "autoWidth": false
            });
        });
    </script>
</body>

</html>