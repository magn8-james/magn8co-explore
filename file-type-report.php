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
            <p class="loader__label">File Type Report</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "File Type Report");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive mt-40">
                                    <button id="exportBtn" class="btn btn-info btn-md">Export Data</button>
                                    <!-- <button id="exportBtn2" class="btn btn-info btn-md">Export Data </button> -->
                                    <table class="table display table-bordered table-striped" id="example" style="min-width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>Learner Name</th>
                                                <th>ULN</th>
                                                <th>Course Name</th>
                                                <th>Start Date</th>
                                                <th>Cohort ID</th>
                                                <th>Contract Reference</th>
                                                <th>ILR Export Status</th>
                                                <th>ILR Completion Status</th>
                                                <th>ILR Outcome Status</th>
                                                <th>Uploaded Documents</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                    <form id="exportForm" action="export_file_type_report.php" method="post" style="display: none;">
                                        <input type="hidden" name="searchValue" id="exportSearchValue">
                                        <input type="hidden" name="orderColumn" id="exportOrderColumn">
                                        <input type="hidden" name="orderDir" id="exportOrderDir">
                                    </form>
                                    <form id="exportForm2" action="export_file_type_report2.php" method="post" style="display: none;">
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
            $('#example').DataTable({
                "serverSide": true,
                "processing": true,
                "ajax": {
                    "url": "file_type_report_data.php",
                    "type": "POST"
                },
                "columns": [{
                        "data": "fullName",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "uln",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "courseName",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "startDate",
                        "orderable": true,
                        "searchable": true,
                        "render": function(data, type, row) {
                            if (type === 'display') {
                                return data;
                            }
                            // Convert dd/mm/yyyy to yyyy-mm-dd for proper sorting
                            if (type === 'sort' && data) {
                                const parts = data.split('/');
                                return `${parts[2]}-${parts[1]}-${parts[0]}`;
                            }
                            return data;
                        }
                    },
                    {
                        "data": "cohortNumber",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "contractRef",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "exportStatus",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "completionStatus",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "outcomeStatus",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "fileTypes",
                        "orderable": true,
                        "searchable": true,
                        "render": function(data, type, row) {
                            if (type === 'sort' || type === 'filter') {
                                // Remove HTML tags for sorting and filtering
                                return data.replace(/<br\s*\/?>/g, ' ');
                            }
                            return data;
                        }
                    }
                ],
                "order": [
                    [0, 'asc']
                ],
                "pageLength": 25,
                "dom": '<"top"lf>rt<"bottom"ip><"clear">',
                "language": {
                    "search": "Search:",
                    "lengthMenu": "Show _MENU_ entries",
                    "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                    "infoEmpty": "Showing 0 to 0 of 0 entries",
                    "infoFiltered": "(filtered from _MAX_ total entries)"
                }
            });
        });


        document.getElementById('exportBtn').addEventListener('click', function() {
            var table = $('#example').DataTable();
            var order = table.order()[0];
            var searchValue = table.search();

            // document.getElementById('exportSearchValue').value = searchValue;
            // document.getElementById('exportOrderColumn').value = order[0];
            // document.getElementById('exportOrderDir').value = order[1];

            document.getElementById('exportForm').submit();
        });



        document.getElementById('exportBtn2').addEventListener('click', function() {
            var table = $('#example').DataTable();
            var order = table.order()[0];
            var searchValue = table.search();

            // document.getElementById('exportSearchValue').value = searchValue;
            // document.getElementById('exportOrderColumn').value = order[0];
            // document.getElementById('exportOrderDir').value = order[1];

            document.getElementById('exportForm2').submit();
        });
    </script>
</body>

</html>