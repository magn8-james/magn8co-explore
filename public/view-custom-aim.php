<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$mid = isset($_GET['caid']) ? $_GET['caid'] : $_SESSION['caid'];
$ca = getCustomAim($caid);
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_unit'] == 'add_unit') 
{
	$inserted = $scdb->insert('custom_aim_units',['aimID' => $caid, 'unitTitle' => $_POST['unit_title'], 'unitDescription' => $_POST['unit_description']]);
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_document'] == 'add_document') 
{
	if ($_FILES['fileToUpload']['size'] > 0)
    {
		$rand = rand(10001,99999);
		$doc_title = isset($_POST['doc_name']) ? $_POST['doc_name'] : '';
        move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], "uploaded_docs/".$rand."_".$mid."_" . $_FILES["fileToUpload"]["name"]);
        $filename_use = $rand."_".$caid."_".$_FILES["fileToUpload"]["name"];

		$inserted = $scdb->insert('custom_aim_unit_material',['aimID' => $caid, 'docName' => $filename_use, 'displayName' => $doc_title, 'unitID' => $_POST['unitID']]);
	}
}
$ca = getCustomAim($mid);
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
        <p class="loader__label">Aim Details</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Module");
                close_breadcrumbs();
            ?>

            <!--- PAGE CONTENT --->
            <div class="row">
                <div class="col-12 col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="row section_title align-items-centre justify-content-md-between">
                                <h4 class="card-title mb-0"><div>Module Details</div></h4> <a href="edit-custom-module.php?mid=<?php echo $mid; ?>" title="Edit Module" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>
                            </div>
							<p class="mt-3"><strong>Module Name: </strong><?php echo $ca['aimName'];?></p>
							<p class="mt-3"><strong>Module Description: </strong><br><?php echo $ca['aimDescription'];?></p>
						</div>
					</div>
					
					<div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Add a Task</h4>
							<form method="post">
                                <div class="col-12">
                                    <div class="form-group row mt-2 mb-0">
                                        <p>Search for an existing task to add to this module or create a new one by clicking below.</p>
                                    </div>
                                    <div class="form-group row">
                                        <a href="custom-tasks.php?mid=<?php echo $mid; ?>">
                                            <button type="button" class="btn btn-info btn-md waves-effect waves-light">Search Tasks</button>
                                        </a>
                                        <a href="add-custom-task.php?mid=<?php echo $mid; ?>" class="ml-2">
                                            <button type="button" class="btn btn-info btn-md waves-effect waves-light">New Task</button>
                                        </a>
                                    </div>
                                </div>
							</form>
						</div>
					</div>
                </div>
                <div class="col-12 col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Module Tasks</h4>
                            <div class="table-responsive mt-40">
                                <table id="example" class="table display table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Task Name</th>
                                            <th>Type</th>
                                            <th>Estimated Time</th>
                                            <th>Tags</th>
                                            <th>Deadline</th>
                                            <th>Tools</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $moduleTasks = $scdb->get_results("SELECT ID, taskID, deadline FROM module_tasks WHERE moduleID = '" . $mid . "' ORDER BY ID ASC");
                                            $deadlineString = $ca['length'] != 0 ? "End of Module" : "No Deadline";
                                            foreach($moduleTasks as $moduleTask)
                                            {
                                                $task = $scdb->get_row("SELECT * FROM custom_tasks WHERE ID = '" . $moduleTask->taskID . "';");

                                                $tags = $scdb->get_col("SELECT tagID FROM task_tags WHERE taskID = '" . $task->ID . "';");
                                                $tagString = "";
                                                foreach ($tags as $key => $tag)
                                                {
                                                    $tagName = $scdb->get_row("SELECT name FROM tags WHERE ID = '" . $tag . "';")->name;
                                                    if ($key != 0)
                                                    {
                                                        $tagString .= ", ";
                                                    }
                                                    $tagString .= $tagName;
                                                }

                                                $tagString = $tagString != "" ? $tagString : "No Tags";

                                                $type = "";
                                                switch ($task->type) 
                                                {
                                                    case '1':
                                                        $type = "File Upload";
                                                        break;
                                                    case '2':
                                                        $type = "Watch Video";
                                                        break;
                                                    case '3':
                                                        $type = "Knowledge Check";
                                                        break;
                                                    default:
                                                        break;
                                                }
                                        ?>											
                                                <tr>
                                                    <td><?php echo $task->name;?></td>
                                                    <td><?php echo $type;?></td>
                                                    <td><?php echo $task->time . " Hours";?></td>
                                                    <td><?php echo $tagString; ?></td>
                                                    <td><?php echo $moduleTask->deadline != 0 ? "+" . $moduleTask->deadline . " Days" : $deadlineString; ?></td>
                                                    <td>
                                                        <a href="view-custom-task.php?tid=<?php echo $task->ID;?>"><i class="fas fa-search fa-lg"></i></a> | 
                                                        <a href="edit-task-deadline.php?mtid=<?php echo $moduleTask->ID;?>"><i class="fas fa-pencil-alt fa-lg"></i></a> | 
                                                        <a href="remove-module-task.php?mid=<?php echo $mid; ?>&tid=<?php echo $task->ID;?>"><i class="fas fa-trash fa-lg"></i></a>
                                                    </td>
                                                </tr>
                                        <?php 
                                            } 
                                        ?>
                                    </tbody>
                                </table>
                            </div>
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