<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateCriteria'] == 'updateCriteria') 
{
    $criterias = $scdb->get_results("SELECT ID, title FROM eps_course_criteria WHERE courseID = '" . $ccid . "' ORDER BY ID ASC;");
    foreach ($criterias as $key => $criteria)
    {
        $title = isset($_POST['title_' . $key]) ? addslashes($_POST['title_' . $key]) : "";
        $type = isset($_POST['type_' . $key]) ? addslashes($_POST['type_' . $key]) : 0;
        $demonstrations = isset($_POST['demonstrations_' . $key]) ? addslashes($_POST['demonstrations_' . $key]) : 0;
        $tasks = isset($_POST['criteriaTasks_' . $criteria->ID]) ? $_POST['criteriaTasks_' . $criteria->ID] : [];

        if ($title == "" && $type == 0)
        {
            $criteriaTasks = $scdb->query("DELETE FROM eps_course_criteria WHERE ID = '" . $criteria->ID . "';");
        }
        else
        {
            $updated = $scdb->query("UPDATE eps_course_criteria SET 
                title = '" . $title . "',
                demonstrations = '" . $demonstrations . "',
                type = '" . $type . "'
                WHERE ID = '" . $criteria->ID . "';"
            );
        }

        $criteriaTasks = $scdb->query("DELETE FROM eps_course_criteria_tasks WHERE criteriaID = '" . $criteria->ID . "';");
        foreach ($tasks as $task) 
        {
            $inserted = $scdb->insert('eps_course_criteria_tasks', 
            [
                'criteriaID' => $criteria->ID,
                'taskID' => $task
            ]);
        }
    }
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_criteria'] == 'add_criteria') 
{
    $criteriaTitle = isset($_POST['criteriaTitle']) ? addslashes($_POST['criteriaTitle']) : "";
    $criteriaTask = isset($_POST['criteriaTask']) ? addslashes($_POST['criteriaTask']) : "";
    $ksbType = isset($_POST['criteriaType']) ? addslashes($_POST['criteriaType']) : "";

   	$inserted = $scdb->insert('eps_course_criteria', 
    [
        'courseID' => $ccid,
        'demonstrations' => 1,
        'title' => $criteriaTitle,
        'type' => $ksbType
    ]);
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['upload_criteria'] == 'upload_criteria') 
{
    $acceptedTypes = array(
        'text/x-comma-separated-values',
        'text/comma-separated-values',
        'application/octet-stream',
        'application/vnd.ms-excel',
        'application/x-csv',
        'text/x-csv',
        'text/csv',
        'application/csv',
        'application/excel',
        'application/vnd.msexcel',
        'text/plain'
    );

    if ($_FILES['criteriaCSV']['size'] > 0 && in_array($_FILES['criteriaCSV']['type'], $acceptedTypes))
    {
        $csv = fopen($_FILES['criteriaCSV']['tmp_name'], 'r');
        fgetcsv($csv);

        while (($row = fgetcsv($csv, 10000, ",")) !== FALSE)
        {
            $ksbType = 0;
            switch (trim(strtolower($row[1])))
            {
                case "knowledge":
                    $ksbType = 1;
                    break;
                case "skill":
                    $ksbType = 2;
                    break;
                case "behaviour":
                    $ksbType = 3;
                    break;
            }
            $inserted = $scdb->insert('eps_course_criteria', 
            [
                'courseID' => $ccid,
                'demonstrations' => $row[2],
                'title' => $row[0],
                'type' => $ksbType
            ]);
        }
	} 	
}

$cc = getEPSCourse($ccid);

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
        <p class="loader__label">Course Criteria</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Edit Criteria");
                close_breadcrumbs();
            ?>

            <div class="row">
                <div class="col-12 col-md-8">
                    <form class="form-horizontal" method="post">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Course Criteria</h4>
                                <form method="POST">
                                    <hr class="mb-0 mt-2">
                                    <?php
                                        $criterias = $scdb->get_results("SELECT ID, title, demonstrations, type FROM eps_course_criteria WHERE courseID = '" . $ccid . "' ORDER BY ID ASC;");
                                        foreach ($criterias as $key => $criteria) 
                                        {
                                    ?>
                                            <div style="background-color: #FFFFFF;">
                                                <div class="row py-2">
                                                    <div class="col-7">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard"></i></span></div>
                                                            <textarea rows="3" name="title_<?php echo $key; ?>" class="form-control" placeholder="Criteria..."><?= $criteria->title; ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-3 d-flex flex-column justify-content-between">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                                            <select class="form-control" name="type_<?php echo $key; ?>">
                                                                <option value="0" selected>--- please select ---</option>
                                                                <option value="1" <?php echo $criteria->type == "1" ? "selected" : null; ?>>Knowledge</option>
                                                                <option value="2" <?php echo $criteria->type == "2" ? "selected" : null; ?>>Skill</option>
                                                                <option value="3" <?php echo $criteria->type == "3" ? "selected" : null; ?>>Behaviour</option>
                                                            </select>
                                                        </div>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-check-double"></i></span></div>
                                                            <input type="number" class="form-control demonstrations" name="demonstrations_<?php echo $key; ?>" placeholder="Demonstrations..." value="<?= $criteria->demonstrations; ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-2 d-flex flex-column justify-content-between">
                                                        <button type="button" class="btn btn-block btn-danger removeCriteria mt-0" id="<?php echo $criteria->ID; ?>_removeCriteria">Remove Criteria</button>
                                                        <button type="button" class="btn btn-block btn-success addCriteriaTask mt-0" id="<?php echo $criteria->ID; ?>_addTask">Add Task</button>
                                                    </div>
                                                </div>
                                                <div class="pl-3 pr-2 py-2 mb-2 optionList" style="border-left: 1px solid #CCCCCC; background-color: #F5F5F5;">
                                                    <?php 
                                                        $allTasks = $scdb->get_results("SELECT t.name, cm.moduleID, mt.taskID FROM eps_tasks t LEFT JOIN module_tasks mt ON t.ID = mt.taskID LEFT JOIN eps_course_modules cm ON mt.moduleID = cm.moduleID WHERE cm.courseID = '" . $ccid . "';");
                                                        $criteriaTasks = $scdb->get_results("SELECT * FROM eps_course_criteria_tasks WHERE criteriaID = '" . $criteria->ID . "' AND active = '1' ORDER BY ID ASC;");
                                                        
                                                        foreach ($criteriaTasks as $key => $criteriaTask)
                                                        {
                                                            $margin = $key >= 1 ? "2" : "0";
                                                    ?>
                                                            <div class="row mt-<?php echo $margin ?>">
                                                                <div class="col-7">
                                                                    <select name="criteriaTasks_<?php echo $criteria->ID; ?>[]" class="form-control">
                                                                        <option value="" selected>--- Please Select ---</option>
                                                                        <?php 
                                                                            foreach ($allTasks as $task)
                                                                            {
                                                                        ?>
                                                                                <option value="<?php echo $task->taskID; ?>" <?php echo $criteriaTask->taskID == $task->taskID ? "selected" : null; ?>><?php echo $task->name; ?></option>
                                                                        <?php 
                                                                            } 
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class="col-3">
                                                                    
                                                                </div>
                                                                <div class="col-2">
                                                                    <button type="button" class="btn btn-block btn-danger delCriteriaTask">Remove</button>
                                                                </div>
                                                            </div>
                                                    <?php
                                                        }
                                                    ?></div>
                                            </div>
                                            <hr class="my-0">
                                    <?php
                                        } 
                                    ?>
                                    <?php 
                                        if (count($criterias) >= 1)
                                        {
                                    ?>
                                            <button type="submit" class="btn btn-md btn-info mt-2" name="updateCriteria" value="updateCriteria">Save Changes</button>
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
                <script>
                    $(document).on("click", ".removeCriteria", function ()
                    {
                        let criteria = $(this).parent().parent().parent();
                        
                        $(criteria).next().remove();
                        $(criteria).remove();
                    });

                    $(document).on("click", ".delCriteriaTask", function ()
                    {
                        let task = $(this).parent().parent();
                        
                        if($(task).parent().children().length == 1)
                        {
                            $(task).parent().empty();
                        }
                        else
                        {
                            $(task).remove();
                        }
                    });
                    
                    // $(document).on("change", ".demonstrations", function ()
                    // {
                    //     let tasks = $(this).parent().parent().parent().next().children().length;
                        
                    //     if ($(this).val() > tasks && $(this).val() > 1)
                    //     {
                    //         $(this).val(tasks);
                    //     }
                    //     else if ($(this).val() < 1)
                    //     {
                    //         $(this).val(1);
                    //     }
                    // });

                    $(document).on("click", ".addCriteriaTask", function ()
                    {
                        let criteriaID = $(this).attr("id").split("_")[0];
                        let criteria = $(this).parent().parent();
                        
                        let margin = $(criteria).next().children().length >= 1 ? "2" : "0";

                        $(criteria).next().append(`
                            <div class="row mt-${margin}">
                                <div class="col-7">
                                    <select name="criteriaTasks_${criteriaID}[]" class="form-control">
                                        <option value="" selected>--- Please Select ---</option>
                                        <?php 
                                            foreach ($allTasks as $task)
                                            {
                                        ?>
                                                <option value="<?php echo $task->taskID; ?>"><?php echo $task->name; ?></option>
                                        <?php 
                                            } 
                                        ?>
                                    </select>
                                </div>
                                <div class="col-3">
                                
                                </div>
                                <div class="col-2">
                                    <button type="button" class="btn btn-block btn-danger delCriteriaTask">Remove</button>
                                </div>
                            </div>
                        `);
                    });
                </script>
                <style>
                    .optionList:empty
                    {
                        display: none;
                    }
                </style>
                <div class="col-12 col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Add Criteria</h4>
                            <form method="post">
                                <hr class="mt-2 mb-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Title:</strong></div>
                                    <div class="col-8">
                                        <textarea name="criteriaTitle" class="form-control d-block" rows="3" placeholder="Criteria Title..." required></textarea>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Type:</strong></div>
                                    <div class="col-8">
                                        <select class="form-control" name="criteriaType">
                                            <option value="0" selected>--- please select ---</option>
                                            <option value="1">Knowledge</option>
                                            <option value="2">Skill</option>
                                            <option value="3">Behaviour</option>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Create:</strong></div>
                                    <div class="col-8">
                                        <button type="submit" name="add_criteria" value="add_criteria" class="btn btn-info btn-block waves-effect waves-light">Create Criteria</button>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </form>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Upload Criteria</h4>
                            <form method="post" enctype="multipart/form-data">
                                <p>Upload a CSV add criteria in bulk. Your csv must have 3 columns with 1 row of headers. Your columns should be: Title, Type (Knowledge, Skill, Behaviour), and Demonstrations (number).</p>
                                <input type="file" class="dropify" name="criteriaCSV">
                                <button type="submit" name="upload_criteria" value="upload_criteria" class="btn btn-info btn-md waves-effect waves-light mt-2">Upload Criteria</button>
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
<script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
<script>
    $(function() 
    {
        $('.dropify').dropify();
    });
</script>
<!-- ============================================================== -->
<!-- This page plugins -->
<!-- ============================================================== -->
</body>

</html>