<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$mid = isset($_GET['mid']) ? $_GET['mid'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_task'] == 'add_task') 
{
    $name = isset($_POST['name']) ? addslashes($_POST['name']) : "";
    $type = isset($_POST['type']) ? addslashes($_POST['type']) : "";
    $time = isset($_POST['time']) ? addslashes($_POST['time']) : "";
    $taskDescription = isset($_POST['taskDescription']) ? addslashes($_POST['taskDescription']) : "";

    $inserted = $scdb->insert('commercial_tasks', 
    [
        'name' => $name, 
        'type' => $type, 
        'time' => $time, 
        'taskDescription' => $taskDescription
    ]);

    $tid = $scdb->getInsert_Id();

    if ($mid != 0)
    {
        $inserted = $scdb->insert("module_tasks",
        [
            "moduleID" => $mid,
            "taskID" => $tid,
        ]);
        header('Location: view-commercial-aim.php?mid=' . $mid);
    }
    else
    {
        header('Location: view-commercial-task.php?tid=' . $tid);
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Add Task");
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
                                            <input type="text" name="name" class="form-control" placeholder="Task Name">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="type" class="col-sm-12 control-label">Task Type</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                            <select name="type" class="form-control" required>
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
                                <h4 class="card-title section_title">Task Description</h4>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <textarea name="taskDescription" id="taskDescription"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <div class="col-sm-9">
                                <button type="submit" name="add_task" value="add_task" class="btn btn-info btn-lg waves-effect waves-light">Create Task</button>
                                <a href="commercial-tasks.php">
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