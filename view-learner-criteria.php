<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $cid . "';");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateCriteria'] == 'updateCriteria') 
{
    $criterias = $scdb->get_results("SELECT ID, title, relatedModule FROM eps_course_criteria WHERE courseID = '" . $ccid . "' ORDER BY ID ASC;");
    foreach ($criterias as $key => $criteria)
    {
        $title = isset($_POST['title_' . $key]) ? addslashes($_POST['title_' . $key]) : "";
        $module = isset($_POST['module_' . $key]) ? addslashes($_POST['module_' . $key]) : "";
        $updated = $scdb->query("UPDATE eps_course_criteria SET 
            title = '" . $title . "', 
            relatedModule = '" . $module . "'
            WHERE ID = '" . $criteria->ID . "';"
        );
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Learner Criteria");
                close_breadcrumbs();
            ?>

            <!--- PAGE CONTENT --->
            <div class="row">
                <div class="col-12 col-md-8">
                    <form class="form-horizontal" method="post">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Learner Criteria</h4>
                                <table id="active_cohorts" class="table display table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Crtieria</th>
                                            <th>Related Module</th>
                                            <th>Type</th>
                                            <th>Demonstrations</th>
                                            <th>Complete</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $criterias = $scdb->get_results("SELECT * FROM learner_criteria WHERE courseID = '" . $learnerCourse->courseID . "' AND learnerID = '" . $learnerCourse->learnerID . "' ORDER BY ID ASC;");
                                            foreach ($criterias as $criteria) 
                                            {
                                                $criteriaDetails = $scdb->get_row("SELECT * FROM eps_course_criteria WHERE ID = '" . $criteria->criteriaID . "';");
                                                $module = $scdb->get_row("SELECT moduleID FROM eps_course_modules WHERE ID = '" . $criteriaDetails->relatedModule . "';")->moduleID;
                                                $moduleName = $scdb->get_row("SELECT moduleName FROM eps_modules WHERE ID = '" . $module . "';")->moduleName;
                                                $demonstrations = $scdb->get_var("SELECT COUNT(*) FROM learner_eps_criteria_tasks t WHERE t.learnerID = '" . $learnerCourse->learnerID . "'AND t.criteriaID = '" . $criteria->criteriaID . "' AND status = 1;");
                                                switch ($criteriaDetails->type)
                                                {
                                                    case "0":
                                                        $type = "No Type";
                                                        break;
                                                    case "1":
                                                        $type = "Knowledge";
                                                        break;
                                                    case "2":
                                                        $type = "Skill";
                                                        break;
                                                    case "3":
                                                        $type = "Behaviour";
                                                        break;
                                                }
                                        ?>
                                                <tr>
                                                    <td><?php echo $criteriaDetails->title; ?></td>
                                                    <td><?php echo isset($moduleName) ? $moduleName : "None"; ?></td>
                                                    <td><?php echo $type; ?></td>
                                                    <td><?= $demonstrations . "/" . $criteriaDetails->demonstrations; ?></td>
                                                    <td>
                                                        <?php
                                                            if ($aul != 22)
                                                            {
                                                        ?>
                                                                <div class="col-2 switchContainer">
                                                                    <label class="switch mb-0">
                                                                        <input type="checkbox" class="criteriaSelector" value="<?= $criteria->ID; ?>" <?php echo $criteria->status == 1 ? "checked" : null ?>>
                                                                        <span class="slider" style="width:40px;"></span>
                                                                    </label>
                                                                </div>
                                                        <?php
                                                            }
                                                        ?>
                                                    </td>
                                                </tr>
                                        <?php
                                            } 
                                        ?>
                                    </tbody>
                                </table>
                                
                                <script>
                                    $(document).on("click", ".criteriaSelector", function ()
                                    {
                                        $.ajax(
                                        {
                                            url:"toggle-criteria.php",
                                            type:'post',
                                            data:
                                            {
                                                id: $(this).val()
                                            }
                                        });
                                    });
                                </script>
                            </div>
                        </div>
                    </form>	
                </div>
                <div class="col-12 col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Past Observations</h4>
                            <?php 
                                $observations = $scdb->get_results("SELECT tb.ID as ID, tb.time, tb.filePath as filePath FROM learner_task_bookings tb LEFT JOIN learner_tasks lt ON tb.taskID = lt.ID LEFT JOIN eps_tasks ct ON lt.taskID = ct.ID WHERE ct.type = 4 AND tb.status = 3");
                                foreach ($observations as $observation)
                                {
                                    $date = date("jS F Y", $observation->time);
                                    $checkedCriteria = $scdb->get_results("SELECT * FROM learner_criteria WHERE courseID = '" . $learnerCourse->courseID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND observationID = '" . $observation->ID . "';");
                            ?>
                                    
                                    <h5><strong><?php echo $date; ?></strong></h5>
                                    <ul>
                                        <?php
                                            foreach ($checkedCriteria as $criteria)
                                            {
                                                $criteriaDetails = $scdb->get_row("SELECT * FROM eps_course_criteria WHERE ID = '" . $criteria->criteriaID . "';");
                                        ?>
                                                <li><?php echo $criteriaDetails->title; ?></li>
                                        <?php
                                            }
                                        ?>
                                    </ul>
                            <?php
                                    if ($observation->filePath != "")
                                    {
                            ?>
                                        <a href="uploaded_docs/<?php echo $observation->filePath; ?>">
                                            <button type="button" class="btn btn-md btn-info">View Document</button>
                                        </a>
                            <?php
                                    }
                            ?>
                                    <hr>
                            <?php
                                }
                                $observations = $scdb->get_results("SELECT tb.ID as ID, tb.time, tb.filePath as filePath FROM learner_task_bookings tb LEFT JOIN learner_tasks lt ON tb.taskID = lt.ID LEFT JOIN eps_custom_tasks ct ON lt.taskID = ct.ID WHERE ct.type = 4 AND tb.status = 3 AND lt.custom = 1");
                                foreach ($observations as $observation)
                                {
                                    $date = date("jS F Y", $observation->time);
                                    $checkedCriteria = $scdb->get_results("SELECT * FROM learner_criteria WHERE courseID = '" . $learnerCourse->courseID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND observationID = '" . $observation->ID . "';");
                            ?>
                                    
                                    <h5><strong><?php echo $date; ?></strong></h5>
                                    <ul>
                                        <?php
                                            foreach ($checkedCriteria as $criteria)
                                            {
                                                $criteriaDetails = $scdb->get_row("SELECT * FROM eps_course_criteria WHERE ID = '" . $criteria->criteriaID . "';");
                                        ?>
                                                <li><?php echo $criteriaDetails->title; ?></li>
                                        <?php
                                            }
                                        ?>
                                    </ul>
                            <?php
                                    if ($observation->filePath != "")
                                    {
                            ?>
                                        <a href="uploaded_docs/<?php echo $observation->filePath; ?>">
                                            <button type="button" class="btn btn-md btn-info">View Document</button>
                                        </a>
                            <?php
                                    }
                            ?>
                                    <hr>
                            <?php
                                }
                            ?>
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