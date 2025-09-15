<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
include 'load.php';

function logToLukesLog(...$values)
{
	//define the path to the log file in the root directory
	$logFile = $_SERVER['DOCUMENT_ROOT'] . '/lukeTesting.log';

	//open the file for appending. If it doesn't exist, it will be created.
	$fileHandle = fopen($logFile, 'a');

	if ($fileHandle) {
		//loop through each variable and write to the log file
		foreach ($values as $value) {
			//convert the variable to a readable string (for arrays/objects)
			$output = print_r($value, true);
			//write the output to the file, followed by a newline for separation
			fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
		}

		//close the file after writing
		fclose($fileHandle);
	} else {
		//if the file can't be opened, log an error to the default error log
		error_log("Failed to open lukeTesting.log for writing.");
	}
}
// Function to fetch form details

$search_term = isset($_GET['search']) ? $_GET['search'] : NULL;

if (!$search_term) {
	redirect("view-cohort.php?cid=" . $_GET['cohortID'] . "&message=No+search+term+passed.");
}

$class = $scdb->get_row("SELECT * FROM course_cohorts WHERE ID = '$_GET[cohortID]'", ARRAY_A);
$courseID = $class['courseID'];
$capacity = $class['capacity'];
$cohortID = $_GET['cohortID'];

$course = $scdb->get_row("SELECT * FROM courses WHERE ID = '" . $courseID . "';");

$message = '';

