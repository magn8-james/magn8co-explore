<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_course'] == 'add_course') 
{
    $course_name = isset($_POST['course_name']) ? addslashes($_POST['course_name']) : "";
    $course_description = isset($_POST['course_description']) ? addslashes($_POST['course_description']) : "";
    $course_length = isset($_POST['course_length']) ? addslashes($_POST['course_length']) : "";
    $otjHours = isset($_POST['otjHours']) ? addslashes($_POST['otjHours']) : "";

    $inserted = $scdb->insert('eps_courses', 
    [
        'courseName' => $_POST['course_name'], 
        'courseDescription' => $_POST['course_description'], 
        'courseLength' => $_POST['course_length'], 
        'otjHours' => $_POST['otjHours']
    ]);
    $getID = $scdb->get_results("SELECT * FROM eps_courses WHERE courseName = '" . $_POST['course_name'] . "' ORDER BY ID DESC", ARRAY_A)[0];

    session_start();
    $_SESSION['ccid'] = $getID['ID'];

    header('Location: view-eps-course.php?ccid=' . $_SESSION['ccid']);
}
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<body class="horizontal-nav skin-megna fixed-layout">
<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css"/>
<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<div class="preloader">
    <div class="loader">
        <div class="loader__figure"></div>
        <p class="loader__label">Build a Course</p>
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
                    <h2 class="text-themecolor w600">Build a Course</h2>
                </div>
                <div class="col-md-7 align-self-center text-right">
                    <div class="d-flex justify-content-end align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item"><a href="eps-courses.php">All Courses</a></li>
                            <li class="breadcrumb-item active">Build a Course</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!--- PAGE CONTENT --->
            <div class="row">
                <div class="col-12 col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Course Details</h4>
                            <form class="form-horizontal p-t-20" method="post">
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label for="email_address" class="col-sm-12 control-label">Course Name</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                            <input type="text" name="course_name" class="form-control" id="Course Name" placeholder="Course Name">
                                        </div>
                                    </div>
                                </div>
								<div class="form-group row">
                                    <div class="col-sm-12">
                                        <label for="email_address" class="col-sm-12 control-label">Course Description</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                            <textarea name="course_description" class="form-control" rows="5" placeholder="Easy description of the course to be delivered"></textarea>
                                        </div>
                                    </div>
                                </div>  
								<div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="email_address" class="col-sm-12 control-label">Estimated Length in days</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                            <input type="number" class="form-control" name="course_length" placeholder="0">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="otjHours" class="col-sm-12 control-label">Required OTJ Hours</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                            <input type="number" class="form-control" name="otjHours" placeholder="0">
                                        </div>
                                    </div>
                                </div>  
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <div class="col-sm-9">
                                <button type="submit" name="add_course" value="add_course" class="btn btn-info btn-lg waves-effect waves-light">Create &amp; Continue</button>
                                <a href="our-courses.php">
                                    <button type="button" class="btn btn-secondary btn-lg">Cancel</button>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card bg-dark">
                        <div class="card-body">
                            <h4 class="card-title section_title">Information</h4>
                            <p>When building a new course please provide a name and description with as much detail as possible.</p>
                            <p>After creating the course, you will be able to add modules and timelines.</p>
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