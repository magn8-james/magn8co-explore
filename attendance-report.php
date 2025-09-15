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
            <p class="loader__label">Attendance Report</p>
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
                        <h2 class="text-themecolor w600"><b>Attendance Report</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Attendance Report</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">

                                <div class="table-responsive mt-40">
                                    <table id='example' class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center;">Cohort</th>
                                                <th style="text-align:center;">Course</th>
                                                <th style="text-align:center;">Start Date</th>
                                                <th style="text-align:center;">End Date</th>
                                                <th style="text-align:center;">Tutor</th>
                                                <th style="text-align:center;">Active/Completed</th>
                                                <th style="text-align:center;">Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Execute the working query
                                            $attendances = $scdb->get_results("
                                            SELECT DISTINCT c.*, cc.ID, cc.cohortNumber, ca.ID AS cohortID, ca.tutorID, ca.start_date, ca.end_date, a.firstName, a.lastName, ar.*
                                            FROM courses AS c 
                                            LEFT JOIN course_cohorts AS cc ON c.ID = cc.courseID
                                            LEFT JOIN cohort_aims AS ca ON cc.ID = ca.cohortID 
                                            LEFT JOIN accounts AS a ON ca.tutorID = a.ID
                                            LEFT JOIN account_roles ar ON a.ID = ar.accountID
                                            WHERE cc.active = 1
                                        ");


                                            // Check if results are fetched
                                            if ($attendances) {
                                                $seenCohorts = [];
                                                foreach ($attendances as $attendance) {
                                                    $cohortNumber = $attendance->cohortNumber;

                                                    // Skip if we've already seen this cohort
                                                    if (in_array($cohortNumber, $seenCohorts)) {
                                                        continue;
                                                    }

                                                    // Add to seen cohorts
                                                    $seenCohorts[] = $cohortNumber;

                                                    // Get other fields
                                                    $courseName = $attendance->courseName;
                                                    $start_date = $attendance->start_date;
                                                    $end_date = $attendance->end_date;
                                                    // Concatenate firstName and lastName to get the tutor's name
                                                    $tutor = $attendance->firstName . ' ' . $attendance->lastName;
                                                    $currentDate = date('Y-m-d');

                                                    if ($currentDate < $start_date) {
                                                        $status = 'Active';
                                                    } elseif ($currentDate >= $start_date && $currentDate <= $end_date) {
                                                        $status = 'Active';
                                                    } else {
                                                        $status = 'Completed';
                                                    }
                                                    ?>
                                            <tr>
                                                <td style="text-align:center;">
                                                    <?php echo htmlspecialchars($cohortNumber); ?>
                                                </td>
                                                <td style="text-align:center;">
                                                    <?php echo htmlspecialchars($courseName); ?>
                                                </td>
                                                <td style="text-align:center;">
                                                    <?php echo htmlspecialchars($start_date); ?>
                                                </td>
                                                <td style="text-align:center;">
                                                    <?php echo htmlspecialchars($end_date); ?>
                                                </td>
                                                <td style="text-align:center;">
                                                    <?php echo htmlspecialchars($tutor); ?>
                                                </td>
                                                <td style="text-align:center;">
                                                    <?php echo htmlspecialchars($status); ?>
                                                </td>
                                                <td style="text-align:center;">
                                                    <a
                                                        href="view-cohort-register.php?cid=<?php echo $attendance->cohortID; ?>"><i
                                                            class="fas fa-search fa-lg"></i></a>
                                                    <a href="download-register.php?cid=<?php echo $attendance->cohortID; ?>"
                                                        class="ml-2"><i class="fas fa-file-csv fa-lg"></i></a>
                                                </td>

                                            </tr>
                                            <?php }
                                            } else { ?>
                                            <tr>
                                                <td colspan="7" style="text-align:center;">No records found</td>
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
            <?php include ("inc/footer-text.php"); ?>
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
        $(function () {
            $('#example').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>
</body>

</html>