if ($search_term && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_learner'])) 
{
	$id = $_POST['add_learner'];
	$currentLearners = (int)$scdb->get_var("SELECT COUNT(*) FROM learner_courses WHERE cohortID = " . $cohortID);

	if ($currentLearners < $capacity) 
    {
        $startDate = $scdb->get_var("SELECT min(start_date) FROM cohort_aims WHERE cohortID = '" . $cohortID . "';");
        $endDate = $scdb->get_var("SELECT max(end_date) FROM cohort_aims WHERE cohortID = '" . $cohortID . "';");
        $learnerEPSCourseID = 0;
        if ($course->eportfolio != 0)
        {
            $scdb->insert('learner_eps_courses', 
            [
                'learnerID' => $id,
                'courseID' => $course->eportfolio,
                'start_date' => strtotime($startDate),
                'end_date' => strtotime($endDate),
                'otjHours' => 0,
                'status' => 1
            ]);
            $learnerEPSCourseID = $scdb->getInsert_Id();

            $modules = $scdb->get_results("SELECT * FROM eps_course_modules WHERE courseID = '" . $course->eportfolio . "';");
            foreach ($modules as $module)
            {
                $scdb->insert('learner_modules', 
                [
                    'learnerID' => $id,
                    'courseID' => $course->eportfolio,
                    'learnerCourseID' => $learnerEPSCourseID,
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
                        'learnerID' => $id,
                        'courseID' => $course->eportfolio,
                        'learnerCourseID' => $learnerEPSCourseID,
                        'taskID' => $task->taskID,
                        'moduleID' => $module->moduleID,
                        'deadlineType' => "Custom",
                        'deadline' => $deadline,
                        'status' => 1
                    ]);

                    $learnerTaskID = $scdb->getInsert_Id();

                    $criteriaTasks = $scdb->get_results("SELECT criteriaID FROM eps_course_criteria c LEFT JOIN eps_course_criteria_tasks ct ON c.ID = ct.criteriaID WHERE c.courseID = '" . $course->eportfolio . "' AND ct.taskID = '" . $task->taskID . "';");
                    foreach ($criteriaTasks as $criteriaTask)
                    {
                        $inserted = $scdb->insert('learner_eps_criteria_tasks', 
                        [
                            'learnerID' => $id,
                            'learnerTaskID' => $learnerTaskID,
                            'criteriaID' => $criteriaTask->criteriaID
                        ]);
                    }
                }
            }

            $criterias = $scdb->get_results("SELECT ID FROM eps_course_criteria WHERE courseID = '" . $course->eportfolio . "' ORDER BY ID ASC;");
            foreach ($criterias as $criteria)
            {
                $scdb->insert('learner_criteria', 
                [
                    'courseID' => $course->eportfolio,
                    'learnerCourseID' => $learnerEPSCourseID,
                    'learnerID' => $id,
                    'criteriaID' => $criteria->ID,
                    'observationID' => 0,
                    'status' => 0
                ]);
            }

            $learnerAccount = $scdb->get_row("SELECT * FROM learner_accounts WHERE learnerID = '" . $id . "';");
            if (!is_object($learnerAccount))
            {
                $learner = $scdb->get_row("SELECT * FROM leads WHERE ID = '" . $id . "';");
                $password = password_hash($learner->firstName . "123!", PASSWORD_BCRYPT);
                $inserted = $scdb->insert("learner_accounts",
                [
                    "learnerID" => $id,
                    "email" => $learner->emailAddress,
                    "learnerPassword" => $password,
                ]);
            }
        }

		$scdb->insert('learner_courses', 
        [
			'learnerID' => $id,
			'courseID' => $courseID,
			'cohortID' => $cohortID,
            'epsCourseID' => $learnerEPSCourseID,
			'start_date' => date('Y-m-d'),
			'end_date' => date('Y-m-d'),
			'status' => 1,
			'statusUpdate' => date('Y-m-d H:i:s'),
			'full_funding' => '1',
			'ldm' => '1',
			'fam' => '1'
		]);

		// Update learner history
		$scdb->insert('learner_history', 
        [
			'leadID' => $id,
			'action' => "Learner added to course",
			'userID' => $auid
		]);

		$message = 'Added learner to course!';

		$currentLearners++;

		if (($capacity * 0.8) < $currentLearners) 
        {
			$message .= " This course is nearly full... only " . ($capacity - $currentLearners) . " places left!";
		}

		//fetch all aims tied to that course
		$allAims = $scdb->get_results("SELECT * FROM course_aims WHERE courseID = '" . $courseID . "'");

		//loop through all the aims 
		foreach ($allAims as $aim) 
        {
			//fetch the start and end dates
			$startAndEnd = $scdb->get_row("SELECT start_date, end_date FROM cohort_aims WHERE aimID = '" . $aim->aimID . "' AND cohortID = '" . $cohortID . "'");

			//convert start and end dates to timestamps
			$startDateTimestamp = strtotime($startAndEnd->start_date);
			$endDateTimestamp = strtotime($startAndEnd->end_date);

			//check for any existing data
			$checkForExistingData = $scdb->get_row("SELECT * FROM cohort_aims_results WHERE aimID = '" . $aim->aimID . "' AND cohortID = '" . $cohortID . "' AND learnerID = '" . $id . "'");

			//maybe need to clear additional dam codes and and ldm codes but wait to ask jon

			if ($checkForExistingData) 
            {
				//if the data exists, delete it
				$scdb->query("
					DELETE FROM cohort_aims_results
					WHERE aimID = '" . $aim->aimID . "' 
					AND cohortID = '" . $cohortID . "' 
					AND learnerID = '" . $id . "'
				");
			}
			//insert new data using an associative array
			$scdb->insert('cohort_aims_results', 
            [
				'cohortID' => $cohortID,
				'aimID' => $aim->aimID,
				'learnerID' => $id,
				'compStatus' => 1,
				'outcome' => 0,
				'startDate' => $startDateTimestamp,
				'endDate' => $endDateTimestamp
			]);
		}

		header("Location: view-cohort.php?cid=" . $_GET['cohortID'] . "&message=$message");
	} 
    else 
    {
		$message = 'This course is at capacity.';
		header("Location: view-cohort.php?cid=" . $_GET['cohortID'] . "&message=$message");
	}
}
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
	<!-- END OF PAGE HEAD FILES -->
	<?php get_header_end(); ?>
	<div class="preloader">
		<div class="loader">
			<div class="loader__figure"></div>
			<p class="loader__label">Find A Learner</p>
		</div>
	</div>

	<div id="main-wrapper">
		<?php
            get_topbar();
            get_leftbar();
		?>
		<div class="page-wrapper">
			<div class="container-fluid">
				<div class="row page-titles">
					<!--- BREADCUMBS --->
					<div class="col-md-5 align-self-center">
						<h2 class="text-themecolor w600"><b>Find A Learner</b></h2>
					</div>
					<div class="col-md-7 align-self-center text-right">
						<div class="d-flex justify-content-end align-items-center">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item active">Find A Learner</li>
							</ol>

						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-12 col-md-12">
						<div class="card">
							<div class="card-body">
								<form method="post">
									<div class="table-responsive">
										<table id="example" class="table display table-bordered table-striped">
											<thead>
												<tr>
													<th>Name</th>
													<th>Email</th>
													<th>Tel</th>
													<th>Source</th>
													<th>Status</th>
													<th>Last Update</th>
													<th></th>
												</tr>
											</thead>
											<tbody>
												<?php
												$apps = $scdb->get_results("SELECT * FROM leads WHERE concat(firstName, ' ', lastName) LIKE '%" . $search_term . "%' OR tel LIKE '%" . $search_term . "%' OR emailAddress LIKE '%" . $search_term . "%'");
												foreach ($apps as $app) {
													$status = $scdb->get_results("SELECT * FROM status WHERE ID = '" . $app->status . "'", ARRAY_A)[0];
													$source = $scdb->get_results("SELECT * FROM lead_sources WHERE ID = '" . $app->sourceID . "'", ARRAY_A)[0];
												?>
													<tr>
														<td><?php echo $app->firstName . " " . $app->lastName; ?></td>
														<td><?php echo $app->emailAddress; ?></td>
														<td><?php echo $app->tel; ?></td>
														<td><?php echo $source['source']; ?></td>
														<td><?php echo $status['status']; ?></td>
														<td><?php echo $app->statusUpdate ? date('d-m-Y', strtotime($app->statusUpdate)) : 'Unknown'; ?></td>
														<td align="center">
															<button style="border: none; outline: none; background: none;" name="add_learner" value="<?php echo $app->ID; ?>"><i class="fas fa-user-plus fa-lg"></i></button>
														</td>
													</tr>
												<?php
												}
												?>
											</tbody>
										</table>
									</div>
								</form>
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
					[2, 'asc']
				],
				"displayLength": 25,
			});
		});
	</script>
</body>

</html>