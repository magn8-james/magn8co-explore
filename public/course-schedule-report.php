<?php
include 'load.php';

$m = isset($_GET['m']) ? $_GET['m'] : 'mtd';

$startMonth = date('Y-m-01');
if ($m == 'all') {
    $where_date = " HAVING (MIN(ca.start_date) >= '2022-09-26' OR MIN(cqp.startDate) >= '100000')";
} elseif ($m == 'bespoke') {
    if ((!empty($_POST['date_choice'])) && ($_POST['date_choice'] == 'date_choice')) {
        $from_date = isset($_POST['from_date']) ? ($_POST['from_date']) : $fd;
        $to_date = isset($_POST['to_date']) ? ($_POST['to_date']) : $td;
    }
    $from_date = isset($from_date) ? $from_date : $fd;
    $to_date = isset($to_date) ? $to_date : $td;

    $where_date = " HAVING ((MIN(ca.start_date) >= '" . $from_date . " 00:00:01' OR MIN(cqp.startDate) >= '" . strtotime($from_date) . "') AND (MIN(ca.start_date) <= '" . $to_date . " 23:59:59' OR MIN(cqp.startDate) <= '" . strtotime($to_date) . "'))";
} elseif ($m == 'wtd') {
    $title = "Week to Date";
    $day = date('D');
    if ($day == 'Mon') {
        $from_date = date('Y-m-d');
    } else {
        $from_date = date('Y-m-d', strtotime("last monday"));
    }
    $to_date = date('Y-m-d');
    $where_date = " HAVING ((MIN(ca.start_date) >= '" . $from_date . " 00:00:01' OR MIN(cqp.startDate) >= '" . strtotime($from_date) . "') AND (MIN(ca.start_date) <= '" . $to_date . " 23:59:59' OR MIN(cqp.startDate) <= '" . strtotime($to_date) . "'))";
} elseif ($m == 'mtd') {
    $title = "Month to Date";
    $from_date = date('Y-m-01');
    $where_date = " HAVING (MIN(ca.start_date) >= '" . $from_date . " 00:00:01' OR MIN(cqp.startDate) >= '" . strtotime($from_date) . "')";
} elseif ($m == 'ytd') {
    $title = "Year to Date";
    $from_date = date('Y-01-01');
    $where_date = " HAVING (MIN(ca.start_date) >= '" . $from_date . " 00:00:01' OR MIN(cqp.startDate) >= '" . strtotime($from_date) . "')";
} else {
    $tm = date('Y-m', strtotime($startmonth . "-$m months"));
    $where_date = " HAVING (MIN(ca.start_date) LIKE '%" . $tm . "%' OR MIN(cqp.startDate) LIKE '%" . strtotime($tm) . "%')";
}

