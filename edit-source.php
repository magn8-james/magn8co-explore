<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$sid = isset($_GET['id']) ? $_GET['id'] : 0;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_user'] == 'add_user') {

    $courseType = isset($_POST['courseType']) ? $_POST['courseType'] : '';
    $cohortID = isset($_POST['cohortID']) ? $_POST['cohortID'] : 0;
    $courseID = isset($_POST['courseID']) ? $_POST['courseID'] : 0;
    $catID = isset($_POST['category']) ? $_POST['category'] : '';
    $campaign = isset($_POST['campaign']) ? addslashes($_POST['campaign']) : "";

    $updated = $scdb->query("UPDATE lead_sources SET 
    source = '" . $_POST['source_name'] . "',
    categoryID = '" . $catID . "',
    campaignID = '" . $campaign . "',
    courseType = '" . $courseType . "',
    courseID = '" . $courseID . "',
    cohortID = '" . $cohortID . "'
    WHERE ID = '" . $sid . "';");

    header('Location: view-sources.php');
}
$source = $scdb->get_results("SELECT * FROM lead_sources WHERE ID = $sid", ARRAY_A)[0];
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Edit Source</p>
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
                        <h2 class="text-themecolor w600">Edit Source</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="view-sources.php">View Sources</a></li>
                                <li class="breadcrumb-item active">Edit Source</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Source Details</h4>
                                <form class="form-horizontal" method="post">
                                    <div class="form-group row mb-0">
                                        <div class="col-sm-6">
                                            <label for="first_name" class="col-sm-3 control-label">Source Name*</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-cloud-alt"></i></span></div>
                                                <input type="text" name="source_name" class="form-control" id="first_name" value="<?php echo $source['source']; ?>" placeholder="eg. Facebook" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="userlevel" class="col-sm-3 control-label">Source Category*</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <select name="category" id="category" class="form-control" required>
                                                    <option value="" selected>please select...</option>
                                                    <?php
                                                    $cats = $scdb->get_results("SELECT * FROM source_types ORDER BY source_type ASC");
                                                    foreach ($cats as $cat) { ?>
                                                        <option value="<?php echo $cat->ID; ?>" <?php if ($cat->ID == $source['categoryID']) { ?>selected<?php } ?>><?php echo $cat->source_type; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="userlevel" class="control-label mt-3">Campaign</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <select name="campaign" class="form-control">
                                                    <option value="" selected>please select...</option>
                                                    <?php
                                                    $campaigns = $scdb->get_results("SELECT * FROM recruiting_campaigns ORDER BY ID ASC");
                                                    foreach ($campaigns as $campaign) {
                                                    ?>
                                                        <option value="<?php echo $campaign->ID; ?>" <?php echo $source['campaignID'] == $campaign->ID ? "selected" : null; ?>><?php echo $campaign->name; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="courseID" class="control-label mt-3">Linked Course</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <select name="courseID" class="form-control" id="course-select">
                                                    <option value="" selected>--- Please Select ---</option>
                                                    <?php
                                                    $ESFAcourses = $scdb->get_results("SELECT * FROM courses WHERE active = 1 ");
                                                    $commercialCourses = $scdb->get_results("SELECT * FROM commercial_courses WHERE active = 1");
                                                    foreach ($ESFAcourses as $ESFAcourse) {
                                                        $selected = $ESFAcourse->ID == $source['courseID'] ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $ESFAcourse->ID; ?>" data-courseType="ESFA" <?php echo $selected; ?>>
                                                            <?php echo $ESFAcourse->displayName . "(ESFA)"; ?>
                                                        </option>
                                                    <?php } ?>
                                                    <?php
                                                    foreach ($commercialCourses as $commercialCourse) {
                                                        $selected = $commercialCourse->ID == $source['courseID'] ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $commercialCourse->ID; ?>" data-courseType="Commercial" <?php echo $selected; ?>>
                                                            <?php echo $commercialCourse->courseName . "(Commercial Course)"; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>

                                                <input name="courseType" class="hidden" id="hiddenCourseType" type="text" value="<?php echo $source['courseType']; ?>">


                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6" id="cohort-select-container" style="<?php echo $source['cohortID'] ? 'display:block;' : 'display:none;'; ?>">
                                            <label for="cohortID" class="control-label mt-3">Linked Cohort</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                </div>
                                                <select name="cohortID" class="form-control" id="cohort-select">
                                                    <option value="" selected>--- Please Select ---</option>
                                                    <?php
                                                    // If cohorts are available on page load, display them
                                                    $cohorts = $scdb->get_results("SELECT * FROM cohorts WHERE courseID = '{$source['courseID']}'", ARRAY_A);
                                                    foreach ($cohorts as $cohort) {
                                                        $selected = $cohort['ID'] == $source['cohortID'] ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $cohort['ID']; ?>" <?php echo $selected; ?>>
                                                            <?php echo $cohort['cohortName']; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>




                            </div>
                            <div class="form-group row mb-5 mr-2 justify-content-end">
                                <div class="col-sm-9 text-right">
                                    <a href="view-sources.php">
                                        <button type="button" class="btn btn-secondary btn-lg mr-2">Cancel</button>
                                    </a>
                                    <button type="submit" name="add_user" value="add_user" class="btn btn-danger btn-lg">Edit Source</button>
                                </div>
                            </div>
                        </div>

                        <script>
                            $(document).ready(function() {
                                // Function to fetch cohorts based on the selected course
                                function fetchCohorts(selectedCourse, courseType) {
                                    // Make AJAX request to fetch cohorts
                                    $.ajax({
                                        url: 'fetch-cohorts.php',
                                        type: 'POST',
                                        data: {
                                            courseID: selectedCourse,
                                            courseType: courseType
                                        },
                                        success: function(response) {
                                            // Clear and populate the cohort dropdown with the response data
                                            $('#cohort-select').empty();
                                            $('#cohort-select').append('<option value="" selected>--- Please Select ---</option>');
                                            $('#cohort-select').append(response);

                                            // If cohortID is preloaded, set it in the dropdown
                                            var preloadedCohortID = "<?php echo $source['cohortID']; ?>";
                                            if (preloadedCohortID != "") {
                                                $('#cohort-select').val(preloadedCohortID);
                                            }
                                        },
                                        error: function(xhr, status, error) {
                                            console.log('AJAX Error:', error);
                                        }
                                    });
                                }

                                // Check if courseID is not empty on page load
                                var selectedCourse = $('#course-select').val();
                                if (selectedCourse != "") {
                                    // Set the courseType based on the selected course's data attribute
                                    var courseType = $('#course-select option:selected').attr('data-courseType');
                                    $('#hiddenCourseType').val(courseType);

                                    // Show the cohort select if course is selected
                                    $('#cohort-select-container').show();
                                    $('#cohort-select').attr('required', 'required');

                                    // Fetch cohorts on page load if a course is already selected
                                    fetchCohorts(selectedCourse, courseType);
                                }

                                // Event listener for course select change
                                $('#course-select').change(function() {
                                    var selectedCourse = $(this).val();
                                    var courseType = $('#course-select option:selected').attr('data-courseType');
                                    $('#hiddenCourseType').val(courseType);

                                    if (selectedCourse != "") {
                                        $('#cohort-select-container').show();
                                        $('#cohort-select').attr('required', 'required');

                                        // Fetch cohorts on course change
                                        fetchCohorts(selectedCourse, courseType);
                                    } else {
                                        $('#cohort-select-container').hide();
                                        $('#cohort-select').removeAttr('required');
                                        $('#hiddenCourseType').val("");
                                    }
                                });
                            });
                        </script>




                        </form>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h3>Information</h3>
                                <p>To add a new source to the system, fill in the source name to the left, the system will then generate a new weblink to use for that source.</p>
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
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
</body>

</html>