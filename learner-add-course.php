<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$cus = getCustomer();
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_course'] == 'add_course') {
    $list = explode("_", $_POST['course']); // turns the posted course ID into a string and seperates 'ID' and 'com'/'course'
    $courseID = intval($_POST['course']);
    //header to go to the next page pushing the course ID in the url
    header('Location: learner-choose-cohort.php?csid=' . $courseID);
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
                                <h4 class="card-title section_title">STEP 1: Choose Course</h4>
                                <form class="form-horizontal p-t-20" method="post">

                                    <div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <label for="userlevel" class="col-sm-12 control-label">Please select the course: </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <select class="form-control" name="course" required>
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $courses = $scdb->get_results("SELECT * FROM courses WHERE active = 1 ORDER BY courseName ASC");
                                                    $cCourses = $scdb->get_results("SELECT * FROM commercial_courses WHERE active = 1 ORDER BY courseName ASC");
                                                    foreach ($courses as $course) {
                                                        $a = '&nbsp;&nbsp;(LAR: ';
                                                        $aims = $scdb->get_results("SELECT * FROM course_aims WHERE courseID = '" . $course->ID . "'");
                                                        $list = $course->ID; // sets list to system course ID
                                                        $list .= "_course"; // adds '_course' to system course ID 
                                                        foreach ($aims as $aim) {
                                                            $oa = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $aim->aimID . "'", ARRAY_A)[0];
                                                            $a = $a . '#' . $oa['aimRef'] . ', ';
                                                        }
                                                        $funder = unserialize($course->sof);
                                                        $funderID = (int)$funder[0];
                                                        $funderName = $scdb->get_var("SELECT sofName FROM funders WHERE ID = '" . $funderID . "'");
                                                        $desc = $a . " - SOF: " . $funderName . ")";
                                                    ?>
                                                        <option value="<?php echo $list; ?>"><?php echo $course->courseName . " " . $desc; ?> (ESFA)</option>
                                                    <?php }
                                                    foreach ($cCourses as $cCourse) {
                                                        $a = '&nbsp;&nbsp;(LAR: ';
                                                        $aims = $scdb->get_results("SELECT * FROM commercial_course_aims WHERE courseID = '" . $cCourse->ID . "'");
                                                        $list = $cCourse->ID; // sets list to system course ID
                                                        $list .= "_com"; // adds '_com' to system course ID 
                                                        foreach ($aims as $aim) {
                                                            $oa = $scdb->get_results("SELECT * FROM commercial_aims WHERE ID = '" . $aim->aimID . "'", ARRAY_A)[0];
                                                            $a = $a . '#' . $oa['aimRef'] . ', ';
                                                        }
                                                    ?>
                                                        <option value="<?php echo $list; ?>"><?php echo $cCourse->courseName ?> (commercial)</option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </div>

                        <div class="form-group row mb-5">
                            <div class="col-sm-9">
                                <button type="submit" name="add_course" value="add_course" class="btn btn-info btn-lg waves-effect waves-light">Add &amp; Continue</button> <a href="view-learner.php"><button type="button" class="btn btn-danger btn-lg">Cancel</button></a>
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