<?php

// VARIABLES FOR PROGRESSIONS DASHBOARD BELOW

// All variables which rely on a dropdown selection
$u = isset($_GET['u']) ? $_GET['u'] : $auid; // Selected Careers Coach
$c = isset($_GET['c']) ? $_GET['c'] : 'All'; // Selected Cohort

if ($u != 'All')
{
    // SQL conditions which are reliant on the selected user ID
    $andUser = " AND occ.userID = '" . $u . "'";
}
else
{
    // SQL conditions which are reliant on the selected user ID reset to blank string
    $andUser = "";
}

if ($c != 'All')
{
    // SQL conditiosn which are reliant on the selected cohort ID
    $andCohort = " AND cc.ID = '" . $c . "'";
}
else
{
    // SQL conditiosn which are reliant on the selected cohort ID reset to blank string
    $andCohort = "";
}

// Join all conditions together into 1 variable
$conditions = $andUser . $andCohort;

// All counts for card numbers
$overallAttendance = $scdb->get_var("SELECT COUNT(DISTINCT cc.ID) FROM onboarding_coach_cohorts AS occ LEFT JOIN course_cohorts AS cc ON occ.cohortID = cc.ID WHERE cc.active = 1 " . $conditions . ";");
$retentionLearnersCount = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM onboarding_coach_cohorts AS occ LEFT JOIN course_cohorts AS cc ON occ.cohortID = cc.ID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID LEFT JOIN cohort_aims_results AS car ON (cc.ID = car.cohortID AND lc.learnerID = car.learnerID) LEFT JOIN (SELECT learnerID, COUNT(DISTINCT regDate) AS `days` FROM cohort_aim_register GROUP BY learnerID) AS d ON lc.learnerID = d.learnerID WHERE cc.active = 1 AND car.compStatus NOT IN (3,6) AND DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%Y-%m-%d') <= CURDATE() AND d.days <= 14 " . $conditions . ";");
$withdrawalLearnersCount = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM onboarding_coach_cohorts AS occ LEFT JOIN course_cohorts AS cc ON occ.cohortID = cc.ID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID LEFT JOIN cohort_aims_results AS car ON (cc.ID = car.cohortID AND lc.learnerID = car.learnerID) LEFT JOIN (SELECT learnerID, COUNT(DISTINCT regDate) AS `days` FROM cohort_aim_register GROUP BY learnerID) AS d ON lc.learnerID = d.learnerID WHERE cc.active = 1 AND car.compStatus IN (3,6) AND DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%Y-%m-%d') <= CURDATE() AND d.days <= 14 " . $conditions . ";");
$totalLearnersCount = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM onboarding_coach_cohorts AS occ LEFT JOIN course_cohorts AS cc ON occ.cohortID = cc.ID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID LEFT JOIN cohort_aims_results AS car ON (cc.ID = car.cohortID AND lc.learnerID = car.learnerID) LEFT JOIN (SELECT learnerID, COUNT(DISTINCT regDate) AS `days` FROM cohort_aim_register GROUP BY learnerID) AS d ON lc.learnerID = d.learnerID WHERE cc.active = 1 AND DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%Y-%m-%d') <= CURDATE() AND d.days <= 14 " . $conditions . ";");
$startILPsLearners = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM onboarding_coach_cohorts AS occ LEFT JOIN course_cohorts AS cc ON occ.cohortID = cc.ID LEFT JOIN cohort_aims AS ca ON cc.ID = ca.cohortID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID LEFT JOIN cohort_aims_results AS car ON (lc.cohortID = car.cohortID AND lc.learnerID = car.learnerID) LEFT JOIN (SELECT learnerID, cohortAimID, COUNT(DISTINCT regDate) AS `days` FROM cohort_aim_register GROUP BY learnerID, cohortAimID) AS d ON (lc.learnerID = d.learnerID AND ca.ID = d.cohortAimID) WHERE cc.active = 1 AND lc.startILPDoc = '' AND d.days <= 14 AND car.compStatus NOT IN (3, 6) AND lc.lcStatus != 16 " . $conditions . ";");
$newStartsLearners = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM onboarding_coach_cohorts AS occ LEFT JOIN course_cohorts AS cc ON occ.cohortID = cc.ID LEFT JOIN cohort_aims AS ca ON cc.ID = ca.cohortID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID LEFT JOIN cohort_aims_results AS car ON (lc.cohortID = car.cohortID AND lc.learnerID = car.learnerID) LEFT JOIN (SELECT learnerID, cohortAimID, COUNT(DISTINCT regDate) AS `days` FROM cohort_aim_register GROUP BY learnerID, cohortAimID) AS d ON (lc.learnerID = d.learnerID AND ca.ID = d.cohortAimID) WHERE cc.active = 1 AND lc.learnerID > 0 AND (lc.startILPLink != '' AND lc.startILPStatus != 1) AND (DATE(FROM_UNIXTIME(car.startDate)) BETWEEN CURDATE() AND CURDATE() + INTERVAL 7 DAY) AND car.compStatus NOT IN (3, 6) AND lc.lcStatus != 16 " . $conditions . ";");

