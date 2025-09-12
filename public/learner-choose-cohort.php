<?php
include 'load.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
$cus = getCustomer();


$courseID = isset($_GET['csid']) ? $_GET['csid'] : 0;


if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_cohort'] == 'add_cohort') {
    //insert the course into learner courses
    $inserted = $scdb->insert(
        'learner_courses',
        [
            'learnerID' => $cus['ID'],
            'courseID' => $courseID,
            'cohortID' => $_POST['cohorts']
        ]
    );

    $getID = $scdb->getInsert_Id();

    $cohortNumber = $scdb->get_var("SELECT cohortNumber FROM course_cohorts WHERE ID = '" . $_POST['cohorts'] . "';");
    
    $cohortAims = $scdb->get_results("SELECT aimID, start_date, end_date FROM cohort_aims WHERE cohortID = '" . $_POST['cohorts'] . "';");
    foreach ($cohortAims as $cohortAim)
    {
        $startDate = strtotime($cohortAim->start_date);
        $endDate = strtotime($cohortAim->end_date);

        $inserted = $scdb->insert(
            'cohort_aims_results',
            [
                'cohortID' => $_POST['cohorts'],
                'aimID' => $cohortAim->aimID,
                'learnerID' => $cus['ID'],
                'compStatus' => 1,
                'startDate' => $startDate,
                'endDate' => $endDate
            ]
        );
    }

    $inserted = $scdb->insert('learner_history',
    [
        'leadID' => $cus['ID'],
        'action' => 'Added to cohort: ' . $cohortNumber,
        'userID' => $auid
    ]);

    //redirect to additional info page
    header('Location: learner-additional-info.php?lcid=' . $getID);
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
            <p class="loader__label">Add Learner to Course</p>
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
                        <h2 class="text-themecolor w600">Add Learner to Course</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="view-learner.php">View Learner</a></li>
                                <li class="breadcrumb-item active">Add Learner to Course</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">STEP 2: Choose Cohort</h4>
                                <form class="form-horizontal p-t-20" method="post">

                                    <div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <label for="userlevel" class="col-sm-12 control-label">Please select the cohort: </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <select class="form-control" name="cohorts" required>
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php

                                                    $cohorts = $scdb->get_results("SELECT * FROM course_cohorts WHERE courseID = '" . $courseID . "' ORDER BY ID ASC");
                                                    foreach ($cohorts as $cohort) {
                                                        $chd = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $cohort->ID . "' AND end_date >= '" . date('Y-m-d') . "' GROUP BY cohortID", ARRAY_A)[0];
                                                        if ($chd) {
                                                            if ($chd['deliveryPostcode'] <= 97) {
                                                                $pc = $scdb->get_results("SELECT * FROM assessment_centres WHERE ID = '" . $chd['deliveryPostcode'] . "'", ARRAY_A)[0];
                                                                $po = $pc['postcode'];
                                                            } else {
                                                                $po = $chd['postcodeOther'];
                                                            }
                                                    ?>
                                                            <option value="<?php echo $cohort->ID; ?>">Cohort Number: <?php echo $cohort->cohortNumber; ?>, Start Date: <?php echo date('d/m/Y', strtotime($chd['start_date'])) . ", Delivery Postcode: " . $po . ""; ?></option>
                                                    <?php }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </div>

                        <div class="form-group row mb-5">
                            <div class="col-sm-9">
                                <button type="submit" name="add_cohort" value="add_cohort" class="btn btn-info btn-lg waves-effect waves-light">Add &amp; Continue</button> <a href="view-learner.php"><button type="button" class="btn btn-danger btn-lg">Cancel</button></a>
                            </div>
                        </div>
                        </form>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h4 class="card-title section_title">Information</h4>
                                <p>To add a learner onto a training course, follow the next 3 steps.</p>
                                <p><strong>STEP 1: </strong> Choose your Course.</p>
                                <p><strong>STEP 2: </strong> Select the appropriate cohort.</p>
                                <p><strong>STEP 3: </strong> Complete any additional needs.</p>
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