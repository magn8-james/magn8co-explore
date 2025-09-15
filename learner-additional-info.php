<?php
include 'load.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
$cus = getCustomer();


// function logToLukesLog(...$values)
// {
//     //define the path to the log file in the root directory
//     $logFile = $_SERVER['DOCUMENT_ROOT'] . '/lukeTesting3.log';

//     //open the file for appending. If it doesn't exist, it will be created.
//     $fileHandle = fopen($logFile, 'a');

//     if ($fileHandle) {
//         //loop through each variable and write to the log file
//         foreach ($values as $value) {
//             //convert the variable to a readable string (for arrays/objects)
//             $output = print_r($value, true);
//             //write the output to the file, followed by a newline for separation
//             fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
//         }

//         //close the file after writing
//         fclose($fileHandle);
//     } else {
//         //if the file can't be opened, log an error to the default error log
//         error_log("Failed to open lukeTesting3.log for writing.");
//     }
// }


$csid =  isset($_GET['lcid']) ? $_GET['lcid'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_course'] == 'add_course') {
    $updated = $scdb->query("UPDATE learner_courses SET 
    status = '1',
     statusUpdate = '" . date('Y-m-d') . "',
     full_funding = '" . $_POST['full_funding'] . "',
     ldm = '" . $_POST['ldm'] . "',
     fam = '" . $_POST['fam'] . "' 
     WHERE ID = '" . $csid . "'");

    $cohortID = $scdb->get_var("SELECT cohortID FROM learner_courses WHERE ID = '" . $csid . "'");
    $aimIDs = $scdb->get_results("SELECT aimID FROM cohort_aims WHERE cohortID = '" .  $cohortID . "';");

    //var_dump($aimIDs);
    //for each aim insert into cohort aim results with the correct values 
    foreach ($aimIDs as $aim) {
        //insert into cohort aim results for each aim with a completion status of 1
        $startAndEndDate = $scdb->get_results("SELECT start_date, end_date FROM cohort_aims WHERE aimID = '" . $aim->aimID . "' AND cohortID = '" . $cohortID . "'");
        //var_dump($startAndEndDate);
        //make sure its for this cohortID and learnerID
        $inserted = $scdb->insert('cohort_aims_results', ['cohortID' => $cohortID, 'aimID' => $aim->aimID, 'learnerID' => $cus['ID'], 'compStatus' => 1, 'startDate' => strtotime($startAndEndDate[0]->start_date), 'endDate' => strtotime($startAndEndDate[0]->end_date)]);
    }
    header('Location: view-learner.php');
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
                                <h4 class="card-title section_title">STEP 3: Additional Information</h4>
                                <form class="form-horizontal p-t-20" method="post">

                                    <div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <label for="userlevel" class="col-sm-12 control-label">Full or Co-funding indicator: </label>
                                            <div class="row align-items-center">
                                                <select class="form-control" name="full_funding">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_FFI ORDER BY code ASC");
                                                    foreach ($statuses as $stat) { ?>
                                                        <option value="<?php echo $stat->code; ?>"><?php echo $stat->be_display; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <label for="userlevel" class="col-sm-12 control-label">Learning Delivery Monitoring: </label>
                                            <div class="row align-items-center">
                                                <select class="form-control" name="ldm">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_LDM ORDER BY code ASC");
                                                    foreach ($statuses as $stat) { ?>
                                                        <option value="<?php echo $stat->code; ?>"><?php echo $stat->code; ?> - <?php echo $stat->be_display; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <label for="userlevel" class="col-sm-12 control-label">Funding and Monitoring type: </label>
                                            <div class="row align-items-center">
                                                <select class="form-control" name="fam">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnFAMType ORDER BY code ASC");
                                                    foreach ($statuses as $stat) { ?>
                                                        <option value="<?php echo $stat->code; ?>"><?php echo $stat->be_display; ?></option>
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