if ($retentionLearnersCount > 0 && $totalLearnersCount > 0)
{
    $retentionLearnersPercentage = FLOOR((($retentionLearnersCount / $totalLearnersCount) * 100)) . '%';
}
else
{
    $retentionLearnersPercentage = '0%';
}

if ($retentionLearnersCount > 0 && $totalLearnersCount > 0)
{
    $withdrawalLearnersPercentage = FLOOR((($withdrawalLearnersCount / $totalLearnersCount) * 100)) . '%';
}
else
{
    $withdrawalLearnersPercentage = '0%';
}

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
                                                    if ($userDepts)
                                                    {
                                                        if (in_array(28, $userDepts))
                                                        {
                                                ?>
                                                            <option value="<?php echo $user->userID; ?>" <?php echo $u == $user->userID ? "selected" : null; ?>><?php echo stripslashes($user->fullName); ?></option>
                                                <?php
                                                        }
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
                                            <select class="form-control" id="cohortSelect">
                                                <!-- To be populated dynamically based on selected user -->
                                            </select>

                                            <script>
                                                function populateCohortSelector(userID)
                                                {
                                                    const cohortSelect = $('#cohortSelect');
                                                    console.log('UserID: ' + userID);

                                                    cohortSelect.empty();

                                                    // Fetch cohorts dynamically
                                                    $.ajax({
                                                        url: "dashboards/loc/loc_get_cohort_select.php",
                                                        type: "GET",
                                                        data: {
                                                            userID: userID
                                                        },
                                                        success: function(data)
                                                        {
                                                            const cohorts = JSON.parse(data);
                                                            console.log(cohorts);
                                                            const selectedCohortID = <?php echo json_encode($c); ?>;

                                                            if (cohorts && cohorts.length > 0)
                                                            {
                                                                // Add default option
                                                                cohortSelect.append(`<option value="All" ` + (selectedCohortID === "All" ? "selected" : "") + `>All Cohorts</option>`);

                                                                // Populate with cohorts
                                                                cohorts.forEach(function (cohort)
                                                                {
                                                                    console.log(cohort);
                                                                    const selected = selectedCohortID == cohort.cohortID ? "selected" : "";
                                                                    cohortSelect.append(`<option value="${cohort.cohortID}" ${selected}>${cohort.cohortNumber}</option>`);
                                                                });
                                                            }
                                                            else
                                                            {
                                                                // Add No Available Cohorts
                                                                cohortSelect.append(`<option value="" selected disabled>No Cohorts Available</option>`);
                                                            }
                                                        },
                                                        error: function()
                                                        {
                                                            alert("Failed to load cohorts. Please try again.");
                                                        }
                                                    });
                                                }

                                                // Populate cohort selector on page load using logged in user ID for userID
                                                $(document).ready(function()
                                                {
                                                    const userID = <?php echo json_encode($u); ?>;
                                                    populateCohortSelector(userID);
                                                });

                                                $("#cohortSelect").change(function()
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
                                            <a href="#" class="btn btn-info btn-md mr-1 addTask"><i class="fas fa-plus fa-md" style="color: #ffffff;"></i>&nbsp; Add Task</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col row align-items-left">
                        <div class="col">
                            <div id="overallAttendanceShow" class="card bg-dark shadow-lg raise showing">
                                <div class="card-body">
                                    <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                                        <h4 style="color: #FFFFFF;">Overall Attendance</h4>
                                        <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $overallAttendance; ?></h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div id="retentionShow" class="card bg-dark shadow-lg raise">
                                <div class="card-body">
                                    <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                                        <h4 style="color: #FFFFFF;">Retention</h4>
                                        <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $retentionLearnersPercentage; ?></h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div id="withdrawalShow" class="card bg-dark shadow-lg raise">
                                <div class="card-body">
                                    <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                                        <h4 style="color: #FFFFFF;">Withdrawal</h4>
                                        <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $withdrawalLearnersPercentage; ?></h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div id="startILPsShow" class="card bg-dark shadow-lg raise">
                                <div class="card-body">
                                    <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                                        <h4 style="color: #FFFFFF;">Start ILPs</h4>
                                        <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $startILPsLearners; ?></h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div id="newStartsShow" class="card bg-dark shadow-lg raise">
                                <div class="card-body">
                                    <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                                        <h4 style="color: #FFFFFF;">New Starts</h4>
                                        <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $newStartsLearners; ?></h1>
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
                        <div id="overallAttendance" class="col-12">
                            <div class="card rounded">
                                <div class="card-body">
                                    <button id="overallAttendanceExport" class="btn btn-info btn-md mb-2">Export Data</button>
                                    <table id="overallAttendanceTable" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Cohort</th>
                                                <th>Total Learners</th>
                                                <th>Withdrawn</th>
                                                <th>Potential Risk</th>
                                                <th>At Risk</th>
                                                <th>Action Required</th>
                                                <th>Sporadic</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- To be poulated by DataTables AJAX call -->
                                        </tbody>
                                    </table>
                                    <form id="exportOverallAttendanceForm" action="dashboards/loc/export_overall_attendance.php" method="post" style="display: none;">
                                        <input type="hidden" name="conditions" value="<?php echo $conditions; ?>">
                                        <input type="hidden" name="searchValue" id="exportOverallAttendanceSearchValue">
                                    </form>
                                </div>
                            </div>
                        </div>

                        <script>
                            $(document).ready(function()
                            {
                                $('#overallAttendanceExport').on('click', function()
                                {
                                    var table = $('#overallAttendanceTable').DataTable();
                                    var searchValue = table.search();

                                    $('#exportOverallAttendanceSearchValue').value = searchValue;

                                    $('#exportOverallAttendanceForm').submit();
                                });
                            });
                        </script>

                        <div id="retention" class="col-12 hidden">
                            <div class="card rounded">
                                <div class="card-body">
                                    <button id="retentionExport" class="btn btn-info btn-md mb-2">Export Data</button>
                                    <table id="retentionTable" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Learner</th>
                                                <th>Status</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>Course</th>
                                                <th>Cohort</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- To be populated by DataTables AJAX call -->
                                        </tbody>
                                    </table>
                                    <form id="exportRetentionForm" action="dashboards/loc/export_retentions.php" method="post" style="display: none;">
                                        <input type="hidden" name="conditions" value="<?php echo $conditions; ?>">
                                        <input type="hidden" name="searchValue" id="exportRetentionSearchValue">
                                    </form>
                                </div>
                            </div>
                        </div>

                        <script>
                            $(document).ready(function()
                            {
                                $('#retentionExport').on('click', function()
                                {
                                    var table = $('#retentionTable').DataTable();
                                    var searchValue = table.search();

                                    $('#exportRetentionSearchValue').value = searchValue;

                                    $('#exportRetentionForm').submit();
                                });
                            });
                        </script>

                        <div id="withdrawal" class="col-12 hidden">
                            <div class="card rounded">
                                <div class="card-body">
                                    <button id="withdrawalExport" class="btn btn-info btn-md mb-2">Export Data</button>
                                    <table id="withdrawalTable" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Learner</th>
                                                <th>Status</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>Course</th>
                                                <th>Cohort</th>
                                                <th>Withdraw Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- To be populated by DataTables AJAX call -->
                                        </tbody>
                                    </table>
                                    <form id="exportWithdrawalForm" action="dashboards/loc/export_withdrawals.php" method="post" style="display: none;">
                                        <input type="hidden" name="conditions" value="<?php echo $conditions; ?>">
                                        <input type="hidden" name="searchValue" id="exportWithdrawalSearchValue">
                                    </form>
                                </div>
                            </div>
                        </div>

                        <script>
                            $(document).ready(function()
                            {
                                $('#withdrawalExport').on('click', function()
                                {
                                    var table = $('#withdrawalTable').DataTable();
                                    var searchValue = table.search();

                                    $('#exportWithdrawalSearchValue').value = searchValue;

                                    $('#exportWithdrawalForm').submit();
                                });
                            });
                        </script>

                        <div id="startILPs" class="col-12 hidden">
                            <div class="card rounded">
                                <div class="card-body">
                                    <button id="startILPsExport" class="btn btn-info btn-md mb-2">Export Data</button>
                                    <table id="startILPsTable" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Learner</th>
                                                <th>Status</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>Course</th>
                                                <th>Cohort</th>
                                                <th>Start Date</th>
                                                <th>LOC</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- To be populated by DataTables AJAX call -->
                                        </tbody>
                                    </table>
                                    <form id="exportStartILPsForm" action="dashboards/loc/export_start_ilps.php" method="post" style="display: none;">
                                        <input type="hidden" name="conditions" value="<?php echo $conditions; ?>">
                                        <input type="hidden" name="searchValue" id="exportStartILPsSearchValue">
                                    </form>
                                </div>
                            </div>
                        </div>

                        <script>
                            $(document).ready(function()
                            {
                                $('#startILPsExport').on('click', function()
                                {
                                    var table = $('#startILPsTable').DataTable();
                                    var searchValue = table.search();

                                    $('#exportStartILPsSearchValue').value = searchValue;

                                    $('#exportStartILPsForm').submit();
                                });
                            });
                        </script>

                        <div id="newStarts" class="col-12 hidden">
                            <div class="card rounded">
                                <div class="card-body">
                                    <button id="newStartsExport" class="btn btn-info btn-md mb-2">Export Data</button>
                                    <table id="newStartsTable" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Learner</th>
                                                <th>Status</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>Course</th>
                                                <th>Cohort</th>
                                                <th>Start Date</th>
                                                <th>LOC</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- To be populated by DataTables AJAX call -->
                                        </tbody>
                                    </table>
                                    <form id="exportNewStartsForm" action="dashboards/loc/export_new_starts.php" method="post" style="display: none;">
                                        <input type="hidden" name="conditions" value="<?php echo $conditions; ?>">
                                        <input type="hidden" name="searchValue" id="exportNewStartsSearchValue">
                                    </form>
                                </div>
                            </div>
                        </div>

                        <script>
                            $(document).ready(function()
                            {
                                $('#newStartsExport').on('click', function()
                                {
                                    var table = $('#newStartsTable').DataTable();
                                    var searchValue = table.search();

                                    $('#exportNewStartsSearchValue').value = searchValue;

                                    $('#exportNewStartsForm').submit();
                                });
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
                            $("#overallAttendanceShow").click(function() {
                                $("#overallAttendanceShow").addClass("showing");
                                $("#retentionShow").removeClass("showing");
                                $("#withdrawalShow").removeClass("showing");
                                $("#startILPsShow").removeClass("showing");
                                $("#newStartsShow").removeClass("showing");
                                $("#userTasksShow").removeClass("showing");

                                $("#overallAttendance").removeClass("hidden");
                                $("#retention").addClass("hidden");
                                $("#withdrawal").addClass("hidden");
                                $("#startILPs").addClass("hidden");
                                $("#newStarts").addClass("hidden");
                                $("#userTasks").addClass("hidden");
                            });

                            $("#retentionShow").click(function() {
                                $("#overallAttendanceShow").removeClass("showing");
                                $("#retentionShow").addClass("showing");
                                $("#withdrawalShow").removeClass("showing");
                                $("#startILPsShow").removeClass("showing");
                                $("#newStartsShow").removeClass("showing");
                                $("#userTasksShow").removeClass("showing");

                                $("#overallAttendance").addClass("hidden");
                                $("#retention").removeClass("hidden");
                                $("#withdrawal").addClass("hidden");
                                $("#startILPs").addClass("hidden");
                                $("#newStarts").addClass("hidden");
                                $("#userTasks").addClass("hidden");

                                if ($('#retentionTable_wrapper').length == 0)
                                {
                                    const conditions = <?php echo json_encode($conditions); ?>;

                                    $('#retentionTable').DataTable({
                                        "serverSide": true,
                                        "processing": true,
                                        "ajax": {
                                            "url": "dashboards/loc/loc_retentions_data.php",
                                            "type": "POST",
                                            "data": function(d)
                                                {
                                                    d.conditions = conditions;
                                                    d.searchValue = $('#retentionTable_filter input').val(); // Grab the search value dynamically
                                                }
                                        },
                                        "columns": [{
                                                "data": "Learner",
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
                                                "data": "Course",
                                                "orderable": true,
                                                "searchable": true
                                            },
                                            {
                                                "data": "Cohort",
                                                "orderable": true,
                                                "searchable": true
                                            }
                                        ],
                                        "order": [
                                            [0, 'asc']
                                        ],
                                        "displayLength": 25
                                    });
                                }

                                // Ensure the table is updated when the user types in the search box
                                $('#retentionTable_filter input').on('keyup', function() {
                                    $('#retentionTable').DataTable().ajax.reload(); // Reload the table data
                                });
                            });

                            $("#withdrawalShow").click(function() {
                                $("#overallAttendanceShow").removeClass("showing");
                                $("#retentionShow").removeClass("showing");
                                $("#withdrawalShow").addClass("showing");
                                $("#startILPsShow").removeClass("showing");
                                $("#newStartsShow").removeClass("showing");
                                $("#userTasksShow").removeClass("showing");

                                $("#overallAttendance").addClass("hidden");
                                $("#retention").addClass("hidden");
                                $("#withdrawal").removeClass("hidden");
                                $("#startILPs").addClass("hidden");
                                $("#newStarts").addClass("hidden");
                                $("#userTasks").addClass("hidden");
                                
                                if ($('#withdrawalTable_wrapper').length == 0)
                                {
                                    const conditions = <?php echo json_encode($conditions); ?>;

                                    $('#withdrawalTable').DataTable({
                                        "serverSide": true,
                                        "processing": true,
                                        "ajax": {
                                            "url": "dashboards/loc/loc_withdrawals_data.php",
                                            "type": "POST",
                                            "data": function(d)
                                                {
                                                    d.conditions = conditions;
                                                    d.searchValue = $('#withdrawalTable_filter input').val(); // Grab the search value dynamically
                                                }
                                        },
                                        "columns": [{
                                                "data": "Learner",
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
                                                "data": "Course",
                                                "orderable": true,
                                                "searchable": true
                                            },
                                            {
                                                "data": "Cohort",
                                                "orderable": true,
                                                "searchable": true
                                            },
                                            {
                                                "data": "WithdrawDate",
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

                                // Ensure the table is updated when the user types in the search box
                                $('#withdrawalTable_filter input').on('keyup', function() {
                                    $('#withdrawalTable').DataTable().ajax.reload(); // Reload the table data
                                });
                            });

                            $("#startILPsShow").click(function() {
                                $("#overallAttendanceShow").removeClass("showing");
                                $("#retentionShow").removeClass("showing");
                                $("#withdrawalShow").removeClass("showing");
                                $("#startILPsShow").addClass("showing");
                                $("#newStartsShow").removeClass("showing");
                                $("#userTasksShow").removeClass("showing");

                                $("#overallAttendance").addClass("hidden");
                                $("#retention").addClass("hidden");
                                $("#withdrawal").addClass("hidden");
                                $("#startILPs").removeClass("hidden");
                                $("#newStarts").addClass("hidden");
                                $("#userTasks").addClass("hidden");
                                
                                if ($('#startILPsTable_wrapper').length == 0)
                                {
                                    const conditions = <?php echo json_encode($conditions); ?>;

                                    $('#startILPsTable').DataTable({
                                        "serverSide": true,
                                        "processing": true,
                                        "ajax": {
                                            "url": "dashboards/loc/loc_start_ilps_data.php",
                                            "type": "POST",
                                            "data": function(d)
                                                {
                                                    d.conditions = conditions;
                                                    d.searchValue = $('#startILPsTable_filter input').val(); // Grab the search value dynamically
                                                }
                                        },
                                        "columns": [{
                                                "data": "Learner",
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
                                                "data": "Course",
                                                "orderable": true,
                                                "searchable": true
                                            },
                                            {
                                                "data": "Cohort",
                                                "orderable": true,
                                                "searchable": true
                                            },
                                            {
                                                "data": "StartDate",
                                                "orderable": true,
                                                "searchable": true
                                            },
                                            {
                                                "data": "LOC",
                                                "orderable": true,
                                                "searchable": true
                                            }
                                        ],
                                        "order": [
                                            [0, 'asc']
                                        ],
                                        "displayLength": 25
                                    });
                                }

                                // Ensure the table is updated when the user types in the search box
                                $('#startILPsTable_filter input').on('keyup', function() {
                                    $('#startILPsTable').DataTable().ajax.reload(); // Reload the table data
                                });
                            });

                            $("#newStartsShow").click(function() {
                                $("#overallAttendanceShow").removeClass("showing");
                                $("#retentionShow").removeClass("showing");
                                $("#withdrawalShow").removeClass("showing");
                                $("#startILPsShow").removeClass("showing");
                                $("#newStartsShow").addClass("showing");
                                $("#userTasksShow").removeClass("showing");

                                $("#overallAttendance").addClass("hidden");
                                $("#retention").addClass("hidden");
                                $("#withdrawal").addClass("hidden");
                                $("#startILPs").addClass("hidden");
                                $("#newStarts").removeClass("hidden");
                                $("#userTasks").addClass("hidden");
                                
                                if ($('#newStartsTable_wrapper').length == 0)
                                {
                                    const conditions = <?php echo json_encode($conditions); ?>;

                                    $('#newStartsTable').DataTable({
                                        "serverSide": true,
                                        "processing": true,
                                        "ajax": {
                                            "url": "dashboards/loc/loc_new_starts_data.php",
                                            "type": "POST",
                                            "data": function(d)
                                                {
                                                    d.conditions = conditions;
                                                    d.searchValue = $('#newStartsTable_filter input').val(); // Grab the search value dynamically
                                                }
                                        },
                                        "columns": [{
                                                "data": "Learner",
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
                                                "data": "Course",
                                                "orderable": true,
                                                "searchable": true
                                            },
                                            {
                                                "data": "Cohort",
                                                "orderable": true,
                                                "searchable": true
                                            },
                                            {
                                                "data": "StartDate",
                                                "orderable": true,
                                                "searchable": true
                                            },
                                            {
                                                "data": "LOC",
                                                "orderable": true,
                                                "searchable": true
                                            }
                                        ],
                                        "order": [
                                            [0, 'asc']
                                        ],
                                        "displayLength": 25
                                    });
                                }

                                // Ensure the table is updated when the user types in the search box
                                $('#newStartsTable_filter input').on('keyup', function() {
                                    $('#newStartsTable').DataTable().ajax.reload(); // Reload the table data
                                });
                            });

                            $("#userTasksShow").click(function() {
                                $("#overallAttendanceShow").removeClass("showing");
                                $("#retentionShow").removeClass("showing");
                                $("#withdrawalShow").removeClass("showing");
                                $("#startILPsShow").removeClass("showing");
                                $("#newStartsShow").removeClass("showing");
                                $("#userTasksShow").addClass("showing");

                                $("#overallAttendance").addClass("hidden");
                                $("#retention").addClass("hidden");
                                $("#withdrawal").addClass("hidden");
                                $("#startILPs").addClass("hidden");
                                $("#newStarts").addClass("hidden");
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

            $('#overallAttendanceTable').DataTable({
                "serverSide": true,
                "processing": true,
                "ajax": {
                    "url": "dashboards/loc/loc_overall_attendance_data.php",
                    "type": "POST",
                    "data": function(d)
                        {
                            d.conditions = conditions;
                            d.searchValue = $('#overallAttendanceTable_filter input').val(); // Grab the search value dynamically
                        }
                },
                "columns": [{
                        "data": "Cohort",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "TotalLearners",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "Withdrawn",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "PotentialRisk",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "AtRisk",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "ActionRequired",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "Sporadic",
                        "orderable": true,
                        "searchable": true
                    }
                ],
                "pageLength": 25
            });

            // Ensure the table is updated when the user types in the search box
            $('#overallAttendanceTable_filter input').on('keyup', function() {
                $('#overallAttendanceTable').DataTable().ajax.reload(); // Reload the table data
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
</body>

</html>