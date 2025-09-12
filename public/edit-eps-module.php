<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$mid = isset($_GET['mid']) ? $_GET['mid'] : 0;
$module = getEPSModule($mid);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['edit_module'] == 'edit_module') 
{
    $moduleName = isset($_POST['module_name']) ? addslashes($_POST['module_name']) : "";
    $moduleDesc = isset($_POST['module_description']) ? addslashes($_POST['module_description']) : "";
    $aimID = isset($_POST['aim']) ? addslashes($_POST['aim']) : "";
    $length = isset($_POST['length']) ? addslashes($_POST['length']) : "";
    $glh = isset($_POST['glh']) ? addslashes($_POST['glh']) : "";

    $updated = $scdb->query("UPDATE eps_modules SET
        moduleName = '" . $moduleName . "',
        moduleDescription = '" . $moduleDesc . "',
        aimID = '" . $aimID . "',
        length = '" . $length . "',
        glh = '" . $glh . "'
        WHERE ID = '" . $mid . "';"
    );
    
    header('Location: view-eps-module.php?caid=' . $mid);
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

            <div class="row">
                <div class="col-12 col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Module Details</h4>
                            <hr class="mt-2 mb-0">
                            <form method="post">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Module Name:</strong></div>
                                    <div class="col-4">
                                        <input type="text" name="module_name" class="form-control" placeholder="Module Name..." value="<?= $module['moduleName']; ?>">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Module Description:</strong></div>
                                    <div class="col-4">
                                        <textarea name="module_description" class="form-control" rows="4" placeholder="Module Description..."><?= $module['moduleDescription']; ?></textarea>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Associated Aim:</strong></div>
                                    <div class="col-4">
                                        <select name="aim" class="form-control">
                                            <option value="">None</option>
                                            <?php
                                                $aims = $scdb->get_results("SELECT * FROM our_aims ORDER BY aimName ASC;");
                                                foreach ($aims as $aim) 
                                                {
                                            ?>
                                                    <option value="<?= $aim->ID; ?>" <?= $module['aimID'] == $aim->ID ? "selected" : null; ?>><?= $aim->aimRef . " - " . $aim->aimName; ?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Module Length:</strong></div>
                                    <div class="col-4">
                                        <input type="number" name="length" class="form-control" min="0" max="100" placeholder="Number of Days..." value="<?= $module['length']; ?>">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Module GLH:</strong></div>
                                    <div class="col-4">
                                        <input type="number" name="glh" class="form-control" min="0" max="100" placeholder="Guided Learning Hours..." value="<?= $module['glh']; ?>">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Update Module:</strong></div>
                                    <div class="col-4">
                                        <button type="submit" name="edit_module" value="edit_module" class="btn btn-success btn-block">Update Module</button>
                                    </div>
                                </div>
                                <hr class="my-0">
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