<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;

$cohort = $scdb->get_row("SELECT * FROM eps_course_cohorts WHERE ID = '" . $cid . "';");

if ($aul == 22)
{
    $employerID = $scdb->get_var("SELECT employerID FROM admin_users WHERE userID = '" . $auid . "';");

    $learners = $scdb->get_results("SELECT lec.*
        FROM leads l
        LEFT JOIN learner_eps_courses lec ON lec.learnerID = l.ID
        LEFT JOIN eps_course_cohorts ch ON ch.ID = lec.cohortID
        WHERE ch.ID = '" . $cohort->ID . "'
        AND l.employerID = '" . $employerID . "'
    ");
}
else
{
    $learners = $scdb->get_results("SELECT * FROM learner_eps_courses WHERE cohortID = '" . $cid . "';");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['createSession']) 
{
    $sessionTitle = isset($_POST['title']) ? addslashes($_POST['title']) : "";
    $type = isset($_POST['type']) ? addslashes($_POST['type']) : 0;
    $startTime = isset($_POST['start']) ? strtotime($_POST['start']) : 0;
    $length = isset($_POST['length']) ? addslashes($_POST['length']) : 0;
    $tutor = isset($_POST['tutor']) ? addslashes($_POST['tutor']) : 0;
    $inserted = $scdb->insert("eps_cohort_sessions",
    [
        "title" => $sessionTitle,
        "cohortID" => $id,
        "type" => $type,
        "startTime" => $startTime,
        "length" => $length,
        "tutor" => $tutor
    ]);
}

$cohortName = isset($cohort) ? $cohort->name : "Unassigned Learners";

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />

<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">View Registers</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Registers");
                    close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Registers</h4>
                                <table id="active_cohorts" class="table display table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Learner</th>
                                            <th>Attendance</th>
                                            <?php 
                                                $sessions = $scdb->get_results("SELECT * FROM eps_cohort_sessions WHERE cohortID = '" . $cid . "' ORDER BY startTime ASC;");
                                                foreach ($sessions as $key => $session)
                                                {
                                                    $anyRegister = $scdb->get_var("SELECT COUNT(*) FROM eps_cohort_registers WHERE sessionID = '" . $session->ID . "';");
                                                    if ($anyRegister >= 1)
                                                    {
                                            ?>
                                                        <th><?php echo date("jS M H:i", $session->startTime); ?></th>
                                            <?php
                                                    }
                                                    else
                                                    {
                                                        unset($sessions[$key]);
                                                    }
                                                }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            foreach ($learners as $learner) 
                                            {
                                                $learnerDetails = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = '" . $learner->learnerID . "';");
                                                $learnerName = $learnerDetails->firstName . " " . $learnerDetails->lastName;

                                                $totalSessions = $scdb->get_var("SELECT COUNT(*) FROM eps_cohort_registers WHERE cohortID = '" . $cid . "' AND learnerID = '" . $learner->learnerID . "';");
                                                $presentSessions = $scdb->get_var("SELECT COUNT(*) FROM eps_cohort_registers WHERE cohortID = '" . $cid . "' AND learnerID = '" . $learner->learnerID . "' AND mark = 'Present';");
                                                $attendance = floor(($presentSessions / $totalSessions) * 100);
                                                $attendance = $attendance > 0 ? $attendance . "%" : "N/A";
                                        ?>
                                                <tr>
                                                    <td><a href="get-learner.php?id=<?php echo $learner->learnerID; ?>"><?php echo $learnerName; ?></td>
                                                    <td><?php echo $presentSessions . "/" . $totalSessions . " (" . $attendance . ")"; ?></td>
                                                    <?php 
                                                        foreach ($sessions as $session)
                                                        {
                                                            $excluded = unserialize($session->excluded);
                                                            if (in_array($learner->learnerID, $excluded))
                                                            {
                                                    ?>
                                                                <td>Excluded</td>
                                                    <?php
                                                            }
                                                            else
                                                            {
                                                                $thisRegister = $scdb->get_row("SELECT * FROM eps_cohort_registers WHERE sessionID = '" . $session->ID . "' AND learnerID = '" . $learner->learnerID . "';");
                                                    ?>
                                                                <td><?php echo $thisRegister->mark; ?></td>
                                                    <?php
                                                            }
                                                        }
                                                    ?>
                                                </tr>
                                        <?php
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Upcoming Sessions</h4>
                                <hr class="my-0">
                                <?php
                                    $sessions = $scdb->get_results("SELECT ID, title, startTime, excluded FROM eps_cohort_sessions WHERE cohortID = '" . $cid . "' ORDER BY startTime ASC;");
                                    $learnerCount = $scdb->get_var("SELECT COUNT(*) FROM learner_eps_courses WHERE cohortID = '" . $cid . "';");

                                    foreach ($sessions as $key => $session) 
                                    {
                                        $registerCount = $scdb->get_var("SELECT COUNT(*) FROM eps_cohort_registers WHERE sessionID = '" . $session->ID . "';");
                                        $excludeCount = is_array(unserialize($session->excluded)) ? count(unserialize($session->excluded)) : 0;
                                        if (($registerCount + $excludeCount) >= $learnerCount)
                                        {
                                            unset($sessions[$key]);
                                            continue;
                                        }
                                ?>
                                        <div class="row py-1">
                                            <div class="col-9 d-flex flex-column justify-content-center">
                                                <span><strong><?php echo $session->title; ?>: </strong> <?php echo date("jS M Y \a\\t H:i", $session->startTime); ?></span>
                                            </div>
                                            <div class="col-3 text-right">
                                                <?php
                                                    if ($aul != 22)
                                                    {
                                                ?>
                                                        <a href="eps-take-register.php?sid=<?php echo $session->ID; ?>"><button class="btn btn-block btn-info">Take Register</button></a>
                                                <?php
                                                    }
                                                ?>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                <?php
                                    }

                                    if (count($sessions) == 0)
                                    {
                                ?>
                                        <div class="row py-2">
                                            <div class="col-12 text-center">This cohort has no incomplete registers.</div>
                                        </div>
                                        <hr class="my-0">
                                <?php
                                    }
                                ?>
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
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script src="assets/node_modules/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>

    <script>
        $(function() {
            $('#active_cohorts').DataTable(
            {
                "order": 
                [
                    [0, 'asc']
                ],
                "displayLength": 25,
                "autoWidth": false
            });
        });
    </script>
</body>

</html>