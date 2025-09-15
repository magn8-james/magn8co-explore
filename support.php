<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
include 'load.php';
include 'inc/simple-table.php';

$clientID = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clientID';");

get_header_top(); 
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="dist/css/simple-table.css">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Magn8 Support</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Support");
                    bread_button("Create Ticket", "view-support-ticket.php", "fa-plus");
                    close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-8">
                        <?php
                            $table = new simpleTable("magn8Tickets");

                            $table->setHeaders(["ID", "Title", "Submitted At", "Last Update", "Status", "Priority", "ETA"]);
                            $table->setQuery("SELECT t.ID, t.title, t.requestedAt, t.lastUpdate, ts.name AS status, tp.name AS priority, tt.name AS type, c.name AS clientName, t.requestedBy, t.deadline, t.clientID, t.requestedClient, t.parentID
                                FROM magn8_tickets t 
                                LEFT JOIN magn8_clients c ON t.clientID = c.ID
                                LEFT JOIN magn8_ticket_types tt ON t.typeID = tt.ID
                                LEFT JOIN magn8_ticket_priorities tp ON t.priorityID = tp.ID
                                LEFT JOIN magn8_ticket_statuses ts ON t.statusID = ts.ID
                                LEFT JOIN magn8_accounts st ON t.staffID = st.ID
                                WHERE t.clientID = '" . $clientID . "'
                                AND public = 1
                            ;");

                            $table->setDatabase("demodb");
                            $table->setPageControl();
                            $table->setLengthControl();
                            $table->setSearchable();
                            $table->setFullSort();
                            $table->setSort(0, "ASC");
                            $table->setEmptyText("There are no tickets that match your criteria");
                            $table->setLengthControlText("Ticket");
                            $table->setLengthOptions([0, 10, 25, 50, 100]);

                            $table->setMappings(function ($record) use ($demodb)
                            {
                                $requestedAt = date("jS M Y", $record->requestedAt);
                                $lastUpdate = date("jS M Y", $record->lastUpdate);
                                $deadline = $record->deadline != 0 ? date("jS M Y", $record->deadline) : "No ETA";

                                $name = "<a href='view-support-ticket.php?id=" . $record->ID . "'><strong>" . $record->title . "</strong></a>";
                                $idBlock = "<span class='textBlock'>#" . $record->ID . "</span>";
                                return [
                                    [
                                        $idBlock, 
                                        $name, 
                                        $requestedAt, 
                                        $lastUpdate, 
                                        $record->status,
                                        $record->priority,
                                        $deadline
                                    ],
                                    [
                                        $record->ID, 
                                        $record->title, 
                                        $record->requestedAt, 
                                        $record->lastUpdate, 
                                        $record->status,
                                        $record->priority,
                                        $record->deadline
                                    ]
                                ];
                            });

                            $table->buildTable();
                        ?>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title section_title">Magn8 Support</h5>
                                <p>You can use the Magn8 Support system to talk directly to our team. Report issues, ask for support, or request new features. For each enquiry, create a ticket using the button in the top right corner of your screen.</p>
                                <p>When submitting a ticket, please complete the form in as much detail as you can as this will significantly speed up our ability to support you and minimise the need for further clarification.</p>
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
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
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
        $(function() {
            $('#example2').DataTable({
                "order": [
                    [0, 'desc']
                ],
                "displayLength": 25,
            });
        });
    </script>
</body>

</html>