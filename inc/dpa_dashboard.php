<?php
include 'load.php';

// VARIABLES FOR DPA DASHBOARD BELOW

$unreadSMSCount = 0;
$appointmentCount = 0;

$u = isset($_GET['u']) ? $_GET['u'] : $auid;
$c = isset($_GET['c']) ? $_GET['c'] : 'All';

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

if ($c != 'All')
{
    $cct = $scdb->get_var("SELECT ID FROM campaign_course_types WHERE name = '" . $c . "';");
    $cc = $scdb->get_var("SELECT ID FROM course_interests WHERE name = '" . $c . "';");
    
    if ($cct)
    {
        $andCourse = " AND l.campaignCourseType = '" . $cct . "'";
    }
    else
    {
        $andCourse = " AND l.courseChosen = '" . $cc . "'";
    }
}
else
{
    $andCourse = "";
}

$conditions = $andUser . $andCourse;

$newApps = $scdb->get_var("SELECT COUNT(DISTINCT l.ID) FROM leads AS l LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID WHERE l.status = 1 " . $conditions . ";");
$contactLearners = $scdb->get_var("SELECT COUNT(DISTINCT l.ID) FROM leads AS l LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID WHERE l.status IN (63, 64, 65, 66, 67) " . $conditions . ";");
$qualifiedLearners = $scdb->get_var("SELECT COUNT(DISTINCT l.ID) FROM leads AS l LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID WHERE l.status = 70 " . $conditions . ";");
$rejectLearners = $scdb->get_var("SELECT COUNT(DISTINCT l.ID) FROM leads AS l LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID LEFT JOIN learner_docs AS ld ON l.ID = ld.leadID LEFT JOIN rejection_reasons AS rr ON ld.rejectReason = rr.ID WHERE (l.status = 96 OR (l.status = 89 AND rr.active = 1)) " . $andUser . ";");
$enrolSentLearners = $scdb->get_var("SELECT COUNT(DISTINCT l.ID) FROM leads AS l LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID WHERE l.status = 69 " . $andUser . ";");
$recruiterCheckLearners = $scdb->get_var("SELECT COUNT(DISTINCT l.ID) FROM leads AS l LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID LEFT JOIN learner_docs AS ld ON l.ID = ld.leadID WHERE ld.signatureStage = 2 AND ld.active = 1 " . $andUser . ";");

if ($whereAdminUser != "")
{
    $tel = $scdb->get_var("SELECT tel FROM admin_users WHERE active = '1'" . $whereAdminUser . ";");
    
    if (!isset($tel) || formatNumber($tel) == "")
    {
        $tel = $smsdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendNumber';");
    }
    else
    {
        $tel = formatNumber($tel);
    }

    $unreadSMSCount = $smsdb->get_var("
        SELECT COUNT(ID)
        FROM conversations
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
            $tel = $smsdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendNumber';");
        }
        else
        {
            $tel = formatNumber($user->tel);
        }
        
        $unreadSMSCount += $smsdb->get_var("
            SELECT COUNT(ID)
            FROM conversations
            WHERE ((contact1 = '"  . $tel . "' AND status1 = 'Received') OR (contact2 = '"  . $tel . "' AND status2 = 'Received'))
            ORDER BY lastTime DESC;
        ");
    }
}

