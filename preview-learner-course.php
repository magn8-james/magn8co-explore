<?php
include 'load.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$pid = isset($_GET['pid']) ? $_GET['pid'] : 0;

$course = $scdb->get_row("SELECT * FROM eps_courses WHERE ID = '" .  $pid . "';");

$updated = $scdb->query("UPDATE learner_accounts SET learnerPassword = '" . $hashed . "', resetPassword = 1 WHERE learnerID = 14;");

$timeWidth = floor(((time() - strtotime("-1 week")) / (strtotime("+1 week") - strtotime("-1 week"))) * 100);

get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
	<link href="dist/css/pages/float-chart.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
	<link rel="stylesheet" href="dist/css/pages/index.css" />
	<script type="text/javascript" src="dist/js/pages/highlight.pack.js"></script>
    <script>hljs.initHighlightingOnLoad();</script>	
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <link href="assets/node_modules/typeahead.js-master/dist/typehead-min.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
	<link href="assets/node_modules/chartist-js/dist/chartist.min.css" rel="stylesheet">
    <link href="assets/node_modules/chartist-js/dist/chartist-init.css" rel="stylesheet">
    <link href="assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css" rel="stylesheet">
    <link href="assets/node_modules/css-chart/css-chart.css" rel="stylesheet">
    <link rel="stylesheet" href="/dist/css/dropify.min.css">
    <link href="dist/css/custom.css" rel="stylesheet" type="text/css"/>

