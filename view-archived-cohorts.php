<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$tcid = isset($_GET['tcid']) ? $_GET['tcid'] : 0;
$tc = $scdb->get_results("SELECT * FROM courses WHERE ID = '" . $tcid . "'", ARRAY_A)[0];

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
            <p class="loader__label">View Course</p>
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
                        <h2 class="text-themecolor w600"><b><?php echo $tc['courseName']; ?></b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="our-courses.php">All Courses</a></li>
                                <li class="breadcrumb-item active">View Course</li>
                                <a href="add-cohort.php?tcid=<?php echo $tcid; ?>">
                                    <button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fas fa-user-plus"></i> Add Cohort</button>
                                </a>
                        </div>
                        </ol>
                    </div>
                </div>


                <!--- PAGE CONTENT --->

                <div class="row mt-4 flex-wrap">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title section_title">Course Details</h5>
                                <h6 class="card-title">Delivery Type: <?php echo $tc['deliveryType']; ?></h6>
                                <h6 class="card-title section_title">Funders:</h6>
                                <?php
                                foreach ($funtype as $funder) {
                                    $funderData = $scdb->get_results("SELECT sofIdentification, sofCode FROM funders WHERE ID = '" . $funder . "'", ARRAY_A)[0]; ?>
                                    <div class="row row_border mt-3">
                                        <div class="col-12"><strong><?php echo in_array($funder, $funtype) ? $funderData['sofCode'] . " - " . $funderData['sofIdentification'] : "" ?> </strong></div>
                                    </div>
                                <?php } ?>
                                <div class="row">
                                    <a href="edit-course.php?id=<?php echo $tcid; ?>">
                                        <button type="button" class="btn btn-info d-none d-lg-block m-l-15">Edit Course</button>
                                    </a>
                                    <a href="del-course.php?tcid=<?php echo $tcid; ?>">
                                        <button type="button" class="btn btn-danger d-none d-lg-block m-l-15">Delete Course</button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                    $aims = $scdb->get_results("SELECT * FROM course_aims WHERE courseID = '" . $tcid . "'");
                    $i = 1;
                    foreach ($aims as $aim) {
                        $caim = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $aim->aimID . "'", ARRAY_A)[0]; ?>

                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="text-primary">Learning Aim <?php echo $i; ?></h5>
                                    <div class="row row_border mt-3">
                                        <div class="col-4"><strong>Aim Reference: </strong></div>
                                        <div class="col-8"><?php echo $caim['aimRef']; ?></div>
                                    </div>
                                    <div class="row row_border">
                                        <div class="col-4"><strong>Aim Name: </strong></div>
                                        <div class="col-8"><?php echo $caim['aimName']; ?></div>
                                    </div>
                                    <div class="row row_border">
                                        <div class="col-4"><strong>GLH: </strong></div>
                                        <div class="col-8"><?php echo $caim['glh']; ?></div>
                                    </div>
                                    <div class="row row_border">
                                        <div class="col-4"><strong>Funding Value: </strong></div>
                                        <div class="col-8">&pound;<?php echo $caim['fundingVal']; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php $i++;
                    } ?>
                </div>

                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Completed Cohorts</h4>
                                <div class="text-right">
                                    <a href="view-course.php?tcid=<?php echo $tcid; ?>">
                                        <button type="button" class="btn btn-md btn-success mb-3">View Active Cohorts</button>
                                </div>
                                <table id="active_cohorts" class="table display table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Cohort</th>
                                            <th>Source of Funding</th>
                                            <th>Employer</th>
                                            <th>Aim Ref#</th>
                                            <th>Tutor</th>
                                            <th>Support Tutor</th>
                                            <th>Planned GLH</th>
                                            <th>Start</th>
                                            <th>End</th>
                                            <th>Capacity</th>
                                            <th>Learners</th>
                                            <th>Tools</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $chts = $scdb->get_results("SELECT * FROM course_cohorts WHERE courseID = '" . $tcid . "'");
                                        foreach ($chts as $cht) {
                                            $sof = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_SOF WHERE code = '" . $cht->sof . "'", ARRAY_A)[0];
                                            if ($cht->empID == 0 || $cht->empID == 9999) {
                                                $employer = 'No Employer Attached';
                                            } else {
                                                $emp = $scdb->get_results("SELECT * FROM employers WHERE ID = '" . $cht->empID . "'", ARRAY_A)[0];
                                                $employer = $emp['companyName'];
                                            }
                                            $aimref = '';
                                            $tutors = '';
                                            $stutors = '';
                                            $postcode = '';
                                            $start_date = '';
                                            $end_date = '';
                                            $plh = '';
                                            $cas = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $cht->ID . "'");
                                            foreach ($cas as $ca) {
                                                $plh = $plh . $ca->plh . "<br>";
                                                $aidc = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $ca->aimID . "'", ARRAY_A)[0];
                                                $aimref = $aimref . $aidc['aimRef'] . '<br>';
                                                $tut = $scdb->get_results("SELECT * FROM accounts WHERE ID = '" . $ca->tutorID . "'", ARRAY_A)[0];
                                                $tutors = $tutors . $tut['firstName'] . " " . $tut['lastName'] . "<br>";
                                                $stut = $scdb->get_results("SELECT * FROM accounts WHERE ID = '" . $ca->supportTutorID . "'", ARRAY_A)[0];
                                                $stutors = $stutors . $stut['firstName'] . " " . $stut['lastName'] . "<br>";
                                                $learners = $scdb->get_var("SELECT COUNT(*) FROM learner_courses WHERE cohortID = '" . $cht->ID . "' AND active = 1");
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
                                            $date_check = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $cht->ID . "' ORDER BY end_date DESC", ARRAY_A)[0];
                                            if ($date_check['end_date'] < $today) { ?>
                                                <tr>
                                                    <td><?php echo $cht->cohortNumber; ?></td>
                                                    <td><?php echo $sof['be_display']; ?></td>
                                                    <td><?php echo $employer; ?></td>
                                                    <td><?php echo $aimref; ?></td>
                                                    <td><?php echo $tutors; ?></td>
                                                    <td><?php echo $stutors; ?></td>
                                                    <td><?php echo $plh; ?></td>
                                                    <td><?php echo $start_date ?></td>
                                                    <td><?php echo $end_date ?></td>
                                                    <td><?php echo $cht->capacity; ?></td>
                                                    <td><?php echo $learners; ?></td>
                                                    <td><a href="view-cohort.php?cid=<?php echo $cht->ID; ?>" title="View Cohort"><i class="fas fa-search fa-lg"></i></a> &nbsp; <a href="duplicate-cohort.php?cid=<?php echo $cht->ID; ?>" title="Duplicate Cohort"><i class="fas fa-copy fa-lg"></i></a></td>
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
            $('#active_cohorts').DataTable({
                "order": [
                    [0, 'asc']
                ],

                "displayLength": 25,
                "scrollY": '400px',
            });
        });
        $(function() {
            $('#completed_cohorts').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25,
                "scrollY": '400px',
            });
        });
    </script>
</body>

</html>