$appointmentCount = $scdb->get_var("
    SELECT COUNT(b.ID)
    FROM bookings AS b
    LEFT JOIN confirmed_bookings AS cb ON b.ID = cb.bid
    LEFT JOIN manual_bookings AS mb ON b.ID = mb.bid
    WHERE b.status IN (3, 4, 5, 6) AND (cb.date = '" . date('Y-m-d') . "' OR mb.date = '" . date('Y-m-d') . "') " . $andBID . "
");

$taskCount = $scdb->get_var("
    SELECT COUNT(DISTINCT ID) FROM user_tasks WHERE ID > 0 AND status = 0 " . $whereAdminUser . "
");
?>
                    <div class="row" style="align-items:flex-end;">
                        <div class="col-12">
                            <div class="card bg-dark rounded">
                                <div class="card-body p-2">
                                    <div class="col-12 row" style="justify-content: left;">
                                        <div class="col-2">
                                            <select class="form-control" id="userSelect">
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
                                            <script>
                                                $("#userSelect").change(function()
                                                    {
                                                        window.location.href = "index.php?u=" + $(this).val() + "&c=<?php echo $c; ?>";
                                                    }
                                                );
                                            </script>
                                        </div>
                                        <div class="col-2">
                                            <select class="form-control" id="courseSelect">
                                                <option value="All">All Courses</option>
                                                <?php
                                                    $courses = $scdb->get_results("
                                                        SELECT DISTINCT
                                                            CASE
                                                                WHEN (cct.name IS NOT NULL) AND (cct.name != '') THEN cct.name
                                                                WHEN (ci.name IS NOT NULL) AND (ci.name != '') THEN ci.name
                                                            END AS `CourseInterest`
                                                        FROM leads AS l
                                                        LEFT JOIN campaign_course_types AS cct ON l.campaignCourseType = cct.ID
                                                        LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID
                                                        WHERE ((l.campaignCourseType IS NOT NULL) AND (l.campaignCourseType != '')) OR ((l.courseChosen IS NOT NULL) AND (l.courseChosen != 0));
                                                    ");
                                                    foreach ($courses as $course) {
                                                ?>
                                                        <option value="<?php echo $course->CourseInterest; ?>" <?php echo $c == $course->CourseInterest ? "selected" : NULL; ?>><?php echo stripslashes($course->CourseInterest); ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                            <script>
                                                $("#courseSelect").change(function()
                                                    {
                                                        if ($(this).val() != "All")
                                                        {
                                                            window.location.href = "index.php?u=<?php echo $u; ?>&c=" + $(this).val();
                                                        }
                                                        else
                                                        {
                                                            window.location.href = "index.php?u=<?php echo $u; ?>";
                                                        }
                                                    }
                                                );
                                            </script>
                                        </div>
                                        <div class="col-7"></div>
                                        <div class="col-1 d-flex justify-content-end">
                                            <a href="#" class="btn btn-info btn-md mr-1 addTask" data-page=><i class="fas fa-plus fa-md" style="color: #ffffff;"></i>&nbsp; Add Task</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col row align-items-left">
                        <div class="col">
                            <div id="newAppsShow" class="card bg-dark shadow-lg raise showing">
                                <div class="card-body">
                                    <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                                        <h4 style="color: #FFFFFF;">New Leads</h4>
                                        <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $newApps; ?></h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div id="contactShow" class="card bg-dark shadow-lg raise">
                                <div class="card-body">
                                    <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                                        <h4 style="color: #FFFFFF;">Contacted</h4>
                                        <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $contactLearners; ?></h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div id="qualifiedShow" class="card bg-dark shadow-lg raise">
                                <div class="card-body">
                                    <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                                        <h4 style="color: #FFFFFF;">Qualified</h4>
                                        <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $qualifiedLearners; ?></h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div id="rejectShow" class="card bg-dark shadow-lg raise">
                                <div class="card-body">
                                    <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                                        <h4 style="color: #FFFFFF;">Rejections</h4>
                                        <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $rejectLearners; ?></h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div id="formsShow" class="card bg-dark shadow-lg raise">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6 d-flex flex-column justify-content-center h-100" style="border-right: 2px solid #FFFFFF; height: 100%; padding-left: 0px;">
                                            <h4 style="color: #FFFFFF;">Forms In</h4>
                                            <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $recruiterCheckLearners; ?></h1>
                                        </div>
                                        <div class="col-6 d-flex flex-column justify-content-center h-100" style="padding-right: 0px;">
                                            <h4 style="color: #FFFFFF;">Forms Out</h4>
                                            <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $enrolSentLearners; ?></h1>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div id="taskShow" class="card bg-dark shadow-lg raise">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6 d-flex flex-column justify-content-center h-100" style="border-right: 2px solid #FFFFFF; height: 100%; padding-left: 0px;">
                                            <h4 style="color: #FFFFFF;">SMS</h4>
                                            <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $unreadSMSCount; ?></h1>
                                        </div>
                                        <div class="col-6 d-flex flex-column justify-content-center h-100" style="padding-right: 0px;">
                                            <h4 style="color: #FFFFFF;">Appts</h4>
                                            <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $appointmentCount; ?></h1>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div id="userTasksShow" class="card bg-dark shadow-lg raise">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6 d-flex flex-column justify-content-center h-100">
                                            <h4 style="color: #FFFFFF;">Tasks</h4>
                                            <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $taskCount; ?></h1>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div id="newApps" class="col-12">
                            <div class="card rounded">
                                <div class="card-body">
                                    <table id="newAppsTable" class="table display table-bordered table-striped">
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

                        <div id="forms" class="col-12 hidden">
                            <ul class="nav nav-tabs customtab ml-3" role="tablist" id="tab1">
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#recruiterCheck" role="tab">
                                        <span class="hidden-sm-up">
                                            <i class="fas fa-clipboard-list"></i>
                                        </span>
                                        <span class="hidden-xs-down">Recruiter Check Report</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#enrolSent" id="enrolTab" role="tab">
                                        <span class="hidden-sm-up">
                                            <i class="fas fa-clipboard-list"></i>
                                        </span>
                                        <span class="hidden-xs-down">Enrolment Forms Sent</span>
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane" id="recruiterCheck" role="tabpanel">
                                    <?php include('dpa_recruiter_check.php'); ?>
                                </div>
                                <div class="tab-pane" id="enrolSent" role="tabpanel">
                                    <?php include('dpa_enrol_sent.php'); ?>
                                </div>
                            </div>
                        </div>

                        <script>
                            $(document).ready(function() {
                                $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
                                    localStorage.setItem('activeTab', $(e.target).attr('href'));
                                });
                                let found = false;
                                Array.from(document.getElementById("tab1").getElementsByTagName('li')).forEach((element) => {
                                    if ("#" + element.getElementsByTagName('a')[0].href.split("#")[1] == localStorage.getItem("activeTab")) {
                                        $('#tab1 a[href="#' + element.getElementsByTagName('a')[0].href.split("#")[1] + '"]').tab('show');
                                        found = true;
                                    }
                                });
                                if (!found) {
                                    var activeTab = document.getElementById("tab1").getElementsByTagName('li')[0].getElementsByTagName('a')[0];
                                    if (activeTab) {
                                        $('#tab1 a[href="#' + activeTab.href.split("#")[1] + '"]').tab('show');
                                    }
                                }
                            });
                        </script>

                        <div id="task" class="col-12 hidden">
                            <ul class="nav nav-tabs customtab ml-3" role="tablist" id="myTab">
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#SMS" role="tab">
                                        <span class="hidden-sm-up">
                                            <i class="fas fa-clipboard-list"></i>
                                        </span>
                                        <span class="hidden-xs-down">Unread SMS Conversations</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#Appointments" id="apptTab" role="tab">
                                        <span class="hidden-sm-up">
                                            <i class="fas fa-clipboard-list"></i>
                                        </span>
                                        <span class="hidden-xs-down">Today's Appointments</span>
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane" id="SMS" role="tabpanel">
                                    <?php include('dpa_unread_sms.php'); ?>
                                </div>
                                <div class="tab-pane" id="Appointments" role="tabpanel">
                                    <?php include('dpa_appointments.php'); ?>
                                </div>
                            </div>
                        </div>

                        <script>
                            $(document).ready(function() {
                                $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
                                    localStorage.setItem('activeTab', $(e.target).attr('href'));
                                });
                                let found = false;
                                Array.from(document.getElementById("myTab").getElementsByTagName('li')).forEach((element) => {
                                    if ("#" + element.getElementsByTagName('a')[0].href.split("#")[1] == localStorage.getItem("activeTab")) {
                                        $('#myTab a[href="#' + element.getElementsByTagName('a')[0].href.split("#")[1] + '"]').tab('show');
                                        found = true;
                                    }
                                });
                                if (!found) {
                                    var activeTab = document.getElementById("myTab").getElementsByTagName('li')[0].getElementsByTagName('a')[0];
                                    if (activeTab) {
                                        $('#myTab a[href="#' + activeTab.href.split("#")[1] + '"]').tab('show');
                                    }
                                }
                            });
                        </script>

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
                                $("#formsShow").removeClass("showing");
                                $("#taskShow").removeClass("showing");
                                $("#userTasksShow").removeClass("showing");

                                $("#newApps").removeClass("hidden");
                                $("#contact").addClass("hidden");
                                $("#qualified").addClass("hidden");
                                $("#reject").addClass("hidden");
                                $("#forms").addClass("hidden");
                                $("#task").addClass("hidden");
                                $("#userTasks").addClass("hidden");
                            });

                            $("#contactShow").click(function() {
                                $("#newAppsShow").removeClass("showing");
                                $("#contactShow").addClass("showing");
                                $("#qualifiedShow").removeClass("showing");
                                $("#rejectShow").removeClass("showing");
                                $("#formsShow").removeClass("showing");
                                $("#taskShow").removeClass("showing");
                                $("#userTasksShow").removeClass("showing");

                                $("#newApps").addClass("hidden");
                                $("#contact").removeClass("hidden");
                                $("#qualified").addClass("hidden");
                                $("#reject").addClass("hidden");
                                $("#forms").addClass("hidden");
                                $("#task").addClass("hidden");
                                $("#userTasks").addClass("hidden");
                                
                                if ($('#contactTable_wrapper').length == 0)
                                {
                                    $(function() {
                                        const conditions = <?php echo json_encode($conditions); ?>;

                                        $('#contactTable').DataTable({
                                            "serverSide": true,
                                            "processing": true,
                                            "ajax": {
                                                "url": "contact_learners_dpa_data.php",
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
                                $("#formsShow").removeClass("showing");
                                $("#taskShow").removeClass("showing");
                                $("#userTasksShow").removeClass("showing");

                                $("#newApps").addClass("hidden");
                                $("#contact").addClass("hidden");
                                $("#qualified").removeClass("hidden");
                                $("#reject").addClass("hidden");
                                $("#forms").addClass("hidden");
                                $("#task").addClass("hidden");
                                $("#userTasks").addClass("hidden");
                                
                                if ($('#qualifiedTable_wrapper').length == 0)
                                {
                                    $(function() {
                                        const conditions = <?php echo json_encode($conditions); ?>;

                                        $('#qualifiedTable').DataTable({
                                            "serverSide": true,
                                            "processing": true,
                                            "ajax": {
                                                "url": "qualified_dpa_data.php",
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
                                $("#formsShow").removeClass("showing");
                                $("#taskShow").removeClass("showing");
                                $("#userTasksShow").removeClass("showing");

                                $("#newApps").addClass("hidden");
                                $("#contact").addClass("hidden");
                                $("#qualified").addClass("hidden");
                                $("#reject").removeClass("hidden");
                                $("#forms").addClass("hidden");
                                $("#task").addClass("hidden");
                                $("#userTasks").addClass("hidden");
                                
                                if ($('#rejectTable_wrapper').length == 0)
                                {
                                    $(function() {
                                        const conditions = <?php echo json_encode($andUser); ?>;

                                        $('#rejectTable').DataTable({
                                            "serverSide": true,
                                            "processing": true,
                                            "ajax": {
                                                "url": "reject_learners_dpa_data.php",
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

                            $("#formsShow").click(function() {
                                $("#newAppsShow").removeClass("showing");
                                $("#contactShow").removeClass("showing");
                                $("#qualifiedShow").removeClass("showing");
                                $("#rejectShow").removeClass("showing");
                                $("#formsShow").addClass("showing");
                                $("#taskShow").removeClass("showing");
                                $("#userTasksShow").removeClass("showing");

                                $("#newApps").addClass("hidden");
                                $("#contact").addClass("hidden");
                                $("#qualified").addClass("hidden");
                                $("#reject").addClass("hidden");
                                $("#forms").removeClass("hidden");
                                $("#task").addClass("hidden");
                                $("#userTasks").addClass("hidden");
                            });

                            $("#taskShow").click(function() {
                                $("#newAppsShow").removeClass("showing");
                                $("#contactShow").removeClass("showing");
                                $("#qualifiedShow").removeClass("showing");
                                $("#rejectShow").removeClass("showing");
                                $("#formsShow").removeClass("showing");
                                $("#taskShow").addClass("showing");
                                $("#userTasksShow").removeClass("showing");

                                $("#newApps").addClass("hidden");
                                $("#contact").addClass("hidden");
                                $("#qualified").addClass("hidden");
                                $("#reject").addClass("hidden");
                                $("#forms").addClass("hidden");
                                $("#task").removeClass("hidden");
                                $("#userTasks").addClass("hidden");
                            });

                            $("#userTasksShow").click(function() {
                                $("#newAppsShow").removeClass("showing");
                                $("#contactShow").removeClass("showing");
                                $("#qualifiedShow").removeClass("showing");
                                $("#rejectShow").removeClass("showing");
                                $("#formsShow").removeClass("showing");
                                $("#taskShow").removeClass("showing");
                                $("#userTasksShow").addClass("showing");

                                $("#newApps").addClass("hidden");
                                $("#contact").addClass("hidden");
                                $("#qualified").addClass("hidden");
                                $("#reject").addClass("hidden");
                                $("#forms").addClass("hidden");
                                $("#task").addClass("hidden");
                                $("#userTasks").removeClass("hidden");

                                if ($('#tasksTable_wrapper').length == 0)
                                {
                                    $(function() {
                                        const conditions = <?php echo json_encode($whereAdminUser); ?>;
                                        const auid = <?php echo json_encode($auid); ?>;

                                        $('#tasksTable').DataTable({
                                            "serverSide": true,
                                            "processing": true,
                                            "ajax": {
                                                "url": "tasks_dpa_data.php",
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
                    "url": "new_apps_dpa_data.php",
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
                        "data": "CourseInterest",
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