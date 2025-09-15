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
            <p class="loader__label">Compliance Document Report</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
            get_topbar();
            get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
                    <!--- BREADCRUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600"><b>Compliance Document Report</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Compliance Document Report</li>
                            </ol>

                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <button id="download-data" class="btn btn-info btn-md">Export Data</button>
                                <div class="table-responsive mt-40">
                                    <table class="table display table-bordered table-striped" id="example">
                                        <thead>
                                            <tr>
                                                <th>Learner Name</th>
                                                <th>Document Type</th>
                                                <th>Waiting Since</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $learners = $scdb->get_results("SELECT l.ID, ld.fileType, l.firstName, l.lastName, ld.uploadDate FROM learner_docs ld LEFT JOIN leads l ON ld.leadID = l.ID WHERE ld.checked = 0 AND l.ID IS NOT NULL ORDER BY CONCAT(l.firstName, ' ', l.lastName) ASC;");
                                                $requiredDocs = $scdb->get_col("SELECT ID FROM file_types WHERE learnerRequired = 1;");

                                                foreach ($learners as $learner)
                                                {
                                                    if (!in_array($learner->fileType, $requiredDocs)) continue;
                                                    $filetype = $scdb->get_var("SELECT type FROM file_types WHERE ID = '" . $learner->fileType . "';");
                                            ?>
                                                    <tr>
                                                        <td><a href="get-learner.php?id=<?= $learner->ID; ?>"><strong><?= $learner->firstName . " " . $learner->lastName; ?></strong></a></td>
                                                        <td><?= $filetype; ?><br></td>
                                                        <td><?= date("jS M Y \a\\t H:i", strtotime($learner->uploadDate)); ?></td>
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
        //initialize DataTable
        var table = $('#example').DataTable({
            "order": [
                [0, 'asc']
            ],
            "displayLength": 25
        });
        //click event on download data button
        $('#download-data').click(function() {
            //initialize empty data arrays
            var data = [];
            var headers = [];

            //iterate over each table header and trim text + push to array
            $('#example thead th').each(function() {
                headers.push($(this).text().trim());
            });
            data.push(headers);

            //use DataTables API to get all rows
            table.rows().every(function() {
                var rowData = [];
                //iterate over each cell in a row, trim the text and add it to the row data array
                $(this.node()).find('td').each(function() {
                    rowData.push($(this).text().trim());
                });
                data.push(rowData);
            });

            $.ajax({
                type: "POST",
                url: "export-csv.php",
                contentType: "application/json",
                //send data as JSON
                data: JSON.stringify({
                    data: data
                }),
                success: function(response) {
                    //create a Blob object representing the data as a CSV file
                    var blob = new Blob([response], {
                        type: 'text/csv'
                    });
                    //create a URL for the blob object
                    var downloadUrl = URL.createObjectURL(blob);
                    //create a temp anchor element
                    var a = document.createElement("a");
                    a.href = downloadUrl; //set the href of the anchor to the blob URL
                    a.download =
                        "exported_data.csv"; //set the default download file name
                    document.body.appendChild(a); //append the anchor to the body
                    a.click(); //click the anchor to trigger the download
                    a.remove(); //remove the anchor from the body
                },
                error: function(xhr, status, error) {
                    console.error('Export failed:', error);
                }
            });
        });
    </script>
</body>

</html>