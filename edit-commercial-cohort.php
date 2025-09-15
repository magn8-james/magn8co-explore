<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
include 'load.php';
session_start();
$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;
$cohort = $scdb->get_row("SELECT * FROM commercial_course_cohorts WHERE ID = $cid", ARRAY_A);
$tcid = $cohort['courseID'];
$tc = $scdb->get_results("SELECT * FROM commercial_courses WHERE ID = '".$tcid."'", ARRAY_A)[0];
$aimCnt = $scdb->get_var("SELECT COUNT(*) FROM commercial_course_aims WHERE courseID = '".$tcid."'");
$cohortAims = $scdb->get_results("SELECT * FROM commercial_cohort_aims WHERE cohortID = '".$cid."'", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['edit_cohort'] == 'edit_cohort') {
	$empID = isset($_POST['empID']) ? $_POST['empID'] : 0;
	$jcID = isset($_POST['jcID']) ? $_POST['jcID'] : 0;
    $updated = $scdb->query("UPDATE commercial_course_cohorts SET capacity = " . $_POST['capacity'] . ", cohortNumber = '" . $_POST['cohortNumber']. "', cohortLocation = '" . $_POST['cohortLocation'] . "', online = '" . $_POST['courseDelivery'] . "', empID = '" . $_POST['empID'] . "', jcID = '" . $_POST['jcID'] . "' WHERE ID = " . $cid . ";");
    $ch = $scdb->get_results("SELECT * FROM commercial_course_cohorts WHERE courseID = '" . $tcid . "' ORDER BY ID DESC", ARRAY_A)[0];
    for ($i = 1; $i <= count($cohortAims); $i++) {
        if ($_POST['postcode_' . $i] == 98 || $_POST['postcode_' . $i] == 99) {
            $po = $_POST['other_postcode_' . $i];
        } else {
            $po = '';
        }
        $updated = $scdb->query("UPDATE commercial_cohort_aims SET tutorID = " . $_POST['tutID_' . $i] . ", supportTutorID = " . $_POST['supTutID_' . $i] . ", plh = " . $_POST['plh_' . $i] . ", deliveryPostcode = '" . $_POST['postcode_' . $i] . "', postcodeOther = '" . $po . "', start_date = '" . $_POST['startDate_' . $i] . "', end_date = '" . $_POST['endDate_' . $i] . "' WHERE ID = " . $cohortAims[$i - 1]['ID'] . ";"); // There may be things in here that are broken/don't show. 
    }
    header('Location: view-commercial-course.php?ccid=' . $tcid);
}

