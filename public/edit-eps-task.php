<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$mid = isset($_GET['mid']) ? $_GET['mid'] : 0;
$tid = isset($_GET['tid']) ? $_GET['tid'] : 0;
$task = $scdb->get_row("SELECT * FROM eps_tasks WHERE ID = '" . $tid . "';");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['edit_task'] == 'edit_task') 
{
    $name = isset($_POST['name']) ? addslashes($_POST['name']) : "";
    $type = isset($_POST['type']) ? addslashes($_POST['type']) : "";
    $time = isset($_POST['time']) ? addslashes($_POST['time']) : "";
    $taskDescription = isset($_POST['taskDescription']) ? addslashes($_POST['taskDescription']) : "";
    $videoType = isset($_POST['videoType']) ? addslashes($_POST['videoType']) : "";
    $vimeoID = isset($_POST['vimeoID']) ? addslashes($_POST['vimeoID']) : "";

    $updated = $scdb->query("UPDATE eps_tasks SET
        name = '" . $name . "',
        type = '" . $type . "',
        time = '" . $time . "',
        taskDescription = '" . $taskDescription . "',
        videoType = '" . $videoType . "',
        vimeoID = '" . $vimeoID . "'
        WHERE ID = '" . $tid . "';"
    );

    if ($mid != 0)
    {
        header('Location: view-eps-module.php?mid=' . $mid);
    }
    else
    {
        header('Location: view-eps-task.php?tid=' . $tid);
    }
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
        <p class="loader__label">Build a Task</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Edit Task");
                close_breadcrumbs();
            ?>

            <!--- PAGE CONTENT --->
            <div class="row">
                <div class="col-12 col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Task Details</h4>
                            <form class="form-horizontal" method="post">
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label for="name" class="col-sm-12 control-label">Task Name</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                            <input type="text" name="name" class="form-control" placeholder="Task Name" value="<?php echo $task->name; ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="type" class="col-sm-12 control-label">Task Type</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                            <select name="type" class="form-control" id="taskType" required>
                                                <option value="" selected>--- Please Select ---</option>
                                                <option value="1" <?php echo $task->type == "1" ? "selected" : null; ?>>Worksheet Upload</option>
                                                <option value="2" <?php echo $task->type == "2" ? "selected" : null; ?>>Watch Video</option>
                                                <option value="3" <?php echo $task->type == "3" ? "selected" : null; ?>>Witness Testimony</option>
                                                <option value="4" <?php echo $task->type == "4" ? "selected" : null; ?>>Observation</option>
                                                <option value="5" <?php echo $task->type == "5" ? "selected" : null; ?>>Professional Discussion</option>
                                                <option value="6" <?php echo $task->type == "6" ? "selected" : null; ?>>Reflective Account</option>
                                                <option value="7" <?php echo $task->type == "7" ? "selected" : null; ?>>Resources Actioned</option>
                                                <option value="8" <?php echo $task->type == "8" ? "selected" : null; ?>>Upload Certificate</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="time" class="col-sm-12 control-label">Estimated Hours to complete</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clock"></i></span></div>
                                            <input type="number" name="time" class="form-control" placeholder="0" value="<?php echo $task->time; ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row <?php echo $task->type != "2" ? "hidden" : null; ?>" id="vimeoID">
                                    <div class="col-sm-6">
                                        <label for="videoType" class="col-sm-12 control-label">Video Type</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-video"></i></span></div>
                                            <select name="videoType" class="form-control">
                                                <option value="" selected>--- Please Select ---</option>
                                                <option value="1" <?php echo $task->videoType == "1" ? "selected" : null; ?>>Youtube</option>
                                                <option value="2" <?php echo $task->videoType == "2" ? "selected" : null; ?>>Vimeo</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="vimeoID" class="col-sm-12 control-label">Video ID</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-play"></i></span></div>
                                            <input type="text" name="vimeoID" class="form-control" placeholder="Youtube/Vimeo ID..." value="<?php echo $task->vimeoID; ?>">
                                        </div>
                                    </div>
                                </div>
                                <h4 class="card-title section_title">Task Description</h4>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <textarea name="taskDescription" id="taskDescription"><?php echo $task->taskDescription; ?></textarea>
                                    </div>
                                </div>
                                <script>
                                    $("#taskType").change(function ()
                                    {
                                        $("#vimeoID").addClass("hidden");
                                        if ($(this).val() == "2")
                                        {
                                            $("#vimeoID").removeClass("hidden");
                                        }
                                    });
                                </script>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <div class="col-sm-9">
                                <button type="submit" name="edit_task" value="edit_task" class="btn btn-info btn-lg waves-effect waves-light">Edit Task</button>
                                <a href="view-eps-task.php?tid=<?php echo $tid; ?>">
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
                            <p>Please provide as much information as possible about the task. This information will be provided to the learner and should contain the description of the task and the steps to complete it as well as the criteria they must meet.</p>
                            <p>After creating the task, you can attach files such as reading material and submission templates.</p>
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

<script src="assets/node_modules/tinymce/tinymce.min.js"></script>

<script>
    $(document).ready(function() 
    {
        tinymce.init(
        {
            selector: "textarea#taskDescription",
            theme: "modern",      
            statusbar: false,
            height: 250,
            plugins: [
                "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                "save table contextmenu directionality emoticons template paste textcolor"
            ],
            toolbar: "insertfile undo redo | styleselect | bold italic forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent "
        });
    });
</script>
</body>

</html>