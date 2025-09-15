<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
session_start();
$cid = $_GET['cid'] ?? 0;
$cohort = $scdb->get_row("SELECT * FROM course_cohorts WHERE ID = $cid", ARRAY_A);

$tcid = $cohort['courseID'];

$tc = $scdb->get_results("SELECT * FROM courses WHERE ID = '".$tcid."'", ARRAY_A)[0];
$aimCnt = $scdb->get_var(	"SELECT COUNT(*) FROM course_aims WHERE courseID = '".$tcid."'");

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_cohort'] == 'add_cohort') {
   	$inserted = $scdb->insert('course_cohorts', ['courseID' => $tcid, 'capacity' => $_POST['capacity'], 'cohortNumber' => $_POST['cohortNumber'], 'sof' => $_POST['sof']]);
	$ch = $scdb->get_results("SELECT * FROM course_cohorts WHERE courseID = '".$tcid."' ORDER BY ID DESC", ARRAY_A)[0];
	for($i=1; $i<=$aimCnt; $i++){
		if($_POST['postcode_'.$i] == 98 || $_POST['postcode_'.$i] == 99){
			$po = $_POST['other_postcode_'.$i];
		} else {
			$po = '';
		}
		$inserted = $scdb->insert('cohort_aims',['cohortID' => $ch['ID'], 'aimID' => $_POST['aimID_'.$i], 'tutorID' => $_POST['tutor_'.$i], 'deliveryPostcode' => $_POST['postcode_'.$i], 'postcodeOther' => $po, 'start_date' => $_POST['startDate_'.$i], 'end_date' => $_POST['endDate_'.$i]]);
	}
	header('Location: view-course.php?tcid='.$tcid);
}
get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
		<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
	<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
		
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Build a Course</p>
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
                        <h2 class="text-themecolor w600"><?php echo $tc['courseName'];?></h2>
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
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
								<h4 class="card-title section_title">Add a Cohort</h4>
								
                                <form class="form-horizontal p-t-20" method="post">
									<div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">Course Capacity *</label> 
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-arrow-up"></i></span></div>
                                                <input type="text" name="capacity" class="form-control" id="capacity" placeholder="Maximum No. of Learners" required value="<?php echo $cohort['capacity'];?>">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	&nbsp;
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="first_name" class="control-label">Cohort Name*</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-hashtag"></i></span></div>
                                                <input type="text" name="cohortNumber" class="form-control" id="capacity" value="<?php echo $cohort['cohortNumber']; ?>" placeholder="Cohort Number" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="first_name" class="control-label">Source of Funding</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                <select name="sof" class="form-control" required>
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php
                                                    $funders = $scdb->get_results("SELECT * FROM funders", ARRAY_A);
                                                    foreach ($funders as $funder) {
                                                    ?>
                                                        <option value="<?php echo $funder['ID']; ?>" <?php echo $funder['ID'] == $cohort['sof'] ? 'selected' : null; ?>><?php echo $funder['sofName']; ?></option>
                                                    <?php }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
									
									<?php
									if($aimCnt > 1){?>
									
									<div class="more_bg">
                                        This course contains <strong><?php echo $aimCnt;?></strong> individual Learning Aims. Please add the following details for each Aim to create a new cohort.
                                    </div>
										
									<?php }
									$aims = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '".$cid."'");
									$i = 1;
									foreach ($aims as $aim){
										$ga = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '".$aim->aimID."'", ARRAY_A)[0];
									?>
									
									<h4 class="mt-4"><strong><?php echo $ga['aimRef']." - ".$ga['aimName'];?></strong></h4>
									<input type="hidden" value="<?php echo $ga['ID'];?>" name="aimID_<?php echo $i;?>">
									<div class="form-group row mt-3">
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">Start Date *</label>  
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" name="startDate_<?php echo $i?>" class="form-control" id="startDate" required value="<?php echo $aim->start_date;?>">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">End Date *</label>  
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" name="endDate_<?php echo $i?>" class="form-control" id="endDate" required value="<?php echo $aim->end_date;?>">
                                            </div>
                                        </div>
                                    </div>
									
									<div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">Tutor</label>  
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <select name="tutor_<?php echo $i?>" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													$tuts = $scdb->get_results("SELECT * FROM accounts WHERE roleID = '3'");
													foreach ($tuts as $tut){ ?>
													<option value="<?php echo $tut->ID;?>" <?php echo $tut->ID == $aim->tutorID ? 'selected' : '';?>><?php echo $tut->firstName." ".$tut->lastName;?></option>
													<?php } ?>
												</select>
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	<label for="first_name" class="control-label">Delivery Postcode *</label>  
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-crosshairs"></i></span></div>
                                                <select name="postcode_<?php echo $i?>" class="form-control" id="postcode_<?php echo $i?>">
													<option value="" selected>--- please select ---</option>
													<option value="98">At Learners Workplace</option>
													<?php
													$asscs = $scdb->get_results("SELECT * FROM assessment_centres WHERE active = '1'");
													foreach ($asscs as $assc){?>
													<option value="<?php echo $assc->ID;?>" <?php echo $assc->ID == $aim->deliveryPostcode ? 'selected' : '';?>><?php echo $assc->name;?></option>
													<?php } ?>
													<option value="99" <?php echo 98 <= $aim->deliveryPostcode ? 'selected' : '';?>>Other</option>
												</select>												
                                            </div>
											<script>
                                            $("#postcode_<?php echo $i?>").change(function() {
                                                if ($(this).val() == 98 || $(this).val() == 99) {
                                                    $("#other_<?php echo $i?>").removeClass('hidden');
                                                } else {
                                                    $("#other_<?php echo $i?>").addClass('hidden');
                                                }  
                                            });
                                            </script>
											<div id="other_<?php echo $i?>" class="<?php echo $aim->deliveryPostcode >= 98 ? '' : 'hidden';?>">
                                                <label for="other_title" class="col-sm-12 mt-3 control-label">Enter Delivery Postcode</label>  
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                    <input type="text" name="other_postcode_<?php echo $i?>" class="form-control" id="other_postcode" placeholder="Delivery Postcode" value="<?php echo $aim->postcodeOther;?>">
                                                </div>
											</div>
                                        </div>
                                    </div>
									
									<?php $i++; } ?>
									
									
								</div>
							</div>	
							<div class="form-group row mt-4">
                                <div class="col-sm-9">
                                    <button type="submit" name="add_cohort" value="add_cohort" class="btn btn-info btn-lg waves-effect waves-light">Add Cohort</button> <a href="our-courses.php"><button type="button" class="btn btn-danger btn-lg">Skip</button></a>
                                </div>
                            </div>
                        </form>
                    </div>
					<div class="col-12 col-md-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h4 class="card-title section_title">Information</h4>
								<p>When building a new course for offering, follow the next 3 steps.</p>
								<p><strong>STEP 1: </strong> Create Course name and choose Source of funding.</p>
								<p><strong>STEP 2: </strong> Choose the Learning Aim(s) - can choose multiple.</p>
								<p><strong>STEP 3: </strong> Create a Cohort (can be skipped and added later).</p>
							</div>
						</div>
					</div>
                </div>
            </div>
        </div>
		
		

        <footer class="footer">
            <?php include("inc/footer-text.php");?>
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
    <script>
        $(document).ready(function() {
            $('select[name="sof"]').change(function() {
                var sofID = $(this).val();
                if (sofID) {
                    $.ajax({
                        type: 'POST',
                        url: 'fetch_sub_categories.php',
                        data: {
                            sofID: sofID
                        },
                        success: function(html) {
                            $('select[name="sub_category"]').html(html);
                        }
                    });
                } else {
                    $('select[name="sub_category"]').html('<option value="">--- please select ---</option>');
                }
            });
        });
    </script>
</body>

</html>