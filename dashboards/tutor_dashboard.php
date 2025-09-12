<?php

if ($tid != 'All') {
    $tutorCheck = "AND lec.staffID = '" . $tid . "'";
    $currentID = $tid;
} else if ($aul == 5) {
    $tutorCheck =  "AND lec.staffID = '" . $auid . "'";
    $currentID = $auid;
} else {
    $tutorCheck =  "";
}

//var_dump($tutorCheck);

$noCourseLearners = $scdb->get_results("SELECT leads.ID, leads.firstName, leads.lastName, leads.dateAdded 
    FROM leads 
    LEFT JOIN learner_eps_courses lec ON leads.ID = lec.learnerID 
    WHERE lec.learnerID IS NULL " . $tutorCheck . "
;");

//$tutorCheck

$noLoginLearners = $scdb->get_results("SELECT DISTINCT(lec.ID) as CID, leads.ID, leads.firstName, leads.lastName, leads.dateAdded, lec.courseID, lec.staffID 
    FROM leads 
    LEFT JOIN learner_accounts la ON leads.ID = la.learnerID 
    LEFT JOIN learner_eps_courses lec ON leads.ID = lec.learnerID 
    WHERE lec.learnerID IS NOT NULL 
    AND la.resetPassword = 1 
    AND la.active = 1 " . $tutorCheck . "
;");

$allTasks = $scdb->get_var("SELECT COUNT(*) FROM learner_tasks lt LEFT JOIN learner_eps_courses lec ON lt.learnerCourseID = lec.ID WHERE (lt.status = 1 OR lt.status = 2 OR lt.status = 3) " . $tutorCheck . ";");
$overdueTasks = $scdb->get_results("SELECT lt.* FROM learner_tasks lt LEFT JOIN learner_eps_courses lec ON lt.learnerCourseID = lec.ID WHERE lt.status = 1 " . $tutorCheck . ";");
$unmarkedTasks = $scdb->get_results("SELECT lt.* FROM learner_eps_submissions les LEFT JOIN learner_tasks lt ON les.learnerTaskID = lt.ID LEFT JOIN learner_eps_courses lec ON lt.learnerCourseID = lec.ID WHERE les.status <= 2 " . $tutorCheck . ";");

foreach ($overdueTasks as $key => $overdue) {
    if (!isTaskOverdue($overdue->ID)) {
        unset($overdueTasks[$key]);
    }
}

$overdueTaskCount = count($overdueTasks);
$unmarkedTaskCount = count($unmarkedTasks);

$activeLearners = $scdb->get_var("SELECT COUNT(ID) FROM leads;");
$courseLearners = $scdb->get_var("SELECT COUNT(leads.ID) 
    FROM leads 
    LEFT JOIN learner_eps_courses lec ON leads.ID = lec.learnerID 
    WHERE lec.learnerID IS NOT NULL " . $tutorCheck . "
;");

$noCoursePercent = round((count($noCourseLearners) / $activeLearners) * 100, 0);
$noLoginPercent = round((count($noLoginLearners) / $courseLearners) * 100, 0);
$overduePercent = round(($overdueTaskCount / $allTasks) * 100, 0);
$unmarkedPercent = round(($unmarkedTaskCount / $allTasks) * 100, 0);
?>
<div class="row">
    <div class="col-3">
        <div id="noCourseShow" class="card bg-dark shadow-lg raise showing">
            <div class="card-body">
                <div class="row">
                    <div class="col-4">
                        <canvas id="chartNoCourse"></canvas>
                    </div>
                    <div class="col-8">
                        <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                            <h4 style="color: #FFFFFF;">Learners not on course</h4>
                            <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo count($noCourseLearners); ?></h1>
                        </div>
                    </div>
                </div>
                <div class="chartCenter"><?php echo $noCoursePercent; ?>%</div>
            </div>
        </div>
    </div>
    <div class="col-3">
        <div id="noLoginShow" class="card bg-dark shadow-lg raise">
            <div class="card-body">
                <div class="row">
                    <div class="col-4">
                        <canvas id="chartNoLogin"></canvas>
                    </div>
                    <div class="col-8">
                        <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                            <h4 style="color: #FFFFFF;">Learners not logged in</h4>
                            <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo count($noLoginLearners); ?></h1>
                        </div>
                    </div>
                </div>
                <div class="chartCenter"><?php echo $noLoginPercent; ?>%</div>
            </div>
        </div>
    </div>
    <div class="col-3">
        <div id="overdueShow" class="card bg-dark shadow-lg raise">
            <div class="card-body">
                <div class="row">
                    <div class="col-4">
                        <canvas id="chartOverdue"></canvas>
                    </div>
                    <div class="col-8">
                        <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                            <h4 style="color: #FFFFFF;">Overdue tasks</h4>
                            <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $overdueTaskCount; ?></h1>
                        </div>
                    </div>
                </div>
                <div class="chartCenter"><?php echo $overduePercent; ?>%</div>
            </div>
        </div>
    </div>
    <div class="col-3">
        <div id="unmarkedShow" class="card bg-dark shadow-lg raise">
            <div class="card-body">
                <div class="row">
                    <div class="col-4">
                        <canvas id="chartUnmarked"></canvas>
                    </div>
                    <div class="col-8">
                        <div class="row d-flex flex-column justify-content-center h-100 pl-2">
                            <h4 style="color: #FFFFFF;">Unmarked Submissions</h4>
                            <h1 style="font-weight: 800; font-size: 50px; color: #FFFFFF;"><?php echo $unmarkedTaskCount; ?></h1>
                        </div>
                    </div>
                </div>
                <div class="chartCenter"><?php echo $unmarkedPercent; ?>%</div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div id="noCourse" class="col-12">
        <div class="card rounded">
            <div class="card-body">
                <table id="noCourseTable" class="table display table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Learner</th>
                            <th>Created On</th>
                            <th>Tools</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($noCourseLearners as $learner) {
                        ?>
                            <tr>
                                <td><?php echo $learner->firstName . " " . $learner->lastName; ?></td>
                                <td><?php echo date("jS F \a\\t H:i", strtotime($learner->dateAdded)); ?></td>
                                <td align="center">
                                    <a href="get-learner.php?id=<?php echo $learner->ID; ?>"><i class="fas fa-search fa-lg"></i></a>
                                </td>
                            </tr>
                        <?php
                        }

                        if (count($noCourseLearners) == 0) {
                        ?>
                            <tr>
                                <td class="text-center" colspan="3">There are no learners currently waiting to be placed on a course.</td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="noLogin" class="col-12 hidden">
        <div class="card rounded">
            <div class="card-body">
                <table id="noCourseTable" class="table display table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Learner</th>
                            <th>Course</th>
                            <th>Tutor</th>
                            <th>Created On</th>
                            <th>Tools</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($noLoginLearners as $learner) {
                            $course = $scdb->get_row("SELECT * FROM eps_courses WHERE ID = '" . $learner->courseID . "';")->courseName;
                            $staff = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $learner->staffID . "';");
                        ?>
                            <tr>
                                <td><?php echo $learner->firstName . " " . $learner->lastName; ?></td>
                                <td><?php echo $course; ?></td>
                                <td><?php echo isset($staff) ? $staff->firstName . " " . $staff->lastName : "No Tutor"; ?></td>
                                <td><?php echo date("jS F \a\\t H:i", strtotime($learner->dateAdded)); ?></td>
                                <td align="center">
                                    <a href="view-learner-overview.php?cid=<?php echo $learner->CID; ?>"><i class="fas fa-search fa-lg"></i></a>
                                </td>
                            </tr>
                        <?php
                        }

                        if (count($noLoginLearners) == 0) {
                        ?>
                            <tr>
                                <td class="text-center" colspan="5">There are no learners<?php echo isset($_GET['tid']) ? " for this tutor" : null; ?> yet to login for the first time.</td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="overdue" class="col-12 hidden">
        <div class="card rounded">
            <div class="card-body">
                <table id="noCourseTable" class="table display table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Learner</th>
                            <th>Course</th>
                            <th>Tutor</th>
                            <th>Overdue Since</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($overdueTasks as $task) {
                            $learnerName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM leads WHERE ID = '" . $task->learnerID . "';");
                            $title = "<a href='view-learner-overview.php?cid=" . $task->learnerCourseID . "'>" . $learnerName . "</a>";

                            $deadline = getTaskDeadline($task->ID);
                            $course = $scdb->get_row("SELECT * FROM eps_courses WHERE ID = '" . $task->courseID . "';")->courseName;
                            $taskName = $scdb->get_var("SELECT name FROM eps_tasks WHERE ID = '" . $task->taskID . "';");

                            $staffID = $scdb->get_var("SELECT staffID FROM learner_eps_courses WHERE ID = '" . $task->learnerCourseID . "';");
                            $staff = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $staffID . "';");
                        ?>
                            <tr>
                                <td><?php echo $title; ?></td>
                                <td><?php echo $course; ?></td>
                                <td><?php echo isset($staff) ? $staff->firstName . " " . $staff->lastName : "No Tutor"; ?></td>
                                <td><?php echo $deadline; ?></td>
                            </tr>
                        <?php
                        }

                        if ($overdueTaskCount == 0) {
                        ?>
                            <tr>
                                <td class="text-center" colspan="5">There are no learners<?php echo isset($_GET['tid']) ? " for this tutor" : null; ?> with overdue tasks.</td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="unmarked" class="col-12 hidden">
        <div class="card rounded">
            <div class="card-body">
                <table id="noCourseTable" class="table display table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Learner</th>
                            <th>Course</th>
                            <th>Task</th>
                            <th>Tutor</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($unmarkedTasks as $task) {
                            $learnerName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM leads WHERE ID = '" . $task->learnerID . "';");
                            $title = "<a href='view-learner-overview.php?cid=" . $task->learnerCourseID . "'>" . $learnerName . "</a>";
                            $taskName = $scdb->get_var("SELECT name FROM eps_tasks WHERE ID = '" . $task->taskID . "';");

                            $course = $scdb->get_row("SELECT * FROM eps_courses WHERE ID = '" . $task->courseID . "';")->courseName;
                            $staffID = $scdb->get_var("SELECT staffID FROM learner_eps_courses WHERE ID = '" . $task->learnerCourseID . "';");
                            $staff = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $staffID . "';");
                        ?>
                            <tr>
                                <td><?php echo $title; ?></td>
                                <td><?php echo $course; ?></td>
                                <td><?php echo $taskName; ?></td>
                                <td><?php echo isset($staff) ? $staff->firstName . " " . $staff->lastName : "No Tutor"; ?></td>
                            </tr>
                        <?php
                        }

                        if ($unmarkedTaskCount == 0) {
                        ?>
                            <tr>
                                <td class="text-center" colspan="4">There are no learners<?php echo isset($_GET['tid']) ? " for this tutor" : null; ?> with work waiting to be marked.</td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        $("#noCourseShow").click(function() {
            $("#noCourseShow").addClass("showing");
            $("#noLoginShow").removeClass("showing");
            $("#overdueShow").removeClass("showing");
            $("#unmarkedShow").removeClass("showing");

            $("#noCourse").removeClass("hidden");
            $("#noLogin").addClass("hidden");
            $("#overdue").addClass("hidden");
            $("#unmarked").addClass("hidden");
        });

        $("#noLoginShow").click(function() {
            $("#noCourseShow").removeClass("showing");
            $("#noLoginShow").addClass("showing");
            $("#overdueShow").removeClass("showing");
            $("#unmarkedShow").removeClass("showing");

            $("#noCourse").addClass("hidden");
            $("#noLogin").removeClass("hidden");
            $("#overdue").addClass("hidden");
            $("#unmarked").addClass("hidden");
        });

        $("#overdueShow").click(function() {
            $("#noCourseShow").removeClass("showing");
            $("#noLoginShow").removeClass("showing");
            $("#overdueShow").addClass("showing");
            $("#unmarkedShow").removeClass("showing");

            $("#noCourse").addClass("hidden");
            $("#noLogin").addClass("hidden");
            $("#overdue").removeClass("hidden");
            $("#unmarked").addClass("hidden");
        });

        $("#unmarkedShow").click(function() {
            $("#noCourseShow").removeClass("showing");
            $("#noLoginShow").removeClass("showing");
            $("#overdueShow").removeClass("showing");
            $("#unmarkedShow").addClass("showing");

            $("#noCourse").addClass("hidden");
            $("#noLogin").addClass("hidden");
            $("#overdue").addClass("hidden");
            $("#unmarked").removeClass("hidden");
        });
    </script>
</div>