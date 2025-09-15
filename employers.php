<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';
include 'inc/simple-table.php';
get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="dist/css/simple-table.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Employers</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Employers");
                    bread_button("Add Employer", "add-employer.php", "fa-user-plus");
                    close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-12">
                        <?php
                            $table = new simpleTable("employers");

                            $table->setHeaders(["Employer", "Contact Name", "Contact Number", "Employees", "Location", "Sub Employers"]);
                            $table->setQuery("SELECT * FROM employers WHERE active > 0 AND parentID = 0 ORDER BY companyName ASC;");

                            $table->setPageControl();
                            $table->setLengthControl();
                            $table->setSearchable();
                            $table->setFullSort();
                            $table->setSort(0, "ASC");
                            $table->setEmptyText("There are no employers that match your criteria");
                            $table->setLengthControlText("Employer");
                            $table->setLengthOptions([0, 10, 25, 50, 100]);

                            $table->setMappings(function ($record) use ($demodb)
                            {
                                $mainContact = $scdb->get_row("SELECT * FROM employer_contacts WHERE contactEmployer = '" . $record->ID . "' ORDER BY ID ASC;");
                                $coverage = $scdb->get_var("SELECT name FROM coverages WHERE ID = " . $record->coverage . ";");
                                $subEmployers = $scdb->get_var("SELECT COUNT(*) FROM employers WHERE parentID = '" . $record->ID . "';");

                                if (!$mainContact)
                                {
                                    $contactName = "None";
                                    $contactTel = "None";
                                }
                                else
                                {
                                    $contactName = $mainContact->contactName;
                                    $contactTel = $mainContact->contactTel;
                                }

                                $title = "<a href='view-employer.php?eid=" . $record->ID . "'><strong>" . $record->companyName . "</strong></a>";

                                return [
                                    [$title,               $contactName, $contactTel, $record->employeeCount, $coverage, $subEmployers],
                                    [$record->companyName, $contactName, $contactTel, $record->employeeCount, $coverage, $subEmployers]
                                ];
                            });

                            $table->buildTable();
                        ?>
                    </div>
                </div>
            </div>
        </div>


        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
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
                    [0, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>
</body>

</html>