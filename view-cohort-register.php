<?php
include 'load.php';
include 'inc/simple-table.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;

$cohort = $scdb->get_row("SELECT * FROM course_cohorts WHERE ID = '" . $cid . "';");

if ($aul == 22)
{
    $employerID = $scdb->get_var("SELECT employerID FROM admin_users WHERE userID = '" . $auid . "';");

    $learners = $scdb->get_results("SELECT * FROM learner_courses WHERE cohortID = '" . $cid . "';");
}
else
{
    $learners = $scdb->get_results("SELECT * FROM learner_courses WHERE cohortID = '" . $cid . "';");
}

$cohortName = isset($cohort) ? $cohort->name : "Unassigned Learners";

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<link href="dist/css/custom.css" rel="stylesheet">
<link href="dist/css/simple-table.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>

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
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#registers" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Registers</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#timesheets" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Timesheets</span></a></li>
                        </ul>
                        <div class="tab-content mt-2">
                            <div class="tab-pane active" id="registers" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Registers</h4>
                                        <table class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Learner</th>
                                                    <th>Attendance</th>
                                                    <?php 
                                                        $sessions = $scdb->get_results("SELECT * FROM cohort_sessions WHERE cohortID = '" . $cid . "' ORDER BY startTime ASC;");
                                                        foreach ($sessions as $key => $session)
                                                        {
                                                            $anyRegister = $scdb->get_var("SELECT COUNT(*) FROM cohort_registers WHERE sessionID = '" . $session->ID . "';");
                                                            if ($anyRegister >= 1)
                                                            {
                                                    ?>
                                                                <th><a href="take-register.php?sid=<?= $session->ID; ?>" style="color: white;"><?= date("jS M H:i", $session->startTime); ?></a></th>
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

                                                        $totalSessions = $scdb->get_var("SELECT COUNT(*) FROM cohort_registers WHERE cohortID = '" . $cid . "' AND learnerID = '" . $learner->learnerID . "';");
                                                        $presentSessions = $scdb->get_var("SELECT COUNT(*) FROM cohort_registers WHERE cohortID = '" . $cid . "' AND learnerID = '" . $learner->learnerID . "' AND mark = 'Present';");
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
                                                                        $thisRegister = $scdb->get_row("SELECT * FROM cohort_registers WHERE sessionID = '" . $session->ID . "' AND learnerID = '" . $learner->learnerID . "';");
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
                            <div class="tab-pane" id="timesheets" role="tabpanel">
                                <?php
                                    $table = new simpleTable("cohortTimesheets");
                                    
                                    $table->setHeaders(["Name", "Attendance", "GLH", "Last Request", "Last Signed", "Status", "View"]);
                                    
                                    $table->setQuery("SELECT * FROM learner_courses WHERE cohortID = '" . $cid . "';");

                                    $table->setSearchable();
                                    $table->setFullSort();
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
                                            "title" => "Generate Timesheet",
                                            "style" => "success",
                                            "filePath" => "inc/generate-timesheet.js"
                                        ]
                                    ]);

                                    $table->setMappings(function ($record) use ($scdb)
                                    {
                                        $learnerName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS learnerName FROM leads WHERE ID = '" . $record->learnerID . "';");

                                        $totalSessions = $scdb->get_var("SELECT COUNT(*) FROM cohort_registers WHERE cohortID = '" . $record->cohortID . "' AND learnerID = '" . $record->learnerID . "';");
                                        $presentSessions = $scdb->get_var("SELECT COUNT(*) FROM cohort_registers WHERE cohortID = '" . $record->cohortID . "' AND learnerID = '" . $record->learnerID . "' AND mark = 'Present';");
                                        $glh = $scdb->get_var("SELECT SUM(s.length) FROM cohort_registers r LEFT JOIN cohort_sessions s ON r.sessionID = s.ID WHERE r.cohortID = '" . $record->cohortID . "' AND r.learnerID = '" . $record->learnerID . "' AND mark = 'Present';");
                                        $attendance = round(($presentSessions / $totalSessions) * 100, 2);
                                        $percent = $attendance > 0 ? $attendance . "%" : "0%";

                                        $missPlural = $totalSessions - $presentSessions != 1 ? "s" : "";
                                        $presentPlural = $presentSessions != 1 ? "s" : "";

                                        $attendanceBar = "
                                            <div class='taskBar' title='" . ($totalSessions - $presentSessions) . " Session" . $missPlural . " Missed (" . (100 - $attendance) . "%).'>
                                                <div class='taskPercent' style='width: " . $percent . ";' title='" .  $presentSessions . " Session" . $presentPlural . " Attended (" . $percent . ").'></div>
                                            </div>
                                        ";

                                        $title = "<a href='get-learner.php?id=" . $record->learnerID . "'><strong>" . $learnerName . "</strong></a>";

                                        $lastTimesheet = $scdb->get_row("SELECT * FROM timesheets WHERE learnerCourseID = '" . $record->ID . "' ORDER BY ID DESC;");
                                        $lastRequest = $lastTimesheet ? $lastTimesheet->createdAt : 0;
                                        $lastComplete = $lastTimesheet ? $lastTimesheet->completedAt : 0;
                                        $lastRequestDate = $lastRequest ? date("jS M Y", $lastRequest) : "Not Requested";
                                        $lastCompleteDate = $lastComplete ? date("jS M Y", $lastComplete) : "Not Completed";

                                        switch ($lastTimesheet->status) 
                                        {
                                            case 1:
                                                $status = "Requested";
                                                $statusClass = "statusUploaded";
                                                break;
                                            case 2:
                                                $status = "Signed";
                                                $statusClass = "statusAccepted";
                                                break;
                                            default:
                                                $status = "Not Requested";
                                                $statusClass = "";
                                                break;
                                        }
                                        $statusHTML = "<strong class='docStatus " . $statusClass . "'>" . $status . "</strong>";
                                        $view = "<a href='#' title='View Latest' style='margin-right: 15px;' class='viewFile' data-path='" . '/test' . "'><i class='fas fa-search fa-lg'></i></a>";

                                        return [
                                            [$title, $attendanceBar, ($glh / 4) . " Hours", $lastRequestDate, $lastCompleteDate, $statusHTML, $view],
                                            [$learnerName, $presentSessions, $glh, $lastRequest, $lastComplete, $status, 1]
                                        ];
                                    });

                                    $table->buildTable();
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Upcoming Sessions</h4>
                                <hr class="my-0">
                                <?php
                                    $sessions = $scdb->get_results("SELECT ID, title, startTime, excluded FROM cohort_sessions WHERE cohortID = '" . $cid . "' ORDER BY startTime ASC;");
                                    $learnerCount = $scdb->get_var("SELECT COUNT(*) FROM learner_courses WHERE cohortID = '" . $cid . "';");

                                    foreach ($sessions as $key => $session) 
                                    {
                                        $registerCount = $scdb->get_var("SELECT COUNT(*) FROM cohort_registers WHERE sessionID = '" . $session->ID . "';");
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
                                                        <a href="take-register.php?sid=<?php echo $session->ID; ?>"><button class="btn btn-block btn-info">Take Register</button></a>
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
    <!--morris JavaScript -->=
</body>

</html>