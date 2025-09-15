<?php
include 'load.php';

// Date filter logic just incase they want it further down the line

// $m = isset($_GET['m']) ? $_GET['m'] : 'mtd';

// if ($m == 'all') {
//     $where_date = " WHERE dateAdded >= '2022-09-26'";
// } elseif ($m == 'bespoke') {
$fd = date('Y-m-d');
if ((!empty($_POST['date_choice'])) && ($_POST['date_choice'] == 'date_choice')) {
    $from_date = isset($_POST['from_date']) ? $_POST['from_date'] : $fd;
}
$from_date = isset($from_date) ? $from_date : $fd;

$where_date = "AND ca.start_date >= '" . $from_date . " 00:00:01'";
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

if (isset($_POST['chtID']) && $_POST['chtID'] != "") {
    $where_cohortID = "AND oqp.cohortID = '" . $_POST['chtID'] . "'";
} else {
    $where_cohortID = "";
}

$learners = $scdb->get_results(
    "SELECT 
        l.ID,
        CONCAT(TRIM(l.firstName), ' ', TRIM(l.lastName)) AS `fullName`,
        l.emailAddress,
        l.tel,
        lcs.status AS statusName,
        CASE
            WHEN lc.lcStatusUpdate != 0 THEN DATE_FORMAT(FROM_UNIXTIME(lc.lcStatusUpdate), '%d/%m/%Y \at\ %H:%i')
            ELSE DATE_FORMAT(l.statusUpdate, '%d/%m/%Y \at\ %H:%i')
        END AS `statusUpdate`,
        oa.aimName,
        cc.ID AS cohortID,
        cc.cohortNumber,
        au.firstName AS resourceFirst,
        au.lastName AS resourceLast,
        c.courseName AS courseName,
        oqp.startDate AS oqpStartDate,
        oqp.cohortID AS oqpCohortID,
        GROUP_CONCAT(CONCAT(ilc.fe_display, IF(ohp.isPrimary, ' (primary)', '')) SEPARATOR '|') AS healthProblems
    FROM leads AS l
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID 
    LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID
    LEFT JOIN cohort_aims AS ca ON cc.ID = ca.cohortID
    LEFT JOIN our_aims AS oa ON ca.aimID = oa.ID
    LEFT JOIN admin_users AS au ON l.resourceID = au.userID
    LEFT JOIN onboarding_lldd_health AS olh ON l.ID = olh.leadID
    LEFT JOIN onboarding_health_problems AS ohp ON l.ID = ohp.leadID
    LEFT JOIN onboarding_qualification_plan AS oqp ON l.ID = oqp.leadID
    LEFT JOIN courses AS c ON oqp.courseID = c.ID
    LEFT JOIN ilr_LDDCat AS ilc ON ohp.healthProblemID = ilc.code
    WHERE (l.status IN (84, 85) OR lc.lcStatus IN (3, 4)) AND c.ID != 92 " . $where_date . " " . $where_cohortID . "
    GROUP BY l.ID
    ORDER BY l.ID ASC"
);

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
            <p class="loader__label">Outstanding IA Report</p>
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
                        <h2 class="text-themecolor w600"><b>Outstanding IA Report</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Outstanding IA Report</li>
                            </ol>

                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <?php /* 
                        <div class="row" style="align-items:flex-end;">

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
                        </div><?php */ ?>
                        <form method="post">
                            <div class="d-block d-md-flex mt-3 col-12">
                                <div class="col-12 col-md-4" style="text-align:right;margin-bottom:20px">
                                    <h4>Cohort ID:</h4>
                                </div>
                                <div class="col-12 col-md-2" style="text-align:right;margin-bottom:20px">
                                    <select name="chtID" class="form-control">
                                        <option value="">All Cohort IDs</option>
                                        <?php
                                        $chts = array_column($learners, 'cohortNumber');
                                        var_dump($chts);
                                        $distinctIDs = array_unique($chts);
                                        foreach ($distinctIDs as $chtID) {
                                        ?>
                                            <option value="<?php echo $chtID; ?>"><?php echo $chtID; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-2" style="text-align:right;margin-bottom:20px">
                                    <h4>Start Date After:</h4>
                                </div>
                                <div class="col-12 col-md-2" style="text-align:right;margin-bottom:20px">
                                    <input type="date" class="form-control" name="from_date" value="<?php echo $from_date; ?>">
                                </div>
                                <div class="col-12 col-md-2" style="text-align:right;margin-bottom:20px">
                                    <button type="submit" class="btn btn-block btn-info" name="date_choice" value="date_choice">Filter</button>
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
                                                <th>Email Address</th>
                                                <th>Telephone</th>
                                                <th>Status</th>
                                                <th>Last Status Change</th>
                                                <th>Planned Course</th>
                                                <th>Cohort ID</th>
                                                <th>Actual Course Start Date</th>
                                                <th>Learner LLDD</th>
                                                <th>Recruitment Officer</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php

                                            foreach ($learners as $learner) {
                                                $statusID = $learner->ID;
                                                $cohortID = $learner->oqpCohortID;
                                                $resourcer = $learner->resourceFirst . ' ' . $learner->resourceLast;
                                                $healthProblems = $learner->healthProblems ? $learner->healthProblems : 'No LLDD';
                                                $healthProblemList = $healthProblems != 'No LLDD' ? str_replace('|', '<br>', $healthProblems) : $healthProblems;

                                                $startDate = $scdb->get_var("SELECT MIN(start_date) FROM cohort_aims WHERE cohortID = '" . $learner->cohortID . "';");
                                                $startDate = date("jS F Y", strtotime($startDate));
                                            ?>
                                                <tr>
                                                    <td><?php echo $statusID; ?></td>
                                                    <td> <a href="get-learner.php?id=<?php echo $learner->ID; ?>"><?php echo $learner->fullName; ?></td>
                                                    <td><?php echo stripslashes($learner->emailAddress); ?></td>
                                                    <td><?php echo $learner->tel; ?></td>
                                                    <td><?php echo $learner->statusName; ?></td>
                                                    <td data-sort="<?php echo strtotime($learner->statusUpdate); ?>"><?php echo $learner->statusUpdate == "01/01/1970 at 01:00" ? "No Update" : $learner->statusUpdate; ?></td>
                                                    <td><?php echo $learner->courseName; ?></td>
                                                    <td><?php echo $cohortID; ?></td>
                                                    <td data-sort="<?php echo strtotime($startDate); ?>">
                                                        <?php
                                                        if ($startDate == "1st January 1970") {
                                                            echo "N/A";
                                                        } else {
                                                            echo date("jS F Y", strtotime($startDate));
                                                        };
                                                        ?>
                                                    </td>
                                                    <td><?php echo $healthProblemList; ?></td>
                                                    <td><?php echo $resourcer; ?></td>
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