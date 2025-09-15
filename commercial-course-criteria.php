<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateCriteria'] == 'updateCriteria') 
{
    $criterias = $scdb->get_results("SELECT ID, title, relatedModule FROM commercial_course_criteria WHERE courseID = '" . $ccid . "' ORDER BY ID ASC;");
    foreach ($criterias as $key => $criteria)
    {
        $title = isset($_POST['title_' . $key]) ? addslashes($_POST['title_' . $key]) : "";
        $module = isset($_POST['module_' . $key]) ? addslashes($_POST['module_' . $key]) : "";
        $updated = $scdb->query("UPDATE commercial_course_criteria SET 
            title = '" . $title . "', 
            relatedModule = '" . $module . "'
            WHERE ID = '" . $criteria->ID . "';"
        );
    }
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_criteria'] == 'add_criteria') 
{
    $criteriaTitle = isset($_POST['criteriaTitle']) ? addslashes($_POST['criteriaTitle']) : "";
    $criteriaModule = isset($_POST['criteriaModule']) ? addslashes($_POST['criteriaModule']) : "";
   	$inserted = $scdb->insert('commercial_course_criteria', 
    [
        'courseID' => $ccid,
        'relatedModule' => $criteriaModule,
        'title' => $criteriaTitle
    ]);
}

$cc = getComCourse($ccid);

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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Edit Course");
                close_breadcrumbs();
            ?>

            <!--- PAGE CONTENT --->
            <div class="row">
                <div class="col-12 col-md-8">
                    <form class="form-horizontal" method="post">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Course Criteria</h4>
                                <form method="POST">
                                    <?php
                                        $criterias = $scdb->get_results("SELECT ID, title, relatedModule FROM commercial_course_criteria WHERE courseID = '" . $ccid . "' ORDER BY ID ASC;");
                                        foreach ($criterias as $key => $criteria) 
                                        {
                                    ?>
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    <label for="title_<?php echo $key; ?>" class="col-sm-12 control-label">Title:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard"></i></span></div>
                                                        <input type="text" name="title_<?php echo $key; ?>" class="form-control" placeholder="Criteria..." value="<?php echo $criteria->title; ?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <label for="module_<?php echo $key; ?>" class="col-sm-12 control-label">Related Module:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                                        <select name="module_<?php echo $key; ?>" class="form-control">
                                                            <option value="" selected>--- Please Select ---</option>
                                                            <option value="None" <?php echo $criteria->relatedModule == "None" ? "selected" : null; ?>>N/A</option>
                                                            <?php 
                                                                $modules = $scdb->get_results("SELECT * FROM commercial_course_aims WHERE courseID = '" . $ccid . "' ORDER BY courseOrder ASC;");
                                                                foreach ($modules as $module)
                                                                {
                                                                    $aim = $scdb->get_row("SELECT * FROM commercial_aims WHERE ID = '" . $module->aimID . "';");
                                                            ?>
                                                                    <option value="<?php echo $module->ID;?>" <?php echo $criteria->relatedModule == $module->ID ? "selected" : null; ?>><?php echo $aim->aimName;?></option>
                                                            <?php 
                                                                } 
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr>
                                    <?php
                                        } 
                                    ?>
                                    <?php 
                                        if (count($criterias) >= 1)
                                        {
                                    ?>
                                            <button type="submit" class="btn btn-md btn-info" name="updateCriteria" value="updateCriteria">Save Changes</button>
                                    <?php
                                        }
                                        else
                                        {
                                    ?>
                                            <p>There is currently no criteria attached to this course. Use the form on the right hand side to add the criteria to be met throughout this course.</p>
                                    <?php
                                        }
                                    ?>
                                </form>
                            </div>
                        </div>
                    </form>	
                </div>
                <div class="col-12 col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Add Criteria</h4>
                            <form method="post">
                                <div class="form-group row mt-2">
                                    <div class="col-sm-12">
                                        <label for="criteriaTitle" class="col-sm-12 control-label">Title:</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard"></i></span></div>
                                            <input type="text" name="criteriaTitle" class="form-control" placeholder="Criteria..." required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mt-2">
                                    <div class="col-sm-12">
                                        <label for="criteriaModule" class="col-sm-12 control-label mb-0">Related to Module:</label> 
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                            <select class="form-control" name="criteriaModule" required>
                                                <option value="" selected>--- please select ---</option>
                                                <option value="None" selected>N/A</option>
                                                <?php 
                                                    $modules = $scdb->get_results("SELECT * FROM commercial_course_aims WHERE courseID = '" . $ccid . "' ORDER BY courseOrder ASC;");
                                                    foreach ($modules as $module)
                                                    {
                                                        $aim = $scdb->get_row("SELECT * FROM commercial_aims WHERE ID = '" . $module->aimID . "';");
                                                ?>
                                                        <option value="<?php echo $module->ID;?>"><?php echo $aim->aimName;?></option>
                                                <?php 
                                                    } 
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mt-2">
                                    <div class="col-sm-9">
                                        <button type="submit" name="add_criteria" value="add_criteria" class="btn btn-info btn-lg waves-effect waves-light">Add Criteria</button>
                                    </div>
                                </div>
                            </form>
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