<?php
include 'load.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Paperwork Tracking Report</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Paperwork Tracking Report");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive mt-40">
                                    <button id="exportBtn" class="btn btn-info btn-md">Export Data</button>
                                    <table class="table display table-bordered table-striped" id="example" style="min-width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>Learner Name</th>
                                                <th>Contract Reference</th>
                                                <th>Course</th>
                                                <th>SOF</th>
                                                <th>Start Date</th>
                                                <th>ILR Export Status</th>
                                                <th>Last Positive Attendance</th>
                                                <th>Attendance Flags</th>
                                                <th>Absence Count</th>
                                                <th>Start ILP Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                    <form id="exportForm" action="export_paperwork_tracking_report.php" method="post" style="display: none;">
                                        <input type="hidden" name="searchValue" id="exportSearchValue">
                                        <input type="hidden" name="orderColumn" id="exportOrderColumn">
                                        <input type="hidden" name="orderDir" id="exportOrderDir">
                                    </form>
                                </div>
                            </div>
                        </div>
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
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script>
        $(function() {
            $.fn.dataTable.ext.order['attendanceFlags'] = function (settings, col) {
                return this.api().column(col, { order: 'index' }).nodes().map(function (td, i) {
                    // Extract severity value from the flagsInfo
                    const flagsInfo = $(td).text(); // get the text of the cell
                    const severities = flagsInfo.match(/\(Severity: (\d+)\)/g); // match severity patterns

                    if (severities) {
                        // Return the highest severity found in the cell (lowest number = highest priority)
                        return Math.min(...severities.map(severity => parseInt(severity.match(/\d+/)[0])));
                    }
                    return Number.MAX_VALUE; // Assign a high value for sorting if no flags
                });
            };

            $('#example').DataTable({
                "serverSide": true,
                "ajax": {
                    "url": "paperwork_tracking_report_data.php",
                    "type": "POST"
                },
                "columns": [{
                        "data": "fullName"
                    },
                    {
                        "data": "contractRef"
                    },
                    {
                        "data": "courseName"
                    },
                    {
                        "data": "sof"
                    },
                    {
                        "data": "startDate"
                    },
                    {
                        "data": "exportStatus"
                    },
                    {
                        "data": "lastPositiveAttendance"
                    },
                    {
                        "data": "attendanceFlags",
                        "orderData": 6 // Reference to the column number for attendance flags
                    },
                    {
                        "data": "absenceCount"
                    },
                    {
                        "data": "startILP"
                    }
                ],
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25
            });
        });


        document.getElementById('exportBtn').addEventListener('click', function() {
            var table = $('#example').DataTable();
            var order = table.order()[0];
            var searchValue = table.search();

            document.getElementById('exportSearchValue').value = searchValue;
            document.getElementById('exportOrderColumn').value = order[0];
            document.getElementById('exportOrderDir').value = order[1];

            document.getElementById('exportForm').submit();
        });
    </script>
</body>

</html>