<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$eid = isset($_GET['eid']) ? $_GET['eid'] : 0;
$jid = isset($_GET['jid']) ? $_GET['jid'] : 0;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_job'] == 'add_job') {
    $updated = $scdb->query("UPDATE jobs SET contractType = '" . $_POST['contractType'] . "', jobTitle = '" . $_POST['jobTitle'] . "', hpw = '" . $_POST['hpw'] . "', salaryRate = '" . $_POST['salaryRate'] . "', salary = '" . $_POST['salary'] . "', positionType = '" . $_POST['positionType'] . "', startDate = '" . $_POST['startDate'] . "', closeDate = '" . $_POST['closeDate'] . "', jobDescription = '" . addSlashes($_POST['jobDescription']) . "', positions = '" . $_POST['positions'] . "' WHERE ID = '" . $jid . "'");
    header('Location: view-job.php?eid=' . $eid . '&jid=' . $jid);
}
$j = $scdb->get_results("SELECT * FROM jobs WHERE ID = '" . $jid . "'", ARRAY_A)[0];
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
            <p class="loader__label">Add Job</p>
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
                        <h2 class="text-themecolor w600"><?php echo $j['jobTitle']; ?></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="job-board.php">Job Board</a></li>
                                <li class="breadcrumb-item active">Edit Job</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Job Details</h4>
                                <form class="form-horizontal p-t-20" method="post">
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="first_name" class="control-label">Job Title*</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-bookmark"></i></span></div>
                                                <input type="text" name="jobTitle" class="form-control" id="first_name" value="<?php echo $j['jobTitle'] ?>" placeholder="Job Title" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            &nbsp;
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="email_address" class="control-label">Job Description</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-bookmark"></i></span></div>
                                                <textarea class="form-control" rows="5" name="jobDescription" value="<?php echo $j['jobDescription'] ?>" placeholder="Job Description"><?php echo $j['jobDescription'] ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="first_name" class="control-label">Start Date</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" name="startDate" class="form-control" value="<?php echo $j['startDate'] ?>" id="startDate">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="first_name" class="control-label">Close Date</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" name="closeDate" class="form-control" value="<?php echo $j['closeDate'] ?>" id="closeDate">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="first_name" class="control-label">Available Positions</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-bookmark"></i></span></div>
                                                <input type="number" step="1" name="positions" class="form-control" value="<?php echo $j['positions'] ?>" id="positions" placeholder="ex. 3">
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Contract Details</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="username" class="control-label">Contract Type</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-bookmark"></i></span></div>
                                            <select name="contractType" class="form-control">
                                                <?php if ($j['contractType'] == "Permanent") { ?>
                                                    <option value="Permanent">Permanent</option>
                                                <?php } else if ($j['contractType'] == "Temporary") { ?>
                                                    <option value="Temporary">Temporary</option>
                                                <?php } else { ?>
                                                    <option value="" selected>--- please select ---</option>
                                                <?php } ?>
                                                <option value="Permanent">Permanent</option>
                                                <option value="Temporary">Temporary</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="username" class="control-label">Position Type</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-bookmark"></i></span></div>
                                            <select name="positionType" class="form-control">
                                                <option value="" <?= empty($j['positionType']) ? 'selected' : '' ?>>--- please select ---</option>
                                                <option value="Full Time" <?= $j['positionType'] == 'Full Time' ? 'selected' : '' ?>>Full Time</option>
                                                <option value="Part Time" <?= $j['positionType'] == 'Part Time' ? 'selected' : '' ?>>Part Time</option>
                                            </select>

                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="first_name" class="control-label">Hours Per Week</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-bookmark"></i></span></div>
                                            <input type="number" step="0.5" name="hpw" class="form-control" value="<?php echo $j['hpw'] ?>" id="hpw" placeholder="eg. 37.5">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="first_name" class="control-label">Salary Rate</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-bookmark"></i></span></div>
                                            <select name="salaryRate" class="form-control">
                                                <option value="" selected>--- Please Select ---</option>
                                                <option value="Hourly" <?php echo $j['salaryRate'] == "Hourly" ? 'selected' : null; ?>>Hourly</option>
                                                <option value="Weekly" <?php echo $j['salaryRate'] == "Weekly" ? 'selected' : null; ?>>Weekly</option>
                                                <option value="Monthly" <?php echo $j['salaryRate'] == "Monthly" ? 'selected' : null; ?>>Monthly</option>
                                                <option value="Yearly" <?php echo $j['salaryRate'] == "Yearly" ? 'selected' : null; ?>>Yearly</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="first_name" class="control-label">Salary</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-bookmark"></i></span></div>
                                            <input type="number" step="0.01" name="salary" class="form-control" value="<?php echo $j['salary']; ?>" id="salary" placeholder="eg. 10.25">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- <div class="card">
                           		<div class="card-body">										
									<h4 class="card-title">Sector</h4>
									<h6 class="card-subtitle">Choose which sector the job is most suitable to.</h6>
									<div class="d-flex flex-wrap">
										<?php
                                        // $sectors = $scdb->get_results("SELECT * FROM programmes WHERE active = 1 AND ((programme != 'Maths') AND (programme != 'English'))", ARRAY_A);
                                        // $programmes = unserialize($sectors['programme']);
                                        // foreach ($sectors as $i => $prog) { 
                                        ?>
                                            <div class="col-4">
                                                <label class="row align-items-center mt-4">
                                                    <div class="col-2 text-center">
                                                        <input type="checkbox" name="sector[]" class="jp-tick" value="<?php //echo $prog['ID']; 
                                                                                                                        ?>" <?php //echo in_array($prog['ID'], $programmes) ? 'checked' : '';
                                                                                                                                                    ?>>
                                                    </div>
                                                    <div class="col-9">
                                                        <span class="control-label"><?php //echo $prog['programme']; 
                                                                                    ?></span>
                                                    </div>
                                                </label>
                                            </div>
                                        <?php //} 
                                        ?>
                                    </div>
								</div>
							</div> -->
                        <div class="form-group row mb-5">
                            <div class="col-sm-9">
                                <button type="submit" name="add_job" value="add_job" class="btn btn-info btn-lg waves-effect waves-light">Save Job</button> <a href="job-board.php"><button type="button" class="btn btn-danger btn-lg">Cancel</button></a>
                            </div>
                        </div>
                        </form>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h3>Information</h3>
                                <p>To add a new job to the system, fill in the details to the left.</p>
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