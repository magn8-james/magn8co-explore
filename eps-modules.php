<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php'; 
include 'inc/simple-table.php'; 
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
            <p class="loader__label">Added Learning Modules</p>
        </div>
    </div>
	
    <div id="main-wrapper">
        <?php 
		get_topbar();get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php 
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Modules");
                    bread_button("Add Module", "add-eps-module.php", "fa-plus");
                    close_breadcrumbs();
                ?>
				
                <?php
                    $table = new simpleTable("epsModules");

                    $table->setHeaders(["Name", "Description", "Length", "Tasks"]);
                    $table->setQuery("SELECT * FROM eps_modules;");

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
                        $title = "<a href='view-eps-module.php?caid=" . $record->ID . "'><strong>" . $record->moduleName . "</strong></a>";
                        $description = $record->moduleDescription != "" ? $record->moduleDescription : "No Description";

                        $taskCount = $scdb->get_var("SELECT COUNT(*) FROM module_tasks WHERE moduleID = '" . $record->ID . "';");

                        return [
                            [$title, $description, $record->length . " Days", $taskCount],
                            [$record->moduleName, $description, $record->length, $taskCount]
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