<?php
include 'load.php';
include 'inc/simple-table.php';

get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="dist/css/simple-table.css" rel="stylesheet" />

<body class="horizontal-nav skin-megna fixed-layout">
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Initial Assessments</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Initial Assessments");
                    bread_button("Create Assessment", "add-assessment.php", "fa-plus");
                    close_breadcrumbs();
                ?>
                <div class="row mt-1">
                    <div class="col-12">
                        <?php
                            $table = new simpleTable("initialAssessments");

                            $table->setHeaders(["Title", "Description", "Courses", "Created At", "Created By"]);
                            $table->setQuery("SELECT * FROM ia_assessments;");

                            $table->setPageControl();
                            $table->setLengthControl();
                            $table->setSearchable();
                            $table->setFullSort();
                            $table->setSort(0, "ASC");
                            $table->setEmptyText("There are no assessments that match your criteria");
                            $table->setLengthControlText("Assessment");
                            $table->setLengthOptions([0, 10, 25, 50, 100]);

                            $table->setMappings(function ($record) use ($scdb)
                            {
                                $title = "<a href='view-assessment.php?id=" . $record->ID . "'><strong>" . $record->title . "</strong></a>";

                                $courses = $scdb->get_var("SELECT COUNT(*) FROM ia_courses WHERE assessmentID = '" . $record->ID . "';");

                                $createdAt = date("jS M Y", $record->createdAt);
                                $createdBy = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM admin_users WHERE userID = '" . $record->createdBy . "';");

                                return [
                                    [$title,         $record->description, $courses, $createdAt,         $createdBy],
                                    [$record->title, $record->description, $courses, $record->createdAt, $createdBy]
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
    <!-- jQuery (Required) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
</body>

</html>