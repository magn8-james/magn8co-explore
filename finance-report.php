<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$c = isset($_POST['course']) ? $_POST['course'] : 'all';
$f = isset($_POST['funder']) ? $_POST['funder'] : 'all';
$m = isset($_POST['date']) ? $_POST['date'] : 'mtd';
$a = isset($_POST['aim']) ? $_POST['aim'] : 'all';
//$onc = isset($_GET['onc']) ? $_GET['onc'] : 'all';

$startMonth = date('Y-m-01');

if ($m == 'all') {
    $where_date = " MIN(ca.start_date) >= '2023-08-01'";
} elseif ($m == 'bespoke') {
    if ((!empty($_POST['date_choice'])) && ($_POST['date_choice'] == 'date_choice')) {
        $from_date = isset($_POST['from_date']) ? $_POST['from_date'] : $fd;
        $to_date = isset($_POST['to_date']) ? $_POST['to_date'] : $td;
    }
    $from_date = isset($from_date) ? $from_date : $fd;
    $to_date = isset($to_date) ? $to_date : $td;

    $where_date = " (MIN(ca.start_date) >= '" . $from_date . "' AND MIN(ca.start_date) <= '" . $to_date . "')";
} elseif ($m == 'wtd') {
    $title = "Week to Date";
    $day = date('D');
    if ($day == 'Mon') {
        $from_date = date('Y-m-d');
    } else {
        $from_date = date('Y-m-d', strtotime("last monday"));
    }
    $to_date = date('Y-m-d');
    $where_date = " (MIN(ca.start_date) >= '" . $from_date . "' AND MIN(ca.start_date) <= '" . $to_date . "')";
} elseif ($m == 'mtd') {
    $title = "Month to Date";
    $from_date = date('Y-m-01');
    $where_date = " (MIND(ca.start_date) >= '" . $from_date . "')";
} elseif ($m == 'ytd') {
    $title = "Year to Date";
    $from_date = date('Y-01-01');
    $where_date = " (MIN(ca.start_date) >= '" . $from_date . "')";
} else {
    $tm = date('Y-m', strtotime($startMonth . "-$m months"));
    $where_date = " MIN(ca.start_date) LIKE '%" . $tm . "%'";
}

if ($c == 'all') {
    $and_course = '';
} else {
    $and_course = " AND lc.courseID = '" . $c . "'";
}

if ($f == 'all') {
    $and_funder = '';
} else {
    $and_funder = " AND c.sof LIKE %'" . $f . "'%";
}

if ($a == 'all') {
    $and_aim = '';
} else {
    $and_aim = " AND ca.aimID = '" . $a . "'";
}

$learnerCount = 0;
$aimVal = 0;
$upliftVal = 0;
$otherFunding = 0;


$filters = $scdb->get_results(
    "SELECT ca.start_date, lc.courseID, c.sof, lc.cohortID, lc.learnerID
        FROM learner_courses lc
    LEFT JOIN course_cohorts cc ON cc.ID = lc.cohortID
    LEFT JOIN cohort_aims ca ON ca.cohortID = lc.cohortID 
    LEFT JOIN courses c ON c.ID = lc.courseID
        WHERE c.active = 1 $and_course $and_funder $and_aim AND lc.active = 1
    GROUP BY lc.learnerID, ca.start_date, lc.courseID, c.sof, lc.cohortID
    HAVING $where_date"
);

foreach ($filters as $filter) {
    $attendanceCheck = $scdb->get_var("SELECT COUNT(*) FROM cohort_aims_results WHERE cohortID = '" . $filter->cohortID . "' AND learnerID = '" . $filter->learnerID . "' AND compStatus = '2'");
    if ($attendanceCheck) {
        $learnerCount++;
        $cn = $scdb->get_results("SELECT * FROM courses WHERE ID = '" . $filter->courseID . "'", ARRAY_A)[0];
        $cas = $scdb->get_results("SELECT * FROM course_aims WHERE courseID = '" . $filter->courseID . "'");
        foreach ($cas as $ca) {
            $aim = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $ca->aimID . "'", ARRAY_A)[0];
            $ulv = $scdb->get_results("SELECT * FROM other_funding WHERE learnerID = '" . $filter->learnerID . "' AND aimID = '" . $ca->aimID . "'", ARRAY_A)[0];
            $upliftVal = $upliftVal + $ulv['upliftVal'];
            $otherFunding = $otherFunding + $ulv['otherFunding'];
            $aimVal = $aimVal + $aim['fundingVal'];
        }
    }
}


