<?php

// VARIABLES FOR DPA DASHBOARD BELOW

$unreadSMSCount = 0;
$appointmentCount = 0;

$u = isset($_POST['userSelect']) ? $_POST['userSelect'] : $auid;
$c = isset($_POST['courseSelect']) ? $_POST['courseSelect'] : 'All';
$a = isset($_POST['areaSelect']) ? $_POST['areaSelect'] : 'All';
$aiSMS = isset($_POST['aiSMSStatusSelect']) ? $_POST['aiSMSStatusSelect'] : 'All';
$aiVoice = isset($_POST['aiVoiceStatusSelect']) ? $_POST['aiVoiceStatusSelect'] : 'All';
$l = isset($_POST['leadsSelect']) ? $_POST['leadsSelect'] : 'All';


if ($u != 'All')
{
    $andUser = " AND l.resourceID = '" . $u . "'";
    $whereAdminUser = " AND userID = '" . $u . "'";
    $andBID = " AND b.userID = '" . $u . "'";
}
else
{
    $andUser = "";
    $whereAdminUser = "";
    $andBID = "";
}

if ($c != 'All' && $c != "na")
{
    $andCourse = " AND l.courseChosen = '" . $c . "'";
} elseif ($c == "na"){
    $andCourse = " AND ((cct.name IS NULL OR cct.name = '') AND (ci.name IS NULL OR ci.name = ''))";
}
else
{
    $andCourse = "";
}

if ($a != 'All')
{
    $andArea = " AND l.learnerLocation = '" . $a . "'";
}
else
{
    $andArea = "";
}

if ($aiSMS != 'All')
{
    $andAISMSStatus = " AND l.scalefasterSMSAIStatus = '" . $aiSMS . "'";
}
else
{
    $andAISMSStatus = "";
}

if ($aiVoice != 'All')
{
    $andAIVoiceStatus = " AND l.scalefasterVoiceAIStatus = '" . $aiVoice . "'";
}
else
{
    $andAIVoiceStatus = "";
}

if ($l == 'All') {
    $andLeads = "";
}
elseif ($l === 'commercial')
{
    $andLeads = " AND l.metalead = 1";
}
elseif ($l === 'noncommercial')
{
    $andLeads = " AND l.metalead = 0";
}

$conditions = $andUser . $andCourse . $andArea . $andAISMSStatus . $andAIVoiceStatus . $andLeads;

$newApps = $scdb->get_var("SELECT COUNT(DISTINCT l.ID) FROM leads AS l LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID WHERE l.active = 1 AND l.status = 1 " . $conditions . ";");
$contactLearners = $scdb->get_var("SELECT COUNT(DISTINCT l.ID) FROM leads AS l LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID WHERE l.active = 1 AND l.status IN (63, 64, 65, 66, 67) " . $conditions . ";");
$qualifiedLearners = $scdb->get_var("SELECT COUNT(DISTINCT l.ID) FROM leads AS l LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID WHERE l.active = 1 AND l.status = 70 " . $conditions . ";");
$rejectLearners = $scdb->get_var("SELECT COUNT(DISTINCT l.ID) FROM leads AS l LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID LEFT JOIN learner_docs AS ld ON l.ID = ld.leadID LEFT JOIN rejection_reasons AS rr ON ld.rejectReason = rr.ID WHERE l.active = 1 AND (l.status = 96 OR (l.status = 89 AND rr.active = 1)) " . $andUser . $andAISMSStatus . $andAIVoiceStatus . ";");
$apptBookedLearners = $scdb->get_var("SELECT COUNT(DISTINCT l.ID) FROM leads AS l LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID WHERE l.active = 1 AND l.status = 68 " . $conditions . ";");
$enrolSentLearners = $scdb->get_var("SELECT COUNT(DISTINCT l.ID) FROM leads AS l LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID WHERE l.active = 1 AND l.status = 69 " . $andUser . $andAISMSStatus . $andAIVoiceStatus . ";");
$recruiterCheckLearners = $scdb->get_var("SELECT COUNT(DISTINCT l.ID) FROM leads AS l LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID LEFT JOIN learner_docs AS ld ON l.ID = ld.leadID WHERE l.active = 1 AND ld.signatureStage = 2 AND ld.active = 1 " . $andUser . $andAISMSStatus . $andAIVoiceStatus . ";");

