<?php
include 'load.php';

// Date filter logic just incase they want it further down the line

// $m = isset($_GET['m']) ? $_GET['m'] : 'mtd';

// if ($m == 'all') {
//     $where_date = " WHERE dateAdded >= '2022-09-26'";
// } elseif ($m == 'bespoke') {
//     if ((!empty($_POST['date_choice'])) && ($_POST['date_choice'] == 'date_choice')) {
//         $from_date = isset($_POST['from_date']) ? $_POST['from_date'] : $fd;
//         $to_date = isset($_POST['to_date']) ? $_POST['to_date'] : $td;
//     }
//     $from_date = isset($from_date) ? $from_date : $fd;
//     $to_date = isset($to_date) ? $to_date : $td;

//     $where_date = " WHERE (dateAdded >= '" . $from_date . " 00:00:01' AND dateAdded <= '" . $to_date . " 23:59:59')";
// } elseif ($m == 'wtd') {
//     $title = "Week to Date";
//     $day = date('D');
//     if ($day == 'Mon') {
//         $from_date = date('Y-m-d');
//     } else {
//         $from_date = date('Y-m-d', strtotime("last monday"));
//     }
//     $to_date = date('Y-m-d');
//     $where_date = " WHERE (dateAdded >= '" . $from_date . " 00:00:01' AND dateAdded <= '" . $to_date . " 23:59:59')";
// } elseif ($m == 'mtd') {
//     $title = "Month to Date";
//     $from_date = date('Y-m-01');
//     $where_date = " WHERE (dateAdded >= '" . $from_date . " 00:00:01')";
// } elseif ($m == 'ytd') {
//     $title = "Year to Date";
//     $from_date = date('Y-01-01');
//     $where_date = " WHERE (dateAdded >= '" . $from_date . " 00:00:01')";
// } else {
//     $tm = date('Y-m', strtotime($startmonth . "-$m months"));
//     $where_date = " WHERE dateAdded LIKE '%" . $tm . "%'";
// }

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
                <div class="row page-titles">
                    <!--- BREADCRUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600"><b>Progressions Report</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Progressions Report</li>
                            </ol>

                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <!-- <div class="row" style="align-items:flex-end;">

                            <div class="col-8"></div>
                            <div class="col-12 col-md-4 mb-4">
                                <h4 class="mt-3">Choose Month</h4>
                                <select onchange="location = this.options[this.selectedIndex].value;" class="form-control">
                                    <optgroup label="Predefined Search Dates">
                                        <option value="course-schedule-report.php?m=wtd" <?php if ($m == 'wtd') { ?>selected <?php } ?>>Week to Date
                                        </option>
                                        <option value="course-schedule-report.php?m=mtd" <?php if ($m == 'mtd') { ?>selected <?php } ?>>Month to Date
                                        </option>
                                        <option value="course-schedule-report.php?m=ytd" <?php if ($m == 'ytd') { ?>selected <?php } ?>>Year to Date
                                        </option>
                                    </optgroup>
                                    <optgroup label="Month by Month">
                                        <?php
                                        $j = 0;
                                        $jm = date('Y-m', strtotime($startmonth));
                                        while ($j <= 3) {
                                            $jumpmonth = date('M Y', strtotime($jm)); ?>
                                            <option value="course-schedule-report.php?m=<?php echo $j; ?>&st=<?php echo $st; ?>&s=<?php echo $s; ?>" <?php if ($m == $j && $m != 'all' && $m != 'bespoke' && $m != 'today' && $m != 'wtd' && $m != 'mtd' && $m != 'ytd' && $m != 'cablw') { ?>selected <?php } ?>>
                                                <?php echo $jumpmonth; ?>
                                            </option>
                                        <?php
                                            $j++;
                                            $jm = date('Y-m', strtotime($startmonth . "-$j months"));
                                        }
                                        ?>
                                    </optgroup>
                                    <optgroup label="Date Picker">
                                        <option value="course-schedule-report.php?m=bespoke" <?php if ($m == 'bespoke') { ?>selected <?php } ?>>Bespoke Dates
                                        </option>
                                    </optgroup>
                                </select>
                            </div>
                        </div>
                        <form method="post">
                            <div id="bespoke_dates" <?php if ($m != 'bespoke') { ?>class="hidden" <?php } ?>>
                                <div class="d-block d-md-flex mt-3">
                                    <div class="col-12 col-md-6" style="text-align:right;margin-bottom:20px">
                                        <h4>Choose your dates</h4>
                                    </div>
                                    <div class="col-12 col-md-2" style="text-align:right;margin-bottom:20px">
                                        <input type="date" class="form-control" name="from_date" value="<?php echo $from_date; ?>">
                                    </div>
                                    <div class="col-12 col-md-2" style="text-align:right;margin-bottom:20px">
                                        <input type="date" class="form-control" name="to_date" value="<?php echo $to_date; ?>">
                                    </div>
                                    <div class="col-12 col-md-2" style="text-align:right;margin-bottom:20px">
                                        <button type="submit" class="btn btn-block btn-info" name="date_choice" value="date_choice">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form> -->
                        <div class="card">
                            <div class="card-body">
                                <button id="download-data" class="btn btn-info btn-md">Export Data</button>
                                <div class="table-responsive mt-40">
                                    <table class="table display table-bordered table-striped" id="example">
                                        <thead>
                                            <tr>
                                                <th style="min-width: 150px;">Full Name</th>
                                                <th style="min-width: 150px;">Status</th>
                                                <th style="min-width: 75px;">Last Status Change</th>
                                                <th style="min-width: 75px;">Last Contact</th>
                                                <th style="min-width: 200px;">Course Name</th>
                                                <th style="min-width: 75px;">Start Date</th>
                                                <th style="min-width: 75px;">Expected End Date</th>
                                                <th style="min-width: 75px;">ILR Export Status</th>
                                                <th style="min-width: 250px;">ILR Completion Status</th>
                                                <th style="min-width: 250px;">ILR Outcome Status</th>
                                                <th style="min-width: 100px;">Awaiting Offer</th>
                                                <th style="min-width: 75px;">Booked for Interview</th>
                                                <th style="min-width: 100px;">Job Outcome</th>
                                                <th style="min-width: 50px;">M2 Claimed</th>
                                                <th style="min-width: 75px;">M2 Claim Date</th>
                                                <th style="min-width: 50px;">M3 Claimed</th>
                                                <th style="min-width: 75px;">M3 Claim Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $learners = $scdb->get_results(
                                                "SELECT l.ID , concat(l.firstName, ' ', l.lastName) as `fullName`, status.status as `statusName`, case when (l.statusUpdate is not null) then date_format(l.statusUpdate, '%d/%m/%Y') else 'N/A' end as `statusUpdate`, case when (es.sendDate is not null) then date_format(es.sendDate, '%d/%m/%Y') else 'N/A' end as `lastContact`, case when (c.courseName is not null) then c.courseName else 'N/A' end as `courseName`, case when (lc.start_date is not null) then date_format(lc.start_date, '%d/%m/%Y') else 'N/A' end as `startDate`, case when (lc.end_date is not null) then date_format(lc.end_date, '%d/%m/%Y') else 'N/A' end as `endDate`, li2.status as `interviewStatus`, li2.active as `interviewActive`, li2.interviewDate as `interviewDate`, li2.jobTitle as `interviewJobTitle`, li2.othJobTitle as `interviewOthJobTitle`, case when (oi.ID is not null) then oi.ID else 'N/A' end as `exportStatus`, case when (ics.fe_display is not null) then ics.fe_display else 'N/A' end as `completionStatus`, case when (io.fe_display is not null) then io.fe_display else 'N/A' end as `outcomeStatus`,
                                                case when (li2.status in ('1','4','6') and li2.active = '1') then 'Yes' else 'No' end as `interviewBooked`, case when (li2.status = '5') then 'Job Attained' else 'Job Not Attained' end as `jobAttained`,
                                                case when (li2.active = '1' and li2.interviewDate >=curdate()) then (case when (li2.jobTitle !='9999999') then j.jobTitle else li2.othJobTitle end) else 'N/A' end as `awaitingOffer`
                                                FROM leads as l
                                                LEFT JOIN status ON l.status = status.ID
                                                LEFT JOIN email_send AS es ON l.ID = es.leadID
                                                LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
                                                LEFT JOIN courses AS c on lc.courseID = c.ID
                                                LEFT JOIN (select li.* from learner_interviews as li where li.interviewDate in (select min(li.interviewDate) from learner_interviews AS li where li.interviewDate >=curdate() group by li.leadID)) as li2 ON l.ID = li2.leadID
                                                LEFT JOIN jobs AS j ON li2.jobTitle = j.ID
                                                LEFT JOIN on_ilr AS oi ON l.ID = oi.learnerID
                                                LEFT JOIN on_ilr_aims as oia ON oi.ID = oia.onIlrID
                                                LEFT JOIN ilr_CompStatus as ics ON oia.completionStatus = ics.code
                                                LEFT JOIN ilr_Outcome as io ON oia.outcome = io.code
                                                where l.dateAdded >='2024-04-16'
                                                GROUP BY l.ID;"
                                            );

                                            foreach ($learners as $learner) {
                                            ?>
                                                <tr>
                                                    <td> <a href="get-learner.php?id=<?php echo $learner->ID; ?>"><?php echo stripslashes($learner->fullName); ?></td>
                                                    <td><?php echo $learner->statusName; ?></td>
                                                    <td><?php echo $learner->statusUpdate; ?></td>
                                                    <td><?php echo $learner->lastContact; ?></td>
                                                    <td><?php echo $learner->courseName; ?></td>
                                                    <td><?php echo $learner->startDate; ?></td>
                                                    <td><?php echo $learner->endDate; ?></td>
                                                    <td><?php echo $learner->exportStatus; ?></td>
                                                    <td><?php echo $learner->completionStatus; ?></td>
                                                    <td><?php echo $learner->outcomeStatus; ?></td>
                                                    <td><?php echo $learner->awaitingOffer; ?></td>
                                                    <td><?php echo $learner->interviewBooked; ?></td>
                                                    <td><?php echo $learner->jobAttained; ?></td>
                                                    <td>N/A</td>
                                                    <td>N/A</td>
                                                    <td>N/A</td>
                                                    <td>N/A</td>
                                                </tr>
                                            <?php } ?>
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
            "displayLength": 25,
            "scrollX": true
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