<?php
include 'load.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
$id = isset($_GET['cid']) ? $_GET['cid'] : 0;

$cohort = $scdb->get_row("SELECT * FROM course_cohorts cc LEFT JOIN courses c ON cc.courseID = c.ID LEFT JOIN cohort_aims ca ON cc.ID = ca.cohortID LEFT JOIN accounts a ON a.ID = ca.tutorID LEFT JOIN our_aims oa ON oa.ID = ca.aimID WHERE ca.ID = $id", ARRAY_A);
$learners = [];
$learners = $scdb->get_results("SELECT * FROM learner_courses WHERE cohortID = '" . $cohort['cohortID'] . "'");
$tcid = $cohort['courseID'];
$message = $_GET['message'] ?: '';
$aimRegister = "cohort_aim_register";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['takeRegister'] == 'takeRegister') {
    $sessionSelect = isset($_POST['sessionSelect']) ? addslashes($_POST['sessionSelect']) : "";
    if ($sessionSelect == "custom") {
        $regDate = isset($_POST['sessionSelect']) ? addslashes($_POST['regDate']) : "";
    } else {
        $regDate = date("Y-m-d", strtotime($sessionSelect));
    }


    $sessionType = $_POST['sessionType'];
    $sessionLength = $_POST['sessionLength'];
    redirect('take-register.php?cid=' . $id . '&regDate=' . $regDate . '&sessionType=' . $sessionType . '&sessionLength=' . $sessionLength);
}
get_header_top();
get_topbar(); ?>

