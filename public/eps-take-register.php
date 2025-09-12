<?php
include 'load.php';
include 'inc/simple-table.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$sid = isset($_GET['sid']) ? $_GET['sid'] : 0;

$session = $scdb->get_row("SELECT * FROM eps_cohort_sessions WHERE ID = '" . $sid . "';");
$excluded = unserialize($session->excluded);

$cohort = $scdb->get_row("SELECT * FROM eps_course_cohorts WHERE ID = '" . $session->cohortID . "';");
$learners = $scdb->get_results("SELECT * FROM learner_eps_courses WHERE cohortID = '" . $session->cohortID . "';");

$cohortName = isset($cohort) ? $cohort->name : "Unassigned Learners";

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link rel="stylesheet" href="dist/css/simple-table.css">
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Take Register");
                    close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-8">
                        <input type="hidden" id="sessionID" value="<?= $sid; ?>">
                        <?php
                            $table = new simpleTable("epsTakeRegister");

                            $table->setHeaders(["Learner", "Attendance", "Mark", "Note"]);
                            $table->setQuery("SELECT learnerID AS ID, ID AS learnerID, '" . $sid . "' AS sessionID FROM learner_eps_courses WHERE cohortID = '" . $session->cohortID . "';");

                            $table->setPageControl();
                            $table->setLengthControl();
                            $table->setSort(0, "ASC");
                            $table->setEmptyText("There are no learners that match your criteria");
                            $table->setLengthControlText("Learner");
                            $table->setLengthOptions([0, 10, 25, 50, 100]);
                            $table->setRowSelect();
                            $table->setRowSelectButtons(
                            [
                                (object)
                                [
                                    "title" => "Present",
                                    "style" => "success",
                                    "filePath" => "/inc/eps-mark-present.js"
                                ],
                                (object)
                                [
                                    "title" => "Partial",
                                    "style" => "info",
                                    "filePath" => "/inc/eps-mark-partial.js"
                                ],
                                (object)
                                [
                                    "title" => "Authorised",
                                    "style" => "danger",
                                    "filePath" => "/inc/eps-mark-authorised.js"
                                ],
                                (object)
                                [
                                    "title" => "Unauthorised",
                                    "style" => "danger",
                                    "filePath" => "/inc/eps-mark-unauthorised.js"
                                ]
                            ]);

                            $table->setMappings(function ($record) use ($scdb)
                            {
                                $learnerName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS learnerName FROM leads WHERE ID = '" . $record->ID . "';");
                                $title = "<a href='get-learner.php?id=" . $record->ID . "'>" . $learnerName . "</a>";

                                $mark = $scdb->get_var("SELECT mark FROM eps_cohort_registers WHERE sessionID = '" . $record->sessionID . "' AND learnerID = '" . $record->ID . "';");
                                $mark = $mark ?? "No Mark";
                                $attendance = "100%";
                                $note = "Note";

                                return [
                                    [$title, $attendance, $mark, $note],
                                    [$learnerName, $attendance, $mark, $note]
                                ];
                            });

                            $table->buildTable();
                        ?>
                    </div>
                    <div class="col-4">
                        <div class="card">
                            <?php
                                $type = $scdb->get_var("SELECT name FROM eps_session_types WHERE ID = '" . $session->type . "';");
                                $tutor = $scdb->get_var("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $session->tutor . "';");
                                
                                $hours = floor($session->length / 4);
                                $minutes = ($session->length % 4) * 15;

                                $hourPlural = $hours != 1 ? "s" : "";
                                $hourText = $hours > 0 ? " Hour" . $hourPlural . " " : "";
                                $minuteText = $minutes > 0 ? " Minutes" : "";
                                $hours = $hours != 0 ? $hours : "";
                                $minutes = $minutes != 0 ? $minutes : "";
                            ?>
                            <div class="card-body">
                                <h4 class="card-title section_title">Session Details</h4>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4">
                                        <strong>Title</strong>
                                    </div>
                                    <div class="col-8 text-right">
                                        <?php echo $session->title; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4">
                                        <strong>Type</strong>
                                    </div>
                                    <div class="col-8 text-right">
                                        <?php echo $type; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4">
                                        <strong>Tutor</strong>
                                    </div>
                                    <div class="col-8 text-right">
                                        <?php echo $tutor ? $tutor->firstName . " " . $tutor->lastName : "No Tutor"; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4">
                                        <strong>Start Time</strong>
                                    </div>
                                    <div class="col-8 text-right">
                                        <?php echo date("jS M Y \a\\t H:i", $session->startTime); ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4">
                                        <strong>Length</strong>
                                    </div>
                                    <div class="col-8 text-right">
                                        <?php echo $hours . $hourText . $minutes . $minuteText; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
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