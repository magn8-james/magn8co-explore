<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$mid = isset($_GET['mid']) ? $_GET['mid'] : 0;
$module = getComAim($mid);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['edit_aim'] == 'edit_aim') 
{
    $aimName = isset($_POST['aim_name']) ? addslashes($_POST['aim_name']) : "";
    $aimDesc = isset($_POST['aim_description']) ? addslashes($_POST['aim_description']) : "";
    $length = isset($_POST['length']) ? addslashes($_POST['length']) : "";

    $updated = $scdb->query("UPDATE custom_aims SET
        aimName = '" . $aimName . "',
        aimDescription = '" . $aimDesc . "',
        length = '" . $length . "' 
        WHERE ID = '" . $mid . "';"
    );
    session_start();
    $_SESSION['caid'] = $mid;
    header('Location: view-custom-aim.php?caid='.$_SESSION['caid']);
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
            <?php 
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Edit Module");
                close_breadcrumbs();
            ?>

            <!--- PAGE CONTENT --->
            <div class="row">
                <div class="col-12 col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Module Details</h4>
                            <form class="form-horizontal p-t-20" method="post">
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label for="email_address" class="col-sm-12 control-label">Module Name</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                            <input type="text" name="aim_name" class="form-control" id="Course Name" placeholder="Course Name" value="<?php echo $module['aimName']; ?>">
                                        </div>
                                    </div>
                                </div>
								<div class="form-group row">
                                    <div class="col-sm-12">
                                        <label for="email_address" class="col-sm-12 control-label">Module Description</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                            <textarea name="aim_description" class="form-control" rows="5" placeholder="Easy description of the course to be delivered"><?php echo $module['aimDescription']; ?></textarea>
                                        </div>
                                    </div>
                                </div>
								<div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="email_address" class="col-sm-12 control-label">Module Length</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clock"></i></span></div>
                                            <input type="number" name="length" class="form-control" min="0" max="100" placeholder="Number of Days..." value="<?php echo $module['length']; ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <div class="col-sm-9">
                                <button type="submit" name="edit_aim" value="edit_aim" class="btn btn-info btn-lg waves-effect waves-light">Edit Module</button>
                                <a href="view-custom-aim.php?caid=<?php echo $mid; ?>">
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
                            <p>A Module is a collection of tasks grouped by a certain topic or goal. These can be used to track learner progress through a course and monitor success in certain areas.</p>
                            <p>After providing a name and description, you will be prompted to begin adding tasks to the module.</p>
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