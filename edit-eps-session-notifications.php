<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$sessionID = isset($_GET['id']) ? $_GET['id'] : 0;
$session = $scdb->get_row("SELECT * FROM eps_cohort_sessions WHERE ID = '" . $sessionID . "';");
$sessionType = $scdb->get_var("SELECT name FROM eps_session_types WHERE ID = '" . $session->type . "';");
$cohortID = $session->cohortID;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['copyRegister']))
{
    $targetID = $_POST['targetSessionID'];

    $excludedCurrent = unserialize($session->excluded);
    $allLearners = $scdb->get_col("SELECT learnerID FROM learner_eps_courses WHERE cohortID = '$cohortID'");
    $attending = array_diff($allLearners, $excludedCurrent ?? []);
    $targetLearners = $scdb->get_col("SELECT learnerID FROM learner_eps_courses WHERE cohortID = '$cohortID'");
    $newExcluded = array_diff($targetLearners, $attending);
    $serialized = serialize(array_values($newExcluded));

    $scdb->query("UPDATE eps_cohort_sessions SET excluded = '" . $serialized . "' WHERE ID = '$targetID'");
    header("Location: edit-eps-session-notifications.php?id=$sessionID&copied=1");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateNotifications'] == 'updateNotifications') 
{
    $sessionTitle = isset($_POST['sessionTitle']) ? addslashes($_POST['sessionTitle']) : "";
    $sessionType = isset($_POST['sessionType']) ? addslashes($_POST['sessionType']) : "";
    $sessionStart = isset($_POST['sessionStart']) ? strtotime($_POST['sessionStart']) : "";
    $sessionLength = isset($_POST['sessionLength']) ? addslashes($_POST['sessionLength']) : "";
    $sessionTutor = isset($_POST['sessionTutor']) ? addslashes($_POST['sessionTutor']) : "";
    $sessionDesc = isset($_POST['sessionDesc']) ? addslashes($_POST['sessionDesc']) : "";

    $updated = $scdb->query("UPDATE eps_cohort_sessions SET 
        title = '" . $sessionTitle . "', 
        type = '" . $sessionType . "', 
        startTime = '" . $sessionStart . "', 
        length = '" . $sessionLength . "', 
        tutor = '" . $sessionTutor . "', 
        description = '" . $sessionDesc . "'
        WHERE ID = '" . $sessionID . "'
    ;");

    $notificationIDs = isset($_POST['notificationIDs']) ? $_POST['notificationIDs'] : [];
    $schedules = isset($_POST['schedules']) ? $_POST['schedules'] : [];
    $messageIDs = isset($_POST['messageIDs']) ? $_POST['messageIDs'] : [];

    foreach ($notificationIDs as $key => $notificationID)
    {
        $updated = $scdb->query("UPDATE eps_session_notifications SET days = '" . $schedules[$key] . "', message = '" . $messageIDs[$key] . "' WHERE ID = '" . $notificationID . "';");
    }
}

$session = $scdb->get_row("SELECT * FROM eps_cohort_sessions WHERE ID = '" . $sessionID . "';");
$sessionType = $scdb->get_var("SELECT name FROM eps_session_types WHERE ID = '" . $session->type . "';");
$cohortID = $session->cohortID;

$notifications = $scdb->get_results("SELECT * FROM eps_session_notifications WHERE sessionID = '" . $sessionID . "' AND active = '1';");

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<body class="horizontal-nav skin-megna fixed-layout">
<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css"/>
<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<div class="preloader">
    <div class="loader">
        <div class="loader__figure"></div>
        <p class="loader__label">Edit Notifications</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Edit Session");
                close_breadcrumbs();
            ?>

            <form method="POST" class="row">
                <div class="col-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Scheduled Notifications</h4>
                            <div class="row py-2">
                                <div class="col-4"><strong>Days Before Session</strong></div>
                                <div class="col-4"><strong>Message Template</strong></div>
                                <div class="col-2"></div>
                                <div class="col-2"><strong>Remove Notification</strong></div>
                            </div>
                            <hr class="my-0">
                            <div id="notifications">
                                <?php 
                                    if ($notifications && count($notifications) >= 1)
                                    {
                                        foreach ($notifications as $notification)
                                        {
                                ?>
                                            <div class="row py-2">
                                                <div class="col-4">
                                                    <input type="number" class="form-control" name="schedules[]" id="<?= $notification->ID; ?>_schedule" value="<?= $notification->days; ?>" placeholder="Days before...">
                                                    <input type="hidden" name="notificationIDs[]" value="<?= $notification->ID; ?>" hidden>
                                                </div>
                                                <div class="col-4">
                                                    <select class="form-control" name="messageIDs[]" id="<?= $notification->ID; ?>_message">
                                                        <option value="">--- Select Message ----</option>
                                                        <?php
                                                            $templates = $scdb->get_results("SELECT * FROM emails;");
                                                            foreach ($templates as $template)
                                                            {
                                                        ?>
                                                                <option value="<?= $template->ID; ?>" <?= $template->ID == $notification->message ? "selected" : null; ?>><?= $template->subject; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-2"></div>
                                                <div class="col-2">
                                                    <button type="button" class="btn btn-block btn-danger delNotification" id="<?= $notification->ID; ?>_removeNotification">Remove</button>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                <?php
                                        }
                                    }
                                    else
                                    {
                                ?>
                                        <hr class="my-0">
                                        <div class="row justify-content-center py-2">
                                            <strong>This session does not have any notifications.</strong>
                                        </div>
                                        <hr class="my-0">
                                <?php
                                    }
                                ?>
                            </div>
                            <button type="button" class="btn btn-md btn-success mt-2" id="addNotification">Add Notification</button>
                        </div>

                        <script>
                            $("#addNotification").click(function ()
                            {
                                $.ajax(
                                {
                                    type: 'POST',
                                    url: 'add-eps-session-notification.php',
                                    data: 
                                    {
                                        sessionID: <?= $sessionID; ?>
                                    },
                                    success: function(notificationID) 
                                    {
                                        $("#notifications").append(`
                                            <div class="row py-2">
                                                <div class="col-4">
                                                    <input type="number" class="form-control" name="schedules[]" id="${notificationID}_schedule" value="7" placeholder="Days before...">
                                                    <input type="hidden" name="notificationIDs[]" value="${notificationID}" hidden>
                                                </div>
                                                <div class="col-4">
                                                    <select class="form-control" name="messageIDs[]" id="${notificationID}_message">
                                                        <option value="">--- Select Message ----</option>
                                                        <?php
                                                            foreach ($templates as $template)
                                                            {
                                                                echo "<option value='" . $template->ID . "'>" . $template->subject . "</option>";
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-2"></div>
                                                <div class="col-2">
                                                    <button type="button" class="btn btn-block btn-danger delNotification" id="${notificationID}_removeNotification">Remove</button>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                        `);
                                    }
                                });
                            });

                            $(document).on("click", ".delNotification", function ()
                            {
                                let notificationID = $(this).attr("id").split("_")[0];
                                let notification = $(this).parent().parent();
                                $.ajax(
                                {
                                    type: 'POST',
                                    url: 'del-eps-session-notification.php',
                                    data: 
                                    {
                                        notificationID: notificationID
                                    },
                                    success: function(data) 
                                    {
                                        $(notification).next().remove();
                                        $(notification).remove();
                                    }
                                });
                            });
                        </script>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Session Details</h4>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4 d-flex align-items-center">
                                    <strong>Title:</strong>
                                </div>
                                <div class="col-8 text-right">
                                    <input type="text" class="form-control" name="sessionTitle" value="<?= $session->title; ?>">
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4 d-flex align-items-center">
                                    <strong>Type:</strong>
                                </div>
                                <div class="col-8 text-right">
                                    <select class="form-control" name="sessionType">
                                        <?php
                                            $types = $scdb->get_results("SELECT ID, name FROM eps_session_types WHERE active = 1;");
                                            foreach ($types as $type)
                                            {
                                        ?>
                                                <option value="<?= $type->ID; ?>" <?= $type->ID == $session->type ? "selected" : null; ?>><?= $type->name; ?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4 d-flex align-items-center">
                                    <strong>Start Time:</strong>
                                </div>
                                <div class="col-8 text-right">
                                    <input type="datetime-local" class="form-control" name="sessionStart" value="<?= date("Y-m-d H:i", $session->startTime); ?>">
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4 d-flex align-items-center">
                                    <strong>Length:</strong>
                                </div>
                                <div class="col-8 text-right">
                                    <select name="sessionLength" class="form-control">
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
                                                <option value="<?= $i; ?>" <?= $session->length == $i ? "selected" : null; ?>><?= $hours . $hourText . $minutes . $minuteText; ?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4 d-flex align-items-center">
                                    <strong>Tutor:</strong>
                                </div>
                                <div class="col-8 text-right">
                                    <select class="form-control" name="sessionTutor">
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
                                                <option value="<?= $tutor->userID; ?>" <?= $tutor->userID == $session->tutor ? "selected" : null; ?>><?= $tutorName; ?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4 d-flex align-items-center">
                                    <strong>Description:</strong>
                                </div>
                                <div class="col-8 text-right">
                                    <textarea rows="3" class="form-control" name="sessionDesc"><?= $session->description; ?></textarea>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4 d-flex align-items-center">
                                    <strong>Update:</strong>
                                </div>
                                <div class="col-8 text-right">
                                    <button type="submit" class="btn btn-success btn-block" name="updateNotifications" value="updateNotifications">Update Session</button>
                                </div>
                            </div>
                            <hr class="my-0">
                        </div>
                    </div>
                </div>
            </form>
            <div class="row">
                <div class="col-8"></div>
                <div class="col-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Learners</h4>
                            <hr class="my-0">
                            <?php if (isset($_GET['copied']) && $_GET['copied'] == 1): ?>
                            <div class="alert alert-success">Register copied successfully to the selected session.</div>
                            <?php endif; ?>
                            <form method="POST" action="edit-eps-session-notifications.php?id=<?= $sessionID; ?>">
                                <input type="hidden" name="copyRegister" value="1">

                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center">
                                        <strong>Copy To</strong>
                                    </div>
                                    <div class="col-8 text-right">
                                        <select name="targetSessionID" class="form-control" required>
                                            <option value="">-- Select Target Session --</option>
                                            <?php 
                                            $sessions = $scdb->get_results("SELECT ID, title FROM eps_cohort_sessions WHERE cohortID = '$cohortID' AND ID != '$sessionID'");
                                            foreach ($sessions as $s) {
                                                echo "<option value='{$s->ID}'>{$s->title}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <hr class="my-0">

                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center">
                                        <strong>Copy</strong>
                                    </div>
                                    <div class="col-8 text-right">
                                        <button type="submit" class="btn btn-success btn-block">Copy Register</button>
                                    </div>
                                </div>

                                <hr class="my-0">
                            </form>
                            
                            <table id="sessions" class="table display table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Learner</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $learners = $scdb->get_results("SELECT * FROM learner_eps_courses WHERE cohortID = '" . $session->cohortID . "';");
                                        $excluded = unserialize($session->excluded);
                                        foreach ($learners as $learner) 
                                        {
                                            $learnerDetails = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = '" . $learner->learnerID . "';");
                                            $learnerName = $learnerDetails->firstName . " " . $learnerDetails->lastName;
                                    ?>
                                            <tr>
                                                <td><a href="get-learner.php?id=<?= $learner->learnerID; ?>"><?= $learnerName; ?></td>
                                                <td><?= in_array($learner->learnerID, $excluded) ? "Excluded" : "Attending"; ?></td>
                                                <td class="d-flex justify-content-center">
                                                    <i class="fas fa-exchange-alt fa-lg toggleLearner" id="learner_<?= $learner->learnerID; ?>"></i>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    ?>
                                </tbody>
                            </table>
                            <script>
                                $(".toggleLearner").click(function ()
                                {
                                    let learner = $(this);
                                    let learnerID = $(learner).attr("id").split("_")[1];
                                    $.ajax(
                                    {
                                        type: 'POST',
                                        url: 'toggle-eps-session-exclusion.php',
                                        data: 
                                        {
                                            sessionID: <?= $session->ID; ?>,
                                            learnerID: learnerID
                                        },
                                        success: function(newStatus) 
                                        {
                                            $(learner).parent().prev().text(newStatus);
                                        }
                                    });
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <?php include("inc/footer-text.php"); ?>
    </footer>
    <!-- ============================================================== -->
    <!-- End footer -->
    <!-- ============================================================== -->
</div>
<!-- ============================================================== -->
<!-- End Wrapper -->
<!-- ============================================================== -->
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
<script src="dist/js/pca.js"></script>
<!-- ============================================================== -->
<!-- This page plugins -->
<!-- ============================================================== -->

<script src="assets/node_modules/tinymce/tinymce.min.js"></script>

<script>
    $(document).ready(function() 
    {
        tinymce.init(
        {
            selector: "textarea#taskDescription",
            theme: "modern",      
            statusbar: false,
            height: 250,
            plugins: [
                "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                "save table contextmenu directionality emoticons template paste textcolor"
            ],
            toolbar: "insertfile undo redo | styleselect | bold italic forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent "
        });
    });
</script>
</body>

</html>