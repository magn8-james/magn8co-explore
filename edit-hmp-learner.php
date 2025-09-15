<?php
include 'load.php'; 
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;
$pid = isset($_GET['pid']) ? $_GET['pid'] : 0;
$learner = $scdb->get_row("SELECT * FROM prison_leads WHERE ID = '" . $id . "';");

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['editLearner'] == 'editLearner') 
{
    $firstName = isset($_POST['firstName']) ? $_POST['firstName'] : "";
    $lastName = isset($_POST['lastName']) ? $_POST['lastName'] : "";
    $prison = isset($_POST['prison']) ? $_POST['prison'] : 0;
    $address1 = isset($_POST['address1']) ? $_POST['address1'] : "";
    $address2 = isset($_POST['address2']) ? $_POST['address2'] : "";
    $address3 = isset($_POST['address3']) ? $_POST['address3'] : "";
    $postcode = isset($_POST['postcode']) ? $_POST['postcode'] : "";
    $emailAddress = isset($_POST['email']) ? $_POST['email'] : "";
    $tel = isset($_POST['tel']) ? $_POST['tel'] : "";
    $gender = isset($_POST['gender']) ? $_POST['gender'] : "";
    $dob = isset($_POST['dob']) ? $_POST['dob'] : "";
    $ni = isset($_POST['ni']) ? $_POST['ni'] : "";
    $license = isset($_POST['license']) ? $_POST['license'] : "";
    $vehicle = isset($_POST['vehicle']) ? $_POST['vehicle'] : "";
    $served = isset($_POST['served']) ? $_POST['served'] : "";
    $cv = isset($_POST['cv']) ? $_POST['cv'] : "";
    $unable = isset($_POST['unable']) ? $_POST['unable'] : "";
    $unableInfo = isset($_POST['unableInfo']) ? $_POST['unableInfo'] : "";
    $health = isset($_POST['health']) ? $_POST['health'] : "";
    $releaseDate = isset($_POST['releaseDate']) ? $_POST['releaseDate']: "";
    $releaseArea = isset($_POST['releaseArea']) ? $_POST['releaseArea'] : "";
    $releaseType = isset($_POST['releaseType']) ? $_POST['releaseType'] : "";
    $licenseRestrictions = isset($_POST['licenseRestrictions']) ? $_POST['licenseRestrictions'] : "";
    $otherQuals = isset($_POST['otherQuals']) ? $_POST['otherQuals'] : "";
    $workDelay = isset($_POST['workDelay']) ? $_POST['workDelay'] : "";
    $careerGoals = isset($_POST['careerGoals']) ? $_POST['careerGoals'] : "";
    $scdb->query("UPDATE prison_leads SET 
        firstName = '" .  $firstName . "',
        lastName = '" . $lastName . "',
        prison = '" . $prison . "',
        address1 = '" . $address1 . "',
        address2 = '" . $address2 . "',
        address3 = '" . $address3 . "',
        postcode = '" . $postcode . "',
        emailAddress = '" . $emailAddress . "',
        tel = '" . $tel . "',
        gender = '" . $gender . "',
        dob = '" . $dob . "',
        ni = '" . $ni . "',
        license = '" . $license . "',
        vehicle = '" . $vehicle . "',
        served = '" . $served . "',
        cv = '" . $cv . "',
        unable = '" . $unable . "',
        unableInfo = '" . $unableInfo . "',
        health = '" . $health . "',
        releaseDate = '" . $releaseDate . "',
        releaseArea = '" . $releaseArea . "',
        releaseType = '" . $releaseType . "',
        licenseRestrictions = '" . $licenseRestrictions . "',
        otherQuals = '" . $otherQuals . "',
        workDelay = '" . $workDelay . "',
        careerGoals = '" . $careerGoals . "'
        WHERE ID = " . $id . ";
    ");
    header("Location: view-hmp-learner.php?ccid=" . $ccid . "&pid=" . $pid . "&ccid=" . $ccid . "&cid=" . $cid . "&id=" . $id);
}
get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
	<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
    <link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css"/>
    <body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Edit HMP Learner</p>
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
                    if ($ccid != "")
                    {
                        $crumbs = array("Home=index.php", "HMP Courses=prison-courses.php", "View Course=view-prison-course.php?ccid=" . $cid, "View Cohort=view-prison-cohort.php?cid=" . $cid . "&ccid=" . $ccid, "View Learner=view-hmp-learner.php?ccid=" . $ccid . "&id=" . $id, "Edit Learner");
                    }
                    else if ($pid != "")
                    {
                        $crumbs = array("Home=index.php", "Prisons=prisons.php", "View Prison=view-prison.php?pid=" . $pid, "View Learner=view-hmp-learner.php?pid=" . $pid . "&id=" . $id, "Edit Learner");
                    }
                    else
                    {
                        $crumbs = array("Home=index.php", "View HMP Learners=prison-learners.php", "View Learner=view-hmp-learner.php?id=" . $id, "Edit Learner");
                    }
                    echo get_breadcrumbs($learner->firstName . " " . $learner->lastName, $crumbs); 
                ?> 
				
				<!--- PAGE CONTENT --->
				
				<div class="row mt-2">
                    <div class="col-12 col-md-8">    
                        <form method="POST">
                            <div class="card mb-2">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Edit learner</h4>
                                    <div class="form-group row mt-1">
                                        <div class="col-sm-6">
                                            <label for="firstName" class="control-label mb-0"><strong>First Name</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <input type="text" class="form-control" name="firstName" value="<?php echo $learner->firstName; ?>" placeholder="First Name...">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="lastName" class="control-label mb-0"><strong>Last Name</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <input type="text" class="form-control" name="lastName" value="<?php echo $learner->lastName; ?>" placeholder="Last Name...">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row mt-1">
                                        <div class="col-sm-6">
                                            <label for="prison" class="control-label mb-0"><strong>Prison</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <select name="prison" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <?php 
                                                        $prisons = $scdb->get_results("SELECT * FROM prisons WHERE active = 1;");
                                                        foreach ($prisons as $prison)
                                                        {
                                                    ?>
                                                            <option value="<?php echo $prison->ID ?>" <?php echo $learner->prison == $prison->ID ? "Selected" : null; ?>><?php echo $prison->prisonName; ?></option>
                                                    <?php
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="address1" class="control-label mb-0"><strong>Address Line 1</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <input type="text" class="form-control" name="address1" value="<?php echo $learner->address1; ?>" placeholder="Address Line 1...">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="address2" class="control-label mb-0"><strong>Address Line 2</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <input type="text" class="form-control" name="address2" value="<?php echo $learner->address2; ?>" placeholder="Address Line 2...">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="address3" class="control-label mb-0"><strong>Address Line 3</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <input type="text" class="form-control" name="address3" value="<?php echo $learner->address3; ?>" placeholder="Address Line 3...">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="postcode" class="control-label mb-0"><strong>Postcode</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <input type="text" class="form-control" name="postcode" value="<?php echo $learner->postcode; ?>" placeholder="Postcode...">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="email" class="control-label mb-0"><strong>Email Address</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                                <input type="text" class="form-control" name="email" value="<?php echo $learner->emailAddress; ?>" placeholder="Email Address...">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label mb-0"><strong>Phone Number</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                                <input type="text" class="form-control" name="tel" value="<?php echo $learner->tel; ?>" placeholder="Phone Number...">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="gender" class="control-label mb-0"><strong>Gender</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-venus-mars"></i></span></div>
                                                <select name="gender" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="Male" <?php echo $learner->gender == "Male" ? 'Selected' : null; ?>>Male</option>
                                                    <option value="Female" <?php echo $learner->gender == "Female" ? 'Selected' : null; ?>>Female</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="dob" class="control-label mb-0"><strong>DOB</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <input type="date" class="form-control" name="dob" value="<?php echo $learner->dob; ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="ni" class="control-label mb-0"><strong>National Insurance Number</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-hashtag"></i></span></div>
                                                <input type="text" class="form-control" name="ni" value="<?php echo $learner->ni; ?>" placeholder="National Insurance Number...">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="license" class="control-label mb-0"><strong>Full Driving License?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard-list"></i></span></div>
                                                <select name="license" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="Yes" <?php echo $learner->license == "Yes" ? 'Selected' : null; ?>>Yes</option>
                                                    <option value="No" <?php echo $learner->license == "No" ? 'Selected' : null; ?>>No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="vehicle" class="control-label mb-0"><strong>Access to a vehicle?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-car"></i></span></div>
                                                <select name="vehicle" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="Yes" <?php echo $learner->vehicle == "Yes" ? 'Selected' : null; ?>>Yes</option>
                                                    <option value="No" <?php echo $learner->vehicle == "No" ? 'Selected' : null; ?>>No</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="served" class="control-label mb-0"><strong>Have you served in the armed forces?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-peace"></i></span></div>
                                                <select name="served" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="Yes" <?php echo $learner->served == "Yes" ? 'Selected' : null; ?>>Yes</option>
                                                    <option value="No" <?php echo $learner->served == "No" ? 'Selected' : null; ?>>No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="cv" class="control-label mb-0"><strong>Do you have a CV?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard-list"></i></span></div>
                                                <select name="cv" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="Yes" <?php echo $learner->cv == "Yes" ? 'Selected' : null; ?>>Yes</option>
                                                    <option value="No" <?php echo $learner->cv == "No" ? 'Selected' : null; ?>>No</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="unable" class="control-label mb-0"><strong>Any days you are unable to work?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <select name="unable" class="form-control" id="unable">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="Yes" <?php echo $learner->unable == "Yes" ? 'Selected' : null; ?>>Yes</option>
                                                    <option value="No" <?php echo $learner->unable == "No" ? 'Selected' : null; ?>>No</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row <?php $learner->unable != "Yes" ? "hidden" : null; ?>" id="unableInfo">
                                        <div class="col-sm-12">
                                            <label for="unableInfo" class="control-label mb-0"><strong>What days can you not work?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="unableInfo" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $learner->unableInfo; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="health" class="control-label mb-0"><strong>Health conditions / Disabilities</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-briefcase-medical"></i></span></div>
                                                <textarea name="health" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $learner->health; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="releaseDate" class="control-label mb-0"><strong>Release Date</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <input type="date" class="form-control" name="releaseDate" value="<?php echo $learner->releaseDate; ?>">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="releaseArea" class="control-label mb-0"><strong>Release Area</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="releaseArea" value="<?php echo $learner->releaseArea; ?>" placeholder="Release Area...">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="releaseType" class="control-label mb-0"><strong>Release into AP or Home?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <select name="releaseType" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="AP" <?php echo $learner->releaseType == "AP" ? 'Selected' : null; ?>>AP</option>
                                                    <option value="Home" <?php echo $learner->releaseType == "Home" ? 'Selected' : null; ?>>Home</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="workDelay" class="control-label mb-0"><strong>How long after release to start work?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <input type="text" class="form-control" name="workDelay" value="<?php echo $learner->workDelay; ?>" placeholder="Delay before starting work...">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="licenseRestrictions" class="control-label mb-0"><strong>Any License Restrictions?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-id-card"></i></span></div>
                                                <textarea name="licenseRestrictions" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $learner->licenseRestrictions; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="otherQuals" class="control-label mb-0"><strong>Other Quals completed</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-graduation-cap"></i></span></div>
                                                <textarea name="otherQuals" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $learner->otherQuals; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="careerGoals" class="control-label mb-0"><strong>What are your career goals?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-briefcase"></i></span></div>
                                                <textarea name="careerGoals" rows="3" class="form-control" placeholder="Please give details here..."><?php echo $learner->careerGoals; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        $("#unable").change(function ()
                                        {
                                            if ($("#unable").val() == "Yes")
                                            {
                                                $("#unableInfo").removeClass("hidden");
                                            }
                                            else
                                            {
                                                $("#unableInfo").addClass("hidden");
                                            }
                                        });
                                    </script>
                                </div>
                            </div>
                            <button type="submit" name="editLearner" value="editLearner" class="btn btn-md btn-success mb-4">Edit Learner</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
		
		

        <footer class="footer">
            <?php include("inc/footer-text.php");?>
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
    $(function () {
        // For select 2
        $(".select2").select2();
        $('.dropify').dropify();

    });
</script>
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
</body>

</html>