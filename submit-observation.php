<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$tid = isset($_GET['tid']) ? $_GET['tid'] : 0;
$tbid = isset($_GET['tbid']) ? $_GET['tbid'] : 0;

$booking = $scdb->get_row("SELECT * FROM learner_task_bookings WHERE ID = '" . $tbid . "';");
$learnerTask = $scdb->get_row("SELECT * FROM learner_tasks WHERE ID = '" . $tid . "';");
$moduleID = $scdb->get_row("SELECT ID FROM eps_course_modules WHERE courseID = '" . $learnerTask->courseID . "' AND moduleID = '" . $learnerTask->moduleID . "';")->ID;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['submitObservation'] == 'submitObservation') 
{
    $criterias = $scdb->get_results("SELECT * FROM learner_criteria WHERE courseID = '" . $learnerTask->courseID . "' AND learnerID = '" . $learnerTask->learnerID . "' ORDER BY ID ASC;");
    foreach ($criterias as $key => $criteria)
    {
        $value = isset($_POST['criteria_' . $key]) ? addslashes($_POST['criteria_' . $key]) : "";
        if ($value == 1 && $criteria->observationID == 0)
        {
            $updated = $scdb->query("UPDATE learner_criteria SET 
                status = '1',
                observationID = '" . $tbid . "'
                WHERE ID = '" . $criteria->ID . "';"
            );
        }
    }

    $updated = $scdb->query("UPDATE learner_task_bookings SET 
        status = '3'
        WHERE ID = '" . $tbid . "';"
    );

    $updated = $scdb->query("UPDATE learner_tasks SET
        status = '3',
        hoursTaken = '0'
        WHERE ID = '" . $tid . "';"
    );
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_document'] == 'add_document') 
{
	if ($_FILES['fileToUpload']['size'] > 0)
    {
		$rand = rand(10001,99999);
		$doc_title = "Observation Document";
        move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], "uploaded_docs/".$rand."_".$tbid."_" . $_FILES["fileToUpload"]["name"]);

        $updated = $scdb->query("UPDATE learner_task_bookings SET filePath = '" . $rand . "_" . $tbid . "_" . $_FILES['fileToUpload']['name'] . "', status = '3' WHERE ID = '" . $tbid . "';");

        $updated = $scdb->query("UPDATE learner_tasks SET
            status = '3',
            hoursTaken = '0'
            WHERE ID = '" . $tid . "';"
        );
	}
}

$booking = $scdb->get_row("SELECT * FROM learner_task_bookings WHERE ID = '" . $tbid . "';");
$learnerTask = $scdb->get_row("SELECT * FROM learner_tasks WHERE ID = '" . $tid . "';");
$moduleID = $scdb->get_row("SELECT ID FROM eps_course_modules WHERE courseID = '" . $learnerTask->courseID . "' AND moduleID = '" . $learnerTask->moduleID . "';")->ID;

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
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
            <?php 
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Submit Observation");
                close_breadcrumbs();
            ?>

            <!--- PAGE CONTENT --->
            <div class="row">
                <div class="col-12 col-md-8">
                    <form class="form-horizontal" method="post">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Learner Criteria</h4>
                                <?php
                                    $criterias = $scdb->get_results("SELECT * FROM learner_criteria WHERE courseID = '" . $learnerTask->courseID . "' AND learnerID = '" . $learnerTask->learnerID . "' ORDER BY ID ASC;");
                                    foreach ($criterias as $key => $criteria) 
                                    {
                                        $criteriaDetails = $scdb->get_row("SELECT * FROM eps_course_criteria WHERE ID = '" . $criteria->criteriaID . "';");
                                        if ($key == 0)
                                        {
                                ?>  
                                            <hr class="my-0">
                                <?php
                                        }
                                ?>
                                        <div class="row mx-0 py-2" <?php echo $criteriaDetails->relatedModule == $moduleID ? "style='background-color: #00000011'" : null; ?>>
                                            <div class="col-8">
                                                <p class="mb-0"><?php echo $criteriaDetails->title; ?></p>
                                            </div>
                                            <div class="col-4 d-flex justify-content-center">
                                                <div class="col-sm-2 switchContainer">
                                                    <label class="switch">
                                                        <input type="checkbox" name="criteria_<?php echo $key; ?>" value="1" <?php echo $criteria->status == 1 ? "checked" : null ?>>
                                                        <span class="slider"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                <?php
                                    } 
                                    if (count($criterias) == 0)
                                    {
                                ?>
                                        <p>There is no criteria for this learner to complete the course.</p>
                                <?php
                                    }
                                ?>
                                <form method="POST">
                                    <button type="submit" class="btn btn-md btn-info mt-2" name="submitObservation" value="submitObservation">Submit Observation</button>
                                </form>
                            </div>
                        </div>
                    </form>	
                </div>
                <div class="col-12 col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Upload Observation</h4>
                            <?php
                                $hasFile = isset($booking->filePath) && $booking->filePath != "";
                            ?>
                            <div id="overwriteWarning" class="<?php echo !$hasFile ? "hidden" : null; ?>">
                                <p>This observation has already been uploaded. Click below to overwirte the previous upload.</p>
                                <button type="button" class="btn btn-md btn-info" id="showUpload">Upload New Document</button>
                            </div>
                            <div id="uploadContainer" class="<?php echo $hasFile ? "hidden" : null; ?>">
                                <form method="post" enctype="multipart/form-data">
                                    <input type="file" name="fileToUpload" class="dropify">
                                    <button type="submit" class="btn btn-md btn-success mt-3" name="add_document" value="add_document">Upload Document</button>
                                </form>
                            </div>
                            <script>
                                $("#showUpload").click(function ()
                                {
                                    $("#overwriteWarning").addClass("hidden");
                                    $("#uploadContainer").removeClass("hidden");
                                });
                            </script>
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
<script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
<script>
    $(function () {
        $('.dropify').dropify();

    });
</script>
</body>

</html>