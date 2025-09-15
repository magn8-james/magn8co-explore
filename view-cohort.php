<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';
include 'send-email.php';
include 'inc/simple-table.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$id = isset($_GET['cid']) ? $_GET['cid'] : 0;

$cohort = $scdb->get_row("SELECT *, cc.ID AS cohortID, c.eportfolio AS eportfolioID, ca.ID AS cohortAimsID, cc.scheduleID AS cohortScheduleID FROM course_cohorts cc LEFT JOIN courses c ON cc.courseID = c.ID LEFT JOIN cohort_aims ca ON cc.ID = ca.cohortID LEFT JOIN accounts a ON a.ID = ca.tutorID LEFT JOIN our_aims oa ON oa.ID = ca.aimID WHERE cc.ID = '" . $id . "';");
$learners = [];

$epsCourseSQL = $cohort->eportfolioID != 0 ? ", lc.epsCourseID" : "";

$funder = $scdb->get_var("SELECT sofName FROM funders WHERE ID  = '" . $cohort->sof . "';") ?: "None";

$message = $_GET['message'] ?: '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['sendEmail'] == 'sendEmail') 
{
    $emailID = isset($_POST['email_type']) ? $_POST['email_type'] : 0;
    $email = $scdb->get_results("SELECT * FROM emails WHERE ID = '" . $emailID . "'", ARRAY_A)[0];
    $learners = $scdb->get_col("SELECT learnerID FROM learner_courses WHERE cohortID = '" . $cohort['cohortID'] . "' AND actual = 1;");

    foreach ($learners as $learner) 
    {
        $learnerStatus = $scdb->get_var("SELECT status FROM leads WHERE ID = '" . $learner . "';");
        $withdrawnCheck = $scdb->get_var("SELECT compStatus FROM cohort_aims_results WHERE learnerID = '" . $learner . "' AND cohortID = '" . $cohort['cohortID'] . "' AND compStatus = 2");
        if (($learnerStatus == 90 || $learnerStatus == 97) && (!$withdrawnCheck)) {
            sendEmail($learner, $cohort['cohortID'], $emailID);
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['sendCustomEmail'] == 'sendCustomEmail') 
{
    $emContent = isset($_POST['customEmail']) ? $_POST['customEmail'] : null;
    $emSubject = isset($_POST['customSubject']) ? $_POST['customSubject'] : null;
    $learners = $scdb->get_col("SELECT learnerID FROM learner_courses WHERE cohortID = '" . $cohort['cohortID'] . "';");

    foreach ($learners as $learner) 
    {
        $learnerStatus = $scdb->get_var("SELECT status FROM leads WHERE ID = '" . $learner . "';");
        if ($learnerStatus == 90 || $learnerStatus == 97) 
        {
            sendCustomEmail($learner, $cohort['cohortID'], $emContent, $emSubject);
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['createSession']) 
{
    $sessionTitle = isset($_POST['title']) ? addslashes($_POST['title']) : "";
    $type = isset($_POST['type']) ? addslashes($_POST['type']) : 0;
    $startTime = isset($_POST['start']) ? strtotime($_POST['start']) : 0;
    $length = isset($_POST['length']) ? addslashes($_POST['length']) : 0;
    $tutor = isset($_POST['tutor']) ? addslashes($_POST['tutor']) : 0;
    $description = isset($_POST['description']) ? addslashes($_POST['description']) : 0;
    
    $inserted = $scdb->insert("cohort_sessions",
    [
        "title" => $sessionTitle,
        "cohortID" => $id,
        "type" => $type,
        "startTime" => $startTime,
        "length" => $length,
        "description" => $description,
        "tutor" => $tutor
    ]);

    $newSession = $scdb->getInsert_Id();

    $defaultNotifications = $scdb->get_results("SELECT * FROM course_notifications WHERE courseID = '" . $cohort->courseID . "' AND active = '1';");
    foreach ($defaultNotifications as $notification)
    {
        $inserted = $scdb->insert("session_notifications",
        [
            "sessionID" => $newSession,
            "days" => $notification->days,
            "message" => $notification->message
        ]);
    }
}

function getSessionLength($i)
{
    $hours = floor($i / 4);
    $minutes = ($i % 4) * 15;

    $hourPlural = $hours != 1 ? "s" : "";
    $hourText = $hours > 0 ? " Hour" . $hourPlural . " " : "";
    $minuteText = $minutes > 0 ? " Minutes" : "";
    $hours = $hours != 0 ? $hours : "";
    $minutes = $minutes != 0 ? $minutes : "";

    return $hours . $hourText . $minutes . $minuteText;
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="dist/css/simple-table.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">View Cohort</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $cohort->cohortNumber);
                    if ($cohort->eportfolioID != 0)
                    {
                        bread_button("View Registers", "view-cohort-register.php?cid=" . $id, "fa-clipboard-list");
                    }
                    close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-8">
                        <?php
                            $table = new simpleTable("cohortLearners");
                            
                            $table->setHeaders(["Name", "Email", "Tel", "Status", "Tools"]);
                            $table->setQuery("SELECT 
                                    l.ID, 
                                    l.emailAddress, 
                                    l.tel, lc.actual, 
                                    lc.cohortID, 
                                    CONCAT(l.firstName, ' ', l.lastName) AS learnerName, 
                                    lc.ID AS learnerCourseID
                                    " . $epsCourseSQL . " 
                                FROM learner_courses lc 
                                LEFT JOIN leads l ON lc.learnerID = l.ID 
                                WHERE cohortID = '" . $id . "'
                            ;");

                            $table->setSearchable();
                            $table->setFullSort();
                            $table->setPageControl();
                            $table->setLengthControl();
                            $table->setSort(0, "ASC");
                            $table->setEmptyText("There are no learners that match your criteria");
                            $table->setLengthControlText("Learner");
                            $table->setLengthOptions([0, 10, 25, 50, 100]);

                            $table->setMappings(function ($record) use ($scdb)
                            {
                                $icon = $record->actual == 0 ? "check-circle" : "times-circle";
                                $status = $record->actual == 0 ? "Potential" : "Active";
                                $title = "<a href='get-learner.php?id=" . $record->ID . "'><strong>" . $record->learnerName . "</strong></a>";

                                $tools = $record->epsCourseID ? "<a href='view-learner-overview.php?cid=" . $record->epsCourseID . "&tab=course' title='View Portfolio'><i class='fas fa-book fa-lg'></i></a> | " : "";

                                $tools .= "
                                    <a href='toggle-learner-eligible.php?lcid=" . $record->learnerCourseID . "' title='Toggle Active'><i class='fas fa-" . $icon . " fa-lg'></i></a> | 
                                    <a href='remove-learner-from-cohort.php?cid=" . $record->cohortID . "&id=" . $record->ID . "' title='Remove from cohort'><i class='fas fa-trash fa-lg'></i></a>
                                ";

                                return [
                                    [$title, $record->emailAddress, $record->tel, $status, $tools],
                                    [$record->learnerName, $record->emailAddress, $record->tel, $status, 1]
                                ];
                            });

                            $table->buildTable();
                        ?>
                    </div>
                    <div class="col-4">
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#details" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Details</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#message" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Message</span></a></li>
                            <li class="nav-item <?= $cohort->eportfolioID == 0 ? "hidden" : null; ?>"><a class="nav-link" data-toggle="tab" href="#addSession" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Add Session</span></a></li>
                            <li class="nav-item <?= $cohort->eportfolioID == 0 ? "hidden" : null; ?>"><a class="nav-link" data-toggle="tab" href="#sessions" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Sessions</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#addLearner" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Add Learner</span></a></li>
                        </ul>
                        
                        <div class="tab-content mt-2">
                            <div class="tab-pane active" id="details" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Cohort Details</h4>
                                        <hr class="mt-2 mb-0">
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>Course Name:</strong></div>
                                            <div class="col-8 text-right">
                                                <?= $cohort->courseName; ?>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>Cohort Name:</strong></div>
                                            <div class="col-8 text-right">
                                                <?= $cohort->cohortNumber; ?>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>Min Learners:</strong></div>
                                            <div class="col-8 text-right">
                                                <?= $cohort->target; ?>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>Max Learners:</strong></div>
                                            <div class="col-8 text-right">
                                                <?= $cohort->capacity; ?>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-4 d-flex align-items-center"><strong>Funder:</strong></div>
                                            <div class="col-8 text-right">
                                                <?= $funder; ?>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="message" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title row mx-0 justify-content-between">
                                            Send message to cohort
                                            <i class="fas fa-question align-items-right viewPlaceholders" style="cursor: pointer;" title="View Placeholders"></i>
                                        </h4>
                                        <hr class="mt-2 mb-0">
                                        <form method="post">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Template:</strong></div>
                                                <div class="col-8">
                                                    <select name="email_type" id="template" class="form-control">
                                                        <option value="" selected>--- Please Select ---</option>
                                                        <option value="custom">Custom</option>
                                                        <?php 
                                                            $emails = $scdb->get_results("SELECT * FROM emails WHERE emType = '1';");
                                                            foreach ($emails as $email) 
                                                            { 
                                                        ?>
                                                                <option value="<?= $email->ID; ?>"><?= $email->title; ?></option>
                                                        <?php 
                                                            } 
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div id="customMessage" class="hidden">
                                                <div class="row py-2">
                                                    <div class="col-4 d-flex align-items-center"><strong>Custom Subject:</strong></div>
                                                    <div class="col-8">
                                                        <input type="text" class="form-control" name="customSubject" placeholder="Email Subject...">
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row py-2">
                                                    <div class="col-4 d-flex align-items-center"><strong>Custom Content:</strong></div>
                                                    <div class="col-8">
                                                        <textarea name="customEmail" class="form-control" rows='3' placeholder="Email Content..."></textarea>
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                            </div>
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Send Message:</strong></div>
                                                <div class="col-8">
                                                    <button type="submit" name="sendEmail" value="sendEmail" class="btn btn-block btn-success">Send Message</button>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                        </form>
                                        <script>
                                            $("#template").on("change", function ()
                                            {
                                                $("#customMessage").addClass("hidden");
                                                if ($(this).val() == "custom") $("#customMessage").removeClass("hidden");
                                            });
                                        </script>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="addSession" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Add Session</h4>
                                        <form method="POST">
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Title:</strong></div>
                                                <div class="col-8">
                                                    <input type="text" name="title" class="form-control" placeholder="Session Title..." required>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Type:</strong></div>
                                                <div class="col-8">
                                                    <select name="type" class="form-control" required>
                                                        <option value="">--- Please Select ---</option>
                                                        <?php
                                                            $types = $scdb->get_results("SELECT * FROM session_types WHERE active = 1;");
                                                            foreach ($types as $type) 
                                                            {
                                                        ?>
                                                                <option value="<?php echo $type->ID; ?>"><?php echo $type->name; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Start Time:</strong></div>
                                                <div class="col-8">
                                                    <input type="datetime-local" name="start" class="form-control" required>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Length:</strong></div>
                                                <div class="col-8">
                                                    <select name="length" class="form-control" required>
                                                        <option value="">--- Please Select ---</option>
                                                        <?php
                                                            for ($i = 1; $i <= 32; $i++) 
                                                            {
                                                                $hours = floor($i / 4);
                                                                $minutes = ($i % 4) * 15;

                                                                $hourPlural = $hours != 1 ? "s" : "";
                                                                $hourText = $hours > 0 ? " Hour" . $hourPlural . " " : "";
                                                                $minuteText = $minutes > 0 ? " Minutes" : "";
                                                                $hours = $hours != 0 ? $hours : "";
                                                                $minutes = $minutes != 0 ? $minutes : "";
                                                        ?>
                                                                <option value="<?php echo $i; ?>"><?php echo $hours . $hourText . $minutes . $minuteText; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Description:</strong></div>
                                                <div class="col-8">
                                                    <textarea rows="3" class="form-control" name="description" placeholder="Session Description..."></textarea>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Tutor:</strong></div>
                                                <div class="col-8">
                                                    <select name="tutor" class="form-control">
                                                        <option value="">--- Please Select ---</option>
                                                        <?php
                                                            $tutors = $scdb->get_results("SELECT au.userID, au.firstName, au.lastName
                                                                FROM admin_users au
                                                                WHERE au.userlevel = 1
                                                                OR au.userlevel = 21
                                                            ;");

                                                            foreach ($tutors as $tutor)
                                                            {
                                                                $tutorName = $tutor->firstName . " " . $tutor->lastName;
                                                        ?>
                                                                <option value="<?php echo $tutor->userID; ?>"><?php echo $tutorName; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Create Session:</strong></div>
                                                <div class="col-8">
                                                    <button type="submit" class="btn btn-block btn-info" name="createSession" value="createSession">Create</button>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="sessions" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Sessions</h4>
                                        <hr class="my-0">
                                        <table id="sessionsTable" class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Session</th>
                                                    <th>Type</th>
                                                    <th>Scheduled</th>
                                                    <th>Length</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $sessions = $scdb->get_results("SELECT ID, title, type, startTime, length FROM cohort_sessions WHERE cohortID = '" . $id . "' ORDER BY startTime DESC;");

                                                    foreach ($sessions as $key => $session) 
                                                    {
                                                        $sessionType = $scdb->get_var("SELECT name FROM session_types WHERE ID = '" . $session->type . "';");
                                                ?>
                                                        <tr>
                                                            <?php 
                                                                if ($aul != 22)
                                                                {
                                                            ?>
                                                                    <td><a href="edit-eps-session-notifications.php?id=<?php echo $session->ID; ?>"><?php echo $session->title; ?></a></td>
                                                            <?php
                                                                }
                                                                else
                                                                {
                                                            ?>
                                                                    <td><?php echo $session->title; ?></td>
                                                            <?php
                                                                }
                                                            ?>
                                                            <td><?php echo $sessionType; ?></td>
                                                            <td data-sort="<?php echo $session->startTime; ?>"><?php echo date("jS M Y H:i", $session->startTime); ?></td>
                                                            <td data-sort="<?php echo $session->length; ?>"><?php echo getSessionLength($session->length); ?></td>
                                                            <td class="d-flex justify-content-center align-items-center">
                                                                <?php 
                                                                    $sessionRegisters = $scdb->get_var("SELECT COUNT(*) FROM eps_cohort_registers WHERE sessionID = '" . $session->ID . "';");
                                                                    if ($sessionRegisters == 0 && $aul != 22)
                                                                    {
                                                                ?>
                                                                        <i class="fas fa-trash fa-lg delSession" style="color: red;" id="session_<?php echo $session->ID; ?>"></i>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </td>
                                                        </tr>
                                                <?php
                                                    }
                                                ?>
                                            </tbody>
                                        </table>
                                        <script>
                                            $(".delSession").click(function ()
                                            {
                                                let session = $(this);
                                                let id = $(session).attr("id").split("_")[1];
                                                $.ajax(
                                                {
                                                    type: 'POST',
                                                    url: 'del-eps-session.php',
                                                    data: 
                                                    {
                                                        sessionID: id
                                                    },
                                                    success: function(data) 
                                                    {
                                                        $(session).parent().parent().remove();
                                                    }
                                                });
                                            });
                                        </script>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="addLearner" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Add Learner To Cohort</h4>
                                        <hr class="mt-2 mb-0">
                                        <form action="add-learner-to-cohort.php">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Learner Name:</strong></div>
                                                <div class="col-8">
                                                    <input type="text" name="search" placeholder="Search learners..." class="form-control">
                                                    <input type="hidden" name="cohortID" value="<?= $id; ?>">
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Search:</strong></div>
                                                <div class="col-8">
                                                    <button type="submit" class="btn btn-block btn-success">Search</button>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                        </form>
                                    </div>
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
    <script>
        $(function() {
            $('#example').DataTable({
                "order": [
                    [0, 'desc']
                ],
                "displayLength": 25,
            });
        });
    </script>

    <!-- View Placeholders Modal -->
    <div class="modal fade" id="placeholderModal" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">View Email Placeholders</h4>
                    <button type="button" class="close ml-3" data-dismiss="modal">&times;</button>

                </div>
                <div class="modal-body2 modal-back">
                    <div class="card">
                        <div class="card-body">
                            <h3>Placeholders</h3>
                            <p>You can use the following placeholders in the email subject and email body:</p>
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>Placeholder</strong></div>
                                <div class="col-sm-8 text-right"><strong>Replaced By</strong></div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%firstname%</strong></div>
                                <div class="col-sm-8 text-right">Learner first name.</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%lastname%</strong></div>
                                <div class="col-sm-8 text-right">Learner last name</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%fullname%</strong></div>
                                <div class="col-sm-8 text-right">Learner full name.</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%ampm%</strong></div>
                                <div class="col-sm-8 text-right">The appropriate timeframe (morning, evening)</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%agent_name%</strong></div>
                                <div class="col-sm-8 text-right">Sender full name.</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%agent_email%</strong></div>
                                <div class="col-sm-8 text-right">Sender email address.</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%agent_tel%</strong></div>
                                <div class="col-sm-8 text-right">Sender WildX phone number.</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%agent_clicksend%</strong></div>
                                <div class="col-sm-8 text-right">Sender ClickSend phone number.</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%owner_name%</strong></div>
                                <div class="col-sm-8 text-right">Learner Owner's full name.</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%owner_email%</strong></div>
                                <div class="col-sm-8 text-right">Learner Owner's email address.</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%owner_tel%</strong></div>
                                <div class="col-sm-8 text-right">Learner Owner's WildX phone number.</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%owner_clicksend%</strong></div>
                                <div class="col-sm-8 text-right">Learner Owner's ClickSend phone number.</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%onboarding_link%</strong></div>
                                <div class="col-sm-8 text-right">Link to the extended online onboarding form.</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%course_name%</strong></div>
                                <div class="col-sm-8 text-right">Name of the course they are booked on.</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%course_location%</strong></div>
                                <div class="col-sm-8 text-right">Location field of the cohort.</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%course_datetime%</strong></div>
                                <div class="col-sm-8 text-right">The next scheduled session for their cohort.</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%applied_date%</strong></div>
                                <div class="col-sm-8 text-right">Course applied for start date (Qualification Plan).</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-1">
                                <div class="col-sm-4"><strong>%IDLink%</strong></div>
                                <div class="col-sm-8 text-right">A secure link to the upload portal.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $('.viewPlaceholders').on('click', function() {
            console.log('clicked');

            $('#placeholderModal').modal({
                show: true
            });
        });
    </script>

</body>

</html>