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
            <p class="loader__label">Claim Report</p>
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
                        <h2 class="text-themecolor w600"><b>Claim Report</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Claim Report</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row" style="align-items:flex-start;">
                                    <div class="col-12 col-md-4">
                                        <?php
                                        $s = isset($_GET['s']) ? $_GET['s'] : 'all';
                                        ?>
                                        <button id="exportBtn" class="btn btn-info btn-md">Export Data</button>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        &nbsp;
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <h3 class="mt-2">Filter by Timeframe</h3>
                                        <select id="timeframeFilter" class="form-control">
                                            <option value="all" <?php if ($s == 'all')
                                                                    echo 'selected'; ?>>All</option>
                                            <option value="red" <?php if ($s == 'red')
                                                                    echo 'selected'; ?>>Red</option>
                                            <option value="amber" <?php if ($s == 'amber')
                                                                        echo 'selected'; ?>>Amber
                                            </option>
                                            <option value="green" <?php if ($s == 'green')
                                                                        echo 'selected'; ?>>Green
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="table-responsive mt-40">
                                    <table class="table display table-bordered table-striped" id="example">
                                        <thead>
                                            <tr>
                                                <th>Learner Name</th>
                                                <th>Course</th>
                                                <th>Days Left</th>
                                            </tr>
                                        </thead>
                                        <tbody id="learnerTableBody">
                                            <?php
                                            $current_date = date('Y-m-d');

                                            $learners = $scdb->get_results("
                                                SELECT l.ID, l.firstName, l.lastName, c.courseName, MIN(ca.start_date) AS earliest_start_date
                                                FROM leads l
                                                JOIN learner_courses lc ON l.ID = lc.learnerID
                                                JOIN courses c ON lc.courseID = c.ID
                                                JOIN cohort_aims ca ON lc.cohortID = ca.cohortID
                                                WHERE lc.active = 1
                                                GROUP BY l.ID, lc.courseID
                                            ");

                                            $filtered_learners = [];
                                            $filtered_ids = [];
                                            foreach ($learners as $learner) {
                                                $end_date = date('Y-m-d', strtotime("+6 months", strtotime($learner->earliest_start_date)));
                                                $days_left = (strtotime($end_date) - strtotime($current_date)) / (60 * 60 * 24);

                                                if ($days_left < 0) {
                                                    continue; // Skip learners with negative days left
                                                }

                                                $show_row = false;

                                                if ($s == 'all') {
                                                    $show_row = true;
                                                } elseif ($s == 'red' && $days_left <= 30) {
                                                    $show_row = true;
                                                } elseif ($s == 'amber' && $days_left <= 60 && $days_left > 30) {
                                                    $show_row = true;
                                                } elseif ($s == 'green' && $days_left > 60) {
                                                    $show_row = true;
                                                }

                                                if ($show_row) {
                                                    $filtered_learners[] = $learner;
                                                    $filtered_ids[] = $learner->ID;
                                            ?>
                                                    <tr>
                                                        <td><a href="get-learner.php?id=<?php echo $learner->ID; ?>">
                                                                <?php echo $learner->firstName . ' ' . $learner->lastName; ?>
                                                            </a></td>
                                                        <td>
                                                            <?php echo $learner->courseName; ?>
                                                        </td>
                                                        <td>
                                                            <?php echo floor($days_left); ?>
                                                        </td>
                                                    </tr>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                    <form id="exportForm" action="export-status-customers.php" method="post"
                                        style="display: none;">
                                        <input type="hidden" name="filtered_ids"
                                            value='<?php echo json_encode($filtered_ids); ?>'>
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
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25,
            });
        });

        document.getElementById('timeframeFilter').addEventListener('change', function() {
            const selectedValue = this.value;
            const urlParams = new URLSearchParams(window.location.search);
            urlParams.set('s', selectedValue);
            window.location.search = urlParams.toString();
        });

        document.getElementById('exportBtn').addEventListener('click', function() {
            document.getElementById('exportForm').submit();
        });
    </script>
</body>

</html>