<body>
    <section id="eoi-hero">
        <h1 class="text-center">VIEW REGISTER</h1>
    </section>

    <section id="portal_dashboard">
        <div class="container-fluid">
            <div class="row page-titles">
                <div class="col-md-12 align-self-center text-center">
                    <div class="d-flex justify-content-center align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item"><a href="cohort-dashboard.php?cid=<?php echo $id; ?>">Cohort Dashboard</a></li>
                            <li class="breadcrumb-item active">View Register</li>
                        </ol>
                    </div>
                </div>
            </div>
            <form method="post">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-<?php echo $cohort['scheduleID'] == 0 ? "2" : "4"; ?>" id="sessionSelectContainer">
                                <select name="sessionSelect" class="form-control" id="sessionSelect" required>
                                    <option value="" selected>--- Select Session ---</option>
                                    <option value="custom" <?php echo $cohort['scheduleID'] == 0 ? "selected" : null; ?>>Custom Date</option>
                                    <?php
                                    if ($cohort['scheduleID'] != 0) {
                                        $schedule = $scdb->get_row("SELECT * FROM schedules WHERE ID = '" . $cohort['scheduleID'] . "';");
                                        $sessions = unserialize($schedule->sessions);
                                        $dayInSchedule = floor((time() - strtotime($cohort['start_date'])) / 86400) % $schedule->length;
                                        for ($i = 0; $i <= floor((time() - strtotime($cohort['start_date'])) / 86400); $i++) {
                                            $date = date("jS F Y", strtotime("-" . $i . " days"));
                                            $cancelledSessions = array();
                                            $changes = $scdb->get_results("SELECT * FROM cohort_schedule_changes WHERE cohortID = '" . $cohort['cohortID'] . "' AND date = '" . $date . "';");
                                            foreach ($changes as $change) {
                                                $newSession = (object)
                                                [
                                                    "name" => $change->name,
                                                    "dayNumber" => (floor((strtotime($change->date) - strtotime($cohort['start_date'])) / 86400) % $schedule->length) + 1,
                                                    "date" => $date,
                                                    "startTime" => $change->startTime,
                                                    "endTime" => $change->endTime,
                                                    "newSession" => 1
                                                ];
                                                if ($change->type == 1) {
                                                    array_push($sessions, $newSession);
                                                } else if ($change->type == 2) {
                                                    array_push($cancelledSessions, $newSession);
                                                }
                                            }

                                            foreach ($sessions as $session) {
                                                $skip = false;
                                                foreach ($cancelledSessions as $cancelledSession) {
                                                    if ($cancelledSession->startTime == $session->startTime && $cancelledSession->endTime == $session->endTime) {
                                                        $skip = true;
                                                        break;
                                                    }
                                                }

                                                $checkTaken = $scdb->get_var("SELECT COUNT(*) FROM cohort_aim_register WHERE cohortAimID = '" . $id . "' AND regDate = '" . date("Y-m-d", strtotime($date)) . "';");
                                                if ($session->dayNumber == (($dayInSchedule + $i) % $schedule->length) + 1 && !$skip && $checkTaken == 0) {
                                    ?>
                                                    <option value="<?php echo $date; ?>"><?php echo $date . " | " . $session->startTime . " - " . $session->endTime; ?></option>
                                    <?php
                                                }
                                            }
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-2 <?php echo $cohort['scheduleID'] != 0 ? "hidden" : null; ?>" id="regDateContainer">
                                <input type="date" class="form-control" name="regDate" id="regDateSelector" placeholder="select date" <?php echo $cohort['scheduleID'] == 0 ? "required" : null; ?>>
                            </div>
                            <div class="col-12 col-md-3">
                                <select name="sessionLength" class="form-control" required>
                                    <option value="" selected>--- Session Length ---</option>
                                    <option value="0.25">15 mins</option>
                                    <option value="0.50">30 mins</option>
                                    <option value="0.75">45 mins</option>
                                    <option value="1.00">1 hour</option>
                                    <option value="1.25">1 hour 15 mins</option>
                                    <option value="1.50">1 hour 30 mins</option>
                                    <option value="1.75">1 hour 45 mins</option>
                                    <option value="2.00">2 hours</option>
                                    <option value="2.25">2 hours 15 mins</option>
                                    <option value="2.50">2 hours 30 mins</option>
                                    <option value="2.75">2 hours 45 mins</option>
                                    <option value="3.00">3 hours</option>
                                    <option value="3.25">3 hours 15 mins</option>
                                    <option value="3.50">3 hours 30 mins</option>
                                    <option value="3.75">3 hours 45 mins</option>
                                    <option value="4.00">4 hours</option>
                                    <option value="3.25">4 hours 15 mins</option>
                                    <option value="3.50">4 hours 30 mins</option>
                                    <option value="3.75">4 hours 45 mins</option>
                                    <option value="4.00">5 hours</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3">
                                <select name="sessionType" class="form-control" required>
                                    <option value="" selected>--- Session Type ---</option>
                                    <?php
                                    $regSes = $scdb->get_results("SELECT * FROM register_sessions WHERE active = '1' ORDER BY regSession ASC");
                                    foreach ($regSes as $reg) { ?>
                                        <option value="<?php echo $reg->regSession; ?>"><?php echo $reg->regSession; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-2">
                                <button type="submit" name="takeRegister" value="takeRegister" class="btn btn-block btn-md btn-success">Take Register</button>
                            </div>
                        </div>
                        <script>
                            $("#sessionSelect").change(function() {
                                if ($(this).val() == "custom") {
                                    $("#sessionSelectContainer").removeClass("col-md-4");
                                    $("#sessionSelectContainer").addClass("col-md-2");
                                    $("#regDateContainer").removeClass("hidden");
                                    $("#regDateSelector").attr("required", true);
                                } else {
                                    $("#sessionSelectContainer").addClass("col-md-4");
                                    $("#sessionSelectContainer").removeClass("col-md-2");
                                    $("#regDateContainer").addClass("hidden");
                                    $("#regDateSelector").attr("required", false);
                                }
                            });
                        </script>
                    </div>
                </div>
            </form>
            <div class="row">
                <div class="col-12 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <?php if ($message) { ?>
                                <div class="more_bg">
                                    <?php echo $message; ?>
                                </div>
                            <?php } ?>
                            <div class="row" style="background: #edf1f5;padding: 10px;">
                                <div class="col-12 col-md-6">
                                    <h3><strong><?php echo $cohort['courseName']; ?></strong></h3>
                                    <p><?php echo $cohort['aimName'] . " - " . $cohort['aimRef']; ?><br><?php echo date('jS F Y', strtotime($cohort['start_date'])) . " - " . date('jS F Y', strtotime($cohort['end_date'])); ?></p>
                                </div>
                                <div class="col-12 col-md-6 text-right">
                                    <h3><strong>Key:</strong></h3>
                                    <table style="float:right;">
                                        <tr>
                                            <td style="background:#f6c9ce;text-align:center;padding:5px 10px;min-width:150px;">Unauthorised Absence</td>
                                            <td style="background:#a2c1e2;text-align:center;padding:5px 10px;min-width:150px;">Partial Session</td>
                                        </tr>
                                        <tr>
                                            <td style="background:#fceba6;text-align:center;padding:5px 10px;min-width:150px;">Authorised Absence</td>
                                            <td style="background:#ceedd0;text-align:center;padding:5px 10px;min-width:150px;">Present</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="table-responsive mt-40">
                                <table id="example" class="table table-striped table-bordered nowrap" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th colspan="6" style="background:white;border:none;">&nbsp;</th>
                                            <?php
                                            $dateCheck = $scdb->get_var("SELECT COUNT(DISTINCT(regDate)) FROM " . $aimRegister . " WHERE cohortAimID = '" . $id . "'");

                                            if ($dateCheck) {
                                                $fds = $scdb->get_results("SELECT DISTINCT(regDate) FROM " . $aimRegister . " WHERE cohortAimID = '" . $id . "' ORDER BY regDate ASC");
                                                foreach ($fds as $fd) {
                                                    // Reset session type count for each date
                                                    $stCnt = $scdb->get_var("SELECT COUNT(DISTINCT sessionType) FROM " . $aimRegister . " WHERE cohortAimID = '" . $id . "' AND regDate = '" . $fd->regDate . "'");
                                                    
                                                    // If there's only one session type, default to 2 (for morning and afternoon)
                                                    if ($stCnt == 1) {
                                                        $stCnt = 2;
                                                    }
                                                    
                                                    echo "<th colspan='{$stCnt}' style='text-align:center;'>" . date('d/m/Y', strtotime($fd->regDate)) . "</th>";
                                                }
                                            }
                                            ?>
                                        </tr>
                                        <tr>
                                            <th style="min-width:200px">Learner Name</th>
                                            <th style="min-width:200px">Contact Tel</th>
                                            <th style="min-width:200px">Email</th>
                                            <th style="min-width:100px;text-align:center;background:black;">Planned GLH</th>
                                            <th style="min-width:100px;text-align:center;background:black;">Actual GLH</th>
                                            <th style="min-width:100px;text-align:center;background:black;">Remaining GLH</th>
                                            <?php
                                            if ($dateCheck) {
                                                foreach ($fds as $fd) {
                                                    echo "<th style='max-width:150px;text-align:center;'>Morning</th>";
                                                    echo "<th style='max-width:150px;text-align:center;'>Afternoon</th>";

                                                    $sts = $scdb->get_results("SELECT DISTINCT(sessionType) FROM " . $aimRegister . " WHERE cohortAimID = '" . $id . "' AND regDate = '" . $fd->regDate . "' AND sessionType NOT IN ('Morning','Afternoon')");
                                                    
                                                    foreach ($sts as $st) {
                                                        echo "<th style='max-width:150px;text-align:center;'>{$st->sessionType}</th>";
                                                    }
                                                }
                                            }
                                            ?>
                                            <th style="min-width:200px">Timesheets</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        foreach ($learners as $learner) {
                                            $ln = $scdb->get_results("SELECT * FROM leads WHERE ID = '" . $learner->learnerID . "'", ARRAY_A)[0];
                                            $timesheet = $scdb->get_row("SELECT ID FROM cohort_timesheets WHERE cohortID = '" . $cohort['cohortID'] . "' AND learnerID = '" . $ln['ID'] . "';");
                                            if ($ln['status'] != 92) {
                                                $aglh = $scdb->get_var("SELECT SUM(sessionLength) FROM " . $aimRegister . " WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "'");
                                        ?>
                                                <tr>
                                                    <td><?php echo $ln['firstName'] . " " . $ln['lastName']; ?></td>
                                                    <td><?php echo $ln['tel']; ?></td>
                                                    <td><?php echo $ln['emailAddress']; ?></td>
                                                    <td style="min-width:100px;text-align:center;background:linen;"><?php echo $cohort['plh']; ?></td>
                                                    <td style="min-width:100;text-align:center;background:linen;"><?php echo $aglh; ?></td>
                                                    <td style="min-width:100;text-align:center;background:linen;"><?php echo number_format($cohort['plh'] - $aglh, 2); ?></td>
                                                    <?php
                                                    $fds = $scdb->get_results("SELECT DISTINCT(regDate) FROM " . $aimRegister . " WHERE cohortAimID = '" . $id . "' ORDER BY regDate ASC");
                                                    foreach ($fds as $fd) {

                                                        $pu_am = 'N';
                                                        $pu_pm = 'N';

                                                        $morning = $scdb->get_results("SELECT * FROM " . $aimRegister . " WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "' AND sessionType = 'morning' AND regDate = '" . $fd->regDate . "'", ARRAY_A)[0];
                                                        if (!$morning) {
                                                            $morn_style = '';
                                                            $att_am = 'n/a';
                                                        } else {
                                                            if ($morning['attended'] == 'Authorised') {
                                                                $morn_style = 'style="background:#fceba6;text-align:center;"';
                                                                $att_am = 'Absent';
                                                                $pu_am = 'Y';
                                                            }
                                                            if ($morning['attended'] == 'Unauthorised') {
                                                                $morn_style = 'style="background:#f6c9ce;text-align:center;"';
                                                                $att_am = 'Absent';
                                                                $pu_am = 'Y';
                                                            }
                                                            if ($morning['attended'] == 'Partial Session') {
                                                                $morn_style = 'style="background:#a2c1e2;text-align:center;"';
                                                                $att_am = 'Partial Session';
                                                                $pu_am = 'Y';
                                                            }
                                                            if ($morning['attended'] == 'Present') {
                                                                $morn_style = 'style="background:#ceedd0;text-align:center;"';
                                                                $att_am = 'Present';
                                                                $pu_am = 'N';
                                                            }
                                                        }

                                                        $afternoon = $scdb->get_results("SELECT * FROM " . $aimRegister . " WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "' AND sessionType = 'afternoon' AND regDate = '" . $fd->regDate . "'", ARRAY_A)[0];
                                                        if (!$afternoon) {
                                                            $aft_style = '';
                                                            $att_pm = 'n/a';
                                                        } else {
                                                            if ($afternoon['attended'] == 'Authorised') {
                                                                $aft_style = 'style="background:#fceba6;text-align:center;"';
                                                                $att_pm = 'Absent';
                                                                $pu_pm = 'Y';
                                                            }
                                                            if ($afternoon['attended'] == 'Unauthorised') {
                                                                $aft_style = 'style="background:#f6c9ce;text-align:center;"';
                                                                $att_pm = 'Absent';
                                                                $pu_pm = 'Y';
                                                            }
                                                            if ($afternoon['attended'] == 'Partial Session') {
                                                                $aft_style = 'style="background:#a2c1e2;text-align:center;"';
                                                                $att_pm = 'Partial Session';
                                                                $pu_pm = 'Y';
                                                            }
                                                            if ($afternoon['attended'] == 'Present') {
                                                                $aft_style = 'style="background:#ceedd0;text-align:center;"';
                                                                $att_pm = 'Present';
                                                                $pu_pm = 'N';
                                                            }
                                                        } ?>

                                                        <td <?php echo $morn_style; ?>>
                                                            <?php if ($pu_am == 'Y') { ?>
                                                                <a href="#" class="morningBtn<?php echo $morning['ID']; ?>"><?php echo $att_am; ?></a>
                                                            <?php } else {
                                                                echo $att_am;
                                                            } ?>
                                                        </td>

                                                        <td <?php echo $aft_style; ?>>
                                                            <?php if ($pu_pm == 'Y') { ?>
                                                                <a href="#" class="afternoonBtn<?php echo $afternoon['ID']; ?>"><?php echo $att_pm; ?></a>
                                                            <?php } else {
                                                                echo $att_pm;
                                                            } ?>
                                                        </td>

                                                        <?php
                                                        $sts = $scdb->get_results("SELECT DISTINCT(sessionType) FROM " . $aimRegister . " WHERE cohortAimID = '" . $id . "' AND regDate = '" . $fd->regDate . "' AND sessionType NOT IN ('Morning','Afternoon')");
                                                        foreach ($sts as $st) {

                                                            $sesh = $scdb->get_results("SELECT * FROM " . $aimRegister . " WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "' AND sessionType = '" . $st->sessionType . "' AND regDate = '" . $fd->regDate . "'", ARRAY_A)[0];

                                                            if ($sesh['attended'] == 'Authorised') {
                                                                $sesh_style = 'style="background:#fceba6;text-align:center;"';
                                                                $sesh_am = 'Absent';
                                                                $pu_sesh = 'Y';
                                                            }
                                                            if ($sesh['attended'] == 'Unauthorised') {
                                                                $sesh_style = 'style="background:#f6c9ce;text-align:center;"';
                                                                $sesh_am = 'Absent';
                                                                $pu_sesh = 'Y';
                                                            }
                                                            if ($sesh['attended'] == 'Partial Session') {
                                                                $sesh_style = 'style="background:#a2c1e2;text-align:center;"';
                                                                $sesh_am = 'Partial Session';
                                                                $pu_sesh = 'Y';
                                                            }
                                                            if ($sesh['attended'] == 'Present') {
                                                                $sesh_style = 'style="background:#ceedd0;text-align:center;"';
                                                                $sesh_am = 'Present';
                                                                $pu_sesh = 'N';
                                                            }
                                                        ?>
                                                            <td <?php echo $sesh_style; ?>>
                                                                <?php if ($pu_sesh == 'Y') { ?>
                                                                    <a href="#" class="seshBtn<?php echo $sesh['ID']; ?>"><?php echo $sesh_am; ?></a>
                                                                <?php } else {
                                                                    echo $sesh_am;
                                                                } ?>
                                                            </td>
                                                            <script>
                                                                $('.morningBtn<?php echo $morning['ID']; ?>').on('click', function() {
                                                                    $('.modal-body').load('registerDetails.php?id=<?php echo $morning['ID']; ?>', function() {
                                                                        $('#myModal').modal({
                                                                            show: true
                                                                        });
                                                                    });
                                                                });
                                                                $('.afternoonBtn<?php echo $afternoon['ID']; ?>').on('click', function() {
                                                                    $('.modal-body').load('registerDetails.php?id=<?php echo $afternoon['ID']; ?>', function() {
                                                                        $('#myModal').modal({
                                                                            show: true
                                                                        });
                                                                    });
                                                                });
                                                                $('.seshBtn<?php echo $sesh['ID']; ?>').on('click', function() {
                                                                    $('.modal-body').load('registerDetails.php?id=<?php echo $sesh['ID']; ?>', function() {
                                                                        $('#myModal').modal({
                                                                            show: true
                                                                        });
                                                                    });
                                                                });
                                                            </script>

                                                    <?php 
                                                        }
                                                    }
                                                    ?>
                                                <?php
                                                if (isset($timesheet)) {
                                                ?>
                                                    <td style="min-width:100;text-align:center;background:linen;">
                                                        <a href="generate-timesheet.php?cid=<?php echo $id; ?>&lid=<?php echo $learner->learnerID ?>"><button class="btn btn-md btn-info">Regenerate</button></a> &nbsp;
                                                        <?php
                                                        $checkSigned = $scdb->get_row("SELECT COUNT(*) AS found, docName FROM learner_docs WHERE leadID = '" . $learner->learnerID . "' AND displayName LIKE '%Learner Signed Timesheet%';");
                                                        if ($checkSigned->found >= 1) {
                                                        ?>
                                                            <a href="<?php echo $checkSigned->docName; ?>"><button type="button" class="btn btn-md btn-info">View Signed Document</button></a>
                                                        <?php

                                                        } else {
                                                        ?>
                                                            <a href="send-timesheet-esign.php?tid=<?php echo $timesheet->ID; ?>&cid=<?php echo $id; ?>"><button type="button" class="btn btn-md btn-info">E-Sign</button></a>
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                <?php
                                                } else {
                                                ?>
                                                    <td style="min-width:100;text-align:center;background:linen;"><a href="generate-timesheet.php?cid=<?php echo $id; ?>&lid=<?php echo $learner->learnerID ?>"><button class="btn btn-md btn-info">Generate Timesheet</button></a></td>
                                                <?php
                                                }
                                                ?>




                                                </tr>
                                        <?php
                                            }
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
    </section>
    <!-- Modal -->
    <div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <!-- Modal content-->
            <div class="modal-content" style="max-width:70%;margin:auto;">
                <div class="modal-header">
                    <h4 class="modal-title">Registration Notes</h4>
                    <button type="button" class="close ml-3" data-dismiss="modal">&times;</button>

                </div>
                <div class="modal-body modal-back">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <?php get_footer(); ?>
    <script>
        AOS.init();
    </script>
    <!--
<script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>

<script src="dist/js/FixedColumns.js"></script>
<script>
    $(document).ready(function() {
    var table = $('#example').DataTable( {
        scrollY:        "300px",
        scrollX:        true,
        scrollCollapse: true,
        paging:         false,
        fixedColumns:   {
            leftColumns: 1
         }
    });
} );
</script>
-->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script>
        $(function() {
            $('#example').DataTable({
                "order": [
                    [0, 'asc']
                ],

                "displayLength": 25
            });
        });
    </script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>

<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/cookieconsent@3/build/cookieconsent.min.css" />
<script src="https://cdn.jsdelivr.net/npm/cookieconsent@3/build/cookieconsent.min.js" data-cfasync="false"></script>
<script>
    window.addEventListener("load", function() {
        window.cookieconsent.initialise({
            "palette": {
                "popup": {
                    "background": "#f5f5f5"
                },
                "button": {
                    "background": "#302e47",
                    "text": "#ffffff"
                }
            },
            "theme": "classic",
            "content": {
                "dismiss": "Accept",
                "link": "Privacy Policy",
                "href": "privacy-policy"
            }
        })
    });
</script>

<script>
    $("[data-toggle=tooltip").tooltip();
</script>

</html>
</body>