/*
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['edit_cohort'] == 'edit_cohort') {
    $empID = isset($_POST['empID']) ? $_POST['empID'] : 0;
	$jcID = isset($_POST['jcID']) ? $_POST['jcID'] : 0;
    $updated = $scdb->query("UPDATE course_cohorts SET capacity = '".$_POST['capacity']."', cohortNumber = '".$_POST['cohortNumber']."', cohortLocation = '".$_POST['cohortLocation']."', online = '".$_POST['courseDelivery']."', empID = ".$_POST['empID']. ", jcID = ".$_POST['jcID']." WHERE cid = " . $cid . ";");
}
*/

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<body class="horizontal-nav skin-megna fixed-layout">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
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
                    <h2 class="text-themecolor w600"><?php echo $tc['courseName']; ?></h2>
                </div>
                <div class="col-md-7 align-self-center text-right">
                    <div class="d-flex justify-content-end align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item"><a href="our-courses.php">All Courses</a></li>
                            <li class="breadcrumb-item active">Build a Course</li>
                        </ol>
                    </div>
                </div>
            </div>

            <form class="form-horizontal p-t-20" method="post">
                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Edit a Cohort</h4>

                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="first_name" class="control-label">Course Capacity *</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-up"></i></span></div>
                                            <input type="text" name="capacity" class="form-control" id="capacity" value="<?php echo $cohort['capacity'];?>" placeholder="Maximum No. of Learners" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="first_name" class="control-label">Cohort Number*</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-hashtag"></i></span></div>
                                            <input type="text" name="cohortNumber" class="form-control" id="capacity" value="<?php echo $cohort['cohortNumber'];?>" placeholder="Cohort Number" required>
                                        </div>
                                    </div>
                                </div>
								
								<div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="first_name" class="control-label">Course Location</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                            <input type="text" name="cohortLocation" class="form-control" value="<?php echo $cohort['cohortLocation'];?>" id="capacity" placeholder="eg. Bury">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="first_name" class="control-label">Course Delivery *</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                            <select name="courseDelivery" id="delivery" class="form-control" required>
												<option value="">--- please select ---</option>
												<option value="1" <?php echo $cohort['online'] == 1 ? 'selected' : '';?>>Online Delivery</option>
												<option value="2" <?php echo $cohort['online'] == 2 ? 'selected' : '';?>>Classroom Delivery</option>
											</select>
											<script>
                                            $("#delivery").change(function() {
                                                if ($(this).val() == 1) {
                                                    $(".online").removeClass('hidden');
                                                } else {
                                                    $(".online").addClass('hidden');
                                                }  
                                            });
                                            </script>
                                        </div>
                                    </div>
                                </div>
								
								<div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="first_name" class="control-label">Related Employer</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                            <select name="empID" class="form-control">
												<option value="" selected>--- please select ---</option>
												<?php
                                                $employers = $scdb->get_results("SELECT * FROM employers WHERE active = '1'");
                                                foreach ($employers as $employer) {
                                                    ?>
                                                    <option value="<?php echo $employer->ID; ?>" <?php echo $employer->ID == $cohort['empID'] ? 'selected' : '';?>><?php echo $employer->companyName; ?></option>
                                                <?php } ?>
											</select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="first_name" class="control-label">Related Job Centre</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                            <select name="jcID" class="form-control">
												<option value="" selected>--- please select ---</option>
												<?php
                                                $job_centres = $scdb->get_results("SELECT * FROM job_centres WHERE active = '1'");
                                                foreach ($job_centres as $job_centre) {
                                                    ?>
                                                    <option value="<?php echo $job_centre->ID; ?>" <?php echo $job_centre->ID == $cohort['jcID'] ? 'selected' : '';?>><?php echo $job_centre->companyName; ?></option>
                                                <?php } ?>
											</select>
                                        </div>
                                    </div>
                                </div>

                                <?php
                                if ($aimCnt > 1) {
                                    ?>

                                    <div class="more_bg">
                                        This course contains <strong><?php echo $aimCnt; ?></strong> individual Learning Aims. Please add the following details for each Aim to create a new cohort.
                                    </div>

                                <?php }
                                $aims = $scdb->get_results("SELECT * FROM commercial_course_aims WHERE courseID = '" . $tcid . "'");
                                $i = 1;
                                foreach ($aims as $aim) {
                                    $ga = $scdb->get_results("SELECT * FROM commercial_aims WHERE ID = '" . $aim->aimID . "'", ARRAY_A)[0];
									$ca = $scdb->get_results("SELECT * FROM commercial_cohort_aims WHERE cohortID = '".$cid."' AND aimID = '" . $aim->aimID . "'", ARRAY_A)[0];
                                    ?>

                                    <h4 class="mt-4"><strong><?php echo $ga['aimRef'] . " - " . $ga['aimName']; ?></strong></h4>
                                    <input type="hidden" value="<?php echo $ga['ID']; ?>" name="aimID_<?php echo $i; ?>">
                                    <?php 
                                        if ($i > 1)
                                        {
                                    ?>
                                            <button type="button" class="btn btn-md btn-info" id="autofill_<?php echo $i; ?>">Autofill Details</button>
                                    <?php
                                        }
                                    ?>
                                    <div class="form-group row mt-3">
                                        <div class="col-sm-6">
                                            <label for="first_name" class="control-label">Start Date *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" name="startDate_<?php echo $i ?>" class="form-control" id="startDate" value="<?php echo $ca['start_date'];?>" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="first_name" class="control-label">End Date *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" name="endDate_<?php echo $i ?>" class="form-control" id="endDate" value="<?php echo $ca['end_date'];?>" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="first_name" class="control-label">Tutor</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <select name="tutID_<?php echo $i ?>" class="form-control">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php
                                                    $tuts = $scdb->get_results("SELECT a.* FROM accounts a LEFT JOIN account_roles ar ON a.ID = ar.accountID WHERE ar.roleID = '3'");
                                                    foreach ($tuts as $tut) {
                                                        ?>
                                                        <option value="<?php echo $tut->ID; ?>" <?php echo $tut->ID == $ca['tutorID'] ? 'selected' : '';?>><?php echo $tut->firstName . " " . $tut->lastName; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="first_name" class="control-label">Support Tutor</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-crosshairs"></i></span></div>
                                                <select name="supTutID_<?php echo $i ?>" class="form-control">
                                                    <option value="" selected>--- please select ---</option>
													<?php
                                                    $sup_tuts = $scdb->get_results("SELECT a.* FROM accounts a LEFT JOIN account_roles ar ON a.ID = ar.accountID WHERE ar.roleID = '4'");
                                                    foreach ($sup_tuts as $sup) {
                                                        ?>
                                                        <option value="<?php echo $sup->ID; ?>" <?php echo $sup->ID == $ca['supportTutorID'] ? 'selected' : '';?>><?php echo $sup->firstName . " " . $sup->lastName; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
								
									<div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="first_name" class="control-label">Planned Learning Hours</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <input type="number" step="0.01" class="form-control" name="plh_<?php echo $i ?>" value="<?php echo $ca['plh'];?>" placeholder="eg. 21.5" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="first_name" class="control-label">Delivery Postcode *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-crosshairs"></i></span></div>
                                                <select name="postcode_<?php echo $i ?>" class="form-control" id="postcode_<?php echo $i ?>">
                                                    <option value="" selected>--- please select ---</option>
													<option class="<?php if($cohort['online']!=1){?>hidden<?php } ?> online" value="ZZ99 9ZZ">ZZ99 9ZZ</option>
                                                    <option value="98">At Learners Workplace</option>
                                                    <?php
                                                    $asscs = $scdb->get_results("SELECT * FROM venues WHERE active = '1'");
                                                    foreach ($asscs as $assc) {
                                                        ?>
                                                        <option value="<?php echo $assc->ID; ?>" <?php echo $assc->ID == $ca['deliveryPostcode'] ? 'selected' : '';?>><?php echo $assc->venueName; ?></option>
                                                    <?php } ?>
                                                    <option value="99">Other</option>
                                                </select>
                                            </div>
                                            <script>
                                                $("#postcode_<?php echo $i?>").change(function () {
                                                    if ($(this).val() == 98 || $(this).val() == 99) {
                                                        $("#other_<?php echo $i?>").removeClass('hidden');
                                                    } else {
                                                        $("#other_<?php echo $i?>").addClass('hidden');
                                                    }
                                                });
                                            </script>
                                            <div id="other_<?php echo $i ?>" class="hidden">
                                                <label for="other_title" class="col-sm-12 mt-3 control-label">Enter Delivery Postcode</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                    <input type="text" name="other_postcode_<?php echo $i ?>" class="form-control" value="<?php echo $ca['postcodeOther'];?>" id="other_postcode" placeholder="Delivery Postcode">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        $(document).ready(function() 
                                        {
                                            $("#autofill_<?php echo $i; ?>").click(function ()
                                            {
                                                var start = $("input[name=startDate_1]").val();
                                                var end = $("input[name=endDate_1]").val();
                                                var tut = $("select[name=tutID_1]").val();
                                                var supTut = $("select[name=supTutID_1]").val();
                                                var plh = $("input[name=plh_1]").val();
                                                var postcode = $("select[name=postcode_1]").val();
                                             

                                                $("input[name=startDate_<?php echo $i; ?>]").val(start);
                                                $("input[name=endDate_<?php echo $i; ?>]").val(end);
                                                $("select[name=tutID_<?php echo $i; ?>]").val(tut);
                                                $("select[name=supTutID_<?php echo $i; ?>]").val(supTut);
                                                $("input[name=plh_<?php echo $i; ?>]").val(plh);
                                                $("select[name=postcode_<?php echo $i; ?>]").val(postcode);
                                            });
                                        });
                                    </script>

                                    <?php $i++;
                                } ?>


                                    <div class="form-group row mt-4">
                                        <div class="col-sm-9">
                                            <button type="submit" name="edit_cohort" value="edit_cohort" class="btn btn-info btn-lg waves-effect waves-light">Edit Cohort</button>
                                            <a href="view-commercial-course.php?ccid=<?php echo $tcid; ?>">
                                                <button type="button" class="btn btn-secondary btn-lg">Cancel</button>
                                            </a>
                                        </div>
                                    </div>
                            </div>
                        </div>

            </form>
        </div>
        <div class="col-12 col-md-4">
            <div class="card bg-dark">
                <div class="card-body">
                    <h4 class="card-title section_title">Information</h4>
                    <p>Fill out the form to edit Cohort details.</p>
                    <p>All inputs marked with * require a value.</p>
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