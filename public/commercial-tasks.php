<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php'; 

$mid = isset($_GET['mid']) ? $_GET['mid'] : 0;

get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
	<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Tasks</p>
        </div>
    </div>
	
    <div id="main-wrapper">
        <?php 
		get_topbar();get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php 
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Tasks");
                    bread_button("Add Task", "add-commercial-task.php", "fa-plus");
                    close_breadcrumbs();
                ?>
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive mt-40">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Task Name</th>
                                                <th>Type</th>
                                                <th>Estimated Time</th>
                                                <th>Tags</th>
												<th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php 
                                                $tasks = $scdb->get_results("SELECT * FROM commercial_tasks ORDER BY ID DESC");
                                                foreach($tasks as $task)
                                                {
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
                                                            $type = "Worksheet Upload";
                                                            break;
                                                        case '2':
                                                            $type = "Watch Video";
                                                            break;
                                                        case '3':
                                                            $type = "Witness Testimony";
                                                            break;
                                                        case '4':
                                                            $type = "Observation";
                                                            break;
                                                        case '5':
                                                            $type = "Professional Discussion";
                                                            break;
                                                        case '6':
                                                            $type = "Reflective Account";
                                                            break;
                                                        case '7':
                                                            $type = "Resources Actioned";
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
                                                        <td>
                                                            <?php 
                                                                if (isset($mid) && $mid != 0)
                                                                {
                                                            ?>
                                                                    <a href="view-commercial-task.php?tid=<?php echo $task->ID;?>&mid=<?php echo $mid; ?>""><i class="fas fa-search fa-lg"></i></a>
                                                                    <a href="add-task-to-module.php?tid=<?php echo $task->ID;?>&mid=<?php echo $mid; ?>"><i class="fas fa-plus fa-lg"></i></a>
                                                            <?php
                                                                }
                                                                else
                                                                {
                                                            ?>
                                                                    <a href="view-commercial-task.php?tid=<?php echo $task->ID;?>"><i class="fas fa-search fa-lg"></i></a>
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <footer class="footer">
            <?php include("inc/footer-text.php");?>
        </footer>
    </div>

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
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <!--morris JavaScript -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
	<script>
    	$(function() {
			$('#example').DataTable({
                "order": [
                    [0, 'desc']
                ],
                "displayLength": 25,
            });
		});
    </script>
</body>

</html>