//var_dump($learner_array);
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
            <p class="loader__label">Finance Report</p>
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
                    <!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600"><b>Finance Report</b></h2>
                        <!--                        <button id="download-data" class="btn btn-success btn-md waves-effect waves-light ml-2">Download Data</button>-->
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Finance Report</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->

                <div class="row">
                    <div class="col-12 col-md-12">
                        <form method="post">
                            <div class="row" style="align-items:flex-end;">
                                <div class="col-12 col-md-4">
                                    <h4 class="mt-3">Choose Course</h4>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fas fa-folder-open"></i></span></div>
                                        <select name="course" class="form-control">
                                            <option value="all" <?php if ($c == 'all') { ?>selected<?php } ?>>All Courses</option>
                                            <?php
                                            $courses = $scdb->get_results("SELECT * FROM courses WHERE active = '1' ORDER BY courseName ASC");
                                            foreach ($courses as $course) { ?>
                                                <option value="<?php echo $course->ID; ?>" <?php if ($c == $course->ID) { ?>selected<?php } ?>><?php echo $course->courseName; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <h4 class="mt-3">Choose Funder</h4>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fas fa-search-dollar"></i></span></div>
                                        <select name="funder" class="form-control">
                                            <option value="all" <?php if ($s == 'all') { ?>selected<?php } ?>>All Funders</option>
                                            <?php
                                            $funders = $scdb->get_results("SELECT * FROM funders WHERE active = '1' ORDER BY sofName ASC");
                                            foreach ($funders as $funder) {
                                                if ($funder->sofCode == '998') { ?>
                                                    <option value="<?php echo $funder->ID; ?>" <?php if ($f == $funder->ID) { ?>selected<?php } ?>><?php echo $funder->sofName; ?></option>
                                                <?php
                                                } else {
                                                    $sofCode = $scdb->get_row("SELECT * FROM ilr_LearnDelFAMType_SOF WHERE code = '" . $funder->sofCode . "'");
                                                ?>
                                                    <option value="<?php echo $funder->ID; ?>" <?php if ($f == $funder->ID) { ?>selected<?php } ?>><?php echo $sofCode->fe_display; ?></option>
                                            <?php }
                                            } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <h4 class="mt-3">Choose Aim</h4>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fas fa-crosshairs"></i></span></div>
                                        <select name="aim" class="form-control">
                                            <option value="all" <?php if ($a == 'all') { ?>selected<?php } ?>>All Aims</option>
                                            <?php
                                            $aims = $scdb->get_results("SELECT * FROM our_aims ORDER BY aimName ASC");
                                            foreach ($aims as $aim) { ?>
                                                <option value="<?php echo $aim->ID; ?>" <?php if ($a == $aim->ID) { ?>selected<?php } ?>><?php echo $aim->aimRef . " - " . $aim->aimName; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="align-items:flex-end">
                                <div class="col-12 col-md-4">
                                    <h4 class="mt-3">Choose Course Start Date</h4>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i
                                                    class="fas fa-calendar"></i></span></div>
                                        <select class="form-control" name="date" id="date">
                                            <option value="all" <?php echo $m == 'all' ? "selected" : "" ?>>All Dates</option>
                                            <optgroup label="Predefined Search Dates">
                                                <option value="wtd" <?php echo $m == 'wtd' ? "selected" : "" ?>>Week to
                                                    Date</option>
                                                <option value="mtd" <?php echo $m == 'mtd' ? "selected" : "" ?>>Month
                                                    to Date</option>
                                                <option value="ytd" <?php echo $m == 'ytd' ? "selected" : "" ?>>Year to
                                                    Date</option>
                                            </optgroup>
                                            <optgroup label="Month by Month">
                                                <?php
                                                $j = 0;
                                                $jm = date('Y-m', strtotime($startMonth));
                                                while ($j <= 2) {
                                                    $jumpmonth = date('M Y', strtotime($jm)); ?>
                                                    <option value="<?php echo $j; ?>" <?php if ($m == $j && $m != 'all' && $m != 'bespoke' && $m != 'today' && $m != 'wtd' && $m != 'mtd' && $m != 'ytd' && $m != 'cablw') { ?>selected
                                                        <?php } ?>>
                                                        <?php echo $jumpmonth; ?>
                                                    </option>
                                                <?
                                                    $j++;
                                                    $jm = date('Y-m', strtotime($startMonth . "-$j months"));
                                                }
                                                ?>
                                            </optgroup>
                                            <optgroup label="Date Picker">
                                                <option value="bespoke" <?php echo $m == 'bespoke' ? "selected" : "" ?>>Bespoke Dates</option>
                                            </optgroup>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div id="bespoke_dates" <?php if ($m != 'bespoke') { ?>
                                        class="hidden"
                                        <?php } ?>>
                                        <div class="input-group" style="display: flex; gap: 10px;">
                                            <div style="flex: 1;">
                                                <h4 class="mt-3">From</h4>
                                                <input type="date" class="form-control" name="from_date"
                                                    value="<?php echo $fromDate; ?>">
                                            </div>
                                            <div style="flex: 1;">
                                                <h4 class="mt-3">To</h4>
                                                <input type="date" class="form-control" name="to_date"
                                                    value="<?php echo $toDate; ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-2 d-flex justify-content-end">
                                    <button type="submit" id="filter" name="filter" value="filter"
                                        class="btn btn-md btn-info btn-block">
                                        Filter</button>
                                </div>
                            </div>
                        </form>


                        <div class="row mt-4">
                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title text-center">Total Learners:</h4>
                                        <h2 class="dashval text-center" style="margin:0;"><?php echo $learnerCount; ?></h2>
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title text-center">Course Val:</h4>
                                        <h2 class="dashval text-center" style="margin:0;"><?php echo number_format($aimVal, 2); ?></h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title text-center">Other Funding:</h4>
                                        <h2 class="dashval text-center" style="margin:0;"><?php echo number_format($otherFunding + $upliftVal, 2); ?></h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title text-center">Total Funding:</h4>
                                        <h2 class="dashval text-center" style="margin:0;"><?php echo number_format($aimVal + $otherFunding + $upliftVal, 2); ?></h2>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-body">

                                <div class="table-responsive">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Course</th>
                                                <th>Input Date</th>
                                                <th>Course Start Date</th>
                                                <th>Aim</th>
                                                <th>Funder</th>
                                                <th>Value</th>
                                                <th>Uplift</th>
                                                <th>Other Funding</th>
                                                <th>Total</th>
                                                <th></th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            foreach ($filters as $filter) {
                                                $attendanceCheck = $scdb->get_var("SELECT COUNT(*) FROM cohort_aims_results WHERE cohortID = '" . $filter->cohortID . "' AND learnerID = '" . $filter->learnerID . "' AND compStatus = '2'");
                                                if ($attendanceCheck) {
                                                    $cn = $scdb->get_results("SELECT * FROM courses WHERE ID = '" . $filter->courseID . "'", ARRAY_A)[0];
                                                    $funder = $scdb->get_results("SELECT * FROM funders WHERE ID = '" . $filter->sof . "'", ARRAY_A)[0];
                                                    $cas = $scdb->get_results("SELECT * FROM course_aims WHERE courseID = '" . $filter->courseID . "'");
                                                    foreach ($cas as $ca) {
                                                        $cus = getCustomer($filter->learnerID);
                                                        $aim = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $ca->aimID . "'", ARRAY_A)[0];
                                                        $courseStart = $scdb->get_var("SELECT start_date FROM cohort_aims WHERE cohortID = '" . $filter->cohortID . "' AND aimID = '" . $ca->aimID . "';");
                                                        $startDate = date('d/m/Y', strtotime($courseStart));

                                                        $of = $scdb->get_results("SELECT * FROM other_funding WHERE learnerID = '" . $cus['ID'] . "' AND aimID = '" . $ca->aimID . "'", ARRAY_A)[0];
                                                        $indOtherFunding = $of['otherFunding'];
                                                        $indUplift = $of['upliftVal'];

                                            ?>
                                                        <tr>
                                                            <td><?php echo $cus['firstName'] . " " . $cus['lastName']; ?></td>
                                                            <td><?php echo $cn['courseName']; ?></td>
                                                            <td data-order="<?php echo $filter->start_date; ?>"><?php echo date('d/m/Y', strtotime($filter->start_date)); ?></td>
                                                            <td><?php echo $startDate; ?></td>
                                                            <td><?php echo $aim['aimName']; ?></td>
                                                            <td><?php echo $funder['sofName']; ?></td>
                                                            <td>&pound;<?php echo number_format($aim['fundingVal'], 2); ?></td>
                                                            <td>&pound;<?php echo number_format($indUplift, 2); ?></td>
                                                            <td>&pound;<?php echo number_format($indOtherFunding, 2); ?></td>
                                                            <td>&pound;<?php echo number_format($indOtherFunding + $indUplift + $aim['fundingVal'], 2); ?></td>
                                                            <td><a href="get-learner.php?id=<?php echo $cus['ID']; ?>&s=<?php echo $s; ?>"><i class="fas fa-search fa-lg"></i></a></td>
                                                        </tr>
                                            <?php }
                                                }
                                            } ?>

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
    <!--morris JavaScript -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script src="assets/node_modules/Chart.js/chartjs.init.js"></script>
    <script src="assets/node_modules/Chart.js/Chart.min.js"></script>
    <script src="assets/node_modules/sparkline/jquery.sparkline.min.js"></script>
    <script src="assets/node_modules/gauge/gauge.min.js"></script>
    <script>
        $("#date").change(function() {
            if ($(this).val() == 'bespoke') {
                $("#bespoke_dates").removeClass('hidden');
            } else {
                $("#bespoke_dates").addClass('hidden');
            }
        });
        $(document).ready(function() {

            //initialize DataTable
            var table = $('#example').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25
            });


            // Check local storage for filter card state
            if (localStorage.getItem('filterCardVisible') === 'true') {
                $('#filters-card').show();
            } else {
                $('#filters-card').hide();
            }

            $('#toggleFilterBtn').click(function() {
                $('#filters-card').toggle();
                // Save the filter card state in local storage
                localStorage.setItem('filterCardVisible', $('#filters-card').is(':visible'));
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
        })
    </script>
    <script>
        new Chart(document.getElementById("dateSources"), {
            "type": "bar",
            "data": {
                "labels": [<?php echo $lead_label; ?>],
                "datasets": [{
                    "label": "Leads per Source",
                    "data": [<?php echo $lead_cnt; ?>],
                    "fill": false,
                    "backgroundColor": [<?php echo $lead_col; ?>],
                    "borderColor": [<?php echo $lead_col; ?>],
                    "borderWidth": 1
                }]
            },
            options: {
                maintainAspectRatio: false,
                legend: {
                    display: false
                },
                scales: {
                    yAxes: [{
                        gridLines: {
                            display: true
                        },
                        stacked: false,
                        ticks: {
                            stepSize: 20,
                            beginAtZero: true
                        }
                    }],
                    xAxes: [{
                        stacked: false,
                        ticks: {
                            autoSkip: false
                        },
                        gridLines: {
                            color: "transparent"
                        }
                    }]
                }
            }
        });
        new Chart(document.getElementById("datePer"), {
            "type": "bar",
            "data": {
                "labels": [<?php echo $lead_label; ?>],
                "datasets": [{
                    "label": "Percentage Conversion",
                    "data": [<?php echo $lead_per; ?>],
                    "fill": false,
                    "backgroundColor": [<?php echo $lead_col; ?>],
                    "borderColor": [<?php echo $lead_col; ?>],
                    "borderWidth": 1
                }]
            },
            options: {
                maintainAspectRatio: false,
                legend: {
                    display: false
                },
                scales: {
                    yAxes: [{
                        gridLines: {
                            display: true
                        },
                        stacked: false,
                        ticks: {
                            stepSize: 10,
                            beginAtZero: true
                        }
                    }],
                    xAxes: [{
                        stacked: false,
                        ticks: {
                            autoSkip: false
                        },
                        gridLines: {
                            color: "transparent"
                        }
                    }]
                }
            }
        });
    </script>
</body>

</html>