<?php
include 'load.php';

// VARIABLES FOR PROGRESSIONS DASHBOARD BELOW

// All variables which rely on a dropdown selection
$u = isset($_GET['u']) ? $_GET['u'] : $auid; // Selected Careers Coach
$c = isset($_GET['c']) ? $_GET['c'] : 'All'; // Selected Cohort

if ($u != 'All')
{
    // SQL conditions which are reliant on the selected user ID
    $andUser = " AND ccc.userID = '" . $u . "'";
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
$allLearners = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM careers_coach_cohorts AS ccc LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID WHERE cc.active = 1 " . $conditions . ";");
$progressionsLearners = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM careers_coach_cohorts AS ccc LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID WHERE cc.active = 1 " . $conditions . ";");
$overallAttendance = $scdb->get_var("SELECT COUNT(DISTINCT cc.ID) FROM careers_coach_cohorts AS ccc LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID WHERE cc.active = 1 " . $conditions . ";");
$potentialRiskLearners = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM careers_coach_cohorts AS ccc LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID LEFT JOIN flags AS f ON lc.learnerID = f.subjectID WHERE cc.active = 1 AND flagType = 3 " . $conditions . ";");
$sporadicLearners = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM careers_coach_cohorts AS ccc LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID LEFT JOIN flags AS f ON lc.learnerID = f.subjectID WHERE cc.active = 1 AND flagType = 6 " . $conditions . ";");
$atRiskLearners = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM careers_coach_cohorts AS ccc LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID LEFT JOIN flags AS f ON lc.learnerID = f.subjectID WHERE cc.active = 1 AND flagType = 4 " . $conditions . ";");
$actionRequiredLearners = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM careers_coach_cohorts AS ccc LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID LEFT JOIN flags AS f ON lc.learnerID = f.subjectID WHERE cc.active = 1 AND flagType = 5 " . $conditions . ";");
$retentionLearnersCount = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM careers_coach_cohorts AS ccc LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID LEFT JOIN cohort_aims_results AS car ON (cc.ID = car.cohortID AND lc.learnerID = car.learnerID) WHERE cc.active = 1 AND car.compStatus NOT IN (3,6) AND DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%Y-%m-%d') <= CURDATE() " . $conditions . ";");
$withdrawalLearnersCount = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM careers_coach_cohorts AS ccc LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID LEFT JOIN cohort_aims_results AS car ON (cc.ID = car.cohortID AND lc.learnerID = car.learnerID) WHERE cc.active = 1 AND car.compStatus IN (3,6) AND DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%Y-%m-%d') <= CURDATE() " . $conditions . ";");
$totalLearnersCount = $scdb->get_var("SELECT COUNT(DISTINCT lc.learnerID) FROM careers_coach_cohorts AS ccc LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID LEFT JOIN learner_courses AS lc ON cc.ID = lc.cohortID LEFT JOIN cohort_aims_results AS car ON (cc.ID = car.cohortID AND lc.learnerID = car.learnerID) WHERE cc.active = 1 AND DATE_FORMAT(FROM_UNIXTIME(car.startDate), '%Y-%m-%d') <= CURDATE() " . $conditions . ";");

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
                                                        if (in_array(29, $userDepts))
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
                                                        url: "get_progressions_cohort_select.php",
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
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col row align-items-left">
                        <div class="col">
                            <div id="allLearnersShow" class="card bg-dark shadow-lg raise showing">
                                <div class="card-body">
                                    <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                                        <h4 style="color: #FFFFFF;">All Learners</h4>
                                        <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $allLearners; ?></h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="col">
                            <div id="tbcShow" class="card bg-dark shadow-lg raise">
                                <div class="card-body">
                                    <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                                        <h4 style="color: #FFFFFF;">TBC</h4>
                                        <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo 0; ?></h1>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        <div class="col">
                            <div id="progressionsShow" class="card bg-dark shadow-lg raise">
                                <div class="card-body">
                                    <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                                        <h4 style="color: #FFFFFF;">Progressions</h4>
                                        <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $progressionsLearners; ?></h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div id="overallAttendanceShow" class="card bg-dark shadow-lg raise">
                                <div class="card-body">
                                    <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                                        <h4 style="color: #FFFFFF;">Overall Attendance</h4>
                                        <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $overallAttendance; ?></h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div id="potSporShow" class="card bg-dark shadow-lg raise">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6 d-flex flex-column justify-content-center h-100" style="border-right: 2px solid #FFFFFF; height: 100%; padding-left: 0px;">
                                            <h4 style="color: #FFFFFF;">Potential</h4>
                                            <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $potentialRiskLearners; ?></h1>
                                        </div>
                                        <div class="col-6 d-flex flex-column justify-content-center h-100" style="padding-right: 0px;">
                                            <h4 style="color: #FFFFFF;">Sporadic</h4>
                                            <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $sporadicLearners; ?></h1>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div id="riskActionShow" class="card bg-dark shadow-lg raise">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6 d-flex flex-column justify-content-center h-100" style="border-right: 2px solid #FFFFFF; height: 100%; padding-left: 0px;">
                                            <h4 style="color: #FFFFFF;">At Risk</h4>
                                            <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $atRiskLearners; ?></h1>
                                        </div>
                                        <div class="col-6 d-flex flex-column justify-content-center h-100" style="padding-right: 0px;">
                                            <h4 style="color: #FFFFFF;">Action</h4>
                                            <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $actionRequiredLearners; ?></h1>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div id="retWithShow" class="card bg-dark shadow-lg raise">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6 d-flex flex-column justify-content-center h-100" style="border-right: 2px solid #FFFFFF; height: 100%; padding-left: 0px;">
                                            <h4 style="color: #FFFFFF;">Retention</h4>
                                            <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $retentionLearnersPercentage; ?></h1>
                                        </div>
                                        <div class="col-6 d-flex flex-column justify-content-center h-100" style="padding-right: 0px;">
                                            <h4 style="color: #FFFFFF;">Withdrawal</h4>
                                            <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $withdrawalLearnersPercentage; ?></h1>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div id="allLearners" class="col-12">
                            <div class="card rounded">
                                <div class="card-body">
                                    <table id="allLearnersTable" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Learner</th>
                                                <th>Status</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>Cohort</th>
                                                <th>Course</th>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>LLDD</th>
                                                <th>Employment Status</th>
                                                <th>M2 Claimed</th>
                                                <th>M3 Claimed</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- To be poulated by DataTables AJAX call -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div id="progressions" class="col-12 hidden">
                            <div class="card rounded">
                                <div class="card-body">
                                    <table id="progressionsTable" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Learner</th>
                                                <th>Status</th>
                                                <th>Email</th>
                                                <th>Tel</th>
                                                <th>CV Uploaded</th>
                                                <th>Has Progression</th>
                                                <th>M2 Claimed</th>
                                                <th>M2 Claim Date</th>
                                                <th>M3 Claimed</th>
                                                <th>M3 Claim Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- To be poulated by DataTables AJAX call -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div id="overallAttendance" class="col-12 hidden">
                            <div class="card rounded">
                                <div class="card-body">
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
                                </div>
                            </div>
                        </div>

                        <div id="potSpor" class="col-12 hidden">
                            <ul class="nav nav-tabs customtab ml-3" role="tablist" id="tab1">
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#potential" role="tab">
                                        <span class="hidden-xs-down">Potential Risk</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#sporadic" id="sporadicTab" role="tab">
                                        <span class="hidden-xs-down">Sporadic</span>
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane" id="potential" role="tabpanel">
                                    <?php include('progressions_potential_risk.php'); ?>
                                </div>
                                <div class="tab-pane" id="sporadic" role="tabpanel">
                                    <?php include('progressions_sporadic.php'); ?>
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

                        <div id="riskAction" class="col-12 hidden">
                            <ul class="nav nav-tabs customtab ml-3" role="tablist" id="tab2">
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#atRisk" role="tab">
                                        <span class="hidden-xs-down">At Risk</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#actionRequired" id="actionTab" role="tab">
                                        <span class="hidden-xs-down">Action Required</span>
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane" id="atRisk" role="tabpanel">
                                    <?php include('progressions_at_risk.php'); ?>
                                </div>
                                <div class="tab-pane" id="actionRequired" role="tabpanel">
                                    <?php include('progressions_action_required.php'); ?>
                                </div>
                            </div>
                        </div>

                        <script>
                            $(document).ready(function() {
                                $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
                                    localStorage.setItem('activeTab', $(e.target).attr('href'));
                                });
                                let found = false;
                                Array.from(document.getElementById("tab2").getElementsByTagName('li')).forEach((element) => {
                                    if ("#" + element.getElementsByTagName('a')[0].href.split("#")[1] == localStorage.getItem("activeTab")) {
                                        $('#tab2 a[href="#' + element.getElementsByTagName('a')[0].href.split("#")[1] + '"]').tab('show');
                                        found = true;
                                    }
                                });
                                if (!found) {
                                    var activeTab = document.getElementById("tab2").getElementsByTagName('li')[0].getElementsByTagName('a')[0];
                                    if (activeTab) {
                                        $('#tab2 a[href="#' + activeTab.href.split("#")[1] + '"]').tab('show');
                                    }
                                }
                            });
                        </script>

                        <div id="retWith" class="col-12 hidden">
                            <ul class="nav nav-tabs customtab ml-3" role="tablist" id="tab3">
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#retention" role="tab">
                                        <span class="hidden-xs-down">Retentions</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#withdrawal" id="withdrawalTab" role="tab">
                                        <span class="hidden-xs-down">Withdrawals</span>
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane" id="retention" role="tabpanel">
                                    <?php include('progressions_retention.php'); ?>
                                </div>
                                <div class="tab-pane" id="withdrawal" role="tabpanel">
                                    <?php include('progressions_withdrawal.php'); ?>
                                </div>
                            </div>
                        </div>

                        <script>
                            $(document).ready(function() {
                                $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
                                    localStorage.setItem('activeTab', $(e.target).attr('href'));
                                });
                                let found = false;
                                Array.from(document.getElementById("tab3").getElementsByTagName('li')).forEach((element) => {
                                    if ("#" + element.getElementsByTagName('a')[0].href.split("#")[1] == localStorage.getItem("activeTab")) {
                                        $('#tab3 a[href="#' + element.getElementsByTagName('a')[0].href.split("#")[1] + '"]').tab('show');
                                        found = true;
                                    }
                                });
                                if (!found) {
                                    var activeTab = document.getElementById("tab3").getElementsByTagName('li')[0].getElementsByTagName('a')[0];
                                    if (activeTab) {
                                        $('#tab3 a[href="#' + activeTab.href.split("#")[1] + '"]').tab('show');
                                    }
                                }
                            });
                        </script>

                        <script>
                            $("#allLearnersShow").click(function() {
                                $("#allLearnersShow").addClass("showing");
                                $("#progressionsShow").removeClass("showing");
                                $("#overallAttendanceShow").removeClass("showing");
                                $("#potSporShow").removeClass("showing");
                                $("#riskActionShow").removeClass("showing");
                                $("#retWithShow").removeClass("showing");

                                $("#allLearners").removeClass("hidden");
                                $("#progressions").addClass("hidden");
                                $("#overallAttendance").addClass("hidden");
                                $("#potSpor").addClass("hidden");
                                $("#riskAction").addClass("hidden");
                                $("#retWith").addClass("hidden");
                            });

                            $("#progressionsShow").click(function() {
                                $("#allLearnersShow").removeClass("showing");
                                $("#progressionsShow").addClass("showing");
                                $("#overallAttendanceShow").removeClass("showing");
                                $("#potSporShow").removeClass("showing");
                                $("#riskActionShow").removeClass("showing");
                                $("#retWithShow").removeClass("showing");

                                $("#allLearners").addClass("hidden");
                                $("#progressions").removeClass("hidden");
                                $("#overallAttendance").addClass("hidden");
                                $("#potSpor").addClass("hidden");
                                $("#riskAction").addClass("hidden");
                                $("#retWith").addClass("hidden");
                                
                                if ($('#progressionsTable_wrapper').length == 0)
                                {
                                    $(function() {
                                        const conditions = <?php echo json_encode($conditions); ?>;

                                        $('#progressionsTable').DataTable({
                                            "serverSide": true,
                                            "processing": true,
                                            "ajax": {
                                                "url": "progressions_progressions_data.php",
                                                "type": "POST",
                                                "data": function(d)
                                                    {
                                                        d.conditions = conditions;
                                                        d.searchValue = $('#progressionsTable_filter input').val(); // Grab the search value dynamically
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
                                                    "data": "CVUploaded",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "HasProgression",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "M2Claimed",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "M2ClaimDate",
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
                                                    "data": "M3Claimed",
                                                    "orderable": true,
                                                    "searchable": true
                                                },
                                                {
                                                    "data": "M3ClaimDate",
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
                                    $('#progressionsTable_filter input').on('keyup', function() {
                                        $('#progressionsTable').DataTable().ajax.reload(); // Reload the table data
                                    });
                                }
                            });

                            $("#overallAttendanceShow").click(function() {
                                $("#allLearnersShow").removeClass("showing");
                                $("#progressionsShow").removeClass("showing");
                                $("#overallAttendanceShow").addClass("showing");
                                $("#potSporShow").removeClass("showing");
                                $("#riskActionShow").removeClass("showing");
                                $("#retWithShow").removeClass("showing");

                                $("#allLearners").addClass("hidden");
                                $("#progressions").addClass("hidden");
                                $("#overallAttendance").removeClass("hidden");
                                $("#potSpor").addClass("hidden");
                                $("#riskAction").addClass("hidden");
                                $("#retWith").addClass("hidden");
                                
                                if ($('#overallAttendanceTable_wrapper').length == 0)
                                {
                                    $(function() {
                                        const conditions = <?php echo json_encode($conditions); ?>;

                                        $('#overallAttendanceTable').DataTable({
                                            "serverSide": true,
                                            "processing": true,
                                            "ajax": {
                                                "url": "overall_attendance_progressions_data.php",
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
                                    });

                                    // Ensure the table is updated when the user types in the search box
                                    $('#overallAttendanceTable_filter input').on('keyup', function() {
                                        $('#overallAttendanceTable').DataTable().ajax.reload(); // Reload the table data
                                    });
                                }
                            });

                            $("#potSporShow").click(function() {
                                $("#allLearnersShow").removeClass("showing");
                                $("#progressionsShow").removeClass("showing");
                                $("#overallAttendanceShow").removeClass("showing");
                                $("#potSporShow").addClass("showing");
                                $("#riskActionShow").removeClass("showing");
                                $("#retWithShow").removeClass("showing");

                                $("#allLearners").addClass("hidden");
                                $("#progressions").addClass("hidden");
                                $("#overallAttendance").addClass("hidden");
                                $("#potSpor").removeClass("hidden");
                                $("#riskAction").addClass("hidden");
                                $("#retWith").addClass("hidden");
                            });

                            $("#riskActionShow").click(function() {
                                $("#allLearnersShow").removeClass("showing");
                                $("#progressionsShow").removeClass("showing");
                                $("#overallAttendanceShow").removeClass("showing");
                                $("#potSporShow").removeClass("showing");
                                $("#riskActionShow").addClass("showing");
                                $("#retWithShow").removeClass("showing");

                                $("#allLearners").addClass("hidden");
                                $("#progressions").addClass("hidden");
                                $("#overallAttendance").addClass("hidden");
                                $("#potSpor").addClass("hidden");
                                $("#riskAction").removeClass("hidden");
                                $("#retWith").addClass("hidden");
                            });

                            $("#retWithShow").click(function() {
                                $("#allLearnersShow").removeClass("showing");
                                $("#progressionsShow").removeClass("showing");
                                $("#overallAttendanceShow").removeClass("showing");
                                $("#potSporShow").removeClass("showing");
                                $("#riskActionShow").removeClass("showing");
                                $("#retWithShow").addClass("showing");

                                $("#allLearners").addClass("hidden");
                                $("#progressions").addClass("hidden");
                                $("#overallAttendance").addClass("hidden");
                                $("#potSpor").addClass("hidden");
                                $("#riskAction").addClass("hidden");
                                $("#retWith").removeClass("hidden");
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

            $('#allLearnersTable').DataTable({
                "serverSide": true,
                "processing": true,
                "ajax": {
                    "url": "all_learners_progressions_data.php",
                    "type": "POST",
                    "data": function(d)
                        {
                            d.conditions = conditions;
                            d.searchValue = $('#allLearnersTable_filter input').val(); // Grab the search value dynamically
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
                    },{
                        "data": "Cohort",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "Course",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "StartDate",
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
                        "data": "EndDate",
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
                        "data": "LLDD",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "EmploymentStatus",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "M2Claimed",
                        "orderable": true,
                        "searchable": true
                    },
                    {
                        "data": "M3Claimed",
                        "orderable": true,
                        "searchable": true
                    }
                ],
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25
            });

            // Ensure the table is updated when the user types in the search box
            $('#allLearnersTable_filter input').on('keyup', function() {
                $('#allLearnersTable').DataTable().ajax.reload(); // Reload the table data
            });
        });
    </script>
</body>

</html>