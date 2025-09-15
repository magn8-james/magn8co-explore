<?php
include 'load.php';

get_header_top();
?>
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
            <p class="loader__label">Progressions Report</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Progressions Report");
                    close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <button id="exportBtn" class="btn btn-info btn-md">Export Data</button>

                                <div class="table-responsive mt-40">
                                    <table class="table display table-bordered table-striped" id="example">
                                        <thead>
                                            <tr>
                                                <th>Learner</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>Address</th>
                                                <th>Employment Status</th>
                                                <th>Course Name</th>
                                                <th>Cohort ID</th>
                                                <th>SOF</th>
                                                <th>Completion Status</th>
                                                <th>Start Date</th>
                                                <th>Expected End Date</th>
                                                <th>Final Payment</th>
                                                <th>ILR Export Status</th>
                                                <th>Booked for Interview</th>
                                                <th>M2 Claimed</th>
                                                <th>M2 Claim Date</th>
                                                <th>M3 Claimed</th>
                                                <th>M3 Claim Date</th>
                                                <th>Historic Progressions</th>
                                                <th>LLDD</th>
                                                <th>Careers Coach</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- to be populated by ajax -->
                                        </tbody>
                                    </table>
                                    <form id="exportForm" action="export_progressions_report.php" method="post" style="display: none;">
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
        $(document).ready(function() {
            var tableId = 'example';
            var fileName = 'Progressing_Report';

            var table = $('#' + tableId).DataTable({
                "serverSide": true,
                "processing": true,
                "ajax": {
                    "url": "progressions_report_data.php",
                    "type": "POST"
                },
                "columns": [{
                        "data": "Learner"
                    },
                    {
                        "data": "Email"
                    },
                    {
                        "data": "Tel"
                    },
                    {
                        "data": "Address"
                    },
                    {
                        "data": "EmploymentStatus"
                    },
                    {
                        "data": "Course"
                    },
                    {
                        "data": "CohortID"
                    },
                    {
                        "data": "SOF"
                    },
                    {
                        "data": "CompletionStatus"
                    },
                    {
                        "data": "StartDate"
                    },
                    {
                        "data": "EndDate"
                    },
                    {
                        "data": "FinalPayment"
                    },
                    {
                        "data": "ExportStatus"
                    },
                    {
                        "data": "BookedInterview"
                    },
                    {
                        "data": "M2Claimed"
                    },
                    {
                        "data": "M2ClaimDate"
                    },
                    {
                        "data": "M3Claimed"
                    },
                    {
                        "data": "M3ClaimDate"
                    },
                    {
                        "data": "HistoricProgression"
                    },
                    {
                        "data": "LLDD"
                    },
                    {
                        "data": "CareersCoach"
                    }
                ],
                "order": [
                    [0, 'asc']
                ],
                "pageLength": 25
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

            function stripHtml(html) {
                var tmp = document.createElement("DIV");
                tmp.innerHTML = html;
                return tmp.textContent || tmp.innerText || "";
            }

            function convertToCSV(data) {
                var csv = '';
                var headers = [];

                // Get the headers from the table
                $('#' + tableId + ' thead th').each(function() {
                    headers.push('"' + $(this).text().trim().replace(/"/g, '""') + '"');
                });
                csv += headers.join(',') + '\n';

                // Process data rows
                data.forEach(function(row) {
                    var rowData = [];
                    table.columns().every(function() {
                        var colData = this.dataSrc();
                        var cellData = row[colData];
                        if (cellData === null || cellData === undefined) cellData = '';
                        else {
                            // Strip HTML tags if necessary
                            cellData = stripHtml(cellData.toString());
                        }
                        // Escape double quotes
                        cellData = '"' + cellData.replace(/"/g, '""') + '"';
                        rowData.push(cellData);
                    });
                    csv += rowData.join(',') + '\n';
                });

                return csv;
            }

            function downloadCSV(csvData, filename) {
                var blob = new Blob([csvData], {
                    type: 'text/csv;charset=utf-8;'
                });
                if (navigator.msSaveBlob) { // For IE 10+
                    navigator.msSaveBlob(blob, filename);
                } else {
                    var link = document.createElement("a");
                    if (link.download !== undefined) { // Feature detection
                        var url = URL.createObjectURL(blob);
                        link.setAttribute("href", url);
                        link.setAttribute("download", filename);
                        link.style.visibility = 'hidden';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    }
                }
            }
        });
    </script>
</body>

</html>