if ($whereAdminUser != "")
{
    $tel = $scdb->get_var("SELECT tel FROM admin_users WHERE active = '1'" . $whereAdminUser . ";");
    
    if (!isset($tel) || formatNumber($tel) == "")
    {
        $tel = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendNumber';");
    }
    else
    {
        $tel = formatNumber($tel);
    }

    $unreadSMSCount = $scdb->get_var("
        SELECT COUNT(ID)
        FROM sms_conversations
        WHERE ((contact1 = '"  . $tel . "' AND status1 = 'Received') OR (contact2 = '"  . $tel . "' AND status2 = 'Received'))
        ORDER BY lastTime DESC;
    ");
}
else
{
    $users = $scdb->get_results("SELECT tel FROM admin_users WHERE active = '1';");

    foreach ($users as $user)
    {
        if (!isset($user->tel) || formatNumber($user->tel) == "")
        {
            $tel = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendNumber';");
        }
        else
        {
            $tel = formatNumber($user->tel);
        }
        
        $unreadSMSCount += $scdb->get_var("
            SELECT COUNT(ID)
            FROM sms_conversations
            WHERE ((contact1 = '"  . $tel . "' AND status1 = 'Received') OR (contact2 = '"  . $tel . "' AND status2 = 'Received'))
            ORDER BY lastTime DESC;
        ");
    }
}

$appointmentCount = $scdb->get_var("
    SELECT COUNT(b.ID)
    FROM bookings AS b
    LEFT JOIN leads AS l ON b.learnerID = l.ID
    LEFT JOIN confirmed_bookings AS cb ON b.ID = cb.bid
    LEFT JOIN manual_bookings AS mb ON b.ID = mb.bid
    WHERE b.status IN (3, 4, 5, 6) AND (cb.date = '" . date('Y-m-d') . "' OR mb.date = '" . date('Y-m-d') . "') " . $andBID . $andAISMSStatus . $andAIVoiceStatus . "
");

$taskCount = $scdb->get_var("
    SELECT COUNT(DISTINCT ut.ID)
    FROM user_tasks AS ut 
    LEFT JOIN leads AS l ON ut.learnerID = l.ID
    WHERE ut.ID > 0 AND ut.status = 0 " . $whereAdminUser . $andAISMSStatus . $andAIVoiceStatus . "
");
?>
                    <div class="row" style="align-items:flex-end;">
                        <div class="col-12">
                            <div class="card bg-dark rounded">
                                <div class="card-body p-2">
                                    <form method="POST" id="dashboardFilters" class="row">
                                        <div class="col-11 row" style="justify-content: left;">
                                            <div class="col-2">
                                                <select class="form-control" name="userSelect" id="userSelect">
                                                    <option value="All">All Users</option>
                                                    <?php
                                                    $users = $scdb->get_results("SELECT userID, CONCAT(firstName, ' ', lastName) AS `fullName`, departments FROM admin_users WHERE active = 1 ORDER BY firstName;");
                                                    foreach ($users as $user) {
                                                        $userDepts = unserialize($user->departments);
                                                        if (in_array(27, $userDepts))
                                                        {
                                                    ?>
                                                            <option value="<?php echo $user->userID; ?>" <?php echo $u == $user->userID ? "selected" : null; ?>><?php echo stripslashes($user->fullName); ?></option>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-2">
                                                <select class="form-control" name="courseSelect" id="courseSelect">
                                                <option value="All" <?php echo $c == "All" ? "selected" : null; ?>>All Courses</option>
                                                    <option value="na" <?php echo $c == "na" ? "selected" : null; ?>>Not Provided</option>
                                                    <?php
                                                        $courses = $scdb->get_results("
                                                            SELECT
                                                                *
                                                            FROM course_interests
                                                            WHERE active = 1 ORDER BY `name` ASC;
                                                        ");

                                                        foreach ($courses as $course) {
                                                            $selected = $c == $course->ID ? "selected" : "";
                                                            echo "<option value='{$course->ID}' {$selected}>" . stripslashes($course->name) . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                            </div>
                                            <div class="col-2">
                                                <select class="form-control" name="areaSelect" id="areaSelect">
                                                    <option value="All">All Areas</option>
                                                    <?php
                                                        $areas = $scdb->get_col("
                                                            SELECT
                                                                area
                                                            FROM areas
                                                            WHERE active = 1 ORDER BY area ASC;
                                                        ");

                                                        foreach ($areas as $area) {
                                                    ?>
                                                            <option value="<?php echo $area; ?>" <?php echo $a == $area ? "selected" : NULL; ?>><?php echo stripslashes($area); ?></option>
                                                    <?php
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-2">
                                                <select class="form-control" name="aiSMSStatusSelect" id="aiSMSStatusSelect">
                                                    <option value="All">All AI SMS Statuses</option>
                                                    <?php
                                                        $aiSMSStatuses = $scdb->get_results("SELECT * FROM scalefaster_ai_statuses ORDER BY `name` ASC;");

                                                        foreach ($aiSMSStatuses as $aiSMSStatus)
                                                        {
                                                    ?>
                                                            <option value="<?php echo $aiSMSStatus->id; ?>" <?php echo $aiSMS == $aiSMSStatus->id ? "selected" : NULL; ?>><?php echo stripslashes($aiSMSStatus->name); ?></option>
                                                    <?php
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-2">
                                                <select class="form-control" name="aiVoiceStatusSelect" id="aiVoiceStatusSelect">
                                                    <option value="All">All AI Voice Statuses</option>
                                                    <?php
                                                        $aiVoiceStatuses = $scdb->get_results("SELECT * FROM scalefaster_voice_ai_statuses ORDER BY `name` ASC;");

                                                        foreach ($aiVoiceStatuses as $aiVoiceStatus)
                                                        {
                                                    ?>
                                                            <option value="<?php echo $aiVoiceStatus->id; ?>" <?php echo $aiVoice == $aiVoiceStatus->id ? "selected" : NULL; ?>><?php echo stripslashes($aiVoiceStatus->name); ?></option>
                                                    <?php
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-2">
                                                <select class="form-control" name="leadsSelect" id="leadsSelect">
                                                    <option value="All" <?= $l ==='All' ? 'selected' : '' ?>>All Leads</option>
                                                    <option value="commercial" <?= $l ==='commercial' ? 'selected' : '' ?>>Commercial Leads</option>
                                                    <option value="noncommercial" <?= $l ==='noncommercial' ? 'selected' : '' ?>>Non Commercial Leads</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-1 d-flex justify-content-end align-items-center">
                                            <a href="#" class="btn btn-info btn-md mr-1 addTask" data-page=><i class="fas fa-plus fa-md" style="color: #ffffff;"></i>&nbsp; Add Task</a>
                                        </div>
                                    </form>
                                    <script>
                                        $('#userSelect').on('change', function () {
                                            document.getElementById('dashboardFilters').submit();
                                        });

                                        $('#courseSelect').on('change', function () {
                                            document.getElementById('dashboardFilters').submit();
                                        });

                                        $('#areaSelect').on('change', function () {
                                            document.getElementById('dashboardFilters').submit();
                                        });

                                        $('#aiSMSStatusSelect').on('change', function () {
                                            document.getElementById('dashboardFilters').submit();
                                        });

                                        $('#aiVoiceStatusSelect').on('change', function () {
                                            document.getElementById('dashboardFilters').submit();
                                        });
                                        $('#leadsSelect').on('change', function () {
                                            document.getElementById('dashboardFilters').submit();
                                        });
                                        
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row ml-2">
                        <div class="col-2">
                            <div class="row">
                                <div id="newAppsShow" class="card bg-dark shadow-lg raise showing" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                                    <div class="card-body" style="padding: 0.25rem 1.25rem;">
                                        <div class="row" style="color: #FFFFFF;">
                                            <div class="col-8 d-flex justify-content-left align-items-center">
                                                <span style="font-weight: 400; font-size: 0.875rem;">New Leads</span>
                                            </div>
                                            <div class="col-4 d-flex justify-content-end align-items-center">
                                                <span style="font-weight: 800; font-size: 1.5rem;"><?php echo number_format($newApps, 0, ".", ","); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div id="contactShow" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                                    <div class="card-body" style="padding: 0.25rem 1.25rem;">
                                        <div class="row" style="color: #FFFFFF;">
                                            <div class="col-8 d-flex justify-content-left align-items-center">
                                                <span style="font-weight: 400; font-size: 0.875rem;">Contacted</span>
                                            </div>
                                            <div class="col-4 d-flex justify-content-end align-items-center">
                                                <span style="font-weight: 800; font-size: 1.5rem;"><?php echo number_format($contactLearners, 0, ".", ","); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div id="qualifiedShow" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                                    <div class="card-body" style="padding: 0.25rem 1.25rem;">
                                        <div class="row" style="color: #FFFFFF;">
                                            <div class="col-8 d-flex justify-content-left align-items-center">
                                                <span style="font-weight: 400; font-size: 0.875rem;">Qualified</span>
                                            </div>
                                            <div class="col-4 d-flex justify-content-end align-items-center">
                                                <span style="font-weight: 800; font-size: 1.5rem;"><?php echo number_format($qualifiedLearners, 0, ".", ","); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div id="rejectShow" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                                    <div class="card-body" style="padding: 0.25rem 1.25rem;">
                                        <div class="row" style="color: #FFFFFF;">
                                            <div class="col-8 d-flex justify-content-left align-items-center">
                                                <span style="font-weight: 400; font-size: 0.875rem;">Rejections</span>
                                            </div>
                                            <div class="col-4 d-flex justify-content-end align-items-center">
                                                <span style="font-weight: 800; font-size: 1.5rem;"><?php echo number_format($rejectLearners, 0, ".", ","); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div id="apptBookedShow" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                                    <div class="card-body" style="padding: 0.25rem 1.25rem;">
                                        <div class="row" style="color: #FFFFFF;">
                                            <div class="col-8 d-flex justify-content-left align-items-center">
                                                <span style="font-weight: 400; font-size: 0.875rem;">Appointment Booked</span>
                                            </div>
                                            <div class="col-4 d-flex justify-content-end align-items-center">
                                                <span style="font-weight: 800; font-size: 1.5rem;"><?php echo number_format($apptBookedLearners, 0, ".", ","); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div id="formsInShow" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                                    <div class="card-body" style="padding: 0.25rem 1.25rem;">
                                        <div class="row" style="color: #FFFFFF;">
                                            <div class="col-8 d-flex justify-content-left align-items-center">
                                                <span style="font-weight: 400; font-size: 0.875rem;">Forms In</span>
                                            </div>
                                            <div class="col-4 d-flex justify-content-end align-items-center">
                                                <span style="font-weight: 800; font-size: 1.5rem;"><?php echo number_format($recruiterCheckLearners, 0, ".", ","); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div id="formsOutShow" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                                    <div class="card-body" style="padding: 0.25rem 1.25rem;">
                                        <div class="row" style="color: #FFFFFF;">
                                            <div class="col-8 d-flex justify-content-left align-items-center">
                                                <span style="font-weight: 400; font-size: 0.875rem;">Forms Out</span>
                                            </div>
                                            <div class="col-4 d-flex justify-content-end align-items-center">
                                                <span style="font-weight: 800; font-size: 1.5rem;"><?php echo number_format($enrolSentLearners, 0, ".", ","); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div id="unreadSMSShow" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                                    <div class="card-body" style="padding: 0.25rem 1.25rem;">
                                        <div class="row" style="color: #FFFFFF;">
                                            <div class="col-8 d-flex justify-content-left align-items-center">
                                                <span style="font-weight: 400; font-size: 0.875rem;">Unread SMS</span>
                                            </div>
                                            <div class="col-4 d-flex justify-content-end align-items-center">
                                                <span style="font-weight: 800; font-size: 1.5rem;"><?php echo number_format($unreadSMSCount, 0, ".", ","); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div id="appointmentsShow" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                                    <div class="card-body" style="padding: 0.25rem 1.25rem;">
                                        <div class="row" style="color: #FFFFFF;">
                                            <div class="col-8 d-flex justify-content-left align-items-center">
                                                <span style="font-weight: 400; font-size: 0.875rem;">Appointments</span>
                                            </div>
                                            <div class="col-4 d-flex justify-content-end align-items-center">
                                                <span style="font-weight: 800; font-size: 1.5rem;"><?php echo number_format($appointmentCount, 0, ".", ","); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div id="userTasksShow" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                                    <div class="card-body" style="padding: 0.25rem 1.25rem;">
                                        <div class="row" style="color: #FFFFFF;">
                                            <div class="col-8 d-flex justify-content-left align-items-center">
                                                <span style="font-weight: 400; font-size: 0.875rem;">Tasks</span>
                                            </div>
                                            <div class="col-4 d-flex justify-content-end align-items-center">
                                                <span style="font-weight: 800; font-size: 1.5rem;"><?php echo number_format($taskCount, 0, ".", ","); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-10">
                            <div id="newApps" class="col-12">
                                <div class="card rounded">
                                    <div class="card-body">
                                        <table id="newAppsTable" class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Tel</th>
                                                    <th>Postcode</th>
                                                    <th>Area</th>
                                                    <th>Course Interest</th>
                                                    <th>AI SMS Status</th>
                                                    <th>AI Voice Status</th>
                                                    <th>Date Added</th>
                                                    <th>Owner</th>
                                                    <th>Last Update</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div id="contact" class="col-12 hidden">
                                <div class="card rounded">
                                    <div class="card-body">
                                        <div class="row col-12 ml-3" style="justify-content: left; align-items: bottom;">
                                            <h4 class="mt-2">Status: &nbsp;</h4>
                                            <select class="form-control col-2" id="contactStatus">
                                                <option value="All">All Contacted</option>
                                                <option value="63">Contact 1</option>
                                                <option value="64">Contact 2</option>
                                                <option value="65">Contact 3</option>
                                                <option value="66">Contact 4</option>
                                                <option value="67">Contact 5</option>
                                            </select>
                                        </div>
                                        <table id="contactTable" class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Status</th>
                                                    <th>Email</th>
                                                    <th>Tel</th>
                                                    <th>Postcode</th>
                                                    <th>Area</th>
                                                    <th>Date Added</th>
                                                    <th>AI SMS Status</th>
                                                    <th>AI Voice Status</th>
                                                    <th>Course Interest</th>
                                                    <th>Owner</th>
                                                    <th>Last Update</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div id="qualified" class="col-12 hidden">
                                <div class="card rounded">
                                    <div class="card-body">
                                        <table id="qualifiedTable" class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Age</th>
                                                    <th>Tel</th>
                                                    <th>Postcode</th>
                                                    <th>Area</th>
                                                    <th>Date Added</th>
                                                    <th>Course Interest</th>
                                                    <th>Owner</th>
                                                    <th>Last Update</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div id="reject" class="col-12 hidden">
                                <div class="card rounded">
                                    <div class="card-body">
                                        <table id="rejectTable" class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>System ID</th>
                                                    <th>Full Name</th>
                                                    <th>Status</th>
                                                    <th>Last Status Change</th>
                                                    <th>Course Name</th>
                                                    <th>Cohort ID</th>
                                                    <th>Start Date</th>
                                                    <th>Rejection Reason</th>
                                                    <th>Recruitment Officer</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div id="apptBooked" class="col-12 hidden">
                                <div class="card rounded">
                                    <div class="card-body">
                                        <table id="apptBookedTable" class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Age</th>
                                                    <th>Tel</th>
                                                    <th>Postcode</th>
                                                    <th>Area</th>
                                                    <th>Course Interest</th>
                                                    <th>Date Added</th>
                                                    <th>Owner</th>
                                                    <th>Last Update</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div id="formsIn" class="col-12 hidden">
                                <div class="card rounded">
                                    <div class="card-body">
                                        <table id="formsInTable" class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Learner Name</th>
                                                    <th>Doc Type</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div id="formsOut" class="col-12 hidden">
                                <div class="card rounded">
                                    <div class="card-body">
                                        <table id="formsOutTable" class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Age</th>
                                                    <th>Tel</th>
                                                    <th>Postcode</th>
                                                    <th>Area</th>
                                                    <th>Date Added</th>
                                                    <th>Course Interest</th>
                                                    <th>Owner</th>
                                                    <th>Last Update</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div id="unreadSMS" class="col-12 hidden">
                                <div class="card rounded">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-end">
                                            <strong class="mr-3" style="align-self: center;">With Selected:</strong>
                                            <button class="btn btn-success btn-md mr-1" id="markRead">Mark Read</button>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="unreadSMSTable" class="table display table-bordered table-striped mt-2">
                                                <thead>
                                                    <tr>
                                                        <th>Number</th>
                                                        <th style="max-width: 500px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Last Message</th>
                                                        <th>Time Sent</th>
                                                        <th>Agent</th>
                                                        <th class="d-flex justify-content-center align-items-center">
                                                            <div>Select</div>
                                                            <input type="checkbox" class="jp-tick checkAllConversations ml-3">
                                                        </th>
                                                        <th style="text-align: center; min-width: 300px;">Tools</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <script>
                                $(".checkAllConversations").click(function (e)
                                {
                                    e.stopPropagation();
                                    let checked = $(this).is(":checked")
                                    $('.selectList').each(function() 
                                    {
                                        $(this).prop('checked', checked);
                                    });
                                });

                                $("#markRead").click(function ()
                                {
                                    let selected = [];
                                    $('.selectList:checked').each(function() 
                                    {
                                        selected.push($(this).val());
                                    });

                                    $.ajax(
                                    {
                                        url: 'mark-selected-read-dpa.php',
                                        type: 'POST',
                                        data: 
                                        {
                                            conversations: selected
                                        },
                                        success: function(response) 
                                        {
                                            selected.forEach(function(conversationID) 
                                            {
                                                let checkbox = $('input[type="checkbox"][value="' + conversationID + '"]');
                                                $(checkbox).parent().parent().css("background-color", "#FFFFFF");
                                            });
                                            setTimeout(function () 
                                            { 
                                                alert('Marked selected conversations as "read" successfully!');
                                            }, 1);
                                        },
                                        error: function(xhr, status, error) 
                                        {
                                            alert('There was an error marking these conversations as "read", leave the page and try again. If this problem persists, please contact Magn8.');
                                        }
                                    });
                                });
                            
                                $(document).on('click', 'button[name="viewLearner"]', function() {
                                    const learnerID = $(this).val();
                                    const url = `get-learner.php?id=${learnerID}`;
                                    window.open(url, '_blank');
                                });

                                $(document).on('click', 'button[name="viewConversation"]', function() {
                                    const smsID = $(this).val();
                                    const url = `view-conversation.php?cid=${smsID}`;
                                    window.open(url, '_blank');
                                });
                            </script>

                            <div id="appointments" class="col-12 hidden">
                                <div class="card rounded">
                                    <div class="card-body">
                                        <table id="appointmentsTable" class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Learner Name</th>
                                                    <th>Email</th>
                                                    <th>Tel</th>
                                                    <th>Duration</th>
                                                    <th>Start</th>
                                                    <th>End</th>
                                                    <th>Comments</th>
                                                    <th>Agent</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div id="userTasks" class="col-12 hidden">
                                <div class="card rounded">
                                    <div class="card-body">
                                        <table id="tasksTable" class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Action Time</th>
                                                    <th>Title</th>
                                                    <th>Notes</th>
                                                    <th>Learner</th>
                                                    <th>Created</th>
                                                    <th>Tools</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <script>
                                $("#newAppsShow").click(function() {
                                    $("#newAppsShow").addClass("showing");
                                    $("#contactShow").removeClass("showing");
                                    $("#qualifiedShow").removeClass("showing");
                                    $("#rejectShow").removeClass("showing");
                                    $("#apptBookedShow").removeClass("showing");
                                    $("#formsInShow").removeClass("showing");
                                    $("#formsOutShow").removeClass("showing");
                                    $("#unreadSMSShow").removeClass("showing");
                                    $("#appointmentsShow").removeClass("showing");
                                    $("#userTasksShow").removeClass("showing");

                                    $("#newApps").removeClass("hidden");
                                    $("#contact").addClass("hidden");
                                    $("#qualified").addClass("hidden");
                                    $("#reject").addClass("hidden");
                                    $("#apptBooked").addClass("hidden");
                                    $("#formsIn").addClass("hidden");
                                    $("#formsOut").addClass("hidden");
                                    $("#unreadSMS").addClass("hidden");
                                    $("#appointments").addClass("hidden");
                                    $("#userTasks").addClass("hidden");
                                });

                                $("#contactShow").click(function() {
                                    $("#newAppsShow").removeClass("showing");
                                    $("#contactShow").addClass("showing");
                                    $("#qualifiedShow").removeClass("showing");
                                    $("#rejectShow").removeClass("showing");
                                    $("#apptBookedShow").removeClass("showing");
                                    $("#formsInShow").removeClass("showing");
                                    $("#formsOutShow").removeClass("showing");
                                    $("#unreadSMSShow").removeClass("showing");
                                    $("#appointmentsShow").removeClass("showing");
                                    $("#userTasksShow").removeClass("showing");

                                    $("#newApps").addClass("hidden");
                                    $("#contact").removeClass("hidden");
                                    $("#qualified").addClass("hidden");
                                    $("#reject").addClass("hidden");
                                    $("#apptBooked").addClass("hidden");
                                    $("#formsIn").addClass("hidden");
                                    $("#formsOut").addClass("hidden");
                                    $("#unreadSMS").addClass("hidden");
                                    $("#appointments").addClass("hidden");
                                    $("#userTasks").addClass("hidden");
                                    
                                    if ($('#contactTable_wrapper').length == 0)
                                    {
                                        $(function() {
                                            const conditions = <?php echo json_encode($conditions); ?>;

                                            $('#contactTable').DataTable({
                                                "serverSide": true,
                                                "processing": true,
                                                "ajax": {
                                                    "url": "dashboards/dpa/dpa_contact_learners_data.php",
                                                    "type": "POST",
                                                    "data": function(d)
                                                        {
                                                            d.conditions = conditions;
                                                            d.contactStatus = $('#contactStatus').val(); // Grab the search value dynamically
                                                            d.searchValue = $('#contactTable_filter input').val(); // Grab the search value dynamically
                                                        }
                                                },
                                                "columns": [{
                                                        "data": "Name",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Status",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Email",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Tel",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Postcode",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Area",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Date Added",
                                                        "orderable": true,
                                                        "searchable": true,
                                                        "render": function(data, type, row) {
                                                            if (type === 'display') {
                                                                return data;
                                                            }
                                                            // Convert dd/mm/yyyy to yyyy-mm-dd for proper sorting
                                                            if (type === 'sort' && data) {
                                                                const parts = data.split('/');
                                                                return `${parts[2]}-${parts[1]}-${parts[0]}`;
                                                            }
                                                            return data;
                                                        }
                                                    },
                                                    {
                                                        "data": "AISMSStatus",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "AIVoiceStatus",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Course Interest",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Owner",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Last Update",
                                                        "orderable": true,
                                                        "searchable": true,
                                                        "render": function(data, type, row) {
                                                            if (type === 'display') {
                                                                return data;
                                                            }
                                                            // Convert dd/mm/yyyy to yyyy-mm-dd for proper sorting
                                                            if (type === 'sort' && data) {
                                                                const parts = data.split('/');
                                                                return `${parts[2]}-${parts[1]}-${parts[0]}`;
                                                            }
                                                            return data;
                                                        }
                                                    }
                                                ],
                                                "pageLength": 25
                                            });
                                        });

                                        // Ensure the table is updated when the user types in the search box
                                        $('#contactTable_filter input').on('keyup', function() {
                                            $('#contactTable').DataTable().ajax.reload(); // Reload the table data
                                        });

                                        // Ensure the table is updated when the status changes
                                        $('#contactStatus').on('change', function() {
                                            $('#contactTable').DataTable().ajax.reload(); // Reload the table data
                                        });
                                    }
                                });

                                $("#qualifiedShow").click(function() {
                                    $("#newAppsShow").removeClass("showing");
                                    $("#contactShow").removeClass("showing");
                                    $("#qualifiedShow").addClass("showing");
                                    $("#rejectShow").removeClass("showing");
                                    $("#apptBookedShow").removeClass("showing");
                                    $("#formsInShow").removeClass("showing");
                                    $("#formsOutShow").removeClass("showing");
                                    $("#unreadSMSShow").removeClass("showing");
                                    $("#appointmentsShow").removeClass("showing");
                                    $("#userTasksShow").removeClass("showing");

                                    $("#newApps").addClass("hidden");
                                    $("#contact").addClass("hidden");
                                    $("#qualified").removeClass("hidden");
                                    $("#reject").addClass("hidden");
                                    $("#apptBooked").addClass("hidden");
                                    $("#formsIn").addClass("hidden");
                                    $("#formsOut").addClass("hidden");
                                    $("#unreadSMS").addClass("hidden");
                                    $("#appointments").addClass("hidden");
                                    $("#userTasks").addClass("hidden");
                                    
                                    if ($('#qualifiedTable_wrapper').length == 0)
                                    {
                                        $(function() {
                                            const conditions = <?php echo json_encode($conditions); ?>;

                                            $('#qualifiedTable').DataTable({
                                                "serverSide": true,
                                                "processing": true,
                                                "ajax": {
                                                    "url": "dashboards/dpa/dpa_qualified_data.php",
                                                    "type": "POST",
                                                    "data": function(d)
                                                        {
                                                            d.conditions = conditions;
                                                            d.searchValue = $('#qualifiedTable_filter input').val(); // Grab the search value dynamically
                                                        }
                                                },
                                                "columns": [{
                                                        "data": "Name",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Email",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Age",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Tel",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Postcode",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Area",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Date Added",
                                                        "orderable": true,
                                                        "searchable": true,
                                                        "render": function(data, type, row) {
                                                            if (type === 'display') {
                                                                return data;
                                                            }
                                                            // Convert dd/mm/yyyy to yyyy-mm-dd for proper sorting
                                                            if (type === 'sort' && data) {
                                                                const parts = data.split('/');
                                                                return `${parts[2]}-${parts[1]}-${parts[0]}`;
                                                            }
                                                            return data;
                                                        }
                                                    },
                                                    {
                                                        "data": "Course Interest",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Owner",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Last Update",
                                                        "orderable": true,
                                                        "searchable": true,
                                                        "render": function(data, type, row) {
                                                            if (type === 'display') {
                                                                return data;
                                                            }
                                                            // Convert dd/mm/yyyy to yyyy-mm-dd for proper sorting
                                                            if (type === 'sort' && data) {
                                                                const parts = data.split('/');
                                                                return `${parts[2]}-${parts[1]}-${parts[0]}`;
                                                            }
                                                            return data;
                                                        }
                                                    }
                                                ],
                                                "displayLength": 25
                                            });
                                        });

                                        // Ensure the table is updated when the user types in the search box
                                        $('#qualifiedTable_filter input').on('keyup', function() {
                                            $('#qualifiedTable').DataTable().ajax.reload(); // Reload the table data
                                        });
                                    }
                                });

                                $("#rejectShow").click(function() {
                                    $("#newAppsShow").removeClass("showing");
                                    $("#contactShow").removeClass("showing");
                                    $("#qualifiedShow").removeClass("showing");
                                    $("#rejectShow").addClass("showing");
                                    $("#apptBookedShow").removeClass("showing");
                                    $("#formsInShow").removeClass("showing");
                                    $("#formsOutShow").removeClass("showing");
                                    $("#unreadSMSShow").removeClass("showing");
                                    $("#appointmentsShow").removeClass("showing");
                                    $("#userTasksShow").removeClass("showing");

                                    $("#newApps").addClass("hidden");
                                    $("#contact").addClass("hidden");
                                    $("#qualified").addClass("hidden");
                                    $("#reject").removeClass("hidden");
                                    $("#apptBooked").addClass("hidden");
                                    $("#formsIn").addClass("hidden");
                                    $("#formsOut").addClass("hidden");
                                    $("#unreadSMS").addClass("hidden");
                                    $("#appointments").addClass("hidden");
                                    $("#userTasks").addClass("hidden");
                                    
                                    if ($('#rejectTable_wrapper').length == 0)
                                    {
                                        $(function() {
                                            const conditions = <?php echo json_encode($andUser . $andAISMSStatus . $andAIVoiceStatus); ?>;

                                            $('#rejectTable').DataTable({
                                                "serverSide": true,
                                                "processing": true,
                                                "ajax": {
                                                    "url": "dashboards/dpa/dpa_reject_learners_data.php",
                                                    "type": "POST",
                                                    "data": function(d)
                                                        {
                                                            d.conditions = conditions;
                                                            d.searchValue = $('#rejectTable_filter input').val(); // Grab the search value dynamically
                                                        }
                                                },
                                                "columns": [{
                                                        "data": "System ID",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Full Name",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Status",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Last Status Change",
                                                        "orderable": true,
                                                        "searchable": true,
                                                        "render": function(data, type, row) {
                                                            if (type === 'display') {
                                                                return data;
                                                            }
                                                            // Convert dd/mm/yyyy to yyyy-mm-dd for proper sorting
                                                            if (type === 'sort' && data) {
                                                                const parts = data.split('/');
                                                                return `${parts[2]}-${parts[1]}-${parts[0]}`;
                                                            }
                                                            return data;
                                                        }
                                                    },
                                                    {
                                                        "data": "Course Name",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Cohort ID",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Start Date",
                                                        "orderable": true,
                                                        "searchable": true,
                                                        "render": function(data, type, row) {
                                                            if (type === 'display') {
                                                                return data;
                                                            }
                                                            // Convert dd/mm/yyyy to yyyy-mm-dd for proper sorting
                                                            if (type === 'sort' && data) {
                                                                const parts = data.split('/');
                                                                return `${parts[2]}-${parts[1]}-${parts[0]}`;
                                                            }
                                                            return data;
                                                        }
                                                    },
                                                    {
                                                        "data": "Rejection Reason",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Recruitment Officer",
                                                        "orderable": true,
                                                        "searchable": true
                                                    }
                                                ],
                                                "displayLength": 25
                                            });
                                        });

                                        // Ensure the table is updated when the user types in the search box
                                        $('#rejectTable_filter input').on('keyup', function() {
                                            $('#rejectTable').DataTable().ajax.reload(); // Reload the table data
                                        });
                                    }
                                });

                                $("#apptBookedShow").click(function() {
                                    $("#newAppsShow").removeClass("showing");
                                    $("#contactShow").removeClass("showing");
                                    $("#qualifiedShow").removeClass("showing");
                                    $("#rejectShow").removeClass("showing");
                                    $("#apptBookedShow").addClass("showing");
                                    $("#formsInShow").removeClass("showing");
                                    $("#formsOutShow").removeClass("showing");
                                    $("#unreadSMSShow").removeClass("showing");
                                    $("#appointmentsShow").removeClass("showing");
                                    $("#userTasksShow").removeClass("showing");

                                    $("#newApps").addClass("hidden");
                                    $("#contact").addClass("hidden");
                                    $("#qualified").addClass("hidden");
                                    $("#reject").addClass("hidden");
                                    $("#apptBooked").removeClass("hidden");
                                    $("#formsIn").addClass("hidden");
                                    $("#formsOut").addClass("hidden");
                                    $("#unreadSMS").addClass("hidden");
                                    $("#appointments").addClass("hidden");
                                    $("#userTasks").addClass("hidden");
                                    
                                    if ($('#apptBookedTable_wrapper').length == 0)
                                    {
                                        $(function() {
                                            const conditions = <?php echo json_encode($andUser . $andAISMSStatus . $andAIVoiceStatus); ?>;

                                            $('#apptBookedTable').DataTable({
                                                "serverSide": true,
                                                "processing": true,
                                                "ajax": {
                                                    "url": "dashboards/dpa/dpa_appt_booked_data.php",
                                                    "type": "POST",
                                                    "data": function(d)
                                                        {
                                                            d.conditions = conditions;
                                                            d.searchValue = $('#apptBookedTable_filter input').val(); // Grab the search value dynamically
                                                        }
                                                },
                                                "columns": [{
                                                        "data": "Name",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Email",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Age",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Tel",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Postcode",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Area",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Date Added",
                                                        "orderable": true,
                                                        "searchable": true,
                                                        "render": function(data, type, row) {
                                                            if (type === 'display') {
                                                                return data;
                                                            }
                                                            // Convert dd/mm/yyyy to yyyy-mm-dd for proper sorting
                                                            if (type === 'sort' && data) {
                                                                const parts = data.split('/');
                                                                return `${parts[2]}-${parts[1]}-${parts[0]}`;
                                                            }
                                                            return data;
                                                        }
                                                    },
                                                    {
                                                        "data": "Course Interest",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Owner",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Last Update",
                                                        "orderable": true,
                                                        "searchable": true,
                                                        "render": function(data, type, row) {
                                                            if (type === 'display') {
                                                                return data;
                                                            }
                                                            // Convert dd/mm/yyyy to yyyy-mm-dd for proper sorting
                                                            if (type === 'sort' && data) {
                                                                const parts = data.split('/');
                                                                return `${parts[2]}-${parts[1]}-${parts[0]}`;
                                                            }
                                                            return data;
                                                        }
                                                    }
                                                ],
                                                "displayLength": 25
                                            });
                                        });

                                        // Ensure the table is updated when the user types in the search box
                                        $('#rejectTable_filter input').on('keyup', function() {
                                            $('#rejectTable').DataTable().ajax.reload(); // Reload the table data
                                        });
                                    }
                                });

                                $("#formsInShow").click(function() {
                                    $("#newAppsShow").removeClass("showing");
                                    $("#contactShow").removeClass("showing");
                                    $("#qualifiedShow").removeClass("showing");
                                    $("#rejectShow").removeClass("showing");
                                    $("#apptBookedShow").removeClass("showing");
                                    $("#formsInShow").addClass("showing");
                                    $("#formsOutShow").removeClass("showing");
                                    $("#unreadSMSShow").removeClass("showing");
                                    $("#appointmentsShow").removeClass("showing");
                                    $("#userTasksShow").removeClass("showing");

                                    $("#newApps").addClass("hidden");
                                    $("#contact").addClass("hidden");
                                    $("#qualified").addClass("hidden");
                                    $("#reject").addClass("hidden");
                                    $("#apptBooked").addClass("hidden");
                                    $("#formsIn").removeClass("hidden");
                                    $("#formsOut").addClass("hidden");
                                    $("#unreadSMS").addClass("hidden");
                                    $("#appointments").addClass("hidden");
                                    $("#userTasks").addClass("hidden");

                                    if ($('#formsInTable_wrapper').length == 0)
                                    {
                                        const conditions = <?php echo json_encode($andUser . $andAISMSStatus . $andAIVoiceStatus); ?>;

                                        $('#formsInTable').DataTable({
                                            "serverSide": true,
                                            "processing": true,
                                            "ajax": {
                                                "url": "dashboards/dpa/dpa_forms_in_data.php",
                                                "type": "POST",
                                                "data": function(d)
                                                    {
                                                        d.conditions = conditions;
                                                        d.searchValue = $('#formsInTable_filter input').val(); // Grab the search value dynamically
                                                    }
                                            },
                                            "columns": [
                                                {
                                                    "data": "Learner Name",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "Doc Type",
                                                    "render": function (data, type, row) {
                                                        console.log('Doc Type Data:', data); // Debugging output
                                                        if (!data) return "";
                                                        const docTypes = data.split(',');
                                                        let formatted = '';
                                                        docTypes.forEach(doc => {
                                                            const [docID, fileType] = doc.split(':');
                                                            formatted += `<a href="view-learner-signed-doc.php?did=${docID}" target="_blank">${fileType}</a><br>`;
                                                        });
                                                        return formatted;
                                                    }
                                                }
                                            ],
                                            "order": [
                                                [0, 'asc']
                                            ],
                                            "displayLength": 25
                                        });
                                    }
                                });

                                $("#formsOutShow").click(function() {
                                    $("#newAppsShow").removeClass("showing");
                                    $("#contactShow").removeClass("showing");
                                    $("#qualifiedShow").removeClass("showing");
                                    $("#rejectShow").removeClass("showing");
                                    $("#apptBookedShow").removeClass("showing");
                                    $("#formsInShow").removeClass("showing");
                                    $("#formsOutShow").addClass("showing");
                                    $("#unreadSMSShow").removeClass("showing");
                                    $("#appointmentsShow").removeClass("showing");
                                    $("#userTasksShow").removeClass("showing");

                                    $("#newApps").addClass("hidden");
                                    $("#contact").addClass("hidden");
                                    $("#qualified").addClass("hidden");
                                    $("#reject").addClass("hidden");
                                    $("#apptBooked").addClass("hidden");
                                    $("#formsIn").addClass("hidden");
                                    $("#formsOut").removeClass("hidden");
                                    $("#unreadSMS").addClass("hidden");
                                    $("#appointments").addClass("hidden");
                                    $("#userTasks").addClass("hidden");

                                    if ($('#formsOutTable_wrapper').length == 0)
                                    {
                                        const conditions = <?php echo json_encode($andUser . $andAISMSStatus . $andAIVoiceStatus); ?>;

                                        $('#formsOutTable').DataTable({
                                            "serverSide": true,
                                            "processing": true,
                                            "ajax": {
                                                "url": "dashboards/dpa/dpa_forms_out_data.php",
                                                "type": "POST",
                                                "data": function(d)
                                                    {
                                                        d.conditions = conditions;
                                                        d.searchValue = $('#formsOutTable_filter input').val(); // Grab the search value dynamically
                                                    }
                                            },
                                            "columns": [{
                                                    "data": "Name",
                                                    "orderable": true,
                                                    "searchable": true,
                                                    "render": function (data, type, row) {
                                                        return `<a href="get-learner.php?id=${row.leadID}" target="_blank">${row.Name}</a>`;
                                                    }
                                                },
                                                {
                                                    "data": "Email",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "Age",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "Tel",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "Postcode",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "Area",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "Date Added",
                                                    "orderable": true,
                                                    "searchable": true,
                                                    "render": function(data, type, row) {
                                                        if (type === 'display') {
                                                            return data;
                                                        }
                                                        // Convert dd/mm/yyyy to yyyy-mm-dd for proper sorting
                                                        if (type === 'sort' && data) {
                                                            const parts = data.split('/');
                                                            return `${parts[2]}-${parts[1]}-${parts[0]}`;
                                                        }
                                                        return data;
                                                    }
                                                },
                                                {
                                                    "data": "Course Interest",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "Owner",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "Last Update",
                                                    "orderable": true,
                                                    "searchable": true,
                                                    "render": function(data, type, row) {
                                                        if (type === 'display') {
                                                            return data;
                                                        }
                                                        // Convert dd/mm/yyyy to yyyy-mm-dd for proper sorting
                                                        if (type === 'sort' && data) {
                                                            const parts = data.split('/');
                                                            return `${parts[2]}-${parts[1]}-${parts[0]}`;
                                                        }
                                                        return data;
                                                    }
                                                }
                                            ],
                                            "order": [
                                                [0, 'asc']
                                            ],
                                            "displayLength": 25
                                        });
                                    }
                                });

                                $("#unreadSMSShow").click(function() {
                                    $("#newAppsShow").removeClass("showing");
                                    $("#contactShow").removeClass("showing");
                                    $("#qualifiedShow").removeClass("showing");
                                    $("#rejectShow").removeClass("showing");
                                    $("#apptBookedShow").removeClass("showing");
                                    $("#formsInShow").removeClass("showing");
                                    $("#formsOutShow").removeClass("showing");
                                    $("#unreadSMSShow").addClass("showing");
                                    $("#appointmentsShow").removeClass("showing");
                                    $("#userTasksShow").removeClass("showing");

                                    $("#newApps").addClass("hidden");
                                    $("#contact").addClass("hidden");
                                    $("#qualified").addClass("hidden");
                                    $("#reject").addClass("hidden");
                                    $("#apptBooked").addClass("hidden");
                                    $("#formsIn").addClass("hidden");
                                    $("#formsOut").addClass("hidden");
                                    $("#unreadSMS").removeClass("hidden");
                                    $("#appointments").addClass("hidden");
                                    $("#userTasks").addClass("hidden");

                                    if ($('#unreadSMSTable_wrapper').length == 0)
                                    {
                                        const conditions = <?php echo json_encode($conditions); ?>;
                                        const whereAdminUser = <?php echo json_encode($whereAdminUser); ?>;

                                        $('#unreadSMSTable').DataTable({
                                            "serverSide": true,
                                            "processing": true,
                                            "ajax": {
                                                "url": "dashboards/dpa/dpa_unread_sms_data.php",
                                                "type": "POST",
                                                "data": function(d)
                                                    {
                                                        d.whereAdminUser = whereAdminUser;
                                                        d.searchValue = $('#unreadSMSTable_filter input').val(); // Grab the search value dynamically
                                                    }
                                            },
                                            "columns": [{
                                                    "data": "Number"
                                                },
                                                {
                                                    "data": "Last Message"
                                                },
                                                {
                                                    "data": "Time Sent"
                                                },
                                                {
                                                    "data": "Agent"
                                                },
                                                {
                                                    "data": "Select",
                                                    "render": function(data, type, row)
                                                    {
                                                        return '<div class="text-center"><input type="checkbox" class="jp-tick selectList" style="text-align: center;" value="' + row.Select + '"></div>';
                                                    }
                                                },
                                                {
                                                    "data": "Tools",
                                                    "render": function(data, type, row)
                                                    {
                                                        if (row.LearnerID != 0)
                                                        {
                                                            var buttons = '<div class="text-center"><button class="btn btn-success btn-md" name="viewLearner" value="' + row.LearnerID + '">View Learner</button> &nbsp; <button class="btn btn-info btn-md" name="viewConversation" value="' + row.Select + '">View Conversation</button></div>';
                                                        }
                                                        else
                                                        {
                                                            var buttons = '<div class="text-center"><button class="btn btn-info btn-md" name="viewConversation" value="' + row.Select + '">View Conversation</button></div>';
                                                        }

                                                        return buttons;
                                                    }
                                                }
                                            ],
                                            "order": [
                                                [0, 'asc']
                                            ],
                                            "displayLength": 25
                                        });
                                    }
                                });

                                $("#appointmentsShow").click(function() {
                                    $("#newAppsShow").removeClass("showing");
                                    $("#contactShow").removeClass("showing");
                                    $("#qualifiedShow").removeClass("showing");
                                    $("#rejectShow").removeClass("showing");
                                    $("#apptBookedShow").removeClass("showing");
                                    $("#formsInShow").removeClass("showing");
                                    $("#formsOutShow").removeClass("showing");
                                    $("#unreadSMSShow").removeClass("showing");
                                    $("#appointmentsShow").addClass("showing");
                                    $("#userTasksShow").removeClass("showing");

                                    $("#newApps").addClass("hidden");
                                    $("#contact").addClass("hidden");
                                    $("#qualified").addClass("hidden");
                                    $("#reject").addClass("hidden");
                                    $("#apptBooked").addClass("hidden");
                                    $("#formsIn").addClass("hidden");
                                    $("#formsOut").addClass("hidden");
                                    $("#unreadSMS").addClass("hidden");
                                    $("#appointments").removeClass("hidden");
                                    $("#userTasks").addClass("hidden");

                                    if ($('#appointmentsTable_wrapper').length == 0)
                                    {
                                        const conditions = <?php echo json_encode($andBID . $andAISMSStatus . $andAIVoiceStatus); ?>;

                                        $('#appointmentsTable').DataTable({
                                            "serverSide": true,
                                            "processing": true,
                                            "ajax": {
                                                "url": "dashboards/dpa/dpa_appointments_data.php",
                                                "type": "POST",
                                                "data": function(d)
                                                    {
                                                        d.conditions = conditions;
                                                        d.searchValue = $('#appointmentsTable_filter input').val(); // Grab the search value dynamically
                                                    }
                                            },
                                            "columns": [{
                                                    "data": "Learner Name"
                                                },
                                                {
                                                    "data": "Email"
                                                },
                                                {
                                                    "data": "Tel"
                                                },
                                                {
                                                    "data": "Duration"
                                                },
                                                {
                                                    "data": "Start"
                                                },
                                                {
                                                    "data": "End"
                                                },
                                                {
                                                    "data": "Comments"
                                                },
                                                {
                                                    "data": "Agent"
                                                },
                                                {
                                                    "data": "Status"
                                                }
                                            ],
                                            "order": [
                                                [0, 'asc']
                                            ],
                                            "displayLength": 25
                                        });
                                    }
                                });

                                $("#userTasksShow").click(function() {
                                    $("#newAppsShow").removeClass("showing");
                                    $("#contactShow").removeClass("showing");
                                    $("#qualifiedShow").removeClass("showing");
                                    $("#rejectShow").removeClass("showing");
                                    $("#apptBookedShow").removeClass("showing");
                                    $("#formsInShow").removeClass("showing");
                                    $("#formsOutShow").removeClass("showing");
                                    $("#unreadSMSShow").removeClass("showing");
                                    $("#appointmentsShow").removeClass("showing");
                                    $("#userTasksShow").addClass("showing");

                                    $("#newApps").addClass("hidden");
                                    $("#contact").addClass("hidden");
                                    $("#qualified").addClass("hidden");
                                    $("#reject").addClass("hidden");
                                    $("#apptBooked").addClass("hidden");
                                    $("#formsIn").addClass("hidden");
                                    $("#formsOut").addClass("hidden");
                                    $("#unreadSMS").addClass("hidden");
                                    $("#appointments").addClass("hidden");
                                    $("#userTasks").removeClass("hidden");

                                    if ($('#tasksTable_wrapper').length == 0)
                                    {
                                        $(function() {
                                            const conditions = <?php echo json_encode($whereAdminUser . $andAISMSStatus . $andAIVoiceStatus); ?>;
                                            const auid = <?php echo json_encode($auid); ?>;

                                            $('#tasksTable').DataTable({
                                                "serverSide": true,
                                                "processing": true,
                                                "ajax": {
                                                    "url": "dashboards/dpa/dpa_tasks_data.php",
                                                    "type": "POST",
                                                    "data": function(d)
                                                        {
                                                            d.conditions = conditions;
                                                            d.searchValue = $('#contactTable_filter input').val(); // Grab the search value dynamically
                                                        }
                                                },
                                                "columns": [{
                                                        "data": "ActionBy",
                                                        "orderable": true,
                                                        "searchable": true,
                                                        "render": function(data, type, row)
                                                        {
                                                            if (type === 'display' && data)
                                                            {
                                                                // Split the date and time parts
                                                                const [datePart, timePart] = data.split(' ');
                                                                const [year, month, day] = datePart.split('-');
                                                                const [hour, minute] = timePart.split(':');

                                                                // Create a JavaScript Date object from the data
                                                                const dataDate = new Date(row.ActionBy);

                                                                // Get the current time
                                                                const currentDate = new Date();

                                                                // Check if the date in the data has passed
                                                                if (dataDate < currentDate)
                                                                {
                                                                    const date = `${day}/${month}/${year} at ${hour}:${minute}`;
                                                                    // Apply styling for overdue dates
                                                                    return `<div style="background-color: red; color: white; padding: 4px; border-radius: 4px;">${date} - Overdue</div>`;
                                                                }
                                                                else
                                                                {
                                                                    // Just display the data without styling
                                                                    if (data != 'Not Set')
                                                                    {
                                                                        return `${day}/${month}/${year} <br> ${hour}:${minute}`;
                                                                    }
                                                                    else
                                                                    {
                                                                        return data;
                                                                    }
                                                                }
                                                            }

                                                            if (type === 'sort' && data)
                                                            {
                                                                // Convert dd/mm/yyyy hh:mm to yyyy-mm-ddThh:mm for proper sorting
                                                                const [datePart, timePart] = data.split(' ');
                                                                const [day, month, year] = datePart.split('/');
                                                                const [hour, minute] = timePart.split(':');
                                                                return `${day}/${month}/${year} at ${hour}:${minute}`;
                                                            }

                                                            return data;
                                                        }
                                                    },
                                                    {
                                                        "data": "Title",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Notes",
                                                        "orderable": true,
                                                        "searchable": true
                                                    },
                                                    {
                                                        "data": "Learner",
                                                        "orderable": true,
                                                        "searchable": true,
                                                        "render": function(data, type, row)
                                                        {
                                                            // Check if leadID exists and is not 0
                                                            if (row.leadID !== 0) {
                                                                return `<a href="get-learner.php?id=${row.leadID}">${data}</a>`;
                                                            } else {
                                                                // If leadID is 0, just return the Learner's name without the link
                                                                return data;
                                                            }
                                                        }
                                                    },
                                                    {
                                                        "data": "Created",
                                                        "orderable": true,
                                                        "searchable": true,
                                                        "render": function(data, type, row) {
                                                            if (type === 'display') {
                                                                return data;
                                                            }
                                                            // Convert dd/mm/yyyy hh:mm to yyyy-mm-dd hh:mm for proper sorting
                                                            if (type === 'sort' && data) {
                                                                const [datePart, timePart] = data.split(' ');
                                                                const [day, month, year] = datePart.split('/');
                                                                const [hour, minute] = timePart.split(':');
                                                                return `${year}-${month}-${day}T${hour}:${minute}`;
                                                            }
                                                            return data;
                                                        }
                                                    },
                                                    {
                                                        "data": "Tools",
                                                        "orderable": false,
                                                        "searchable": false,
                                                        "render": function(data, type, row)
                                                        {
                                                            console.log(row.userID);
                                                            if (row.userID == auid)
                                                            {
                                                                return `<input type="checkbox" name="checkTask" value="${row.taskID}" class="jp-tick">`;
                                                            }
                                                            else
                                                            {
                                                                return ``;
                                                            }
                                                        }
                                                    }
                                                ],
                                                "displayLength": 25
                                            });
                                        });

                                        // Ensure the table is updated when the user types in the search box
                                        $('#tasksTable_filter input').on('keyup', function() {
                                            $('#tasksTable').DataTable().ajax.reload(); // Reload the table data
                                        });
                                    }
                                });
                            </script>
                        </div>
                    </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->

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
    <script src="assets/node_modules/typeahead.js-master/dist/typeahead.bundle.min.js"></script>
    <script src="assets/node_modules/typeahead.js-master/typeahead.init.js"></script>
    <script src="dist/js/jquery.maskedinput.js"></script>
    <script type="text/javascript" src="dist/js/pages/gauge.js"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>

    <script>
        $(document).ready(function() {
            const conditions = <?php echo json_encode($conditions); ?>;

            $('#newAppsTable').DataTable({
                "serverSide": true,
                "processing": true,
                "ajax": {
                    "url": "dashboards/dpa/dpa_new_apps_data.php",
                    "type": "POST",
                    "data": function(d)
                        {
                            d.conditions = conditions;
                            d.searchValue = $('#newAppsTable_filter input').val(); // Grab the search value dynamically
                        }
                },
                "columns": [{
                        "data": "Name",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "Email",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "Tel",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "Postcode",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "Area",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "CourseInterest",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "AISMSStatus",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "AIVoiceStatus",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "DateAdded",
                        "orderable": true,
                        "searchable": true,
                        "render": function(data, type, row) {
                            if (type === 'display') {
                                return data;
                            }
                            // Convert dd/mm/yyyy to yyyy-mm-dd for proper sorting
                            if (type === 'sort' && data) {
                                const parts = data.split('/');
                                return `${parts[2]}-${parts[1]}-${parts[0]}`;
                            }
                            return data;
                        }
                    },
                    {
                        "data": "Owner",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "LastUpdate",
                        "orderable": true,
                        "searchable": true,
                        "render": function(data, type, row) {
                            if (type === 'display') {
                                return data;
                            }
                            // Convert dd/mm/yyyy to yyyy-mm-dd for proper sorting
                            if (type === 'sort' && data) {
                                const parts = data.split('/');
                                return `${parts[2]}-${parts[1]}-${parts[0]}`;
                            }
                            return data;
                        }
                    }
                ],
                "order": [
                    [0, 'asc']
                ],
                "columnDefs": [
                    {
                        "targets": 7,
                        "type": "date"
                    },
                    {
                        "targets": 9,
                        "type": "date"
                    }
                ],
                "displayLength": 25
            });

            // Ensure the table is updated when the user types in the search box
            $('#newAppsTable_filter input').on('keyup', function() {
                $('#newAppsTable').DataTable().ajax.reload(); // Reload the table data
            });
        });
    </script>

    <!-- Add User Task Modal -->
    <div class="modal fade" id="userTaskModal" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add User Task</h4>
                    <button type="button" class="close ml-3" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body2 modal-back userTaskModal">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $('.addTask').on('click', function () {
            $('.userTaskModal').load('user-task-creation.php?page=index.php', function () {
                $('#userTaskModal').modal({
                    show: true
                });
            });
        });
    </script>

    <!-- Confirm Task Completion Modal -->
    <div class="modal fade" id="taskModal" tabindex="-1" aria-labelledby="taskModalTitle" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="taskModalTitle">Task Details</h5>
                    <button type="button" id="closeX" class="close ml-3" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body" id="taskModalBody">
                    <!-- Task details will be dynamically inserted here -->
                </div>
                <div class="modal-footer">
                    <button type="button" id="closeBtn" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmCompleteButton">Mark as Complete</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).on('change', 'input[name="checkTask"]', function () {
            const taskId = $(this).val(); // Get the taskID from the checkbox value

            // Store the checkbox element in a data attribute for later use
            $('#taskModal').data('triggerCheckbox', $(this));

            // Check if the checkbox is checked
            if ($(this).is(':checked')) {
                // Fetch the task details
                $.ajax({
                    url: 'get_task_details.php', // Replace with your endpoint to fetch task details
                    type: 'POST',
                    data: { taskID: taskId },
                    success: function (response) {
                        const data = JSON.parse(response); // Parse JSON response
                        
                        if (data.error) {
                            alert(data.error);
                            return;
                        }

                        // Populate the modal
                        $('#taskModalTitle').html(`<strong>${data.title}</strong>`);
                        $('#taskModalBody').html(`
                            <p><strong>Notes:</strong> ${data.notes}</p>
                            <p><strong>Learner:</strong> ${data.learner}</p>
                            <p><strong>Action By:</strong> ${data.actionBy}</p>
                        `);

                        // Store the taskID in the modal's confirm button for later use
                        $('#confirmCompleteButton').data('taskId', taskId);

                        // Show the modal
                        $('#taskModal').modal('show');
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching task details:', error);
                        alert('An error occurred while fetching task details.');
                    }
                });
            }
        });

        // Confirm Completion Button Click
        $(document).on('click', '#confirmCompleteButton', function () {
            const taskId = $(this).data('taskId'); // Get the taskID stored in the button

            // Mark the note as complete
            $.ajax({
                url: 'mark_task_complete.php', // Replace with your endpoint to mark the task as complete
                type: 'POST',
                data: { taskID: taskId },
                success: function (response) {
                    const data = JSON.parse(response);

                    if (data.success) {
                        alert('Task marked as complete!');
                        $('#taskModal').modal('hide'); // Close the modal

                        // Optionally refresh the table or update the row (example below)
                        $('#tasksTable').DataTable().ajax.reload();
                    } else {
                        alert(data.error || 'An error occurred.');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error marking task as complete:', error);
                    alert('An error occurred while marking the task as complete.');
                }
            });
        });

        // Uncheck the checkbox when the modal is dismissed
        $('#taskModal').on('hide.bs.modal', function () {
            const checkbox = $(this).data('triggerCheckbox'); // Get the stored checkbox element
            if (checkbox) {
                checkbox.prop('checked', false); // Uncheck the checkbox
                $(this).removeData('triggerCheckbox'); // Clean up the stored reference
            }
        });
    </script>
</body>

</html>