<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_course'] == 'add_course') 
{
    $course_name = isset($_POST['course_name']) ? addslashes($_POST['course_name']) : "";
    $course_description = isset($_POST['course_description']) ? addslashes($_POST['course_description']) : "";
    $course_length = isset($_POST['course_length']) ? addslashes($_POST['course_length']) : "";

    $updated = $scdb->query("UPDATE custom_courses SET 
        courseName = '" . $course_name . "', 
        courseDescription = '" . $course_description . "',
        courseLength = '" . $course_length . "'
        WHERE ID = '" . $ccid . "'"
    );

    $courseModules = $scdb->get_results("SELECT * FROM custom_course_aims WHERE courseID = '" . $ccid . "' ORDER BY courseOrder ASC;");

    $index = [];
    foreach($courseModules as $key => $courseModule)
    {
        $position = isset($_POST['ordering_' . ($key + 1)]) ? addslashes($_POST['ordering_' . ($key + 1)]) : "";
        $index[$key] = $position;
    }
    // [0 => 4, 1 => 3]
    asort($index);
    // [1 => 3, 0 => 4]
    $index = array_keys($index);
    // [1, 0]

    foreach($courseModules as $key => $courseModule)
    {
        $scheduleType = isset($_POST['scheduleType_' . ($key + 1)]) ? addslashes($_POST['scheduleType_' . ($key + 1)]) : "";
        $scheduleTime = "";
        $scheduleModule = "";
        if ($scheduleType == 2)
        {
            $scheduleTime = isset($_POST['scheduleTime_' . ($key + 1)]) ? addslashes($_POST['scheduleTime_' . ($key + 1)]) : "";
        }
        else
        {
            $scheduleModule = isset($_POST['scheduleModule_' . ($key + 1)]) ? addslashes($_POST['scheduleModule_' . ($key + 1)]) : "";
        }

        $position = array_search($key, $index);

        $updated = $scdb->query("UPDATE custom_course_aims SET 
            revealType = '" . $scheduleType . "', 
            revealDelay = '" . $scheduleTime . "', 
            revealModule = '" . $scheduleModule . "', 
            courseOrder = '" . $position . "' 
            WHERE ID = '" . $courseModule->ID . "';"
        );
    }
    header('Location: view-custom-course.php?ccid=' . $ccid);
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_aim'] == 'add_aim') 
{
   	$inserted = $scdb->insert('custom_course_aims', ['courseID' => $ccid,'aimID' => $_POST['aim']]);
	$fail = 1;
	$fail_copy = 'Aim added to course, add another below or click on the continue button.';
    $cohorts = $scdb->get_results("SELECT ID FROM custom_course_cohorts WHERE courseID = '".$ccid."' AND active = 1", ARRAY_A);
}

$cc = getCustomCourse($ccid);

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
                                <h4 class="card-title section_title">Course Details</h4>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label for="email_address" class="col-sm-12 control-label">Course Name</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                            <input type="text" name="course_name" class="form-control" value="<?php echo $cc['courseName'];?>" id="Course Name" placeholder="Course Name">
                                        </div>
                                    </div>
                                </div>
								<div class="form-group row">
                                    <div class="col-sm-12">
                                        <label for="email_address" class="col-sm-12 control-label">Course Description</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                            <textarea name="course_description" class="form-control" rows="5" placeholder="Easy description of the course to be delivered"><?php echo $cc['courseDescription'];?></textarea>
                                        </div>
                                    </div>
                                </div>  
								<div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="email_address" class="col-sm-12 control-label">Estimated Length in days</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                            <input type="number" class="form-control" name="course_length" placeholder="0" value="<?php echo $cc['courseLength']; ?>">
                                        </div>
                                    </div>
                                </div>  
                            </div>
                        </div>				
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Course Modules</h4>
                                <?php  
                                    $previousModules = [];
                                    $courseModules = $scdb->get_results("SELECT * FROM custom_course_aims WHERE courseID = '" . $ccid . "' ORDER BY courseOrder ASC;");
                                    foreach($courseModules as $key => $courseModule)
                                    {
                                        $module = $scdb->get_row("SELECT * FROM custom_aims WHERE ID = '" . $courseModule->aimID . "';");
                                        if ($key >= 1)
                                        {
                                ?>
                                            <hr>
                                <?php
                                        }
                                ?>
                                        <h5 class="mb-0"><strong><?php echo $module->aimName; ?></strong> | <?php echo $module->length != 0 ? $module->length . " Days" : "No Deadline"; ?></h5>
                                        <p class="mb-1"><?php echo $module->aimDescription; ?></p>
                                        <div class="form-group row mb-2">
                                            <div class="col-sm-2">
                                                <label for="ordering" class="col-sm-12 control-label">Order in course:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard-list"></i></span></div>
                                                    <input type="number" name="ordering_<?php echo $key + 1; ?>" class="form-control" min="0" placeholder="0" value="<?php echo $courseModule->courseOrder + 1; ?>">
                                                </div>
                                            </div>
                                            <div class="col-sm-5">
                                                <label for="scheduleType_<?php echo $key + 1; ?>" class="col-sm-12 control-label mb-0">Reveal On:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard"></i></span></div>
                                                    <select name="scheduleType_<?php echo $key + 1; ?>" id="type_<?php echo $key + 1; ?>" class="form-control" required>
                                                        <option value="" selected>--- Please Select ---</option>
                                                        <option value="1" <?php echo $courseModule->revealType == "1" ? "selected" : null; ?>>Start</option>
                                                        <option value="2" <?php echo $courseModule->revealType == "2" ? "selected" : null; ?>>Delay</option>
                                                        <option value="3" <?php echo $courseModule->revealType == "3" ? "selected" : null; ?>>Module Completion</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-5 <?php echo $courseModule->revealType == "2" ? null : "hidden"; ?>" id="delay_<?php echo $key + 1; ?>">
                                                <label for="scheduleTime_<?php echo $key + 1; ?>" class="col-sm-12 control-label mb-0">Delay in days from start:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                    <input type="number" name="scheduleTime_<?php echo $key + 1; ?>" class="form-control" value="<?php echo $courseModule->revealDelay; ?>">
                                                </div>
                                            </div>
                                            <div class="col-sm-5 <?php echo $courseModule->revealType == "3" ? null : "hidden"; ?>" id="module_<?php echo $key + 1; ?>">
                                                <label for="scheduleModule_<?php echo $key + 1; ?>" class="col-sm-12 control-label mb-0">Reveal after completing:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                    <select name="scheduleModule_<?php echo $key + 1; ?>" class="form-control">
                                                        <option value="" selected>--- Please Select ---</option>
                                                        <?php 
                                                            foreach ($previousModules as $previous)
                                                            {
                                                                $module = $scdb->get_row("SELECT * FROM custom_aims WHERE ID = '" . $previous->aimID . "';");
                                                        ?>
                                                                <option value="<?php echo $previous->aimID; ?>" <?php echo $courseModule->revealModule == $previous->ID ? "selected" : null; ?>><?php echo $module->aimName; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="remove-aim-from-custom-course.php?id=<?php echo $courseModule->ID; ?>&ccid=<?php echo $ccid; ?>">
                                            <button type="button" class="btn btn-md btn-info">Remove Module</button>
                                        </a>
                                        <script>
                                            $("#type_<?php echo $key + 1; ?>").change(function ()
                                            {
                                                $("#delay_<?php echo $key + 1; ?>").addClass("hidden");
                                                $("#module_<?php echo $key + 1; ?>").addClass("hidden");
                                                if($(this).val() == "2")
                                                {
                                                    $("#delay_<?php echo $key + 1; ?>").removeClass("hidden");
                                                }
                                                else if ($(this).val() == "3")
                                                {
                                                    $("#module_<?php echo $key + 1; ?>").removeClass("hidden");
                                                }
                                            });
                                        </script>
                                <?php 
                                        array_push($previousModules, $courseModule);
                                    } 
                                ?>
                            </div>
                        </div>
                        
                        <div class="form-group row mb-5">
                            <div class="col-sm-9">
                                <button type="submit" name="add_course" value="add_course" class="btn btn-info btn-lg waves-effect waves-light">Edit Course</button>
                                <a href="view-custom-course.php?ccid=<?php echo $ccid ?>">
                                    <button type="button" class="btn btn-secondary btn-lg">Cancel</button>
                                </a>
                            </div>
                        </div>	
                    </form>	
                </div>
                <div class="col-12 col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Add a Module</h4>
                            <?php 
                                if($fail==1)
                                {
                            ?>
                                    <div class="more_bg">
                                        <?php echo $fail_copy;?>
                                    </div>
                            <?php 
                                } 
                            ?>
                            <form method="post">
                                <div class="form-group row mt-2">
                                    <div class="col-sm-12">
                                        <label for="userlevel" class="col-sm-12 control-label">Please choose a Module: </label> 
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                            <select class="form-control" name="aim" required>
                                                <option value="" selected>--- please select ---</option>
                                                <?php 
                                                    $aims = $scdb->get_results("SELECT * FROM custom_aims ORDER BY aimName ASC");
                                                    foreach ($aims as $aim)
                                                    {
                                                ?>
                                                        <option value="<?php echo $aim->ID;?>"><?php echo $aim->aimName;?></option>
                                                <?php 
                                                    } 
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mt-2">
                                    <div class="col-sm-9">
                                        <button type="submit" name="add_aim" value="add_aim" class="btn btn-info btn-lg waves-effect waves-light">Add Unit</button>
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