<!-- END OF PAGE HEAD FILES -->
<?php 
get_header_end();
?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div id="main-wrapper">
        <?php 
            get_topbar();
            // get_mobile_topbar();
            get_leftbar(); 
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Preview Course");
                    close_breadcrumbs();
                ?>

				<div class="row mt-3">
                    <div class="col-12 col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title d-flex justify-content-between"><div>Task Details</div></h4>
                                <h4><strong><?php echo $course->courseName; ?></strong></h4>
                                <label class="mb-0"><strong>Timeline: </strong></label>
                                <div class="timeBar">
                                    <div class="timePercent" style="width: <?php echo $timeWidth; ?>%;"></div>
                                </div>
                                <div class="timeLabels d-flex justify-content-between">
                                    <div class="timeLabel"><?php echo date("jS F Y", strtotime("-1 week")); ?></div>
                                    <div class="timeLabel"><?php echo date("jS F Y", strtotime("+1 week")); ?></div>
                                </div>
                                <label class="mb-0 mt-2"><strong>Tasks: </strong></label>
                                <div class="taskBar">
                                    <div class="taskPercent" style="width: 0%;"></div>
                                    <div class="submitPercent" style="width: 0%;"></div>
                                </div>
                                <div class="taskLabels d-flex justify-content-end">
                                    <div class="completeLabel ml-2 mt-1">Complete: 0%</div>
                                    <div class="submittedLabel ml-2 mt-1">Submitted: 0%</div>
                                </div>
                                <label class="mb-0 mt-2"><strong>Criteria: </strong></label>
                                <div class="taskBar">
                                    <div class="taskPercent" style="width: 0%;"></div>
                                </div>
                                <div class="taskLabels d-flex justify-content-end">
                                    <div class="completeLabel ml-2 mt-1">Met: 0%</div>
                                </div>
                                <label class="mb-0 mt-2"><strong>Notifications: </strong></label>
                                <div class="notification">No Notifications</div>
                                <label class="mb-0 mt-2"><strong>Course Modules: </strong></label>
                                <?php 
                                    $courseModules = $scdb->get_results("SELECT * FROM eps_course_modules WHERE courseID = '" . $course->ID . "' ORDER BY courseOrder ASC;");
                                    foreach ($courseModules as $key => $courseModule)
                                    {
                                        $module = $scdb->get_row("SELECT * FROM eps_modules WHERE ID = '" . $courseModule->moduleID . "';");
                                        $moduleStatusClass = "";
                                        $moduleStatusString = "<i class='fas fa-clock'></i>";
                                ?>
                                        <div class="module mt-2" id="module_<?php echo $key + 1; ?>">
                                            <div class="moduleHeader">
                                                <div class="moduleTitle"><strong>Module <?php echo $key + 1; ?> | </strong><?php echo $module->moduleName; ?></div>
                                                <div class="moduleStatus <?php echo $moduleStatusClass; ?>"><?php echo $moduleStatusString; ?></div>
                                            </div>
                                            <div class="moduleBody hidden" id="body_<?php echo $key + 1; ?>">
                                                <hr>
                                                <?php 
                                                    $moduleTasks = $scdb->get_results("SELECT * FROM module_tasks WHERE moduleID = '" . $courseModule->moduleID . "' ORDER BY ID ASC;");
                                                    foreach($moduleTasks as $moduleTask)
                                                    {
                                                        $task = $scdb->get_row("SELECT * FROM eps_tasks WHERE ID = '" . $moduleTask->taskID . "';");
                                                        $statusClass = "";
                                                        $statusString = "<i class='fas fa-clock'></i>";
                                                ?>
                                                        <div class="taskRow mt-1">
                                                            <div class="taskName"><?php echo $task->name; ?></div>
                                                            <div class="taskStatus <?php echo $statusClass; ?>"><?php echo $statusString; ?></div>
                                                        </div>
                                                <?php 
                                                    } 
                                                ?>
                                            </div>
                                        </div>
                                        <script>
                                            $("#module_<?php echo $key + 1; ?>").click(function ()
                                            {
                                                $("#body_<?php echo $key + 1; ?>").toggleClass("hidden");
                                            });
                                        </script>
                                <?php 
                                    }
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-8">
                        <?php
                            $courseModules = $scdb->get_results("SELECT * FROM eps_course_modules WHERE courseID = '" . $course->ID . "' ORDER BY courseOrder ASC;");
                            foreach ($courseModules as $key => $courseModule)
                            {
                                $module = $scdb->get_row("SELECT * FROM eps_modules WHERE ID = '" . $courseModule->moduleID . "';");
                        ?>
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title"><strong>Module <?php echo $key + 1; ?> | </strong> <?php echo $module->moduleName; ?></h4> 
                                        <h5><strong>Description:</strong></h5>
                                        <p><?php echo $module->moduleDescription; ?></p>
                                        <div class="table-responsive mt-40">
                                            <table id="example" class="table display table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Task Name</th>
                                                        <th>Due</th>
                                                        <th>Status</th>
                                                        <th>View</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                        $moduleTasks = $scdb->get_results("SELECT * FROM module_tasks WHERE moduleID = '" . $courseModule->moduleID . "' ORDER BY ID ASC;");
                                                        foreach($moduleTasks as $moduleTask)
                                                        {
                                                            $task = $scdb->get_row("SELECT * FROM eps_tasks WHERE ID = '" . $moduleTask->taskID . "';");
                                                            $statusString = "Pending";
                                                    ?>											
                                                            <tr>
                                                                <td><?php echo $task->name;?></td>
                                                                <td><?php echo date("jS F Y", strtotime("+4 days")); ?></td>
                                                                <td><?php echo $statusString; ?></td>
                                                                <td>
                                                                    <a href="preview-learner-task.php?pid=<?php echo $pid; ?>&tid=<?php echo $task->ID;?>" title="View Task"><i class="fas fa-search fa-lg"></i></a> &nbsp; 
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
                        <?php 
                            }
                        ?>
                    </div>
                </div>
			</div>
        </div>
        <footer class="footer">
            <?php include("inc/footer-text.php");?>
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
    <!-- ============================================================== -->
    <!-- This page plugins -->
	<script src="assets/node_modules/typeahead.js-master/dist/typeahead.bundle.min.js"></script>
    <script src="assets/node_modules/typeahead.js-master/typeahead.init.js"></script>
    <script src="dist/js/jquery.maskedinput.js"></script>
	<script type="text/javascript" src="dist/js/pages/gauge.js"></script>
	<script>
	function onReady(callback) {
        var intervalID = window.setInterval(checkReady, 500);

        function checkReady() {
            if (document.getElementsByTagName('body')[0] !== undefined) {
                window.clearInterval(intervalID);
                callback.call(this);
            }
        }
    }

    function show(id, value) {
        document.getElementById(id).style.display = value ? 'block' : 'none';
    }

    onReady(function () {
        show('page', true);
        show('loading', false);
});
</script>
	<script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
	<script>
    	$(function() {
			$('#example').DataTable(
            {
                "order": [
                    [2, 'asc']
                ],
                "bLengthChange" : false,
                "bFilter": false
            });
		});
    </script>
	<script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <!-- ============================================================== -->
	<script src="assets/node_modules/Chart.js/chartjs.init.js"></script>
    <script src="assets/node_modules/Chart.js/Chart.min.js"></script>
	<script src="assets/node_modules/sparkline/jquery.sparkline.min.js"></script>
    <script src="assets/node_modules/gauge/gauge.min.js"></script>

    <script src="/dist/js/dropify.min.js"></script>
    <script>
        $(function () 
        {
            $('.dropify').dropify();
        });
    </script>
</body>

</html>