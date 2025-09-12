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
            <p class="loader__label">Course RAG Report</p>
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
                        <h2 class="text-themecolor w600"><b>Course RAG Report</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Course RAG Report</li>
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
                                                <th style="text-align: center;">Course Name</th>
                                                <th style="text-align: center;">Cohort ID</th>
                                                <th style="text-align: center;">Funding</th>
                                                <th style="text-align: center; max-width: 80px;">Cohort Creation Date</th>
                                                <th style="text-align: center; max-width: 80px;">Course Start Date</th>
                                                <th style="text-align: center; max-width: 80px;">Capacity</th>
                                                <th style="text-align: center; max-width: 80px;">Enrolled Learners</th>
                                                <th style="text-align: center; max-width: 80px;">Daily Average Learners</th>
                                                <th style="text-align: center; max-width: 80px;">Forecasted Learners</th>
                                                <th style="text-align: center; max-width: 80px;">Adjustment</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $cohorts = $scdb->get_results(
                                                    "SELECT c.displayName, cc.cohortNumber, ca.start_date, cc.capacity, COUNT(lc.learnerID) as learners, cc.createDate, f.sofName
                                                    FROM course_cohorts AS cc
                                                    LEFT JOIN courses AS c ON cc.courseID = c.ID
                                                    LEFT JOIN cohort_aims AS ca ON cc.ID = ca.cohortID
                                                    LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID
                                                    LEFT JOIN funders as f ON cc.sof = f.ID
                                                    GROUP BY cc.ID ORDER BY cc.ID ASC;"
                                                );

                                                foreach ($cohorts as $cohort) {
                                                    $courseName = $cohort->displayName;
                                                    $cohortNumber = $cohort->cohortNumber;
                                                    $start = new DateTime($cohort->start_date);
                                                    $startDate = $start->format('d/m/Y');
                                                    $capacity = $cohort->capacity;
                                                    $enrolledLearners = $cohort->learners;
                                                    $funding = $cohort->sofName;

                                                    $create = new DateTime("@$cohort->createDate");
                                                    $createDate = $create->format('d/m/Y');
                                                    $currentDate = new DateTime();
                                                    $daysSince = $currentDate->diff($create)->days;
                                                    $daysTill = $start->diff($currentDate)->days;

                                                    if ($daysSince > 0)
                                                    {
                                                        $dailyAverage = round($enrolledLearners / $daysSince, 2);
                                                    }
                                                    else
                                                    {
                                                        $dailyAverage = $enrolledLearners;
                                                    }

                                                    if ($daysTill > 0)
                                                    {
                                                        $forecasted = floor($enrolledLearners + ($dailyAverage * $daysTill));
                                                    }
                                                    else
                                                    {
                                                        $forecasted = $enrolledLearners;
                                                    }

                                                    if ($enrolledLearners > 0)
                                                    {
                                                        $adjustment = round((($capacity - $forecasted) / $forecasted) * 100, 2) . '%';
                                                    }
                                                    else
                                                    {
                                                        $adjustment = 'N/A';
                                                    }
                                            ?>
                                                    <tr>
                                                        <td style="text-align: center;"><?php echo $courseName; ?></td>
                                                        <td style="text-align: center;"><?php echo $cohortNumber; ?></td>
                                                        <td style="text-align: center;"><?php echo $funding; ?></td>
                                                        <td style="text-align: center;"><?php echo $createDate; ?></td>
                                                        <td style="text-align: center;"><?php echo $startDate; ?></td>
                                                        <td style="text-align: center;"><?php echo $capacity; ?></td>
                                                        <td style="text-align: center;"><?php echo $enrolledLearners; ?></td>
                                                        <td style="text-align: center;"><?php echo $dailyAverage; ?></td>
                                                        <?php
                                                            if ($forecasted != 0)
                                                            {
                                                                if ($forecasted >= $capacity)
                                                                {
                                                        ?>
                                                                    <td style="text-align: center; background-color: #5fed5f;"><?php echo $forecasted; ?></td>
                                                        <?php
                                                                }
                                                                else
                                                                {
                                                        ?>
                                                                    <td style="text-align: center; background-color: #ff8888;"><?php echo $forecasted; ?></td>
                                                        <?php
                                                                }
                                                            }
                                                            else
                                                            {
                                                        ?>
                                                                <td style="text-align: center;"><?php echo $forecasted; ?></td>
                                                        <?php
                                                            }
                                                        ?>
                                                        <td style="text-align: center;"><?php echo $adjustment; ?></td>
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