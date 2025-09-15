<?php
error_reporting(E_ALL);
// ini_set("display_errors", 1);
include 'load.php';
include 'inc/simple-table.php';

$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;
$course = $scdb->get_row("SELECT * FROM eps_courses WHERE ID = '" . $cid . "';");

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['submitLearners']) 
{
    $learnerIDs = isset($_POST['learnerIDs']) ? $_POST['learnerIDs'] : [];
    $startDates = isset($_POST['startDates']) ? $_POST['startDates'] : [];
    $endDates = isset($_POST['endDates']) ? $_POST['endDates'] : [];
    $cohorts = isset($_POST['cohorts']) ? $_POST['cohorts'] : [];
    $tutors = isset($_POST['tutors']) ? $_POST['tutors'] : [];
    $otjHours = isset($_POST['otjHours']) ? $_POST['otjHours'] : [];

    foreach ($learnerIDs as $key => $learnerID)
    {
        $startDate = $startDates[$key];
        $endDate = $endDates[$key];
        $otjHour = $otjHours[$key];
        $cohort = $cohorts[$key] != "" ? $cohorts[$key] : 0;
        $tutor = $tutors[$key] != "" ? $tutors[$key] : 0;

        $scdb->insert('learner_eps_courses', 
        [
            'learnerID' => $learnerID,
            'courseID' => $course->ID,
            'cohortID' => $cohort,
            'progress' => 0,
            'staffID' => $tutor,
            'start_date' => strtotime($startDate),
            'end_date' => strtotime($endDate),
            'otjHours' => $otjHour,
            'status' => 1
        ]);

        $learnerCourseID = $scdb->getInsert_Id();

        $modules = $scdb->get_results("SELECT * FROM eps_course_modules WHERE courseID = '" . $course->ID . "';");
        foreach ($modules as $module)
        {
            $scdb->insert('learner_modules', 
            [
                'learnerID' => $learnerID,
                'courseID' => $course->ID,
                'learnerCourseID' => $learnerCourseID,
                'moduleID' => $module->moduleID,
                'start' => strtotime($startDate) + ($module->revealDelay * 86400),
                'prerequisite' => $module->revealModule
            ]);

            $moduleDetails = $scdb->get_row("SELECT * FROM eps_modules WHERE ID = '" . $module->moduleID . "';");
            $tasks = $scdb->get_results("SELECT * FROM module_tasks WHERE moduleID = '" . $module->moduleID . "';");
            $moduleDeadline = $moduleDetails->length != 0 ? strtotime($startDate) + (($module->revealDelay + $moduleDetails->length) * 86400) : "No Deadline";
            foreach ($tasks as $task)
            {
                $deadline = $task->deadline != 0 ? strtotime($startDate) + (($module->revealDelay + $task->deadline) * 86400) : $moduleDeadline;
                $inserted = $scdb->insert('learner_tasks', 
                [
                    'learnerID' => $learnerID,
                    'courseID' => $course->ID,
                    'learnerCourseID' => $learnerCourseID,
                    'taskID' => $task->taskID,
                    'moduleID' => $module->moduleID,
                    'deadlineType' => "Custom",
                    'deadline' => $deadline,
                    'status' => 1
                ]);

                $learnerTaskID = $scdb->getInsert_Id();

                $criteriaTasks = $scdb->get_results("SELECT criteriaID FROM eps_course_criteria c LEFT JOIN eps_course_criteria_tasks ct ON c.ID = ct.criteriaID WHERE c.courseID = '" . $course->ID . "' AND ct.taskID = '" . $task->taskID . "';");
                foreach ($criteriaTasks as $criteriaTask)
                {
                    $inserted = $scdb->insert('learner_eps_criteria_tasks', 
                    [
                        'learnerID' => $learnerID,
                        'learnerTaskID' => $learnerTaskID,
                        'criteriaID' => $criteriaTask->criteriaID
                    ]);
                }
            }
        }

        $criterias = $scdb->get_results("SELECT ID FROM eps_course_criteria WHERE courseID = '" . $course->ID . "' ORDER BY ID ASC;");
        foreach ($criterias as $criteria)
        {
            $scdb->insert('learner_criteria', 
            [
                'courseID' => $course->ID,
                'learnerCourseID' => $learnerCourseID,
                'learnerID' => $learnerID,
                'criteriaID' => $criteria->ID,
                'observationID' => 0,
                'status' => 0
            ]);
        }
    }

	$message = 'Added learner to course!';

	header("Location: view-eps-course.php?ccid=" . $course->ID . "&message=$message");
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
		<p class="loader__label">Enrol Learners</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Enrol Learners");
                close_breadcrumbs();
            ?>

			<div class="row">
				<div class="col-7">
                    <?php
                        $table = new simpleTable("enrolLearners");

                        $table->setHeaders(["Name", "Email", "Status", "Last Update"]);
                        $table->setQuery("SELECT 
                                l.ID, 
                                l.firstName, 
                                l.lastName, 
                                l.emailAddress, 
                                l.status, 
                                l.statusUpdate 
                            FROM leads l 
                            WHERE l.active = 1
                            AND NOT EXISTS (SELECT 1 FROM learner_eps_courses lec WHERE lec.learnerID = l.ID AND lec.courseID = '" . $cid . "');
                        ;");

                        $table->setPageControl();
                        $table->setLengthControl();
                        $table->setSearchable();
                        $table->setFullSort();
                        $table->setSort(3, "DESC");
                        $table->setEmptyText("There are no learners that match your criteria");
                        $table->setLengthControlText("Learner");
                        $table->setLengthOptions([0, 10, 25, 50, 100]);
                        $table->setRowSelect();
                        $table->setRowSelectButtons(
                        [
                            (object)
                            [
                                "title" => "Enrol Learners",
                                "style" => "success",
                                "filePath" => "inc/enrol-learner.js"
                            ]
                        ]);

                        $table->setMappings(function ($record) use ($scdb)
                        {
                            $status = $scdb->get_var("SELECT status FROM status WHERE ID = '" . $record->status . "';");
                            $lastUpdate = strtotime($record->statusUpdate);
                            $formattedUpdate = date("jS M Y", $lastUpdate);

                            $title = "<a href='get-learner.php?id=" . $record->ID . "'>" . $record->firstName . " " . $record->lastName . "</a>";

                            return [
                                [$title, $record->emailAddress, $status, $formattedUpdate],
                                [$record->firstName . " " . $record->lastName, $record->emailAddress, $status, $lastUpdate]
                            ];
                        });

                        $table->buildTable();
                    ?>
				</div>
                <div class="col-5">
                    <form class="card" method="POST">
                        <div class="card-body">
                            <h4 class="card-title section_title">Enrolling learners</h4>
                            <hr class="mt-2 mb-0">
                            <div class="row py-2" id="noLearners">
                                <div class="col-12 d-flex justify-content-center">You are not currently enrolling any learners</div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2 hidden" id="someLearners">
                                <div class="col-8 d-flex align-items-center"><strong>Synchronise Learners:</strong></div>
                                <div class="col-4"><button type="button" class="btn btn-block btn-success" id="syncLearners">Synchronise</button></div>
                            </div>
                            <hr class="my-0 hidden">
                            <div id="enrollingLearners">
                                
                            </div>
                            <div id="template" class="hidden">
                                <input id="templateDate" value="<?= date("Y-m-d"); ?>">
                                <?php
                                    $cohorts = $scdb->get_results("SELECT * FROM eps_course_cohorts WHERE courseID = '" . $cid . "' AND active = 1;");
                                    foreach ($cohorts as $cohort)
                                    {
                                ?>
                                        <option class="templateCohorts" value="<?= $cohort->ID; ?>"><?= $cohort->name; ?></option>
                                <?php
                                    }
                                    
                                    $tutors = $scdb->get_results("SELECT * FROM admin_users;");
                                    foreach ($tutors as $tutor)
                                    {
                                ?>
                                        <option class="templateTutors" value="<?= $tutor->userID; ?>"><?= $tutor->firstName . " " . $tutor->lastName; ?></option>
                                <?php
                                    }
                                ?>
                            </div>
                            <button type="submit" name="submitLearners" value="submitLearners" class="btn btn-md btn-success mt-2">Submit Learners</button>
                        </div>
                    </form>
                </div>
			</div>
		</div>
	</div>

    <script>
        $(document).on("click", ".cancelLearner", function ()
        {
            $(this).parent().parent().next().remove();
            $(this).parent().parent().remove();

            if ($(".cancelLearner").length == 0)
            {
                $("#noLearners").next().removeClass("hidden");
                $("#noLearners").removeClass("hidden");
                $("#someLearners").next().addClass("hidden");
                $("#someLearners").addClass("hidden");
            }
        });
        
        $(document).on("click", "#syncLearners", function ()
        {
            let cohort = $("select[name='cohorts[]']").first().val();
            let tutor = $("select[name='tutors[]']").first().val();
            let startDate = $("input[name='startDates[]']").first().val();
            let endDate = $("input[name='endDates[]']").first().val();
            let otjHours = $("input[name='otjHours[]']").first().val();

            $("select[name='cohorts[]']").val(cohort);
            $("select[name='tutors[]']").val(tutor);
            $("input[name='startDates[]']").val(startDate);
            $("input[name='endDates[]']").val(endDate);
            $("input[name='otjHours[]']").val(otjHours);
        });
    </script>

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
    $(function () {
        $('#example').DataTable({
            "order": [
                [2, 'asc']
            ],
            "displayLength": 25,
        });
    });
</script>
</body>

</html>