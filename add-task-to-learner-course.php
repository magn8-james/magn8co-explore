<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$lcid = isset($_GET['lcid']) ? $_GET['lcid'] : 0;
$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;
$mid = isset($_GET['mid']) ? $_GET['mid'] : 0;
$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_task'] == 'add_task') 
{
    $customType = isset($_POST['customType']) ? addslashes($_POST['customType']) : "Custom";
    $existingTask = isset($_POST['existingTask']) ? addslashes($_POST['existingTask']) : 0;
    
    if ($customType == "Custom")
    {
        $name = isset($_POST['name']) ? addslashes($_POST['name']) : "";
        $type = isset($_POST['type']) ? addslashes($_POST['type']) : "";
        $videoType = isset($_POST['videoType']) ? addslashes($_POST['videoType']) : "";
        $vimeoID = isset($_POST['vimeoID']) ? addslashes($_POST['vimeoID']) : "";
        $time = isset($_POST['time']) ? addslashes($_POST['time']) : "";
        $taskDescription = isset($_POST['taskDescription']) ? addslashes($_POST['taskDescription']) : "";
    }
    else
    {
        $selectedTask = $scdb->get_row("SELECT * FROM eps_tasks WHERE ID = '" . $existingTask . "';");
        $name = $selectedTask->name;
        $type = $selectedTask->type;
        $videoType = $selectedTask->videoType;
        $vimeoID = $selectedTask->vimeoID;
        $time = $selectedTask->time;
        $taskDescription = $selectedTask->taskDescription;
    }

    $deadline = isset($_POST['deadline']) ? strtotime($_POST['deadline']) : 0;

    $inserted = $scdb->insert('eps_custom_tasks', 
    [
        'name' => $name, 
        'type' => $type, 
        'videoType' => $videoType,
        'vimeoID' => $vimeoID,
        'time' => $time, 
        'taskDescription' => $taskDescription,
    ]);

    $tid = $scdb->getInsert_Id();

    $scdb->insert('learner_tasks', 
    [
        'learnerID' => $lid,
        'courseID' => $cid,
        'moduleID' => $mid,
        'taskID' => $tid,
        'custom' => 1,
        'deadlineType' => "Custom",
        'deadline' => $deadline,
        'status' => 1
    ]);

    header('Location: view-learner-overview.php?cid=' . $lcid);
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Add Task");
                close_breadcrumbs();
            ?>

            <div class="row">
                <div class="col-12 col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Task Details</h4>
                            <form class="form-horizontal" method="post">
                                <div class="form-group row">
                                    <div class="col-6">
                                        <label for="name" class="col-sm-12 control-label">Task Name</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                            <select name="customType" id="customType" class="form-control">
                                                <option value="Custom">Custom</option>
                                                <option value="Existing">Existing</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6 hidden" id="existingTask">
                                        <label for="existingTask" class="col-sm-12 control-label">Task</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                            <select name="existingTask" class="form-control">
                                                <option value="">--- Please Select ---</option>
                                                <?php
                                                    $existingTasks = $scdb->get_results("SELECT * FROM eps_tasks ORDER BY name ASC;");
                                                    foreach ($existingTasks as $existingTask)
                                                    {
                                                ?>
                                                        <option value="<?= $existingTask->ID; ?>"><?= $existingTask->name; ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-6">
                                        <label for="name" class="col-sm-12 control-label">Deadline</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                            <input type="date" name="deadline" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div id="customTask">
                                    <div class="form-group row">
                                        <div class="col-6">
                                            <label for="name" class="col-sm-12 control-label">Task Name</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                                <input type="text" name="name" class="form-control" placeholder="Task Name">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="type" class="col-sm-12 control-label">Task Type</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                                <select name="type" id="taskType" class="form-control">
                                                    <option value="" selected>--- Please Select ---</option>
                                                    <option value="1">Worksheet Upload</option>
                                                    <option value="2">Watch Video</option>
                                                    <option value="3">Witness Testimony</option>
                                                    <option value="6">Reflective Account</option>
                                                    <option value="4">Observation</option>
                                                    <option value="5">Professional Discussion</option>
                                                    <option value="7">Resources Actioned</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="time" class="col-sm-12 control-label">Estimated Hours to complete</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clock"></i></span></div>
                                                <input type="number" name="time" class="form-control" placeholder="0">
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
                                            <textarea name="taskDescription" id="taskDescription"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <div class="col-sm-9">
                                <button type="submit" name="add_task" value="add_task" class="btn btn-info btn-lg waves-effect waves-light">Create Task</button>
                                <a href="view-learner-overview.php?cid=<?= $lcid; ?>">
                                    <button type="button" class="btn btn-secondary btn-lg">Cancel</button>
                                </a>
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

                            $("#customType").change(function ()
                            {
                                if ($(this).val() == "Custom")
                                {
                                    $("#customTask").removeClass("hidden");
                                    $("#existingTask").addClass("hidden");
                                }
                                else
                                {
                                    $("#customTask").addClass("hidden");
                                    $("#existingTask").removeClass("hidden");
                                }
                            });
                        </script>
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