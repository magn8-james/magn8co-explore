<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php'; 
include 'inc/simple-table.php'; 

$mid = isset($_GET['mid']) ? $_GET['mid'] : 0;

get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
	<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
	<link href="dist/css/simple-table.css" rel="stylesheet">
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
                    bread_button("Add Task", "add-eps-task.php", "fa-plus");
                    close_breadcrumbs();
                ?>
				
                <?php
                    $table = new simpleTable("epsTasks");
                    // check if adding to module and if so add selection with button to ajax call the adding php file

                    $table->setHeaders(["Name", "Type", "Time", "Tags", "Tools"]);
                    $table->setQuery("SELECT *, '" . $mid . "' AS moduleID FROM eps_tasks;");

                    $table->setPageControl();
                    $table->setLengthControl();
                    $table->setSearchable();
                    $table->setFullSort();
                    $table->setSort(0, "ASC");
                    $table->setEmptyText("There are no modules that match your criteria");
                    $table->setLengthControlText("Module");
                    $table->setLengthOptions([0, 10, 25, 50, 100]);

                    $table->setMappings(function ($record) use ($scdb)
                    {
                        $title = "<a href='view-eps-task.php?tid=" . $record->ID . "'><strong>" . $record->name . "</strong></a>";
                        
                        $tags = $scdb->get_col("SELECT tagID FROM task_tags WHERE taskID = '" . $record->ID . "';");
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
                        switch ($record->type) 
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
                            case '8':
                                $type = "Certificate Upload";
                                break;
                            default:
                                break;
                        }

                        $tools = $record->moduleID != 0 ? "<a href='add-task-to-module.php?tid=" . $record->ID . "&mid=" . $record->moduleID . "'><i class='fas fa-plus fa-lg'></i></a>" : "None";

                        return [
                            [$title, $type, $record->time . " Hours", $tagString, $tools],
                            [$record->name, $type, $record->time, $tagString, 1]
                        ];
                    });

                    $table->buildTable();
                ?>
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