$whereStatuses = " WHERE lc.lcStatus IN (3, 7, 8, 9, 10, 12, 13, 14, 15, 16, 17)";
/*
var_dump(date("jS F Y", "21-10-2024")); // 1st January 1970
var_dump(strtotime("1729465200")); // 101952581386
var_dump(date("jS F Y", "1729465200")); // 21st October 2024
var_dump(strtotime("21-10-2024")); // 1729465200
*/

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
            <p class="loader__label">Course Schedule Report</p>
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
                        <h2 class="text-themecolor w600"><b>Course Schedule Report</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Course Schedule Report</li>
                            </ol>

                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="row" style="align-items:flex-end;">

                            <div class="col-8"></div>
                            <div class="col-12 col-md-4 mb-4">
                                <h4 class="mt-3">Choose Month</h4>
                                <select onchange="location = this.options[this.selectedIndex].value;" class="form-control">
                                    <optgroup label="Predefined Search Dates">
                                        <option value="course-schedule-report.php?m=wtd" <?php if ($m == 'wtd') { ?>selected <?php } ?>>Week to Date</option>
                                        <option value="course-schedule-report.php?m=mtd" <?php if ($m == 'mtd') { ?>selected <?php } ?>>Month to Date</option>
                                        <option value="course-schedule-report.php?m=ytd" <?php if ($m == 'ytd') { ?>selected <?php } ?>>Year to Date</option>
                                        <option value="course-schedule-report.php?m=all" <?php if ($m == 'all') { ?>selected <?php } ?>>All</option>
                                    </optgroup>
                                    <optgroup label="Month by Month">
                                        <?php
                                        $j = 0;
                                        $jm = date('Y-m', strtotime($startmonth . "+0 months"));
                                        while ($j <= 3) {
                                            $jumpmonth = date('M Y', strtotime($jm));
                                        ?>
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
                                        <option value="course-schedule-report.php?m=bespoke" <?php if ($m == 'bespoke') { ?>selected <?php } ?>>Bespoke Dates</option>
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
                        </form>
                        <div class="card">
                            <div class="card-body">
                                <button id="download-data" class="btn btn-info btn-md">Export Data</button>
                                <div class="table-responsive mt-40">
                                    <table class="table display table-bordered table-striped" id="example">
                                        <thead>
                                            <tr>
                                                <th>System ID</th>
                                                <th>Full Name</th>
                                                <th>Status</th>
                                                <th>Last Status Change</th>
                                                <th>Course Name</th>
                                                <th>Cohort ID</th>
                                                <th>Start Date</th>
                                                <th>Actual End Date</th>
                                                <th>ILR Export Status</th>
                                                <th>ILR Completion Status</th>
                                                <th>Recruitment Officer</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $learners = $scdb->get_results(
                                                "SELECT 
                                                    l.ID,
                                                    CONCAT(TRIM(l.firstName), ' ', TRIM(l.lastName)) AS `fullName`,
                                                    DATE_FORMAT(FROM_UNIXTIME(lc.lcStatusUpdate), '%d/%m/%Y \at\ %H:%i') AS `statusUpdate`,
                                                    lcs.status as statusName,
                                                    cc.ID as cohortID,
                                                    cc.cohortNumber,
                                                    c.courseName,
                                                    COALESCE(c.courseName, c2.courseName) AS courseName, 
                                                    COALESCE(MIN(ca.start_date), cqp.startDate) AS startDate,
                                                    CASE 
                                                        WHEN oia.ID IS NOT NULL THEN 'On ILR' 
                                                        ELSE 'Not On ILR' 
                                                    END as ilrStatus,
                                                    IF ((ics.be_display IS NOT NULL) AND (ics.be_display != ''), ics.be_display, 'N/A') AS completionStatus,
                                                    au.firstName as resourceFirst,
                                                    au.lastName as resourceLast,
                                                    CASE
                                                        WHEN car.dateAcheived >= '2021-01-01' THEN car.dateAcheived
                                                        WHEN (car.dateWithdrawn IS NOT NULL) AND (car.dateWithdrawn != '0000-00-00') THEN car.dateWithdrawn
                                                        ELSE 'N/A'
                                                    END AS `actEndDate`,
                                                    GROUP_CONCAT(ca.aimID ORDER BY ca.aimID ASC SEPARATOR ', ') AS cohortAimsArray
                                                FROM leads AS l
                                                LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID 
                                                LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID
                                                LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID
                                                LEFT JOIN cohort_aims AS ca ON cc.ID = ca.cohortID
                                                LEFT JOIN cohort_aims_results AS car ON lc.cohortID = car.cohortID AND ca.aimID = car.aimID AND l.ID = car.learnerID
                                                LEFT JOIN our_aims AS oa ON ca.aimID = oa.ID
                                                LEFT JOIN courses AS c ON c.ID = lc.courseID
                                                LEFT JOIN on_ilr ON l.ID = on_ilr.learnerID
                                                LEFT JOIN on_ilr_aims AS oia ON on_ilr.ID = oia.learnerID AND oa.ID = oia.LearnAimRef
                                                LEFT JOIN admin_users AS au ON l.resourceID = au.userID 
                                                LEFT JOIN onboarding_qualification_plan AS cqp ON cqp.leadID = l.ID
                                                LEFT JOIN courses AS c2 ON c2.ID = cqp.courseID
                                                LEFT JOIN ilr_CompStatus AS ics ON car.compStatus = ics.code
                                                $whereStatuses
                                                GROUP BY 
                                                    l.ID, 
                                                    lcs.status, 
                                                    cc.ID, 
                                                    cc.cohortNumber,
                                                    c.courseName, 
                                                    on_ilr.ID,
                                                    au.firstName, 
                                                    au.lastName
                                                    $where_date
                                                ORDER BY l.ID ASC;"
                                            );

                                            foreach ($learners as $learner) {
                                                $statusID = $learner->ID;
                                                $statusName = $learner->statusName;
                                                $courseName = $learner->courseName;
                                                $cohortID = $learner->cohortNumber;
                                                $ilrStatus = $learner->ilrStatus;

                                                // had to polyfill because of php version :/
                                                if (!function_exists('str_contains')) {
                                                    function str_contains($haystack, $needle)
                                                    {
                                                        return $needle !== '' && mb_strpos($haystack, $needle) !== false;
                                                    }
                                                }

                                                $resourcer = $learner->resourceFirst . ' ' . $learner->resourceLast;
                                                if (!str_contains($learner->startDate, "-")) {
                                                    $startDate = $learner->startDate;
                                                } else {
                                                    $startDate = strtotime($learner->startDate);
                                                }
                                                if ($learner->actEndDate != 'N/A') {
                                                    $actEndDate = date('jS F Y', strtotime($learner->actEndDate));
                                                } else {
                                                    $actEndDate = 'N/A';
                                                }
                                            ?>
                                                <tr>
                                                    <td><?php echo $statusID; ?></td>
                                                    <td> <a href="get-learner.php?id=<?php echo $learner->ID; ?>"><?php echo $learner->fullName; ?></td>
                                                    <td><?php echo $statusName; ?></td>
                                                    <td><?php echo $learner->statusUpdate; ?></td>
                                                    <td><?php echo $courseName; ?></td>
                                                    <td><?php echo isset($cohortID) ? $cohortID : "N/A"; ?></td>
                                                    <td data-sort="<?php echo $startDate; ?>"><?php echo date("jS F Y", $startDate); ?></td>
                                                    <td data-sort="<?php echo $actEndDate; ?>"><?php echo $actEndDate; ?></td>
                                                    <td><?php echo $ilrStatus; ?></td>
                                                    <td><?php echo $learner->completionStatus; ?></td>
                                                    <td><?php echo $resourcer; ?></td>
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