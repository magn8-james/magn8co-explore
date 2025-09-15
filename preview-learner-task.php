<?php
include 'load.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$pid = isset($_GET['pid']) ? $_GET['pid'] : 0;
$tid = isset($_GET['tid']) ? $_GET['tid'] : 0;

$task = $scdb->get_row("SELECT * FROM eps_tasks WHERE ID = '" .  $tid . "';");
$course = $scdb->get_row("SELECT * FROM eps_courses WHERE ID = '" .  $pid . "';");

$statusString = "Ongoing";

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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Preview Task");
                    close_breadcrumbs();
                ?>

				<div class="row mt-3">
                    <div class="col-12 col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title d-flex justify-content-between"><div>Task Details</div></h4>
                                <p class="mb-1"><strong>Task Name:</strong> <?php echo $task->name; ?></p>
                                <p class="mb-1"><strong>Estimated time:</strong> <?php echo $task->time; ?> Hours</p>
                                <p class="mb-1"><strong>Time spent:</strong> 0 Hours</p>
                                <p class="mb-1"><strong>Status:</strong> <?php echo $statusString; ?></p>
                                <div class="row ml-0">
                                    <button type="button" class="btn btn-md btn-info mr-2" id="showChat">View Chat</button>
                                    <button type="button" class="btn btn-md btn-info hidden mr-2" id="showDescription">View Description</button>
                                </div>
                                <script>
                                    $("#showChat").click(function ()
                                    {
                                        $("#description").addClass("hidden");
                                        $("#chat").removeClass("hidden");
                                        $("#showChat").addClass("hidden");
                                        $("#showDescription").removeClass("hidden");
                                    });
                                    $("#showDescription").click(function ()
                                    {
                                        $("#description").removeClass("hidden");
                                        $("#chat").addClass("hidden");
                                        $("#showChat").removeClass("hidden");
                                        $("#showDescription").addClass("hidden");
                                    });
                                </script>
                            </div>
                        </div>

                        <div class="card <?php echo $task->type != "1" && $task->type != "3" ? "hidden" : null; ?>">
                            <div class="card-body">
                                <h4 class="card-title section_title">Submitted Work</h4>
                            </div>
                        </div>

                        <div class="card <?php echo $task->type != "4" && $task->type != "5" ? "hidden" : null; ?>">
                            <div class="card-body">
                                <h4 class="card-title section_title">Scheduled For</h4>
                            </div>
                        </div>
                        
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Task Materials</h4>
                                <?php 
                                    $materials = $scdb->get_results("SELECT * FROM task_materials WHERE taskID = '" . $tid . "';");
                                    if (count($materials) >= 1)
                                    {
                                        
                                        foreach ($materials as $material)
                                        {
                                ?>
                                            <a href="uploaded_docs/<?php echo $material->path; ?>" target="_blank">
                                                <div class="notification d-flex justify-content-between mt-2">
                                                    <div class="moduleTitle"><?php echo $material->name; ?></div>
                                                    <form method="post" class="d-flex">
                                                        <button type="submit" class="btn px-2 moduleStatus rejected ml-1" name="removeMaterial" value="<?php echo $material->ID; ?>" title="Remove Material"> &nbsp;<i class='fas fa-trash'></i>&nbsp; </button>
                                                    </form>
                                                </div>
                                            </a>
                                <?php
                                        }
                                    }
                                    else
                                    {
                                ?>
                                        <p>This task has no learning materials attached.</p>
                                <?php
                                    }
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-8">
                        <div class="card <?php echo $sentMessage ? "hidden" : null; ?>" id="description">
                            <div class="card-body">
                                <h4 class="card-title section_title">Task Description</h4>
                                <textarea name="taskDescription" id="taskDescription"><?php echo $task->taskDescription; ?></textarea>
                            </div>
                        </div>
                        <div class="card <?php echo !$sentMessage ? "hidden" : null; ?>" id="chat">
                            <div class="card-body">
                                <h4 class="card-title section_title">Chat</h4>
                                <div class="messageArea"></div>
                                <form class="row messageActionBar" method="post">
                                    <textarea class="messageInput" name="messageInput" placeholder="Send Message..." autofocus="autofocus" disabled></textarea>
                                    <button type="button" class="btn btn-info btn-lg waves-effect waves-light messageSend"><i class="fas fa-paper-plane" aria-hidden="true"></i></button>
                                </form>
                            </div>
                        </div>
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

    <script src="assets/node_modules/tinymce/tinymce.min.js"></script>

    <script>
        $(document).ready(function() 
        {
            tinymce.init(
            {
                selector: "textarea#taskDescription",
                theme: "modern",
                readonly: 1,
                menubar: false,         
                statusbar: false,
                toolbar: false,
                plugins: ["autoresize"],
                autoresize_bottom_margin: 5
            });
        });
    </script>
</body>

</html>